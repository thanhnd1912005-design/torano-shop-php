<?php

declare(strict_types=1);

namespace Torano\Auth;

use PDO;
use Throwable;
use Torano\Cart\Cart;

final class Auth
{
    public const ROLE_USER = 'NGUOI_DUNG';
    public const ROLE_STAFF = 'NHAN_VIEN';
    public const ROLE_ADMIN = 'QUAN_TRI';
    public const LOCKED_PASSWORD_PREFIX = '!LOCKED!';

    private const SESSION_KEY = 'torano_user';
    private const CSRF_KEY = '_csrf_token';
    private const FLASH_KEY = '_flash';

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (!headers_sent()) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            session_name('TORANO_SESSID');

            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => $isHttps,
            ]);
        }

        session_start();
    }

    public static function csrfToken(): string
    {
        self::startSession();

        if (empty($_SESSION[self::CSRF_KEY]) || !is_string($_SESSION[self::CSRF_KEY])) {
            $_SESSION[self::CSRF_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::CSRF_KEY];
    }

    public static function csrfField(): string
    {
        $token = htmlspecialchars(self::csrfToken(), ENT_QUOTES, 'UTF-8');

        return '<input type="hidden" name="_csrf" value="' . $token . '">';
    }

    public static function verifyCsrf(?string $submittedToken): bool
    {
        self::startSession();

        $expected = $_SESSION[self::CSRF_KEY] ?? '';

        return is_string($submittedToken)
            && is_string($expected)
            && $expected !== ''
            && hash_equals($expected, $submittedToken);
    }

    /**
     * @param mixed $value
     */
    public static function setFlash(string $key, $value): void
    {
        self::startSession();
        $_SESSION[self::FLASH_KEY][$key] = $value;
    }

    /**
     * @param mixed $default
     * @return mixed
     */
    public static function getFlash(string $key, $default = null)
    {
        self::startSession();

        if (!isset($_SESSION[self::FLASH_KEY]) || !array_key_exists($key, $_SESSION[self::FLASH_KEY])) {
            return $default;
        }

        $value = $_SESSION[self::FLASH_KEY][$key];
        unset($_SESSION[self::FLASH_KEY][$key]);

        return $value;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function user(): ?array
    {
        self::startSession();

        $user = $_SESSION[self::SESSION_KEY] ?? null;

        return is_array($user) && isset($user['ma_tai_khoan']) ? $user : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function hasRole(string ...$roles): bool
    {
        $user = self::user();

        if ($user === null) {
            return false;
        }

        return in_array((string) ($user['loai_tai_khoan'] ?? ''), $roles, true);
    }

    public static function isAdmin(): bool
    {
        return self::hasRole(self::ROLE_ADMIN);
    }

    public static function isStaff(): bool
    {
        return self::hasRole(self::ROLE_STAFF);
    }

    public static function isStaffOrAdmin(): bool
    {
        return self::hasRole(self::ROLE_STAFF, self::ROLE_ADMIN);
    }

    public static function roleLabel(string $role): string
    {
        switch ($role) {
            case self::ROLE_ADMIN:
                return 'Quản trị viên';
            case self::ROLE_STAFF:
                return 'Nhân viên';
            default:
                return 'Khách hàng';
        }
    }

    /**
     * @param array<string, mixed> $user
     */
    public static function defaultRedirectPath(array $user): string
    {
        $role = (string) ($user['loai_tai_khoan'] ?? self::ROLE_USER);

        return in_array($role, [self::ROLE_ADMIN, self::ROLE_STAFF], true) ? '/admin' : '/';
    }

    public static function safeRedirectPath(?string $target, string $fallback = '/'): string
    {
        if (!is_string($target)) {
            return $fallback;
        }

        $target = trim($target);

        if (
            $target === ''
            || $target[0] !== '/'
            || strpos($target, '//') === 0
            || strpos($target, "\r") !== false
            || strpos($target, "\n") !== false
        ) {
            return $fallback;
        }

        return $target;
    }

    public static function isLockedPassword(?string $stored): bool
    {
        return is_string($stored) && strpos($stored, self::LOCKED_PASSWORD_PREFIX) === 0;
    }

    public static function lockPassword(string $stored): string
    {
        return self::isLockedPassword($stored) ? $stored : self::LOCKED_PASSWORD_PREFIX . $stored;
    }

    public static function unlockPassword(string $stored): string
    {
        return self::isLockedPassword($stored)
            ? substr($stored, strlen(self::LOCKED_PASSWORD_PREFIX))
            : $stored;
    }

    /**
     * @return array{ok: bool, error?: string, user?: array<string, mixed>}
     */
    public static function login(PDO $pdo, string $email, string $password): array
    {
        self::startSession();

        $normalizedEmail = strtolower(trim($email));

        if ($normalizedEmail === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'Vui lòng nhập địa chỉ email hợp lệ.'];
        }

        if ($password === '') {
            return ['ok' => false, 'error' => 'Vui lòng nhập mật khẩu.'];
        }

        $statement = $pdo->prepare(
            'SELECT t.ma_tai_khoan, t.email, t.mat_khau, t.loai_tai_khoan,
                    kh.ma_khach_hang, kh.ten_khach_hang,
                    nv.ma_nhan_vien, nv.ten_nhan_vien
             FROM taikhoan t
             LEFT JOIN khachhang kh ON kh.ma_tai_khoan = t.ma_tai_khoan
             LEFT JOIN nhanvien nv ON nv.ma_tai_khoan = t.ma_tai_khoan
             WHERE LOWER(t.email) = :email
             LIMIT 1'
        );
        $statement->execute(['email' => $normalizedEmail]);
        $account = $statement->fetch();

        if (!is_array($account)) {
            return ['ok' => false, 'error' => 'Email hoặc mật khẩu không chính xác.'];
        }

        $storedPassword = (string) ($account['mat_khau'] ?? '');

        if (self::isLockedPassword($storedPassword)) {
            $unlockedPassword = self::unlockPassword($storedPassword);
            if ($unlockedPassword !== '' && self::verifyPassword($password, $unlockedPassword)) {
                return ['ok' => false, 'error' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ.'];
            }

            return ['ok' => false, 'error' => 'Email hoặc mật khẩu không chính xác.'];
        }

        if (!self::verifyPassword($password, $storedPassword)) {
            return ['ok' => false, 'error' => 'Email hoặc mật khẩu không chính xác.'];
        }

        if (self::needsPasswordUpgrade($storedPassword)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upgrade = $pdo->prepare('UPDATE taikhoan SET mat_khau = :hash WHERE ma_tai_khoan = :id');
            $upgrade->execute([
                'hash' => $newHash,
                'id' => (int) $account['ma_tai_khoan'],
            ]);
        }

        $sessionUser = self::buildSessionUser($account);

        $cartStockAdjustments = [];
        if ((int) ($sessionUser['ma_khach_hang'] ?? 0) > 0) {
            try {
                $cartStockAdjustments = Cart::mergeIntoAccount($pdo, (int) $sessionUser['ma_khach_hang']);
            } catch (Throwable $exception) {
                return ['ok' => false, 'error' => 'Không thể đồng bộ giỏ hàng tài khoản. Vui lòng thử lại.'];
            }
        }

        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = $sessionUser;

        return ['ok' => true, 'user' => $sessionUser, 'cart_stock_adjustments' => $cartStockAdjustments];
    }

    /**
     * @return array{ok: bool, error?: string, user?: array<string, mixed>}
     */
    public static function register(
        PDO $pdo,
        string $fullName,
        string $email,
        string $phone,
        string $password,
        string $confirmPassword
    ): array {
        self::startSession();

        $cleanName = trim($fullName);
        $normalizedEmail = strtolower(trim($email));
        $cleanPhone = trim($phone);
        $nameLength = function_exists('mb_strlen') ? mb_strlen($cleanName, 'UTF-8') : strlen($cleanName);

        if ($nameLength < 2 || $nameLength > 100) {
            return ['ok' => false, 'error' => 'Họ và tên phải có từ 2 đến 100 ký tự.'];
        }

        if ($normalizedEmail === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'Vui lòng nhập địa chỉ email hợp lệ.'];
        }

        if ($cleanPhone !== '' && !preg_match('/^0[0-9]{9,10}$/', $cleanPhone)) {
            return ['ok' => false, 'error' => 'Số điện thoại không hợp lệ (gồm 10–11 chữ số, bắt đầu bằng 0).'];
        }

        if (strlen($password) < 6) {
            return ['ok' => false, 'error' => 'Mật khẩu phải có ít nhất 6 ký tự.'];
        }

        if (strlen($password) > 72) {
            return ['ok' => false, 'error' => 'Mật khẩu không được vượt quá 72 ký tự.'];
        }

        if (!hash_equals($password, $confirmPassword)) {
            return ['ok' => false, 'error' => 'Xác nhận mật khẩu không trùng khớp.'];
        }

        try {
            $pdo->beginTransaction();

            $existsStmt = $pdo->prepare('SELECT 1 FROM taikhoan WHERE LOWER(email) = :email LIMIT 1');
            $existsStmt->execute(['email' => $normalizedEmail]);

            if ($existsStmt->fetchColumn() !== false) {
                $pdo->rollBack();

                return ['ok' => false, 'error' => 'Email này đã được đăng ký. Vui lòng dùng email khác hoặc đăng nhập.'];
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $accountStmt = $pdo->prepare(
                'INSERT INTO taikhoan (email, mat_khau, loai_tai_khoan) VALUES (:email, :hash, :role)'
            );
            $accountStmt->execute([
                'email' => $normalizedEmail,
                'hash' => $passwordHash,
                'role' => self::ROLE_USER,
            ]);
            $accountId = (int) $pdo->lastInsertId();

            $customerStmt = $pdo->prepare(
                'INSERT INTO khachhang (ten_khach_hang, email, so_dien_thoai, ma_tai_khoan)
                 VALUES (:name, :email, :phone, :account_id)'
            );
            $customerStmt->execute([
                'name' => $cleanName,
                'email' => $normalizedEmail,
                'phone' => $cleanPhone !== '' ? $cleanPhone : null,
                'account_id' => $accountId,
            ]);
            $customerId = (int) $pdo->lastInsertId();

            $cartStmt = $pdo->prepare(
                'INSERT INTO giohang (tong_tien, ma_khach_hang) VALUES (0.00, :customer_id)'
            );
            $cartStmt->execute(['customer_id' => $customerId]);

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return ['ok' => false, 'error' => 'Không thể tạo tài khoản lúc này. Vui lòng thử lại sau.'];
        }

        $sessionUser = [
            'ma_tai_khoan' => $accountId,
            'email' => $normalizedEmail,
            'loai_tai_khoan' => self::ROLE_USER,
            'ten_hien_thi' => $cleanName,
            'ma_khach_hang' => $customerId,
            'ma_nhan_vien' => null,
        ];

        try {
            $cartStockAdjustments = Cart::mergeIntoAccount($pdo, $customerId);
        } catch (Throwable $exception) {
            return ['ok' => false, 'error' => 'Tài khoản đã tạo nhưng không thể đồng bộ giỏ hàng. Vui lòng đăng nhập lại.'];
        }

        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = $sessionUser;

        return ['ok' => true, 'user' => $sessionUser, 'cart_stock_adjustments' => $cartStockAdjustments];
    }

    public static function logout(): void
    {
        self::clearSessionWithoutToast();
        self::setFlash('toast', 'Bạn đã đăng xuất thành công.');
    }

    public static function enforceActiveAccount(
        PDO $pdo,
        string $basePath = '',
        ?string $redirectPath = '/dang-nhap'
    ): bool {
        $user = self::user();
        if ($user === null) {
            return true;
        }

        $stmt = $pdo->prepare('SELECT mat_khau FROM taikhoan WHERE ma_tai_khoan = :id LIMIT 1');
        $stmt->execute(['id' => (int) $user['ma_tai_khoan']]);
        $row = $stmt->fetch();

        if (!is_array($row) || self::isLockedPassword((string) ($row['mat_khau'] ?? ''))) {
            self::clearSessionWithoutToast();
            self::setFlash('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ.');
            if ($redirectPath !== null) {
                header('Location: ' . $basePath . $redirectPath, true, 302);
                exit;
            }
            return false;
        }

        return true;
    }

    private static function clearSessionWithoutToast(): void
    {
        self::startSession();

        $_SESSION = [];

        if (ini_get('session.use_cookies') && !headers_sent()) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
        self::startSession();
    }

    public static function requireLogin(string $basePath = '', ?string $currentPath = null): void
    {
        if (self::check()) {
            return;
        }

        self::setFlash('error', 'Vui lòng đăng nhập để tiếp tục.');

        $loginUrl = $basePath . '/dang-nhap';

        if ($currentPath !== null && $currentPath !== '' && $currentPath !== '/dang-nhap') {
            $loginUrl .= '?redirect=' . rawurlencode($currentPath);
        }

        header('Location: ' . $loginUrl, true, 302);
        exit;
    }

    /**
     * @param string[] $allowedRoles
     */
    public static function requireRoles(
        array $allowedRoles,
        string $basePath = '',
        ?string $currentPath = null,
        ?PDO $pdo = null
    ): void {
        self::requireLogin($basePath, $currentPath);

        $user = self::user();

        if ($user === null) {
            self::requireLogin($basePath, $currentPath);

            return;
        }

        if ($pdo !== null) {
            $stmt = $pdo->prepare(
                'SELECT t.ma_tai_khoan, t.email, t.mat_khau, t.loai_tai_khoan,
                        kh.ma_khach_hang, kh.ten_khach_hang,
                        nv.ma_nhan_vien, nv.ten_nhan_vien
                 FROM taikhoan t
                 LEFT JOIN khachhang kh ON kh.ma_tai_khoan = t.ma_tai_khoan
                 LEFT JOIN nhanvien nv ON nv.ma_tai_khoan = t.ma_tai_khoan
                 WHERE t.ma_tai_khoan = :id
                 LIMIT 1'
            );
            $stmt->execute(['id' => (int) $user['ma_tai_khoan']]);
            $fresh = $stmt->fetch();

            if (!is_array($fresh) || self::isLockedPassword((string) ($fresh['mat_khau'] ?? ''))) {
                self::clearSessionWithoutToast();
                if (is_array($fresh)) {
                    self::setFlash('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ.');
                    header('Location: ' . $basePath . '/dang-nhap', true, 302);
                    exit;
                }
                self::requireLogin($basePath, $currentPath);

                return;
            }

            $user = self::buildSessionUser($fresh);
            $_SESSION[self::SESSION_KEY] = $user;
        }

        if (!in_array((string) ($user['loai_tai_khoan'] ?? ''), $allowedRoles, true)) {
            self::renderForbidden($basePath, $user);
        }
    }

    public static function verifyStoredPassword(string $plain, string $stored): bool
    {
        return self::verifyPassword($plain, $stored);
    }

    public static function updateSessionDisplayName(string $displayName): void
    {
        self::startSession();

        $cleanName = trim($displayName);
        if ($cleanName !== '' && isset($_SESSION[self::SESSION_KEY]) && is_array($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY]['ten_hien_thi'] = $cleanName;
        }
    }

    private static function verifyPassword(string $plain, string $stored): bool
    {
        if ($stored === '') {
            return false;
        }

        $info = password_get_info($stored);

        if ($info['algo'] !== null && $info['algo'] !== 0) {
            return password_verify($plain, $stored);
        }

        // Legacy demo accounts in seed SQL store plaintext passwords (e.g. '123456').
        return hash_equals($stored, $plain);
    }

    private static function needsPasswordUpgrade(string $stored): bool
    {
        $info = password_get_info($stored);

        if ($info['algo'] === null || $info['algo'] === 0) {
            return true;
        }

        return password_needs_rehash($stored, PASSWORD_DEFAULT);
    }

    /**
     * @param array<string, mixed> $account
     * @return array<string, mixed>
     */
    private static function buildSessionUser(array $account): array
    {
        $role = (string) ($account['loai_tai_khoan'] ?? self::ROLE_USER);
        $email = (string) ($account['email'] ?? '');
        $displayName = trim((string) ($account['ten_khach_hang'] ?? ''));

        if ($displayName === '') {
            $displayName = trim((string) ($account['ten_nhan_vien'] ?? ''));
        }

        if ($displayName === '') {
            $displayName = $role === self::ROLE_ADMIN
                ? 'Quản trị viên'
                : (strstr($email, '@', true) ?: 'Thành viên');
        }

        return [
            'ma_tai_khoan' => (int) $account['ma_tai_khoan'],
            'email' => $email,
            'loai_tai_khoan' => $role,
            'ten_hien_thi' => $displayName,
            'ma_khach_hang' => isset($account['ma_khach_hang']) ? (int) $account['ma_khach_hang'] : null,
            'ma_nhan_vien' => isset($account['ma_nhan_vien']) ? (int) $account['ma_nhan_vien'] : null,
        ];
    }

    /**
     * @param array<string, mixed> $user
     */
    private static function renderForbidden(string $basePath, array $user): void
    {
        http_response_code(403);
        header('Content-Type: text/html; charset=utf-8');

        $e = static function ($value): string {
            return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
        };
        $roleText = self::roleLabel((string) ($user['loai_tai_khoan'] ?? self::ROLE_USER));
        $homeUrl = $basePath . '/';

        echo '<!doctype html><html lang="vi"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>403 Không có quyền truy cập | TORANO</title>'
            . '<link rel="stylesheet" href="' . $e($basePath) . '/assets/auth.css?v=20261203">'
            . '</head><body class="auth-body"><main class="auth-shell">'
            . '<section class="auth-card auth-card-narrow">'
            . '<a class="auth-brand" href="' . $e($homeUrl) . '">TORANO</a>'
            . '<span class="auth-badge auth-badge-danger">403 · KHÔNG CÓ QUYỀN TRUY CẬP</span>'
            . '<h1>Bạn không được phép vào khu vực này</h1>'
            . '<p class="auth-sub">Tài khoản hiện tại (<strong>' . $e($user['email'] ?? '') . '</strong> · ' . $e($roleText) . ') không có quyền truy cập trang này.</p>'
            . '<div class="auth-actions-row">'
            . '<a class="auth-btn auth-btn-primary" href="' . $e($homeUrl) . '">Quay về trang chủ</a>'
            . '</div></section></main></body></html>';
        exit;
    }
}
