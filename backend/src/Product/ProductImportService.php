<?php

declare(strict_types=1);

namespace Torano\Product;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

final class ProductImportService
{
    private const MAX_FILE_BYTES = 5242880; // 5MB

    /**
     * @return array{products: int, variants: int}
     */
    public static function import(PDO $pdo, array $file): array
    {
        $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($errorCode !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Vui lòng chọn file Excel (.xlsx) hoặc CSV hợp lệ để nhập.');
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $originalName = (string) ($file['name'] ?? '');
        $size = (int) ($file['size'] ?? 0);

        if ($tmpPath === '' || (!is_uploaded_file($tmpPath) && !is_file($tmpPath))) {
            throw new InvalidArgumentException('Không tìm thấy tệp tải lên.');
        }
        if ($size <= 0 || $size > self::MAX_FILE_BYTES) {
            throw new InvalidArgumentException('Dung lượng file phải từ 1 byte đến 5MB.');
        }

        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx', 'csv'], true)) {
            throw new InvalidArgumentException('Chỉ hỗ trợ định dạng .xlsx (Excel) hoặc .csv.');
        }

        $rows = $ext === 'xlsx' ? self::readXlsx($tmpPath) : self::readCsv($tmpPath);
        if (count($rows) < 2) {
            throw new InvalidArgumentException('File không có dữ liệu. Cần có 1 dòng tiêu đề và ít nhất 1 dòng sản phẩm.');
        }

        $headerMap = self::mapHeaders($rows[0]);
        $catalogs = AdminProductRepository::catalogs($pdo);
        $categoryLookup = self::buildLookup($catalogs['categories']);
        $colorLookup = self::buildLookup($catalogs['colors']);
        $sizeLookup = self::buildLookup($catalogs['sizes']);

        $grouped = [];
        for ($i = 1, $total = count($rows); $i < $total; $i++) {
            $row = $rows[$i];
            if (self::isRowEmpty($row)) {
                continue;
            }
            $lineNo = $i + 1;

            $name = trim(self::cell($row, $headerMap, 'ten_san_pham'));
            $catRaw = trim(self::cell($row, $headerMap, 'danh_muc'));
            $brand = trim(self::cell($row, $headerMap, 'thuong_hieu'));
            $statusRaw = trim(self::cell($row, $headerMap, 'tinh_trang'));
            $description = trim(self::cell($row, $headerMap, 'mo_ta'));
            $colorRaw = trim(self::cell($row, $headerMap, 'mau_sac'));
            $sizeRaw = trim(self::cell($row, $headerMap, 'kich_thuoc'));
            $stockRaw = trim(self::cell($row, $headerMap, 'so_luong_ton'));
            $priceRaw = trim(self::cell($row, $headerMap, 'don_gia'));
            $imageRaw = trim(self::cell($row, $headerMap, 'hinh_anh'));

            if ($name === '') {
                throw new InvalidArgumentException("Dòng {$lineNo}: Thiếu tên sản phẩm (ten_san_pham).");
            }

            $categoryId = self::resolveId($catRaw, $categoryLookup);
            if ($categoryId === null) {
                throw new InvalidArgumentException("Dòng {$lineNo}: Không tìm thấy danh mục \"{$catRaw}\" trong hệ thống.");
            }

            $colorNames = self::splitMulti($colorRaw);
            $sizeNames = self::splitMulti($sizeRaw);
            if (!$colorNames || !$sizeNames) {
                throw new InvalidArgumentException("Dòng {$lineNo}: Cần nhập màu sắc (mau_sac) và kích thước (kich_thuoc).");
            }

            $colorIds = [];
            foreach ($colorNames as $cName) {
                $cid = self::resolveId($cName, $colorLookup);
                if ($cid === null) {
                    throw new InvalidArgumentException("Dòng {$lineNo}: Không tìm thấy màu sắc \"{$cName}\" trong hệ thống.");
                }
                $colorIds[] = $cid;
            }

            $sizeIds = [];
            foreach ($sizeNames as $sName) {
                $sid = self::resolveId($sName, $sizeLookup);
                if ($sid === null) {
                    throw new InvalidArgumentException("Dòng {$lineNo}: Không tìm thấy kích thước \"{$sName}\" trong hệ thống.");
                }
                $sizeIds[] = $sid;
            }

            $cleanStock = str_replace(['.', ',', ' '], '', $stockRaw);
            $cleanPrice = str_replace(['.', ',', ' ', '₫', 'đ', 'VND', 'vnd'], '', $priceRaw);
            if ($cleanStock === '' || !ctype_digit($cleanStock)) {
                throw new InvalidArgumentException("Dòng {$lineNo}: Số lượng tồn \"{$stockRaw}\" không hợp lệ.");
            }
            if ($cleanPrice === '' || !is_numeric($cleanPrice) || (float) $cleanPrice < 0) {
                throw new InvalidArgumentException("Dòng {$lineNo}: Đơn giá \"{$priceRaw}\" không hợp lệ.");
            }

            $status = self::normalizeStatus($statusRaw);
            $productKey = mb_strtolower($name, 'UTF-8') . '|' . $categoryId;

            if (!isset($grouped[$productKey])) {
                $grouped[$productKey] = [
                    'ten_san_pham' => $name,
                    'ma_danh_muc' => $categoryId,
                    'thuong_hieu' => $brand !== '' ? $brand : 'TORANO',
                    'tinh_trang' => $status,
                    'mo_ta' => $description,
                    'images' => [],
                    'variants' => [],
                ];
            }

            if ($imageRaw !== '') {
                $urls = preg_split('/[\r\n;]+/u', $imageRaw) ?: [];
                foreach ($urls as $u) {
                    $u = trim($u);
                    if ($u !== '' && !in_array($u, $grouped[$productKey]['images'], true)) {
                        $grouped[$productKey]['images'][] = $u;
                    }
                }
            }

            foreach ($colorIds as $cid) {
                foreach ($sizeIds as $sid) {
                    $vKey = $cid . ':' . $sid;
                    $grouped[$productKey]['variants'][$vKey] = [
                        'color_id' => $cid,
                        'size_id' => $sid,
                        'stock' => (int) $cleanStock,
                        'price' => (float) $cleanPrice,
                        'active' => $status === 'DANG_BAN' ? '1' : '',
                    ];
                }
            }
        }

        if (!$grouped) {
            throw new InvalidArgumentException('Không có dòng dữ liệu hợp lệ nào trong file.');
        }

        $importedProducts = 0;
        $importedVariants = 0;

        $pdo->beginTransaction();
        try {
            foreach ($grouped as $item) {
                $payload = [
                    'ten_san_pham' => $item['ten_san_pham'],
                    'ma_danh_muc' => $item['ma_danh_muc'],
                    'thuong_hieu' => $item['thuong_hieu'],
                    'tinh_trang' => $item['tinh_trang'],
                    'mo_ta' => $item['mo_ta'],
                    'image_urls' => implode("\n", $item['images']),
                    'variants' => array_values($item['variants']),
                ];
                AdminProductRepository::save($pdo, $payload, null);
                $importedProducts++;
                $importedVariants += count($payload['variants']);
            }
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }

        return ['products' => $importedProducts, 'variants' => $importedVariants];
    }

