<?php

declare(strict_types=1);

namespace Torano\Category;

use InvalidArgumentException;
use PDO;
use RuntimeException;

final class AdminCategoryRepository
{
    private const STORE_GROUPS = ['Áo Nam', 'Quần Nam', 'Phụ Kiện'];

    /** @return array<int, array<string, mixed>> */
    public static function list(
        PDO $pdo,
        string $query = '',
        string $sort = 'id_asc',
        int $limit = 0,
        int $offset = 0,
        string $status = '',
        string $storeGroup = ''
    ): array {
        $sortColumns = [
            'id_asc' => 'd.ma_danh_muc ASC',
            'id_desc' => 'd.ma_danh_muc DESC',
            'products_asc' => 'product_count ASC, d.ma_danh_muc ASC',
            'products_desc' => 'product_count DESC, d.ma_danh_muc ASC',
        ];
        $orderBy = $sortColumns[$sort] ?? $sortColumns['id_asc'];
        $categoryIds = self::matchingCategoryIds($pdo, $status, $storeGroup);
        if ($categoryIds === []) {
            return [];
        }
        $where = 'WHERE d.ten_danh_muc LIKE :query';
        $categoryParams = [];
        if ($categoryIds !== null) {
            $placeholders = [];
            foreach ($categoryIds as $index => $categoryId) {
                $placeholder = ':category_id_' . $index;
                $placeholders[] = $placeholder;
                $categoryParams[$placeholder] = $categoryId;
            }
            $where .= ' AND d.ma_danh_muc IN (' . implode(', ', $placeholders) . ')';
        }
        $sql = 'SELECT d.ma_danh_muc, d.ten_danh_muc, COUNT(p.ma_san_pham) AS product_count
                FROM danhmuc d
                LEFT JOIN sanpham p ON p.ma_danh_muc = d.ma_danh_muc
                ' . $where . '
                GROUP BY d.ma_danh_muc, d.ten_danh_muc
                ORDER BY ' . $orderBy;
        if ($limit > 0) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':query', '%' . trim($query) . '%', PDO::PARAM_STR);
        foreach ($categoryParams as $placeholder => $categoryId) {
            $stmt->bindValue($placeholder, $categoryId, PDO::PARAM_INT);
        }
        if ($limit > 0) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        $categories = $stmt->fetchAll();
        $metadata = self::readMetadata();
        foreach ($categories as &$category) {
            $id = (int) $category['ma_danh_muc'];
            $savedMetadata = $metadata[(string) $id] ?? [];
            $category['parent_group'] = (string) ($savedMetadata['store_group'] ?? self::defaultStoreGroup($id));
            $category['image_url'] = (string) ($savedMetadata['image_url'] ?? '');
            $category['image_file'] = self::defaultImageFile($id);
            $category['is_hidden'] = (bool) ($savedMetadata['is_hidden'] ?? false);
        }
        unset($category);
        return $categories;
    }

    public static function count(PDO $pdo, string $query = '', string $status = '', string $storeGroup = ''): int
    {
        $categoryIds = self::matchingCategoryIds($pdo, $status, $storeGroup);
        if ($categoryIds === []) {
            return 0;
        }
        $where = 'WHERE ten_danh_muc LIKE :query';
        $categoryParams = [];
        if ($categoryIds !== null) {
            $placeholders = [];
            foreach ($categoryIds as $index => $categoryId) {
                $placeholder = ':category_id_' . $index;
                $placeholders[] = $placeholder;
                $categoryParams[$placeholder] = $categoryId;
            }
            $where .= ' AND ma_danh_muc IN (' . implode(', ', $placeholders) . ')';
        }
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM danhmuc ' . $where);
        $stmt->bindValue(':query', '%' . trim($query) . '%', PDO::PARAM_STR);
        foreach ($categoryParams as $placeholder => $categoryId) {
            $stmt->bindValue($placeholder, $categoryId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /** @return array<int, string> */
    public static function storeGroupOptions(): array
    {
        return self::STORE_GROUPS;
    }

    /** @return array<int, int>|null */
    private static function matchingCategoryIds(PDO $pdo, string $status, string $storeGroup): ?array
    {
        if ($status === '' && $storeGroup === '') {
            return null;
        }

        $metadata = self::readMetadata();
        $categoryIds = $pdo->query('SELECT ma_danh_muc FROM danhmuc')->fetchAll(PDO::FETCH_COLUMN);
        $matchingIds = [];
        foreach ($categoryIds as $rawId) {
            $categoryId = (int) $rawId;
            $savedMetadata = $metadata[(string) $categoryId] ?? [];
            $categoryStoreGroup = (string) ($savedMetadata['store_group'] ?? self::defaultStoreGroup($categoryId));
            $isHidden = (bool) ($savedMetadata['is_hidden'] ?? false);

            if ($storeGroup !== '' && $categoryStoreGroup !== $storeGroup) {
                continue;
            }
            if (($status === 'active' && $isHidden) || ($status === 'inactive' && !$isHidden)) {
                continue;
            }
            $matchingIds[] = $categoryId;
        }
        return $matchingIds;
    }

    public static function nameExistsInStoreGroup(
        PDO $pdo,
        string $name,
        string $storeGroup,
        ?int $categoryId = null
    ): bool {
        $sql = 'SELECT ma_danh_muc FROM danhmuc WHERE LOWER(ten_danh_muc) = LOWER(:name)';
        $params = ['name' => trim($name)];
        if ($categoryId !== null) {
            $sql .= ' AND ma_danh_muc <> :id';
            $params['id'] = $categoryId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $existingId) {
            $existing = self::find($pdo, (int) $existingId);
            if ($existing !== null && (string) ($existing['store_group'] ?? '') === $storeGroup) {
                return true;
            }
        }
        return false;
    }

    /** @return array<string, array<int, array{id: int, name: string}>> */
    public static function namesByStoreGroup(PDO $pdo): array
    {
        $names = [
            'Áo Nam' => [],
            'Quần Nam' => [],
            'Phụ Kiện' => [],
        ];
        foreach (self::list($pdo) as $category) {
            $group = (string) ($category['parent_group'] ?? '');
            if (isset($names[$group])) {
                $names[$group][] = [
                    'id' => (int) $category['ma_danh_muc'],
                    'name' => mb_strtolower(trim((string) $category['ten_danh_muc']), 'UTF-8'),
                ];
            }
        }
        return $names;
    }

    /**
     * @return array<string, array{label: string, title: string, ids: array<int, int>, categories: array<int, array{id: int, name: string, image_url: string, image_file: string, is_hidden: bool}>}>
     */
    public static function storefrontNavigation(PDO $pdo): array
    {
        $groups = [
            'ao-nam' => ['label' => 'ÁO NAM', 'title' => 'Áo nam', 'ids' => [], 'categories' => []],
            'quan-nam' => ['label' => 'QUẦN NAM', 'title' => 'Quần nam', 'ids' => [], 'categories' => []],
            'phu-kien' => ['label' => 'PHỤ KIỆN', 'title' => 'Phụ kiện', 'ids' => [], 'categories' => []],
        ];
        $groupKeys = ['Áo Nam' => 'ao-nam', 'Quần Nam' => 'quan-nam', 'Phụ Kiện' => 'phu-kien'];
        $metadata = self::readMetadata();
        $categories = $pdo->query('SELECT ma_danh_muc, ten_danh_muc FROM danhmuc ORDER BY ma_danh_muc')->fetchAll(PDO::FETCH_ASSOC);

        foreach ($categories as $category) {
            $id = (int) $category['ma_danh_muc'];
            $savedMetadata = $metadata[(string) $id] ?? [];
            $storeGroup = (string) ($savedMetadata['store_group'] ?? self::defaultStoreGroup($id));
            if (!isset($groupKeys[$storeGroup])) {
                continue;
            }

            $categoryData = [
                'id' => $id,
                'name' => (string) $category['ten_danh_muc'],
                'image_url' => (string) ($savedMetadata['image_url'] ?? ''),
                'image_file' => self::defaultImageFile($id),
                'is_hidden' => (bool) ($savedMetadata['is_hidden'] ?? false),
            ];
            $groupKey = $groupKeys[$storeGroup];
            $groups[$groupKey]['ids'][] = $id;
            $groups[$groupKey]['categories'][] = $categoryData;
        }

        return $groups;
    }

    /** @return array<string, mixed>|null */
    public static function find(PDO $pdo, int $categoryId): ?array
    {
        $stmt = $pdo->prepare('SELECT ma_danh_muc, ten_danh_muc FROM danhmuc WHERE ma_danh_muc = :id LIMIT 1');
        $stmt->execute(['id' => $categoryId]);
        $category = $stmt->fetch();
        if (!is_array($category)) {
            return null;
        }

        $savedMetadata = self::readMetadata()[(string) $categoryId] ?? [];
        $category['store_group'] = (string) ($savedMetadata['store_group'] ?? self::defaultStoreGroup($categoryId));
        $category['image_url'] = (string) ($savedMetadata['image_url'] ?? '');
        $category['image_file'] = self::defaultImageFile($categoryId);
        $category['is_hidden'] = (bool) ($savedMetadata['is_hidden'] ?? false);
        return $category;
    }

    public static function setHidden(PDO $pdo, int $categoryId, bool $isHidden): void
    {
        if (self::find($pdo, $categoryId) === null) {
            throw new InvalidArgumentException('Không tìm thấy danh mục cần cập nhật.');
        }
        self::writeMetadata($categoryId, ['is_hidden' => $isHidden]);
    }

    /** @return array<int, int> */
    public static function hiddenCategoryIds(): array
    {
        $hiddenIds = [];
        foreach (self::readMetadata() as $categoryId => $values) {
            if ($values['is_hidden']) {
                $hiddenIds[] = (int) $categoryId;
            }
        }
        return $hiddenIds;
    }

    /** @param array<string, mixed> $data
     *  @return array<string, string>
     */
    public static function validationErrors(array $data, bool $requireImage = true): array
    {
        $errors = [];
        $name = trim((string) ($data['ten_danh_muc'] ?? ''));
        $imageUrl = trim((string) ($data['image_url'] ?? ''));
        $storeGroup = trim((string) ($data['store_group'] ?? ''));

        if ($name === '') {
            $errors['ten_danh_muc'] = 'Vui lòng nhập tên danh mục.';
        } elseif (mb_strlen($name, 'UTF-8') > 255) {
            $errors['ten_danh_muc'] = 'Tên danh mục không được vượt quá 255 ký tự.';
        }

        if ($imageUrl === '' && $requireImage) {
            $errors['image_url'] = 'Vui lòng nhập link ảnh phù hợp.';
        } elseif ($imageUrl !== '' && (filter_var($imageUrl, FILTER_VALIDATE_URL) === false
            || !in_array(strtolower((string) parse_url($imageUrl, PHP_URL_SCHEME)), ['http', 'https'], true)
        )) {
            $errors['image_url'] = 'Vui lòng nhập link ảnh phù hợp.';
        }

        if (!in_array($storeGroup, self::STORE_GROUPS, true)) {
            $errors['store_group'] = 'Vui lòng chọn nhóm cửa hàng.';
        }

        return $errors;
    }

    /** @param array<string, mixed> $data */
    public static function save(PDO $pdo, array $data, ?int $categoryId = null): int
    {
        $existingCategory = $categoryId !== null ? self::find($pdo, $categoryId) : null;
        if ($categoryId !== null && $existingCategory === null) {
            throw new InvalidArgumentException('Không tìm thấy danh mục cần cập nhật.');
        }

        $fieldErrors = self::validationErrors($data, $categoryId === null);
        if ($fieldErrors !== []) {
            throw new InvalidArgumentException((string) reset($fieldErrors));
        }

        $name = trim((string) ($data['ten_danh_muc'] ?? ''));
        $storeGroup = trim((string) ($data['store_group'] ?? ''));
        if (self::nameExistsInStoreGroup($pdo, $name, $storeGroup, $categoryId)) {
            throw new InvalidArgumentException('Tên danh mục đã tồn tại trong nhóm này.');
        }

        $pdo->beginTransaction();
        try {
            if ($categoryId !== null) {
                $stmt = $pdo->prepare('UPDATE danhmuc SET ten_danh_muc = :name WHERE ma_danh_muc = :id');
                $stmt->execute(['name' => $name, 'id' => $categoryId]);
                $savedId = $categoryId;
            } else {
                $stmt = $pdo->prepare('INSERT INTO danhmuc (ten_danh_muc) VALUES (:name)');
                $stmt->execute(['name' => $name]);
                $savedId = (int) $pdo->lastInsertId();
            }

            $imageUrl = trim((string) ($data['image_url'] ?? ''));
            if ($imageUrl === '' && $existingCategory !== null) {
                $imageUrl = (string) ($existingCategory['image_url'] ?? '');
            }
            self::writeMetadata($savedId, [
                'image_url' => $imageUrl,
                'store_group' => trim((string) $data['store_group']),
            ]);
            $pdo->commit();
            return $savedId;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function delete(PDO $pdo, int $categoryId): void
    {
        if (self::find($pdo, $categoryId) === null) {
            throw new InvalidArgumentException('Không tìm thấy danh mục cần xóa.');
        }
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM sanpham WHERE ma_danh_muc = :id');
        $stmt->execute(['id' => $categoryId]);
        if ((int) $stmt->fetchColumn() > 0) {
            throw new RuntimeException('Không thể xóa danh mục đang có sản phẩm. Hãy chuyển các sản phẩm sang danh mục khác trước.');
        }
        $stmt = $pdo->prepare('DELETE FROM danhmuc WHERE ma_danh_muc = :id');
        $stmt->execute(['id' => $categoryId]);
        self::removeMetadata($categoryId);
    }

    private static function defaultStoreGroup(int $categoryId): string
    {
        $groupsByCategoryId = [
            1 => 'Áo Nam', 2 => 'Áo Nam', 3 => 'Áo Nam', 8 => 'Áo Nam',
            4 => 'Quần Nam', 5 => 'Quần Nam', 6 => 'Quần Nam', 7 => 'Quần Nam',
            9 => 'Phụ Kiện',
        ];

        return $groupsByCategoryId[$categoryId] ?? 'Chưa gán nhóm cửa hàng';
    }

    private static function defaultImageFile(int $categoryId): string
    {
        $imagesByCategoryId = [
            1 => 'cat_ao_polo.webp',
            2 => 'cat_ao_so_mi.webp',
            3 => 'cat_ao_thun.webp',
            4 => 'cat_quan_au.webp',
            5 => 'cat_quan_kaki.webp',
            6 => 'cat_quan_jean.webp',
            7 => 'cat_quan_short.webp',
            8 => 'cat_ao_khoac.webp',
            9 => 'cat_ao_blazer.webp',
            10 => 'new_items.webp',
        ];

        return $imagesByCategoryId[$categoryId] ?? 'new_items.webp';
    }

    /** @return array<string, array{image_url: string, store_group: string, is_hidden: bool}> */
    private static function readMetadata(): array
    {
        $path = self::metadataPath();
        if (!is_file($path)) {
            return [];
        }

        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Không thể đọc cấu hình ảnh và nhóm cửa hàng của danh mục.');
        }
        try {
            if (!flock($handle, LOCK_SH)) {
                throw new RuntimeException('Không thể khóa cấu hình danh mục để đọc.');
            }
            $contents = stream_get_contents($handle);
            if ($contents === false) {
                throw new RuntimeException('Không thể đọc cấu hình ảnh và nhóm cửa hàng của danh mục.');
            }
            $metadata = $contents === '' ? [] : json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($metadata)) {
                throw new RuntimeException('Cấu hình ảnh và nhóm cửa hàng của danh mục không hợp lệ.');
            }
            foreach ($metadata as $categoryId => $entry) {
                if (!is_array($entry)
                    || !isset($entry['store_group'])
                    || !is_string($entry['store_group'])
                ) {
                    throw new RuntimeException('Cấu hình ảnh và nhóm cửa hàng của danh mục không hợp lệ.');
                }
                $imageUrl = $entry['image_url'] ?? '';
                $isHidden = $entry['is_hidden'] ?? false;
                if (!is_string($imageUrl) || !is_bool($isHidden)) {
                    throw new RuntimeException('Cấu hình ảnh và nhóm cửa hàng của danh mục không hợp lệ.');
                }
                $metadata[$categoryId] = [
                    'image_url' => $imageUrl,
                    'store_group' => $entry['store_group'],
                    'is_hidden' => $isHidden,
                ];
            }
            return $metadata;
        } catch (\JsonException $exception) {
            throw new RuntimeException('Cấu hình ảnh và nhóm cửa hàng của danh mục không hợp lệ.', 0, $exception);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /** @param array{image_url?: string, store_group?: string, is_hidden?: bool} $values */
    private static function writeMetadata(int $categoryId, array $values): void
    {
        $path = self::metadataPath();
        $directory = dirname($path);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Không thể tạo thư mục lưu cấu hình danh mục.');
        }
        $handle = fopen($path, 'c+');
        if ($handle === false) {
            throw new RuntimeException('Không thể mở cấu hình ảnh và nhóm cửa hàng của danh mục để ghi.');
        }
        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException('Không thể khóa cấu hình danh mục để ghi.');
            }
            rewind($handle);
            $contents = stream_get_contents($handle);
            if ($contents === false) {
                throw new RuntimeException('Không thể đọc cấu hình danh mục trước khi cập nhật.');
            }
            $metadata = $contents === '' ? [] : json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($metadata)) {
                throw new RuntimeException('Cấu hình ảnh và nhóm cửa hàng của danh mục không hợp lệ.');
            }
            $key = (string) $categoryId;
            $metadata[$key] = array_merge(
                [
                    'image_url' => '',
                    'store_group' => self::defaultStoreGroup($categoryId),
                    'is_hidden' => false,
                ],
                $metadata[$key] ?? [],
                $values
            );
            $json = json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) {
                throw new RuntimeException('Không thể ghi cấu hình ảnh và nhóm cửa hàng của danh mục.');
            }
        } catch (\JsonException $exception) {
            throw new RuntimeException('Cấu hình ảnh và nhóm cửa hàng của danh mục không hợp lệ.', 0, $exception);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private static function removeMetadata(int $categoryId): void
    {
        $path = self::metadataPath();
        if (!is_file($path)) {
            return;
        }
        $handle = fopen($path, 'c+');
        if ($handle === false) {
            throw new RuntimeException('Không thể mở cấu hình danh mục để xóa dữ liệu liên quan.');
        }
        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException('Không thể khóa cấu hình danh mục để xóa dữ liệu liên quan.');
            }
            rewind($handle);
            $contents = stream_get_contents($handle);
            if ($contents === false) {
                throw new RuntimeException('Không thể đọc cấu hình danh mục để xóa dữ liệu liên quan.');
            }
            $metadata = $contents === '' ? [] : json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($metadata)) {
                throw new RuntimeException('Cấu hình ảnh và nhóm cửa hàng của danh mục không hợp lệ.');
            }
            unset($metadata[(string) $categoryId]);
            $json = json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) {
                throw new RuntimeException('Không thể cập nhật cấu hình danh mục sau khi xóa.');
            }
        } catch (\JsonException $exception) {
            throw new RuntimeException('Cấu hình ảnh và nhóm cửa hàng của danh mục không hợp lệ.', 0, $exception);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private static function metadataPath(): string
    {
        return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'category_metadata.json';
    }
}