    public static function buildSampleXlsx(PDO $pdo): ?string
    {
        if (!class_exists(ZipArchive::class)) {
            return null;
        }

        $catalogs = AdminProductRepository::catalogs($pdo);
        $cat1 = (string) ($catalogs['categories'][0]['name'] ?? 'Áo Polo');
        $color1 = (string) ($catalogs['colors'][0]['name'] ?? 'Đen');
        $color2 = (string) ($catalogs['colors'][1]['name'] ?? $color1);
        $size1 = (string) ($catalogs['sizes'][0]['name'] ?? 'M');
        $size2 = (string) ($catalogs['sizes'][1]['name'] ?? 'L');

        $rows = [
            ['ten_san_pham', 'danh_muc', 'thuong_hieu', 'tinh_trang', 'mo_ta', 'mau_sac', 'kich_thuoc', 'so_luong_ton', 'don_gia', 'hinh_anh'],
            ['Áo Polo Nam Mẫu Nhập', $cat1, 'TORANO', 'DANG_BAN', 'Chất liệu cotton thoáng mát, co giãn 4 chiều.', $color1, $size1 . ', ' . $size2, '50', '350000', ''],
            ['Áo Polo Nam Mẫu Nhập', $cat1, 'TORANO', 'DANG_BAN', 'Chất liệu cotton thoáng mát, co giãn 4 chiều.', $color2, $size1 . ', ' . $size2, '50', '350000', ''],
        ];

        $tmpFile = tempnam(sys_get_temp_dir(), 'torano_xlsx_');
        if ($tmpFile === false) {
            return null;
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            return null;
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="SanPham" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>');

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

        foreach ($rows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $sheetXml .= '<row r="' . $rowNum . '">';
            foreach ($row as $cIdx => $val) {
                $colRef = self::colIndexToLetter($cIdx) . $rowNum;
                $escaped = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetXml .= '<c r="' . $colRef . '" t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
            }
            $sheetXml .= '</row>';
        }
        $sheetXml .= '</sheetData></worksheet>';

        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $content = file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $content === false ? null : $content;
    }

    /** @return array<int, array<int, string>> */
    private static function readXlsx(string $path): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Máy chủ PHP chưa bật extension ZipArchive để đọc file .xlsx. Vui lòng dùng định dạng .csv hoặc bật extension=zip trong php.ini.');
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new InvalidArgumentException('Không thể mở file Excel (.xlsx). Vui lòng kiểm tra lại tệp.');
        }

        try {
            $sharedStrings = [];
            $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($sharedXml !== false) {
                $sst = @simplexml_load_string($sharedXml);
                if ($sst instanceof SimpleXMLElement) {
                    foreach ($sst->si as $si) {
                        if (isset($si->t)) {
                            $sharedStrings[] = (string) $si->t;
                        } else {
                            $text = '';
                            foreach ($si->r as $run) {
                                $text .= (string) ($run->t ?? '');
                            }
                            $sharedStrings[] = $text;
                        }
                    }
                }
            }

            $sheetPath = self::findFirstWorksheetPath($zip);
            $sheetXml = $zip->getFromName($sheetPath);
            if ($sheetXml === false) {
                throw new InvalidArgumentException('File Excel không có trang tính (worksheet) hợp lệ.');
            }

            $xml = @simplexml_load_string($sheetXml);
            if (!$xml instanceof SimpleXMLElement || !isset($xml->sheetData->row)) {
                return [];
            }

            $rows = [];
            foreach ($xml->sheetData->row as $rowNode) {
                $rowData = [];
                foreach ($rowNode->c as $cellNode) {
                    $ref = (string) ($cellNode['r'] ?? '');
                    $colIdx = $ref !== '' ? self::colLetterToIndex(preg_replace('/\d+/', '', $ref) ?? 'A') : count($rowData);
                    $type = (string) ($cellNode['t'] ?? '');
                    $value = '';

                    if ($type === 's') {
                        $strIdx = (int) ($cellNode->v ?? -1);
                        $value = $sharedStrings[$strIdx] ?? '';
                    } elseif ($type === 'inlineStr') {
                        if (isset($cellNode->is->t)) {
                            $value = (string) $cellNode->is->t;
                        } elseif (isset($cellNode->is->r)) {
                            foreach ($cellNode->is->r as $run) {
                                $value .= (string) ($run->t ?? '');
                            }
                        }
                    } else {
                        $value = (string) ($cellNode->v ?? '');
                    }

                    $rowData[$colIdx] = $value;
                }

                if ($rowData) {
                    $maxCol = max(array_keys($rowData));
                    $normalized = [];
                    for ($c = 0; $c <= $maxCol; $c++) {
                        $normalized[] = $rowData[$c] ?? '';
                    }
                    $rows[] = $normalized;
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    private static function findFirstWorksheetPath(ZipArchive $zip): string
    {
        $wbXml = $zip->getFromName('xl/workbook.xml');
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($wbXml !== false && $relsXml !== false) {
            $wb = @simplexml_load_string($wbXml);
            $rels = @simplexml_load_string($relsXml);
            if ($wb instanceof SimpleXMLElement && $rels instanceof SimpleXMLElement) {
                $firstSheet = $wb->sheets->sheet[0] ?? null;
                if ($firstSheet instanceof SimpleXMLElement) {
                    $rAttrs = $firstSheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                    $rId = (string) ($rAttrs['id'] ?? '');
                    foreach ($rels->Relationship as $rel) {
                        if ((string) ($rel['Id'] ?? '') === $rId) {
                            $target = ltrim((string) ($rel['Target'] ?? ''), '/');
                            return str_starts_with($target, 'xl/') ? $target : 'xl/' . $target;
                        }
                    }
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    /** @return array<int, array<int, string>> */
    private static function readCsv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new InvalidArgumentException('Không thể đọc file CSV.');
        }

        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = ($firstLine !== false && substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if ($rows === [] && isset($data[0])) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]) ?? (string) $data[0];
            }
            $rows[] = array_map(static fn ($v): string => (string) $v, $data);
        }
        fclose($handle);

        return $rows;
    }

    /** @param array<int, string> $headerRow @return array<string, int> */
    private static function mapHeaders(array $headerRow): array
    {
        $aliases = [
            'ten_san_pham' => ['ten_san_pham', 'tên sản phẩm', 'ten san pham', 'name', 'product_name'],
            'danh_muc' => ['danh_muc', 'danh mục', 'danh muc', 'ma_danh_muc', 'category'],
            'thuong_hieu' => ['thuong_hieu', 'thương hiệu', 'thuong hieu', 'brand'],
            'tinh_trang' => ['tinh_trang', 'trạng thái', 'tình trạng', 'trang thai', 'status'],
            'mo_ta' => ['mo_ta', 'mô tả', 'mo ta', 'description'],
            'mau_sac' => ['mau_sac', 'màu sắc', 'mau sac', 'ma_mau', 'color'],
            'kich_thuoc' => ['kich_thuoc', 'kích thước', 'kích cỡ', 'kich thuoc', 'kich co', 'ma_kich_thuoc', 'size'],
            'so_luong_ton' => ['so_luong_ton', 'số lượng tồn', 'tồn kho', 'ton kho', 'so luong', 'stock', 'qty'],
            'don_gia' => ['don_gia', 'đơn giá', 'giá bán', 'gia ban', 'gia', 'price'],
            'hinh_anh' => ['hinh_anh', 'hình ảnh', 'url_anh', 'image_urls', 'image'],
        ];

        $map = [];
        foreach ($headerRow as $idx => $raw) {
            $norm = mb_strtolower(trim($raw), 'UTF-8');
            foreach ($aliases as $canonical => $candidates) {
                if (in_array($norm, $candidates, true) && !isset($map[$canonical])) {
                    $map[$canonical] = $idx;
                }
            }
        }

        foreach (['ten_san_pham', 'danh_muc', 'mau_sac', 'kich_thuoc', 'so_luong_ton', 'don_gia'] as $required) {
            if (!isset($map[$required])) {
                throw new InvalidArgumentException("Thiếu cột bắt buộc \"{$required}\" ở dòng tiêu đề. Hãy tải file mẫu để xem đúng định dạng.");
            }
        }

        return $map;
    }

    /** @param array<int, array<string, mixed>> $items @return array<string, int> */
    private static function buildLookup(array $items): array
    {
        $lookup = [];
        foreach ($items as $item) {
            $id = (int) $item['id'];
            $name = mb_strtolower(trim((string) $item['name']), 'UTF-8');
            $lookup[(string) $id] = $id;
            $lookup[$name] = $id;
        }
        return $lookup;
    }

    /** @param array<string, int> $lookup */
    private static function resolveId(string $raw, array $lookup): ?int
    {
        $key = mb_strtolower(trim($raw), 'UTF-8');
        return $lookup[$key] ?? null;
    }

    /** @return array<int, string> */
    private static function splitMulti(string $raw): array
    {
        $parts = preg_split('/[,;]+/u', $raw) ?: [];
        return array_values(array_filter(array_map('trim', $parts), static fn (string $v): bool => $v !== ''));
    }

    private static function normalizeStatus(string $raw): string
    {
        $norm = mb_strtolower(trim($raw), 'UTF-8');
        if ($norm === 'ngung_kinh_doanh' || $norm === 'ngừng kinh doanh' || $norm === 'ngừng bán' || $norm === '0') {
            return 'NGUNG_KINH_DOANH';
        }
        return 'DANG_BAN';
    }

    /** @param array<int, string> $row @param array<string, int> $map */
    private static function cell(array $row, array $map, string $key): string
    {
        if (!isset($map[$key])) {
            return '';
        }
        return (string) ($row[$map[$key]] ?? '');
    }

    /** @param array<int, string> $row */
    private static function isRowEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }
        return true;
    }

    private static function colLetterToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0, $len = strlen($letters); $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return max(0, $index - 1);
    }

    private static function colIndexToLetter(int $index): string
    {
        $letter = '';
        $n = $index + 1;
        while ($n > 0) {
            $mod = ($n - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $n = intdiv($n - 1, 26);
        }
        return $letter;
    }
}
