<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Ho_Chi_Minh');

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = is_string($requestPath) && $requestPath !== '' ? $requestPath : '/';
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

if ($basePath !== '' && $basePath !== '.' && strpos($requestPath, $basePath) === 0) {
    $requestPath = substr($requestPath, strlen($basePath)) ?: '/';
}

if ((string) ($_GET['__cart_action'] ?? '') === 'update') {
    $requestPath = '/gio-hang';
}

if (strpos($requestPath, '/assets/') === 0) {
    $assetRoot = realpath(__DIR__ . '/assets');
    $assetPath = $assetRoot === false ? false : realpath($assetRoot . DIRECTORY_SEPARATOR . substr($requestPath, strlen('/assets/')));

    if ($assetPath !== false && $assetRoot !== false && strpos($assetPath, $assetRoot . DIRECTORY_SEPARATOR) === 0 && is_file($assetPath)) {
        $extension = strtolower(pathinfo($assetPath, PATHINFO_EXTENSION));
        $contentTypes = [
            'css' => 'text/css; charset=utf-8',
            'js' => 'application/javascript; charset=utf-8',
            'png' => 'image/png',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            'jpg' => 'image/jpeg',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'jpeg' => 'image/jpeg',
        ];

        if (isset($contentTypes[$extension])) {
            header('Content-Type: ' . $contentTypes[$extension]);
            header('Content-Length: ' . filesize($assetPath));
            readfile($assetPath);
            exit;
        }
    }

    http_response_code(404);
    exit;
}

if ($requestPath === '/cart-assets/logo.png') {
    $cartLogoPath = realpath(dirname(__DIR__, 2) . '/frontend/cart/logo.png');
    if ($cartLogoPath !== false && is_file($cartLogoPath) && is_readable($cartLogoPath)) {
        header('Content-Type: image/png');
        header('Content-Length: ' . filesize($cartLogoPath));
        readfile($cartLogoPath);
        exit;
    }
    http_response_code(404);
    exit;
}

if ($requestPath === '/health') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 'ok'], JSON_UNESCAPED_UNICODE);
    exit;
}

$projectRoot = dirname(__DIR__, 2);
require_once $projectRoot . '/backend/src/Database/Connection.php';
require_once $projectRoot . '/backend/src/Auth/Auth.php';
require_once $projectRoot . '/backend/src/Product/ProductRepository.php';
require_once $projectRoot . '/backend/src/Cart/Cart.php';
require_once $projectRoot . '/backend/src/Product/AdminProductRepository.php';
require_once $projectRoot . '/backend/src/Category/AdminCategoryRepository.php';
require_once $projectRoot . '/backend/src/Product/ProductImportService.php';
require_once $projectRoot . '/backend/src/Order/OrderRepository.php';
require_once $projectRoot . '/backend/src/Order/CheckoutService.php';
require_once $projectRoot . '/backend/src/Promotion/AdminPromotionRepository.php';
require_once $projectRoot . '/backend/src/Customer/AdminCustomerRepository.php';
require_once $projectRoot . '/backend/src/Staff/AdminStaffRepository.php';
require_once $projectRoot . '/backend/src/Account/AccountService.php';

use Torano\Auth\Auth;
use Torano\Database\Connection;
use Torano\Product\ProductRepository;
use Torano\Cart\Cart;
use Torano\Product\AdminProductRepository;
use Torano\Category\AdminCategoryRepository;
use Torano\Product\ProductImportService;
use Torano\Order\OrderRepository;
use Torano\Order\OrderActionException;
use Torano\Order\CheckoutService;
use Torano\Promotion\AdminPromotionRepository;
use Torano\Customer\AdminCustomerRepository;
use Torano\Staff\AdminStaffRepository;
use Torano\Account\AccountService;

Auth::startSession();

$normalizedPath = $requestPath === '/' ? '/' : rtrim($requestPath, '/');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$connectDatabase = static function () use ($projectRoot): PDO {
    $databaseConfig = require $projectRoot . '/backend/config/database.php';

    return Connection::create($databaseConfig);
};

$redirect = static function (string $path) use ($basePath): void {
    header('Location: ' . $basePath . $path, true, 302);
    exit;
};

if ($normalizedPath === '/dang-nhap') {
    if (Auth::check()) {
        try {
            $pdoCheck = $connectDatabase();
            Auth::enforceActiveAccount($pdoCheck, $basePath, null);
        } catch (Throwable $exception) {
            // Keep existing session if database is temporarily unavailable.
        }
        if (Auth::check()) {
            $currentUser = Auth::user();
            $redirect(Auth::defaultRedirectPath($currentUser ?? []));
        }
    }

    if ($method === 'POST') {
        $submittedEmail = (string) ($_POST['email'] ?? '');
        $submittedPassword = (string) ($_POST['password'] ?? '');
        $hadGuestCart = Cart::items() !== [];
        $redirectTarget = isset($_POST['redirect']) ? (string) $_POST['redirect'] : '';

        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            Auth::setFlash('old_email', $submittedEmail);
            $redirect('/dang-nhap' . ($redirectTarget !== '' ? '?redirect=' . rawurlencode($redirectTarget) : ''));
        }

        try {
            $pdo = $connectDatabase();
            $result = Auth::login($pdo, $submittedEmail, $submittedPassword);
        } catch (Throwable $exception) {
            $result = ['ok' => false, 'error' => 'Không thể kết nối cơ sở dữ liệu MySQL.'];
        }

        if (!$result['ok']) {
            Auth::setFlash('error', $result['error'] ?? 'Đăng nhập thất bại.');
            Auth::setFlash('old_email', $submittedEmail);
            $redirect('/dang-nhap' . ($redirectTarget !== '' ? '?redirect=' . rawurlencode($redirectTarget) : ''));
        }

        $hasStockAdjustments = !empty($result['cart_stock_adjustments']);
        if ($hasStockAdjustments) Auth::setFlash('cart_stock_adjustments', $result['cart_stock_adjustments']);
        $loggedInUser = $result['user'];
        $isCustomer = (($loggedInUser['loai_tai_khoan'] ?? '') === Auth::ROLE_USER) && (int) ($loggedInUser['ma_khach_hang'] ?? 0) > 0;
        $defaultPath = Auth::defaultRedirectPath($loggedInUser);
        $explicitRedirect = Auth::safeRedirectPath($redirectTarget, '');
        if ($isCustomer && $hasStockAdjustments) {
            $targetPath = '/gio-hang';
        } elseif ($explicitRedirect !== '') {
            $targetPath = $explicitRedirect;
        } elseif ($isCustomer && $hadGuestCart) {
            $targetPath = '/gio-hang';
        } else {
            $targetPath = $defaultPath;
        }

        Auth::setFlash('toast', 'Xin chào ' . ($loggedInUser['ten_hien_thi'] ?? 'bạn') . '!');
        $redirect($targetPath);
    }

    $appBase = $basePath;
    $errorMessage = Auth::getFlash('error');
    $oldEmail = (string) Auth::getFlash('old_email', '');
    $redirectTarget = Auth::safeRedirectPath(isset($_GET['redirect']) ? (string) $_GET['redirect'] : null, '');

    require $projectRoot . '/frontend/auth/login.php';
    exit;
}

if ($normalizedPath === '/dang-ky') {
    if (Auth::check()) {
        $currentUser = Auth::user();
        $redirect(Auth::defaultRedirectPath($currentUser ?? []));
    }

    if ($method === 'POST') {
        $fullName = (string) ($_POST['ten_khach_hang'] ?? '');
        $hadGuestCart = Cart::items() !== [];
        $email = (string) ($_POST['email'] ?? '');
        $phone = (string) ($_POST['so_dien_thoai'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['password_confirmation'] ?? '');

        $oldInput = [
            'ten_khach_hang' => $fullName,
            'email' => $email,
            'so_dien_thoai' => $phone,
        ];

        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            Auth::setFlash('old_register', $oldInput);
            $redirect('/dang-ky');
        }

        try {
            $pdo = $connectDatabase();
            $result = Auth::register($pdo, $fullName, $email, $phone, $password, $confirmPassword);
        } catch (Throwable $exception) {
            $result = ['ok' => false, 'error' => 'Không thể kết nối cơ sở dữ liệu MySQL.'];
        }

        if (!$result['ok']) {
            Auth::setFlash('error', $result['error'] ?? 'Đăng ký thất bại.');
            Auth::setFlash('old_register', $oldInput);
            $redirect('/dang-ky');
        }

        if (!empty($result['cart_stock_adjustments'])) Auth::setFlash('cart_stock_adjustments', $result['cart_stock_adjustments']);
        $newUser = $result['user'];
        Auth::setFlash('toast', 'Đăng ký thành công! Chào mừng ' . ($newUser['ten_hien_thi'] ?? 'bạn') . ' đến với TORANO.');
        $redirect($hadGuestCart ? '/gio-hang' : '/');
    }

    $appBase = $basePath;
    $errorMessage = Auth::getFlash('error');
    $oldRegister = Auth::getFlash('old_register', []);
    if (!is_array($oldRegister)) {
        $oldRegister = [];
    }

    require $projectRoot . '/frontend/auth/register.php';
    exit;
}

if ($normalizedPath === '/dang-xuat') {
    if ($method === 'POST' && Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
        Auth::logout();
    }

    $redirect('/');
}

if ($normalizedPath === '/tai-khoan') {
    Auth::requireLogin($basePath, '/tai-khoan');

    $appBase = $basePath;
    $pdo = null;
    $accountError = $method === 'GET' ? Auth::getFlash('account_error') : null;
    $accountToast = $method === 'GET' ? (Auth::getFlash('account_toast') ?: Auth::getFlash('toast')) : null;

    try {
        $pdo = $connectDatabase();
        Auth::enforceActiveAccount($pdo, $basePath, '/dang-nhap');
    } catch (Throwable $exception) {
        $pdo = null;
        $accountError = $accountError ?: 'Không thể kết nối cơ sở dữ liệu. Vui lòng thử lại sau.';
    }

    $currentUser = Auth::user();
    if ($currentUser === null) {
        Auth::requireLogin($basePath, '/tai-khoan');
    }
    $customerId = (int) ($currentUser['ma_khach_hang'] ?? 0);

    $allowedTabs = ['thong-tin', 'ma-giam-gia', 'dia-chi', 'don-hang'];
    $requestedTab = (string) ($_GET['tab'] ?? 'don-hang');
    $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'don-hang';
    $orderChannel = (string) ($_GET['kenh'] ?? '') === 'offline' ? 'offline' : 'online';
    $selectedOrderId = isset($_GET['don']) && ctype_digit((string) $_GET['don']) ? (int) $_GET['don'] : 0;

    if ($method === 'POST') {
        $action = (string) ($_POST['action'] ?? '');
        $actionTabMap = [
            'update_profile' => 'thong-tin',
            'change_password' => 'thong-tin',
            'add_address' => 'dia-chi',
            'update_address' => 'dia-chi',
            'delete_address' => 'dia-chi',
            'cancel_order' => 'don-hang',
        ];
        $redirectTab = $actionTabMap[$action] ?? $activeTab;
        $postOrderId = isset($_POST['order_id']) && ctype_digit((string) $_POST['order_id']) ? (int) $_POST['order_id'] : 0;
        $redirectUrl = '/tai-khoan?tab=' . rawurlencode($redirectTab)
            . ($redirectTab === 'don-hang' && $postOrderId > 0 ? '&don=' . $postOrderId : '');

        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('account_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            $redirect($redirectUrl);
        }

        if ($pdo === null) {
            Auth::setFlash('account_error', 'Cơ sở dữ liệu chưa sẵn sàng.');
            $redirect($redirectUrl);
        }

        try {
            if ($action === 'update_profile') {
                AccountService::updateProfile($pdo, $currentUser, $_POST);
                Auth::setFlash('account_toast', 'Đã cập nhật thông tin tài khoản.');
            } elseif ($action === 'change_password') {
                AccountService::changePassword(
                    $pdo,
                    (int) $currentUser['ma_tai_khoan'],
                    (string) ($_POST['current_password'] ?? ''),
                    (string) ($_POST['new_password'] ?? ''),
                    (string) ($_POST['confirm_password'] ?? '')
                );
                Auth::setFlash('account_toast', 'Đổi mật khẩu thành công.');
            } elseif ($action === 'add_address') {
                $saved = AccountService::addAddress($pdo, $customerId, (string) ($_POST['dia_chi'] ?? ''));
                Auth::setFlash(
                    'account_toast',
                    $saved['existed'] ? 'Địa chỉ này đã có trong sổ địa chỉ của bạn.' : 'Đã thêm địa chỉ mới.'
                );
            } elseif ($action === 'update_address') {
                AccountService::updateAddress(
                    $pdo,
                    $customerId,
                    (int) ($_POST['ma_dia_chi'] ?? 0),
                    (string) ($_POST['dia_chi'] ?? '')
                );
                Auth::setFlash('account_toast', 'Đã cập nhật địa chỉ.');
            } elseif ($action === 'delete_address') {
                AccountService::deleteAddress($pdo, $customerId, (int) ($_POST['ma_dia_chi'] ?? 0));
                Auth::setFlash('account_toast', 'Đã xóa địa chỉ.');
            } elseif ($action === 'cancel_order') {
                AccountService::cancelOrder($pdo, $customerId, $postOrderId);
                Auth::setFlash('account_toast', 'Đã hủy đơn hàng thành công.');
            } else {
                Auth::setFlash('account_error', 'Thao tác không hợp lệ.');
            }
        } catch (Throwable $exception) {
            $message = ($exception instanceof InvalidArgumentException || $exception instanceof RuntimeException)
                && $exception->getMessage() !== ''
                ? $exception->getMessage()
                : 'Không thể thực hiện yêu cầu lúc này. Vui lòng thử lại.';
            Auth::setFlash('account_error', $message);
        }

        $redirect($redirectUrl);
    }

    $profile = [
        'ma_tai_khoan' => (int) ($currentUser['ma_tai_khoan'] ?? 0),
        'ma_khach_hang' => $customerId > 0 ? $customerId : null,
        'ma_nhan_vien' => isset($currentUser['ma_nhan_vien']) ? (int) $currentUser['ma_nhan_vien'] : null,
        'email' => (string) ($currentUser['email'] ?? ''),
        'loai_tai_khoan' => (string) ($currentUser['loai_tai_khoan'] ?? Auth::ROLE_USER),
        'ten_hien_thi' => (string) ($currentUser['ten_hien_thi'] ?? 'Thành viên'),
        'ten_khach_hang' => (string) ($currentUser['ten_hien_thi'] ?? 'Thành viên'),
        'so_dien_thoai' => '',
        'ngay_sinh' => '',
        'trang_thai' => 'Đang hoạt động',
    ];
    $orders = [];
    $selectedOrder = null;
    $vouchers = [];
    $addresses = [];
    $membership = [
        'tier_name' => 'HỘI VIÊN BẠC (SILVER)',
        'points' => 0,
        'next_tier' => 'GOLD MEMBER',
        'points_remaining' => 500,
        'progress_percent' => 0,
        'completed_orders' => 0,
        'total_spent' => 0.0,
    ];

    if ($pdo !== null) {
        try {
            $profile = AccountService::getProfile($pdo, $currentUser);
            if ($activeTab === 'don-hang') {
                if ($selectedOrderId > 0) {
                    $selectedOrder = AccountService::findOrderDetail($pdo, $customerId, $selectedOrderId);
                    if ($selectedOrder === null && empty($accountError)) {
                        $accountError = 'Không tìm thấy đơn hàng hoặc bạn không có quyền xem đơn hàng này.';
                    }
                } else {
                    $orders = AccountService::listOrders($pdo, $customerId);
                }
            } elseif ($activeTab === 'ma-giam-gia') {
                $savedCodes = [];
                foreach (explode(',', (string) ($_COOKIE['torano_saved_vouchers'] ?? '')) as $rawCode) {
                    $rawCode = strtoupper(trim($rawCode));
                    if ($rawCode !== '' && preg_match('/^[A-Z0-9_-]{1,50}$/', $rawCode) === 1) {
                        $savedCodes[] = $rawCode;
                    }
                }
                $vouchers = AccountService::listMyVouchers($pdo, $customerId, array_slice($savedCodes, 0, 50));
            } elseif ($activeTab === 'dia-chi') {
                $addresses = AccountService::listAddresses($pdo, $customerId);
            }
        } catch (Throwable $exception) {
            if (empty($accountError)) {
                $accountError = 'Không thể tải dữ liệu tài khoản lúc này. Vui lòng thử lại sau.';
            }
        }
    }

    require $projectRoot . '/frontend/account/index.php';
    exit;
}

if ($normalizedPath === '/gio-hang') {
    $appBase = $basePath;
    $isCartAjax = $method === 'POST' && (strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest' || (string) ($_POST['_ajax'] ?? '') === 'cart_update');
    $respondCartJson = static function (array $payload, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    };
    $cartError = null;
    $cartStockError = Auth::getFlash('cart_stock_error');
    $cartStockAdjustments = Auth::getFlash('cart_stock_adjustments', []);
    $cartNotice = Auth::getFlash('cart_notice');
    $pdo = null;
    try {
        $pdo = $connectDatabase();
    } catch (Throwable $exception) {
        $cartError = 'Không thể kết nối cơ sở dữ liệu. Vui lòng thử lại sau.';
    }

    if ($pdo !== null && Auth::check() && !Auth::enforceActiveAccount($pdo, $basePath, null)) {
        if ($isCartAjax) {
            $respondCartJson(['ok' => false, 'error' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ.'], 403);
        }
        $redirect('/dang-nhap');
    }

    if ($method === 'POST') {
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            if ($isCartAjax) $respondCartJson(['ok' => false, 'error' => 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang.'], 419);
            $cartError = 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
        } elseif ($pdo === null) {
            if ($isCartAjax) $respondCartJson(['ok' => false, 'error' => 'Cơ sở dữ liệu chưa sẵn sàng.'], 503);
            $cartError = 'Không thể cập nhật giỏ hàng khi cơ sở dữ liệu chưa sẵn sàng.';
        } else {
            $action = (string) ($_POST['action'] ?? '');
            $variantId = filter_var($_POST['chi_tiet_san_pham_id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($_POST['so_luong'] ?? null, FILTER_VALIDATE_INT);
            if ($quantity === false || $quantity === null) $quantity = -1;

            try {
                if ($isCartAjax && $action === 'sync') {
                    $syncItems = array_map(static function (array $item): array {
                        return ['variant_id' => (int) $item['id'], 'quantity' => (int) $item['quantity']];
                    }, Cart::details($pdo));
                    $respondCartJson(['ok' => true, 'items' => $syncItems]);
                } elseif ($action === 'remove_all') {
                    Cart::clear($pdo);
                    Auth::setFlash('cart_notice', 'Đã xóa toàn bộ sản phẩm trong giỏ.');
                    $redirect('/gio-hang');
                } elseif ($action === 'add' || $action === 'buy_now') {
                    $result = Cart::add($pdo, (int) $variantId, (int) $quantity);
                    if ($result['ok']) {
                        if ($action === 'buy_now') {
                            $redirect('/thanh-toan?items[]=' . (int) $variantId);
                        }
                        Auth::setFlash('cart_notice', 'Đã thêm sản phẩm vào giỏ hàng.');
                        $redirect('/gio-hang');
                    }
                    Auth::setFlash('cart_notice', $result['error']);
                    $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
                    $path = parse_url($referer, PHP_URL_PATH);
                    $relativePath = (is_string($path) && $basePath !== '' && strpos($path, $basePath . '/') === 0)
                        ? substr($path, strlen($basePath))
                        : (is_string($path) ? $path : '');
                    $redirect(Auth::safeRedirectPath($relativePath, '/gio-hang'));
                } elseif ($variantId && $action === 'update') {
                    $sourceVariantId = filter_var($_POST['source_variant_id'] ?? $variantId, FILTER_VALIDATE_INT);
                    if ((int) $quantity === 0) {
                        Cart::remove($sourceVariantId ? (int) $sourceVariantId : (int) $variantId, $pdo);
                        if ($isCartAjax) {
                            $respondCartJson(['ok' => true, 'removed' => true, 'cart_count' => Cart::count()]);
                        }
                        Auth::setFlash('cart_notice', 'Đã xóa sản phẩm khỏi giỏ hàng.');
                        $redirect('/gio-hang');
                    }
                    $result = Cart::update($pdo, (int) $variantId, (int) $quantity, $sourceVariantId ? (int) $sourceVariantId : (int) $variantId);
                    if ($isCartAjax) {
                        if (!$result['ok']) $respondCartJson(['ok' => false, 'error' => $result['error'], 'stock' => $result['stock'] ?? null], 409);
                        $respondCartJson(['ok' => true, 'quantity' => $result['quantity'], 'stock' => $result['stock'], 'adjusted' => $result['adjusted'], 'cart_count' => Cart::count()]);
                    }
                    if (!$result['ok']) {
                        $message = isset($result['stock'])
                            ? 'Vượt quá số lượng tồn kho.' . "\n" . 'Số lượng còn lại: ' . (int) $result['stock']
                            : $result['error'];
                        Auth::setFlash('cart_stock_error', ['variant_id' => $sourceVariantId ? (int) $sourceVariantId : (int) $variantId, 'message' => $message]);
                    } elseif (!empty($result['adjusted']) || (string) ($_POST['stock_adjusted'] ?? '') === '1') {
                        Auth::setFlash('cart_stock_error', ['variant_id' => (int) $variantId, 'message' => 'Vượt quá số lượng tồn kho.' . "\n" . 'Số lượng còn lại: ' . (int) $result['stock']]);
                    } else {
                        Auth::setFlash('cart_notice', 'Đã cập nhật số lượng trong giỏ.');
                    }
                    $redirect('/gio-hang');
                } elseif ($variantId && $action === 'remove') {
                    Cart::remove((int) $variantId, $pdo);
                    Auth::setFlash('cart_notice', 'Đã xóa sản phẩm khỏi giỏ hàng.');
                    $redirect('/gio-hang');
                } else {
                    if ($isCartAjax) $respondCartJson(['ok' => false, 'error' => 'Yêu cầu không hợp lệ.'], 400);
                    $cartError = 'Yêu cầu không hợp lệ.';
                }
            } catch (Throwable $exception) {
                if ($isCartAjax) $respondCartJson(['ok' => false, 'error' => 'Không thể cập nhật giỏ hàng lúc này. Vui lòng thử lại.'], 500);
                $cartError = 'Không thể cập nhật giỏ hàng lúc này. Vui lòng thử lại.';
            }
        }
    }

    $currentUser = Auth::user();
    $cartItems = [];
    if ($pdo !== null) {
        try {
            $cartItems = Cart::details($pdo);
        } catch (Throwable $exception) {
            $cartItems = [];
            $cartError = $cartError ?? 'Không thể tải giỏ hàng lúc này. Vui lòng thử lại sau.';
        }
    }
    $cartRecommendations = [];
    if ($pdo !== null && $cartItems) {
        try {
            $cartProducts = [];
            $cartCategories = [];
            foreach ($cartItems as $cartItem) {
                $cartProducts[(int) $cartItem['ma_san_pham']] = true;
                $cartCategories[(int) $cartItem['ma_danh_muc']][] = (int) $cartItem['ma_san_pham'];
            }
            foreach ($cartCategories as $categoryId => $productIds) {
                $related = ProductRepository::findRelated($pdo, (int) $categoryId, (int) $productIds[0], 24);
                foreach ($related as $suggestion) {
                    $suggestionId = (int) $suggestion['ma_san_pham'];
                    if (isset($cartProducts[$suggestionId])) continue;
                    $cartRecommendations[$suggestionId] = $suggestion;
                    if (count($cartRecommendations) >= 20) break 2;
                }
            }
            $cartRecommendations = array_values($cartRecommendations);
        } catch (Throwable $exception) {
            $cartRecommendations = [];
        }
    }

    require $projectRoot . '/frontend/cart/detail.php';
    exit;
}

if ($normalizedPath === '/thanh-toan') {
    $appBase = $basePath;
    $currentUser = Auth::user();
    if (!Auth::check()) {
        Auth::setFlash('error', 'Vui lòng đăng nhập để tiếp tục đặt hàng.');
        $checkoutQuery = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));
        $checkoutTarget = '/thanh-toan' . ($checkoutQuery !== '' ? '?' . $checkoutQuery : '');
        $redirect('/dang-nhap?redirect=' . rawurlencode($checkoutTarget));
    }
    if (($currentUser['loai_tai_khoan'] ?? '') !== Auth::ROLE_USER || (int) ($currentUser['ma_khach_hang'] ?? 0) <= 0) {
        http_response_code(403);
        $checkoutError = 'Chỉ tài khoản khách hàng mới có thể đặt mua sản phẩm.';
        $checkoutItems = [];
        $checkoutSelectedIds = [];
        $customerProfile = [];
        $customerAddresses = [];
        $shippingMethods = [];
        $paymentMethods = [];
        $availableVouchers = [];
        require $projectRoot . '/frontend/cart/checkout.php';
        exit;
    }

    $checkoutError = Auth::getFlash('checkout_error');
    $checkoutSuccess = Auth::getFlash('checkout_success');
    $oldCheckout = Auth::getFlash('old_checkout', []);
    if (!is_array($oldCheckout)) $oldCheckout = [];
    $pdo = null;
    $checkoutItems = [];
    $checkoutSelectedIds = [];
    $customerProfile = [];
    $customerAddresses = [];
    $shippingMethods = [];
    $paymentMethods = [];
    $availableVouchers = [];

    try {
        $pdo = $connectDatabase();
        if ($method === 'POST' && (string) ($_POST['action'] ?? '') === 'save_address') {
            if (!Auth::enforceActiveAccount($pdo, $basePath, null)) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'error' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            Auth::enforceActiveAccount($pdo, $basePath, '/dang-nhap');
        }
        $customerStmt = $pdo->prepare('SELECT ten_khach_hang, so_dien_thoai, email FROM khachhang WHERE ma_khach_hang = :customer_id LIMIT 1');
        $customerStmt->execute(['customer_id' => (int) $currentUser['ma_khach_hang']]);
        $customerProfile = $customerStmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $customerAddresses = CheckoutService::listCustomerAddresses($pdo, (int) $currentUser['ma_khach_hang']);
        $checkoutItems = Cart::details($pdo);
        $selectionProvided = $method === 'POST' || array_key_exists('items', $_GET);
        $requestedIds = $method === 'POST' ? ($oldCheckout['items'] ?? $_POST['items'] ?? []) : ($_GET['items'] ?? []);
        if (!is_array($requestedIds)) $requestedIds = [];
        foreach ($requestedIds as $rawId) {
            $id = filter_var($rawId, FILTER_VALIDATE_INT);
            if ($id && isset(Cart::items()[$id])) $checkoutSelectedIds[$id] = $id;
        }
        if (!$selectionProvided) {
            foreach (array_keys(Cart::items()) as $cartVariantId) {
                $checkoutSelectedIds[(int) $cartVariantId] = (int) $cartVariantId;
            }
        }
        $checkoutItems = array_values(array_filter($checkoutItems, static function (array $item) use ($checkoutSelectedIds): bool {
            return isset($checkoutSelectedIds[(int) $item['id']]);
        }));
        $shippingMethods = $pdo->query('SELECT ma_phuong_thuc_van_chuyen, ten_phuong_thuc_van_chuyen, phi_van_chuyen FROM phuongthucvanchuyen ORDER BY ma_phuong_thuc_van_chuyen')->fetchAll(PDO::FETCH_ASSOC);
        $paymentMethods = $pdo->query("SELECT ma_phuong_thuc_thanh_toan, ten_phuong_thuc_thanh_toan FROM phuongthucthanhtoan WHERE LOWER(ten_phuong_thuc_thanh_toan) NOT LIKE '%visa%' AND LOWER(ten_phuong_thuc_thanh_toan) NOT LIKE '%mastercard%' AND LOWER(ten_phuong_thuc_thanh_toan) NOT LIKE '%credit card%' AND LOWER(ten_phuong_thuc_thanh_toan) NOT LIKE '%international%' ORDER BY ma_phuong_thuc_thanh_toan")->fetchAll(PDO::FETCH_ASSOC);
        $availableVouchers = $pdo->query(
            'SELECT ma_giam_gia, ma_code, gia_tri_giam, loai_hinh_giam_gia, don_hang_toi_thieu, so_luong
             FROM giamgia WHERE (ngay_bat_dau IS NULL OR ngay_bat_dau <= NOW())
               AND (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= NOW())
               AND (so_luong IS NULL OR so_luong > 0) AND ma_code IS NOT NULL AND ma_code <> ""
             ORDER BY don_hang_toi_thieu, ma_giam_gia'
        )->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $exception) {
        $checkoutError = 'Không thể tải thông tin thanh toán. Vui lòng kiểm tra kết nối cơ sở dữ liệu.';
    }

    if ($method === 'POST') {
        $postAction = (string) ($_POST['action'] ?? '');
        if ($postAction === 'save_address') {
            $respondAddressJson = static function (array $payload, int $status = 200): void {
                http_response_code($status);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode($payload, JSON_UNESCAPED_UNICODE);
                exit;
            };
            if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
                $respondAddressJson(['ok' => false, 'error' => 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang.'], 419);
            }
            if ($pdo === null) {
                $respondAddressJson(['ok' => false, 'error' => 'Cơ sở dữ liệu chưa sẵn sàng.'], 503);
            }
            try {
                $saved = CheckoutService::saveCustomerAddress($pdo, (int) $currentUser['ma_khach_hang'], (string) ($_POST['dia_chi'] ?? ''));
                $respondAddressJson([
                    'ok' => true,
                    'address' => [
                        'ma_dia_chi' => $saved['ma_dia_chi'],
                        'dia_chi_cu_the' => $saved['dia_chi_cu_the'],
                    ],
                    'existed' => $saved['existed'],
                    'message' => $saved['existed']
                        ? 'Địa chỉ này đã có trong danh sách và đã được chọn sẵn.'
                        : 'Đã lưu địa chỉ mới và chọn làm địa chỉ giao hàng.',
                ]);
            } catch (RuntimeException $exception) {
                $respondAddressJson(['ok' => false, 'error' => $exception->getMessage()], 422);
            } catch (Throwable $exception) {
                $respondAddressJson(['ok' => false, 'error' => 'Không thể lưu địa chỉ lúc này. Vui lòng thử lại.'], 500);
            }
        }

        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            $checkoutError = 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại và thử lại.';
        } elseif ($pdo === null) {
            $checkoutError = 'Cơ sở dữ liệu chưa sẵn sàng.';
        } else {
            try {
                $order = CheckoutService::placeOrder($pdo, (int) $currentUser['ma_khach_hang'], $_POST);
                Auth::setFlash('checkout_success', $order);
                $redirect('/dat-hang-thanh-cong');
            } catch (Throwable $exception) {
                $checkoutError = $exception instanceof RuntimeException ? $exception->getMessage() : 'Không thể tạo đơn hàng. Vui lòng thử lại.';
                $oldCheckout = $_POST;
                $checkoutSelectedIds = [];
                foreach ((array) ($_POST['items'] ?? []) as $rawId) {
                    $id = filter_var($rawId, FILTER_VALIDATE_INT);
                    if ($id && isset(Cart::items()[$id])) $checkoutSelectedIds[$id] = $id;
                }
                $checkoutItems = array_values(array_filter(Cart::details($pdo), static function (array $item) use ($checkoutSelectedIds): bool {
                    return isset($checkoutSelectedIds[(int) $item['id']]);
                }));
            }
        }
    }

    require $projectRoot . '/frontend/cart/checkout.php';
    exit;
}

if ($normalizedPath === '/dat-hang-thanh-cong') {
    $appBase = $basePath;
    $currentUser = Auth::user();
    if (!Auth::check()) $redirect('/dang-nhap');
    $orderResult = Auth::getFlash('checkout_success');
    if (!is_array($orderResult)) $redirect('/gio-hang');
    require $projectRoot . '/frontend/cart/order-success.php';
    exit;
}
if (preg_match('#^/admin/san-pham(?:/(.*))?$#', $normalizedPath, $productAdminMatch) === 1) {
    $pdo = null;
    try {
        $pdo = $connectDatabase();
    } catch (Throwable $exception) {
        $pdo = null;
    }
    Auth::requireRoles([Auth::ROLE_STAFF, Auth::ROLE_ADMIN], $basePath, $normalizedPath, $pdo);
    $appBase = $basePath;
    $currentUser = Auth::user();

    if ($pdo === null) {
        http_response_code(503);
        $adminProductError = 'Không thể kết nối MySQL. Hãy kiểm tra dịch vụ và cấu hình database.';
        require $projectRoot . '/frontend/admin/products/error.php';
        exit;
    }

    $productAction = trim((string) ($productAdminMatch[1] ?? ''), '/');
    $productAdminPath = '/admin/san-pham';
    if ($method === 'GET' && $productAction === 'goi-y') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            AdminProductRepository::suggest($pdo, (string) ($_GET['q'] ?? '')),
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        exit;
    }
    if ($method === 'GET' && $productAction === 'mau-nhap') {
        $xlsxBinary = ProductImportService::buildSampleXlsx($pdo);
        if ($xlsxBinary !== null) {
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="mau-nhap-san-pham.xlsx"');
            header('Content-Length: ' . strlen($xlsxBinary));
            echo $xlsxBinary;
            exit;
        }

        $catalogs = AdminProductRepository::catalogs($pdo);
        $cat1 = (string) ($catalogs['categories'][0]['name'] ?? 'Áo Polo');
        $color1 = (string) ($catalogs['colors'][0]['name'] ?? 'Đen');
        $size1 = (string) ($catalogs['sizes'][0]['name'] ?? 'M');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="mau-nhap-san-pham.csv"');
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'wb');
        if ($out !== false) {
            fputcsv($out, ['ten_san_pham', 'danh_muc', 'thuong_hieu', 'tinh_trang', 'mo_ta', 'mau_sac', 'kich_thuoc', 'so_luong_ton', 'don_gia', 'hinh_anh']);
            fputcsv($out, ['Áo Polo Nam Mẫu Nhập', $cat1, 'TORANO', 'DANG_BAN', 'Chất liệu cotton thoáng mát.', $color1, $size1 . ', ' . $size2, '50', '350000', '']);
            fclose($out);
        }
        exit;
    }
    if ($method === 'POST' && $productAction === 'nhap') {
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('product_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            $redirect($productAdminPath);
        }
        try {
            $result = ProductImportService::import($pdo, $_FILES['import_file'] ?? []);
            Auth::setFlash('toast', 'Đã nhập thành công ' . $result['products'] . ' sản phẩm (' . $result['variants'] . ' biến thể) từ file.');
        } catch (Throwable $exception) {
            Auth::setFlash('product_error', $exception instanceof InvalidArgumentException || $exception instanceof RuntimeException ? $exception->getMessage() : 'Không thể nhập dữ liệu từ file. Vui lòng kiểm tra định dạng tệp.');
        }
        $redirect($productAdminPath);
    }
    if ($method === 'POST' && ($productAction === 'luu' || preg_match('#^(\d+)/luu$#', $productAction, $actionMatch) === 1)) {
        $editId = isset($actionMatch[1]) ? (int) $actionMatch[1] : null;
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('product_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            $redirect($productAdminPath . ($editId ? '/' . $editId . '/sua' : '/them'));
        }
        try {
            $savedId = AdminProductRepository::save($pdo, $_POST, $editId, true);
            Auth::setFlash('toast', $editId ? 'Đã cập nhật sản phẩm.' : 'Đã tạo sản phẩm mới.');
            $redirect($productAdminPath . '/' . $savedId);
        } catch (Throwable $exception) {
            $saveError = $exception instanceof InvalidArgumentException ? $exception->getMessage() : 'Unable to save product. Check the submitted details.';
            Auth::setFlash('product_old', $_POST);
            if (str_contains(mb_strtolower($saveError, 'UTF-8'), 'ảnh') || str_contains(mb_strtolower($saveError, 'UTF-8'), 'anh') || str_contains($saveError, 'URL http')) {
                Auth::setFlash('image_error', $saveError);
            }
            Auth::setFlash('product_error', $exception instanceof InvalidArgumentException ? $exception->getMessage() : 'Không lưu được sản phẩm. Vui lòng kiểm tra danh mục, màu sắc và kích cỡ đã có trong cơ sở dữ liệu.');
            $redirect($productAdminPath . ($editId ? '/' . $editId . '/sua' : '/them'));
        }
    }
    if ($method === 'POST' && preg_match('#^(\d+)/trang-thai$#', $productAction, $actionMatch) === 1) {
        $id = (int) $actionMatch[1];
        $returnQuery = [];
        $returnSearch = trim((string) ($_POST['return_q'] ?? ''));
        $returnStatus = (string) ($_POST['return_status'] ?? '');
        $returnCategory = max(0, (int) ($_POST['return_category'] ?? 0));
        $returnSort = (string) ($_POST['return_sort'] ?? 'newest');
        $returnPage = max(1, (int) ($_POST['return_page'] ?? 1));
        if ($returnSearch !== '') $returnQuery['q'] = $returnSearch;
        if (in_array($returnStatus, ['DANG_BAN', 'NGUNG_KINH_DOANH'], true)) $returnQuery['status'] = $returnStatus;
        if ($returnCategory > 0) $returnQuery['category'] = $returnCategory;
        if (in_array($returnSort, ['newest', 'oldest', 'stock_desc', 'stock_asc'], true) && $returnSort !== 'newest') $returnQuery['sort'] = $returnSort;
        if ($returnPage > 1) $returnQuery['page'] = $returnPage;
        $returnPath = $productAdminPath . ($returnQuery ? '?' . http_build_query($returnQuery) : '');
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('product_error', 'Phiên biểu mẫu đã hết hạn.');
        } else {
            $stmt = $pdo->prepare("UPDATE sanpham SET tinh_trang = CASE WHEN tinh_trang = 'DANG_BAN' THEN 'NGUNG_KINH_DOANH' ELSE 'DANG_BAN' END WHERE ma_san_pham = :id");
            $stmt->execute(['id' => $id]);
            Auth::setFlash('toast', 'Đã cập nhật trạng thái kinh doanh.');
        }
        $redirect($returnPath);
    }

    $catalogs = AdminProductRepository::catalogs($pdo);
    $formError = Auth::getFlash('product_error');
    if ($productAction === '') {
        $query = trim((string) ($_GET['q'] ?? ''));
        $statusFilter = (string) ($_GET['status'] ?? '');
        $categoryFilter = max(0, (int) ($_GET['category'] ?? 0));
        $sortFilter = (string) ($_GET['sort'] ?? 'newest');
        if (!in_array($sortFilter, ['newest', 'oldest', 'stock_desc', 'stock_asc'], true)) {
            $sortFilter = 'newest';
        }
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $totalProducts = AdminProductRepository::count($pdo, $query, $statusFilter, $categoryFilter);
        $totalPages = max(1, (int) ceil($totalProducts / $perPage));
        $page = min($page, $totalPages);
        $products = AdminProductRepository::list($pdo, $query, $statusFilter, $categoryFilter, $perPage, ($page - 1) * $perPage, $sortFilter);
        $summary = [
            'total' => (int) $pdo->query('SELECT COUNT(*) FROM sanpham')->fetchColumn(),
            'active' => (int) $pdo->query("SELECT COUNT(*) FROM sanpham WHERE tinh_trang IS NULL OR tinh_trang = 'DANG_BAN'")->fetchColumn(),
            'inactive' => (int) $pdo->query("SELECT COUNT(*) FROM sanpham WHERE tinh_trang = 'NGUNG_KINH_DOANH'")->fetchColumn(),
            'variants' => (int) $pdo->query("SELECT COUNT(*) FROM chitietsanpham WHERE tinh_trang IS NULL OR tinh_trang = 'DANG_BAN'")->fetchColumn(),
            'stock' => (int) $pdo->query("SELECT COALESCE(SUM(so_luong_ton), 0) FROM chitietsanpham WHERE tinh_trang IS NULL OR tinh_trang = 'DANG_BAN'")->fetchColumn(),
        ];
        $toastMessage = Auth::getFlash('toast');
        require $projectRoot . '/frontend/admin/products/index.php';
        exit;
    }
    if ($productAction === 'them' || preg_match('#^(\d+)/sua$#', $productAction, $actionMatch) === 1) {
        $editing = $productAction !== 'them';
        $product = $editing ? AdminProductRepository::find($pdo, (int) $actionMatch[1]) : null;
        if ($editing && $product === null) {
            http_response_code(404);
            $adminProductError = 'Không tìm thấy sản phẩm.';
            require $projectRoot . '/frontend/admin/products/error.php';
            exit;
        }
        $productOld = Auth::getFlash('product_old', []);
        $imageError = Auth::getFlash('image_error');
        require $projectRoot . '/frontend/admin/products/form.php';
        exit;
    }
    if (preg_match('#^(\d+)$#', $productAction, $actionMatch) === 1) {
        $product = AdminProductRepository::find($pdo, (int) $actionMatch[1]);
        if ($product === null) {
            http_response_code(404);
            $adminProductError = 'Không tìm thấy sản phẩm.';
            require $projectRoot . '/frontend/admin/products/error.php';
            exit;
        }
        require $projectRoot . '/frontend/admin/products/show.php';
        exit;
    }
    http_response_code(404);
    $adminProductError = 'Đường dẫn quản lý sản phẩm không tồn tại.';
    require $projectRoot . '/frontend/admin/products/error.php';
    exit;
}

if ($normalizedPath === '/admin') {
    $pdo = null;
    try {
        $pdo = $connectDatabase();
    } catch (Throwable $exception) {
        $pdo = null;
    }

    Auth::requireRoles([Auth::ROLE_STAFF, Auth::ROLE_ADMIN], $basePath, '/admin', $pdo);

    $appBase = $basePath;
    $currentUser = Auth::user();
    $stats = [
        'sanpham' => null,
        'donhang' => null,
        'khachhang' => null,
        'taikhoan' => null,
    ];
    $todayRevenue = 0.0;
    $todayOrderCount = 0;
    $dashboardRevenue = [];
    $recentOrders = [];
    $topProducts = [];
    $categoryRevenue = [];

    if ($pdo !== null) {
        try {
            $stats['sanpham'] = (int) $pdo->query('SELECT COUNT(*) FROM sanpham')->fetchColumn();
            $stats['donhang'] = (int) $pdo->query('SELECT COUNT(*) FROM donhang')->fetchColumn();
            $stats['khachhang'] = (int) $pdo->query('SELECT COUNT(*) FROM khachhang')->fetchColumn();
            if (Auth::isAdmin()) {
                $stats['taikhoan'] = (int) $pdo->query('SELECT COUNT(*) FROM taikhoan')->fetchColumn();
            }
            $todayStmt = $pdo->query("SELECT COUNT(*) AS order_count, COALESCE(SUM(CASE WHEN trang_thai <> 'DA_HUY' OR trang_thai IS NULL THEN thanh_tien ELSE 0 END), 0) AS revenue FROM donhang WHERE ngay_lap >= CURDATE() AND ngay_lap < CURDATE() + INTERVAL 1 DAY");
            $today = $todayStmt->fetch();
            if (is_array($today)) {
                $todayOrderCount = (int) $today['order_count'];
                $todayRevenue = (float) $today['revenue'];
            }
            $revenueStmt = $pdo->query("SELECT DATE(ngay_lap) AS day, COUNT(*) AS orders, COALESCE(SUM(CASE WHEN trang_thai <> 'DA_HUY' OR trang_thai IS NULL THEN thanh_tien ELSE 0 END), 0) AS revenue FROM donhang WHERE ngay_lap >= CURDATE() - INTERVAL 6 DAY AND ngay_lap < CURDATE() + INTERVAL 1 DAY GROUP BY DATE(ngay_lap)");
            $revenueByDay = [];
            foreach ($revenueStmt->fetchAll() as $row) {
                $revenueByDay[(string) $row['day']] = ['orders' => (int) $row['orders'], 'revenue' => (float) $row['revenue']];
            }
            $todayDate = new DateTimeImmutable('today');
            for ($dayOffset = 6; $dayOffset >= 0; $dayOffset--) {
                $day = $todayDate->modify('-' . $dayOffset . ' days');
                $key = $day->format('Y-m-d');
                $dashboardRevenue[] = [
                    'label' => $day->format('d/m'),
                    'orders' => $revenueByDay[$key]['orders'] ?? 0,
                    'revenue' => $revenueByDay[$key]['revenue'] ?? 0.0,
                ];
            }
            $recentOrders = $pdo->query('SELECT o.ma_don_hang, o.ngay_lap, o.thanh_tien, o.trang_thai, k.ten_khach_hang FROM donhang o INNER JOIN khachhang k ON k.ma_khach_hang = o.ma_khach_hang ORDER BY o.ngay_lap DESC LIMIT 5')->fetchAll();
            $topProducts = $pdo->query('SELECT p.ma_san_pham, p.ten_san_pham, SUM(od.so_luong) AS sold, SUM(od.so_luong * od.gia_ban) AS revenue, (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS image_url FROM chitietdonhang od INNER JOIN donhang o ON o.ma_don_hang = od.ma_don_hang INNER JOIN chitietsanpham v ON v.id = od.chi_tiet_san_pham_id INNER JOIN sanpham p ON p.ma_san_pham = v.ma_san_pham WHERE o.trang_thai <> \'DA_HUY\' OR o.trang_thai IS NULL GROUP BY p.ma_san_pham, p.ten_san_pham ORDER BY sold DESC LIMIT 5')->fetchAll();
            $categoryRevenue = $pdo->query('SELECT d.ten_danh_muc, SUM(od.so_luong * od.gia_ban) AS revenue FROM chitietdonhang od INNER JOIN donhang o ON o.ma_don_hang = od.ma_don_hang INNER JOIN chitietsanpham v ON v.id = od.chi_tiet_san_pham_id INNER JOIN sanpham p ON p.ma_san_pham = v.ma_san_pham INNER JOIN danhmuc d ON d.ma_danh_muc = p.ma_danh_muc WHERE o.trang_thai <> \'DA_HUY\' OR o.trang_thai IS NULL GROUP BY d.ma_danh_muc, d.ten_danh_muc ORDER BY revenue DESC')->fetchAll();
        } catch (Throwable $exception) {
            // Keep admin dashboard renderable even if some tables are not imported yet.
        }
    }

    require $projectRoot . '/frontend/admin/index.php';
    exit;
}

if ($normalizedPath === '/admin/don-hang') {
    $pdo = null;
    try { $pdo = $connectDatabase(); } catch (Throwable $exception) { $pdo = null; }
    Auth::requireRoles([Auth::ROLE_ADMIN], $basePath, '/admin/don-hang', $pdo);
    $appBase = $basePath;
    $currentUser = Auth::user();
    $errorMessage = Auth::getFlash('error');
    $toastMessage = Auth::getFlash('toast');
    $filters = [
        'keyword' => trim((string) ($_GET['keyword'] ?? '')),
        'statuses' => isset($_GET['statuses']) ? (array) $_GET['statuses'] : (isset($_GET['apply_statuses']) ? [] : ['CHO_XAC_NHAN', 'DANG_XU_LY', 'DANG_GIAO', 'HOAN_THANH', 'DA_HUY']),
        'filter_statuses' => isset($_GET['apply_statuses']),
        'payments' => isset($_GET['payments']) ? (array) $_GET['payments'] : (isset($_GET['apply_payments']) ? [] : ['paid', 'unpaid', 'refunded']),
        'filter_payments' => isset($_GET['apply_payments']),
        'date_from' => (string) ($_GET['date_from'] ?? ''),
        'date_to' => (string) ($_GET['date_to'] ?? ''),
        'provinces' => isset($_GET['provinces']) ? (array) $_GET['provinces'] : [],
        'filter_provinces' => isset($_GET['apply_provinces']),
        'sort' => (string) ($_GET['sort'] ?? 'number'),
        'direction' => (string) ($_GET['direction'] ?? 'desc'),
    ];
    $selectedOrderId = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
    $selectedOrder = null;
    $orders = [];
    $databaseError = $pdo === null;
    if ($pdo !== null) {
        try {
            if ($method === 'POST') {
                if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
                    throw new OrderActionException('Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang.');
                }
                $action = (string) ($_POST['action'] ?? '');
                $id = isset($_POST['order_id']) && ctype_digit((string) $_POST['order_id']) ? (int) $_POST['order_id'] : 0;
                if ($id <= 0) throw new OrderActionException('Mã đơn hàng không hợp lệ.');
                if ($action === 'approve') { OrderRepository::approve($pdo, $id); Auth::setFlash('toast', 'Đã duyệt đơn #' . $id . ' sang trạng thái Đang xử lý.'); }
                elseif ($action === 'delete') { OrderRepository::deletePending($pdo, $id); Auth::setFlash('toast', 'Đã xóa đơn #' . $id . ' và hoàn lại tồn kho.'); }
                else throw new OrderActionException('Thao tác không hợp lệ.');
                $returnParams = array_diff_key($_GET, ['id' => true]);
                if ($selectedOrderId > 0 && $action !== 'delete') $returnParams['id'] = $selectedOrderId;
                $redirect('/admin/don-hang' . ($returnParams ? '?' . http_build_query($returnParams) : ''));
            }
            $orders = OrderRepository::findAll($pdo, $filters);
            if ($selectedOrderId > 0) $selectedOrder = OrderRepository::findById($pdo, $selectedOrderId);
            if ($selectedOrderId > 0 && $selectedOrder === null) $errorMessage = 'Không tìm thấy đơn hàng.';
        } catch (Throwable $exception) {
            if ($method === 'POST') {
                Auth::setFlash('error', $exception instanceof OrderActionException ? $exception->getMessage() : 'Không thể thực hiện thao tác đơn hàng. Vui lòng thử lại.');
                $redirect('/admin/don-hang' . ($selectedOrderId > 0 ? '?id=' . $selectedOrderId : ''));
            }
            $databaseError = true;
            $errorMessage = 'Không thể tải dữ liệu đơn hàng. Vui lòng kiểm tra kết nối cơ sở dữ liệu.';
        }
    } else {
        $errorMessage = 'Không thể kết nối cơ sở dữ liệu. Vui lòng thử tải lại sau.';
    }
    if ($selectedOrder !== null) {
        require $projectRoot . '/frontend/admin/orders.php';
    } else {
        require $projectRoot . '/frontend/admin/orders-list.php';
    }
    exit;
}

if (preg_match('#^/admin/khuyen-mai(?:/(.*))?$#', $normalizedPath, $promoAdminMatch) === 1) {
    $pdo = null;
    try {
        $pdo = $connectDatabase();
    } catch (Throwable $exception) {
        $pdo = null;
    }
    Auth::requireRoles([Auth::ROLE_ADMIN], $basePath, $normalizedPath, $pdo);
    $appBase = $basePath;
    $currentUser = Auth::user();

    if ($pdo === null) {
        http_response_code(503);
        $adminProductError = 'Không thể kết nối MySQL. Hãy kiểm tra dịch vụ và cấu hình database.';
        require $projectRoot . '/frontend/admin/products/error.php';
        exit;
    }

    $promoAction = trim((string) ($promoAdminMatch[1] ?? ''), '/');
    $promoBasePath = '/admin/khuyen-mai';

    if ($method === 'POST' && ($promoAction === 'luu' || preg_match('#^(\d+)/luu$#', $promoAction, $m) === 1)) {
        $editId = isset($m[1]) ? (int) $m[1] : null;
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('promo_campaign_old', $_POST);
            Auth::setFlash('promo_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            $redirect($promoBasePath . ($editId ? '/' . $editId . '/sua' : '/them'));
        }
        try {
            AdminPromotionRepository::saveCampaign($pdo, $_POST, $editId);
            Auth::setFlash('toast', $editId ? 'Đã cập nhật chương trình khuyến mãi.' : 'Đã tạo chương trình khuyến mãi mới.');
            $redirect($promoBasePath);
        } catch (Throwable $exception) {
            Auth::setFlash('promo_campaign_old', $_POST);
            Auth::setFlash('promo_error', $exception instanceof InvalidArgumentException ? $exception->getMessage() : 'Không lưu được chương trình khuyến mãi.');
            $redirect($promoBasePath . ($editId ? '/' . $editId . '/sua' : '/them'));
        }
    }

    if ($method === 'POST' && preg_match('#^(\d+)/xoa$#', $promoAction, $m) === 1) {
        $id = (int) $m[1];
        $returnQuery = [];
        $returnSearch = trim((string) ($_POST['return_q'] ?? ''));
        $returnStatus = (string) ($_POST['return_status'] ?? '');
        $returnPage = max(1, (int) ($_POST['return_page'] ?? 1));
        if ($returnSearch !== '') $returnQuery['q'] = $returnSearch;
        if (in_array($returnStatus, ['DANG_DIEN_RA', 'SAP_DIEN_RA', 'DA_KET_THUC'], true)) $returnQuery['status'] = $returnStatus;
        if ($returnPage > 1) $returnQuery['page'] = $returnPage;
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('promo_error', 'Phiên biểu mẫu đã hết hạn.');
        } else {
            try {
                AdminPromotionRepository::deleteCampaign($pdo, $id);
                Auth::setFlash('toast', 'Đã xóa chương trình khuyến mãi #' . $id . '.');
            } catch (Throwable $exception) {
                Auth::setFlash('promo_error', $exception instanceof InvalidArgumentException ? $exception->getMessage() : 'Không thể xóa chương trình khuyến mãi.');
            }
        }
        $redirect($promoBasePath . ($returnQuery ? '?' . http_build_query($returnQuery) : ''));
    }

    if ($method === 'POST' && ($promoAction === 'voucher/luu' || preg_match('#^voucher/(\d+)/luu$#', $promoAction, $m) === 1)) {
        $editId = isset($m[1]) ? (int) $m[1] : null;
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('promo_voucher_old', $_POST);
            Auth::setFlash('promo_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            $redirect($promoBasePath . '/voucher/' . ($editId ? $editId . '/sua' : 'them'));
        }
        try {
            AdminPromotionRepository::saveVoucher($pdo, $_POST, $editId);
            Auth::setFlash('toast', $editId ? 'Đã cập nhật mã giảm giá.' : 'Đã tạo mã giảm giá mới.');
            $redirect($promoBasePath . '?tab=vouchers');
        } catch (Throwable $exception) {
            Auth::setFlash('promo_voucher_old', $_POST);
            Auth::setFlash('promo_error', $exception instanceof InvalidArgumentException ? $exception->getMessage() : 'Không lưu được mã giảm giá.');
            $redirect($promoBasePath . '/voucher/' . ($editId ? $editId . '/sua' : 'them'));
        }
    }

    if ($method === 'POST' && preg_match('#^voucher/(\d+)/xoa$#', $promoAction, $m) === 1) {
        $id = (int) $m[1];
        $returnQuery = ['tab' => 'vouchers'];
        $returnSearch = trim((string) ($_POST['return_q'] ?? ''));
        $returnStatus = (string) ($_POST['return_status'] ?? '');
        $returnPage = max(1, (int) ($_POST['return_page'] ?? 1));
        if ($returnSearch !== '') $returnQuery['q'] = $returnSearch;
        if (in_array($returnStatus, ['DANG_DIEN_RA', 'SAP_DIEN_RA', 'DA_KET_THUC'], true)) $returnQuery['status'] = $returnStatus;
        if ($returnPage > 1) $returnQuery['page'] = $returnPage;
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('promo_error', 'Phiên biểu mẫu đã hết hạn.');
        } else {
            try {
                AdminPromotionRepository::deleteVoucher($pdo, $id);
                Auth::setFlash('toast', 'Đã xóa mã giảm giá #' . $id . '.');
            } catch (Throwable $exception) {
                Auth::setFlash('promo_error', $exception instanceof InvalidArgumentException ? $exception->getMessage() : 'Không thể xóa mã giảm giá.');
            }
        }
        $redirect($promoBasePath . '?' . http_build_query($returnQuery));
    }

    $formError = Auth::getFlash('promo_error');
    $toastMessage = Auth::getFlash('toast');

    try {
        if ($promoAction === '') {
            $activeTab = (string) ($_GET['tab'] ?? 'campaigns');
            if (!in_array($activeTab, ['campaigns', 'vouchers'], true)) {
                $activeTab = 'campaigns';
            }
            $query = trim((string) ($_GET['q'] ?? ''));
            $statusFilter = (string) ($_GET['status'] ?? '');
            if (!in_array($statusFilter, ['', 'DANG_DIEN_RA', 'SAP_DIEN_RA', 'DA_KET_THUC'], true)) {
                $statusFilter = '';
            }
            $perPage = 10;
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $campaignSummary = AdminPromotionRepository::summaryCampaigns($pdo);
            $voucherSummary = AdminPromotionRepository::summaryVouchers($pdo);
            if ($activeTab === 'campaigns') {
                $totalItems = AdminPromotionRepository::countCampaigns($pdo, $query, $statusFilter);
                $totalPages = max(1, (int) ceil($totalItems / $perPage));
                $page = min($page, $totalPages);
                $campaigns = AdminPromotionRepository::listCampaigns($pdo, $query, $statusFilter, $perPage, ($page - 1) * $perPage);
                $vouchers = [];
            } else {
                $totalItems = AdminPromotionRepository::countVouchers($pdo, $query, $statusFilter);
                $totalPages = max(1, (int) ceil($totalItems / $perPage));
                $page = min($page, $totalPages);
                $campaigns = [];
                $vouchers = AdminPromotionRepository::listVouchers($pdo, $query, $statusFilter, $perPage, ($page - 1) * $perPage);
            }
            require $projectRoot . '/frontend/admin/promotions/index.php';
            exit;
        }

        if ($promoAction === 'them' || preg_match('#^(\d+)/sua$#', $promoAction, $m) === 1) {
            $editing = $promoAction !== 'them';
            $campaign = $editing ? AdminPromotionRepository::findCampaign($pdo, (int) $m[1]) : null;
            if ($editing && $campaign === null) {
                http_response_code(404);
                $adminProductError = 'Không tìm thấy chương trình khuyến mãi.';
                require $projectRoot . '/frontend/admin/products/error.php';
                exit;
            }
            $campaignOld = Auth::getFlash('promo_campaign_old', []);
            if (!is_array($campaignOld)) {
                $campaignOld = [];
            }
            $allProducts = AdminPromotionRepository::allProducts($pdo, $editing ? (int) $m[1] : null);
            require $projectRoot . '/frontend/admin/promotions/campaign-form.php';
            exit;
        }

        if ($promoAction === 'voucher/them' || preg_match('#^voucher/(\d+)/sua$#', $promoAction, $m) === 1) {
            $editing = $promoAction !== 'voucher/them';
            $voucher = $editing ? AdminPromotionRepository::findVoucher($pdo, (int) $m[1]) : null;
            if ($editing && $voucher === null) {
                http_response_code(404);
                $adminProductError = 'Không tìm thấy mã giảm giá.';
                require $projectRoot . '/frontend/admin/products/error.php';
                exit;
            }
            $voucherOld = Auth::getFlash('promo_voucher_old', []);
            if (!is_array($voucherOld)) {
                $voucherOld = [];
            }
            require $projectRoot . '/frontend/admin/promotions/voucher-form.php';
            exit;
        }
    } catch (Throwable $exception) {
        http_response_code(500);
        $adminProductError = 'Không thể tải dữ liệu khuyến mãi lúc này. Vui lòng kiểm tra kết nối cơ sở dữ liệu.';
        require $projectRoot . '/frontend/admin/products/error.php';
        exit;
    }

    http_response_code(404);
    $adminProductError = 'Đường dẫn quản lý khuyến mãi không tồn tại.';
    require $projectRoot . '/frontend/admin/products/error.php';
    exit;
}

if (preg_match('#^/admin/khach-hang(?:/(\d+)(?:/(khoa))?)?$#', $normalizedPath, $customerAdminMatch) === 1) {
    $pdo = null;
    try { $pdo = $connectDatabase(); } catch (Throwable $exception) { $pdo = null; }
    Auth::requireRoles([Auth::ROLE_ADMIN], $basePath, $normalizedPath, $pdo);
    $appBase = $basePath;
    $currentUser = Auth::user();
    if ($pdo === null) {
        http_response_code(503);
        $adminProductError = 'Không thể kết nối MySQL. Hãy kiểm tra dịch vụ và cấu hình database.';
        require $projectRoot . '/frontend/admin/products/error.php';
        exit;
    }
    $customerBasePath = '/admin/khach-hang';
    $customerId = isset($customerAdminMatch[1]) ? (int) $customerAdminMatch[1] : 0;
    $customerAction = (string) ($customerAdminMatch[2] ?? '');
    if ($method === 'POST' && $customerId > 0 && $customerAction === 'khoa') {
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('customer_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
        } else {
            try {
                $locked = AdminCustomerRepository::toggleLock($pdo, $customerId);
                Auth::setFlash('toast', $locked
                    ? 'Đã khóa tài khoản khách hàng #' . $customerId . '.'
                    : 'Đã mở khóa tài khoản khách hàng #' . $customerId . '.');
            } catch (Throwable $exception) {
                Auth::setFlash(
                    'customer_error',
                    $exception instanceof RuntimeException && $exception->getMessage() !== ''
                        ? $exception->getMessage()
                        : 'Không thể cập nhật trạng thái khóa khách hàng.'
                );
            }
        }
        $returnTo = (string) ($_POST['return_to'] ?? '') === 'detail' ? ($customerBasePath . '/' . $customerId) : $customerBasePath;
        $redirect($returnTo);
    }
    if ($customerAction !== '') {
        $redirect($customerBasePath . ($customerId > 0 ? '/' . $customerId : ''));
    }
    $customer = null;
    try {
        if ($customerId > 0) {
            $customer = AdminCustomerRepository::findById($pdo, $customerId);
            if ($customer === null) {
                http_response_code(404);
                Auth::setFlash('customer_error', 'Không tìm thấy khách hàng.');
                $redirect($customerBasePath);
            }
            $customerFilters = ['q' => ''];
            $customerResult = ['items' => [], 'total' => 0];
        } else {
            $customerFilters = [
                'q' => trim((string) ($_GET['q'] ?? '')),
            ];
            $customerResult = AdminCustomerRepository::findAll($pdo, $customerFilters);
        }
    } catch (Throwable $exception) {
        http_response_code(500);
        $adminProductError = 'Không thể tải dữ liệu khách hàng lúc này. Vui lòng kiểm tra kết nối cơ sở dữ liệu.';
        require $projectRoot . '/frontend/admin/products/error.php';
        exit;
    }
    $customerToast = Auth::getFlash('toast');
    $customerError = Auth::getFlash('customer_error');
    require $projectRoot . '/frontend/admin/customers.php';
    exit;
}

if (preg_match('#^/admin/nhan-vien(?:/(.*))?$#', $normalizedPath, $staffAdminMatch) === 1) {
    $pdo = null;
    try { $pdo = $connectDatabase(); } catch (Throwable $exception) { $pdo = null; }
    Auth::requireRoles([Auth::ROLE_ADMIN], $basePath, $normalizedPath, $pdo);
    $appBase = $basePath;
    $currentUser = Auth::user();
    if ($pdo === null) {
        http_response_code(503);
        $adminProductError = 'Không thể kết nối MySQL. Hãy kiểm tra dịch vụ và cấu hình database.';
        require $projectRoot . '/frontend/admin/products/error.php';
        exit;
    }

    $staffBasePath = '/admin/nhan-vien';
    $staffAction = trim((string) ($staffAdminMatch[1] ?? ''), '/');

    if ($method === 'POST' && ($staffAction === 'luu' || preg_match('#^(\d+)/luu$#', $staffAction, $staffSaveMatch) === 1)) {
        $editId = isset($staffSaveMatch[1]) ? (int) $staffSaveMatch[1] : null;
        $targetFormPath = $staffBasePath . ($editId ? '/' . $editId . '/sua' : '/them');
        $oldInput = $editId !== null
            ? [
                'luong' => (string) ($_POST['luong'] ?? ''),
                'ma_quan_ly' => (string) ($_POST['ma_quan_ly'] ?? ''),
            ]
            : [
                'ten_nhan_vien' => (string) ($_POST['ten_nhan_vien'] ?? ''),
                'email' => (string) ($_POST['email'] ?? ''),
                'luong' => (string) ($_POST['luong'] ?? ''),
                'ma_quan_ly' => (string) ($_POST['ma_quan_ly'] ?? ''),
            ];
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('staff_old', $oldInput);
            Auth::setFlash('staff_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            $redirect($targetFormPath);
        }
        try {
            if ($editId !== null) {
                $savedId = AdminStaffRepository::updateAdminFields($pdo, $editId, $_POST);
                Auth::setFlash('toast', 'Đã cập nhật lương và quản lý trực tiếp của nhân viên.');
            } else {
                $savedId = AdminStaffRepository::create($pdo, $_POST);
                Auth::setFlash('toast', 'Đã thêm nhân viên mới.');
            }
            $redirect($staffBasePath . '/' . $savedId);
        } catch (Throwable $exception) {
            Auth::setFlash('staff_old', $oldInput);
            Auth::setFlash(
                'staff_error',
                ($exception instanceof InvalidArgumentException || $exception instanceof RuntimeException) && $exception->getMessage() !== ''
                    ? $exception->getMessage()
                    : 'Không thể lưu thông tin nhân viên. Vui lòng thử lại.'
            );
            $redirect($targetFormPath);
        }
    }

    if ($method === 'POST' && preg_match('#^(\d+)/khoa$#', $staffAction, $staffLockMatch) === 1) {
        $staffId = (int) $staffLockMatch[1];
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('staff_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
        } else {
            try {
                $currentAccountId = isset($currentUser['ma_tai_khoan']) ? (int) $currentUser['ma_tai_khoan'] : null;
                $locked = AdminStaffRepository::toggleLock($pdo, $staffId, $currentAccountId);
                Auth::setFlash('toast', $locked
                    ? 'Đã khóa tài khoản nhân viên #' . $staffId . '.'
                    : 'Đã mở khóa tài khoản nhân viên #' . $staffId . '.');
            } catch (Throwable $exception) {
                Auth::setFlash(
                    'staff_error',
                    $exception instanceof RuntimeException && $exception->getMessage() !== ''
                        ? $exception->getMessage()
                        : 'Không thể cập nhật trạng thái khóa nhân viên.'
                );
            }
        }
        $returnTo = (string) ($_POST['return_to'] ?? '') === 'detail' ? ($staffBasePath . '/' . $staffId) : $staffBasePath;
        $redirect($returnTo);
    }

    $staffMode = 'list';
    $staffEditing = false;
    $staff = null;
    $staffOld = [];
    $managerOptions = [];
    $staffFilters = ['q' => ''];
    $staffResult = ['items' => [], 'total' => 0];

    try {
        if ($staffAction === '') {
            $staffMode = 'list';
            $staffFilters = ['q' => trim((string) ($_GET['q'] ?? ''))];
            $staffResult = AdminStaffRepository::findAll($pdo);
        } elseif ($staffAction === 'them') {
            $staffMode = 'form';
            $staffEditing = false;
            $rawOld = Auth::getFlash('staff_old', []);
            $staffOld = is_array($rawOld) ? $rawOld : [];
            $managerOptions = AdminStaffRepository::managerOptions($pdo);
        } elseif (preg_match('#^(\d+)/sua$#', $staffAction, $staffEditMatch) === 1) {
            $staffId = (int) $staffEditMatch[1];
            $staff = AdminStaffRepository::findById($pdo, $staffId);
            if ($staff === null) {
                Auth::setFlash('staff_error', 'Không tìm thấy nhân viên.');
                $redirect($staffBasePath);
            }
            $staffMode = 'form';
            $staffEditing = true;
            $rawOld = Auth::getFlash('staff_old', []);
            $staffOld = is_array($rawOld) ? $rawOld : [];
            $managerOptions = AdminStaffRepository::managerOptions($pdo, $staffId);
        } elseif (preg_match('#^(\d+)$#', $staffAction, $staffDetailMatch) === 1) {
            $staffId = (int) $staffDetailMatch[1];
            $staff = AdminStaffRepository::findById($pdo, $staffId);
            if ($staff === null) {
                Auth::setFlash('staff_error', 'Không tìm thấy nhân viên.');
                $redirect($staffBasePath);
            }
            $staffMode = 'detail';
        } else {
            $redirect($staffBasePath);
        }
    } catch (Throwable $exception) {
        http_response_code(500);
        $adminProductError = 'Không thể tải dữ liệu nhân viên lúc này. Vui lòng kiểm tra kết nối cơ sở dữ liệu.';
        require $projectRoot . '/frontend/admin/products/error.php';
        exit;
    }

    $staffToast = Auth::getFlash('toast');
    $staffError = Auth::getFlash('staff_error');
    require $projectRoot . '/frontend/admin/staff.php';
    exit;
}

if (preg_match('#^/admin/danh-muc(?:/(?:them|\d+(?:/sua)?))?$#', $normalizedPath) === 1) {
    Auth::requireRoles([Auth::ROLE_ADMIN], $basePath, $normalizedPath);
    $appBase = $basePath;
    $currentUser = Auth::user();
    try {
        $pdo = $connectDatabase();
    } catch (Throwable $exception) {
        http_response_code(503);
        $adminProductError = 'Không thể kết nối MySQL. Hãy kiểm tra dịch vụ và cấu hình database.';
        require $projectRoot . '/frontend/admin/products/error.php';
        exit;
    }
    $categoryRouteTail = trim(substr($normalizedPath, strlen('/admin/danh-muc')), '/');
    $categoryCreate = $categoryRouteTail === 'them';
    $categoryEditId = 0;
    $categoryViewId = 0;
    if (preg_match('#^(\d+)/sua$#', $categoryRouteTail, $categoryRouteMatch) === 1) {
        $categoryEditId = (int) $categoryRouteMatch[1];
    } elseif (preg_match('#^\d+$#', $categoryRouteTail) === 1) {
        $categoryViewId = (int) $categoryRouteTail;
    } elseif ($categoryRouteTail === '') {
        $categoryCreate = isset($_GET['create']);
        $categoryEditId = max(0, (int) ($_GET['edit'] ?? 0));
        $categoryViewId = max(0, (int) ($_GET['view'] ?? 0));
    }

    $categoryStatus = (string) ($_POST['return_status'] ?? $_GET['status'] ?? '');
    $statusFilter = in_array($categoryStatus, ['active', 'inactive'], true) ? $categoryStatus : '';
    $storeGroupOptions = AdminCategoryRepository::storeGroupOptions();
    $categoryStoreGroup = (string) ($_POST['return_store_group'] ?? $_GET['store_group'] ?? '');
    $storeGroupFilter = in_array($categoryStoreGroup, $storeGroupOptions, true) ? $categoryStoreGroup : '';
    $categoryReturnQuery = [
        'q' => trim((string) ($_POST['return_q'] ?? $_GET['q'] ?? '')),
        'status' => $statusFilter,
        'store_group' => $storeGroupFilter,
        'sort' => (string) ($_POST['return_sort'] ?? $_GET['sort'] ?? 'id_asc'),
        'page' => max(1, (int) ($_POST['return_page'] ?? $_GET['page'] ?? 1)),
    ];
    if ($categoryReturnQuery['q'] === '') unset($categoryReturnQuery['q']);
    if ($categoryReturnQuery['status'] === '') unset($categoryReturnQuery['status']);
    if ($categoryReturnQuery['store_group'] === '') unset($categoryReturnQuery['store_group']);
    if ($categoryReturnQuery['sort'] === 'id_asc') unset($categoryReturnQuery['sort']);
    if ($categoryReturnQuery['page'] === 1) unset($categoryReturnQuery['page']);
    $categoryReturnSuffix = $categoryReturnQuery !== [] ? '?' . http_build_query($categoryReturnQuery) : '';
    $categoryListLocation = '/admin/danh-muc' . $categoryReturnSuffix;
    $categoryFormLocation = $categoryEditId > 0
        ? '/admin/danh-muc/' . $categoryEditId . '/sua' . $categoryReturnSuffix
        : '/admin/danh-muc/them' . $categoryReturnSuffix;

    if ($method === 'POST') {
        $editingId = max(0, (int) ($_POST['id'] ?? 0));
        $action = (string) ($_POST['action'] ?? 'save');
        $categoryFormLocation = $editingId > 0
            ? '/admin/danh-muc/' . $editingId . '/sua' . $categoryReturnSuffix
            : '/admin/danh-muc/them' . $categoryReturnSuffix;
        if (!Auth::verifyCsrf(isset($_POST['_csrf']) ? (string) $_POST['_csrf'] : null)) {
            Auth::setFlash('category_error', 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.');
            $redirect($categoryListLocation);
        } else {
            if ($action === 'save') {
                $fieldErrors = AdminCategoryRepository::validationErrors($_POST, $editingId === 0);
                $name = trim((string) ($_POST['ten_danh_muc'] ?? ''));
                $storeGroup = trim((string) ($_POST['store_group'] ?? ''));
                if ($name !== '' && $storeGroup !== ''
                    && AdminCategoryRepository::nameExistsInStoreGroup($pdo, $name, $storeGroup, $editingId > 0 ? $editingId : null)
                ) {
                    $fieldErrors['ten_danh_muc'] = 'Tên danh mục đã tồn tại trong nhóm này.';
                }
                if ($fieldErrors !== []) {
                    Auth::setFlash('category_old', $_POST);
                    Auth::setFlash('category_field_errors', $fieldErrors);
                    $redirect($categoryFormLocation);
                }
            }
            try {
                if ($action === 'delete') {
                    AdminCategoryRepository::delete($pdo, $editingId);
                    Auth::setFlash('toast', 'Đã xóa danh mục.');
                } elseif ($action === 'save') {
                    AdminCategoryRepository::save($pdo, $_POST, $editingId > 0 ? $editingId : null);
                    Auth::setFlash('toast', $editingId > 0 ? 'Đã cập nhật danh mục.' : 'Đã tạo danh mục mới.');
                    $redirect($categoryListLocation);
                } elseif ($action === 'set_visibility') {
                    $visibilityValue = (string) ($_POST['is_hidden'] ?? '');
                    if (!in_array($visibilityValue, ['0', '1'], true)) {
                        throw new InvalidArgumentException('Trạng thái hiển thị danh mục không hợp lệ.');
                    }
                    $isHidden = $visibilityValue === '1';
                    AdminCategoryRepository::setHidden($pdo, $editingId, $isHidden);
                    Auth::setFlash('toast', $isHidden ? 'Đã ẩn danh mục khỏi thanh header.' : 'Đã hiện danh mục trên thanh header.');
                    $redirect($categoryListLocation);
                }
            } catch (InvalidArgumentException | RuntimeException $exception) {
                Auth::setFlash('category_error', $exception->getMessage());
                if ($action === 'save') {
                    Auth::setFlash('category_old', $_POST);
                }
                if ($editingId > 0 && $action === 'save') {
                    $redirect($categoryFormLocation);
                }
                if ($action === 'save') {
                    $redirect($categoryFormLocation);
                }
            } catch (Throwable $exception) {
                Auth::setFlash('category_error', 'Không thể lưu danh mục. Vui lòng thử lại.');
            }
        }
        $redirect($categoryListLocation);
    }

    $query = trim((string) ($_GET['q'] ?? ''));
    $sortFilter = (string) ($_GET['sort'] ?? 'id_asc');
    if (!in_array($sortFilter, ['id_asc', 'id_desc', 'products_asc', 'products_desc'], true)) {
        $sortFilter = 'id_asc';
    }
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = 10;
    $totalCategories = AdminCategoryRepository::count($pdo, $query, $statusFilter, $storeGroupFilter);
    $totalPages = max(1, (int) ceil($totalCategories / $perPage));
    $page = min($page, $totalPages);

    $categoryListQuery = [
        'q' => $query,
        'status' => $statusFilter,
        'store_group' => $storeGroupFilter,
        'sort' => $sortFilter,
        'page' => $page,
    ];
    if ($query === '') unset($categoryListQuery['q']);
    if ($statusFilter === '') unset($categoryListQuery['status']);
    if ($storeGroupFilter === '') unset($categoryListQuery['store_group']);
    if ($sortFilter === 'id_asc') unset($categoryListQuery['sort']);
    if ($page === 1) unset($categoryListQuery['page']);
    $categoryListUrl = '/admin/danh-muc'
        . ($categoryListQuery !== [] ? '?' . http_build_query($categoryListQuery) : '');
    $categoryListLocation = $categoryListUrl;

    if ($categoryCreate || $categoryEditId > 0) {
        $editId = $categoryEditId;
        $categoryEditing = $editId > 0 ? AdminCategoryRepository::find($pdo, $editId) : null;
        if ($editId > 0 && $categoryEditing === null) {
            Auth::setFlash('category_error', 'Không tìm thấy danh mục cần sửa.');
            $redirect($categoryListLocation);
        }
        $categoryFormLocation = $categoryEditId > 0
            ? '/admin/danh-muc/' . $categoryEditId . '/sua'
            : '/admin/danh-muc/them';
        if ($categoryListQuery !== []) {
            $categoryFormLocation .= '?' . http_build_query($categoryListQuery);
        }
        $categoryNamesByGroup = AdminCategoryRepository::namesByStoreGroup($pdo);
        $categoryOld = Auth::getFlash('category_old', []);
        $categoryFieldErrors = Auth::getFlash('category_field_errors', []);
        $categoryError = Auth::getFlash('category_error');
        require $projectRoot . '/frontend/admin/categories/form.php';
        exit;
    }

    if ($categoryViewId > 0) {
        $categoryViewing = AdminCategoryRepository::find($pdo, $categoryViewId);
        if ($categoryViewing === null) {
            Auth::setFlash('category_error', 'Không tìm thấy danh mục cần xem.');
            $redirect($categoryListLocation);
        }
        $categoryViewPage = max(1, (int) ($_GET['products_page'] ?? 1));
        $categoryViewPerPage = 10;
        $categoryViewTotalProducts = AdminProductRepository::count($pdo, '', '', $categoryViewId);
        $categoryViewTotalPages = max(1, (int) ceil($categoryViewTotalProducts / $categoryViewPerPage));
        $categoryViewPage = min($categoryViewPage, $categoryViewTotalPages);
        $categoryViewProducts = AdminProductRepository::list(
            $pdo,
            '',
            '',
            $categoryViewId,
            $categoryViewPerPage,
            ($categoryViewPage - 1) * $categoryViewPerPage
        );
        require $projectRoot . '/frontend/admin/categories/show.php';
        exit;
    }

    $categories = AdminCategoryRepository::list(
        $pdo,
        $query,
        $sortFilter,
        $perPage,
        ($page - 1) * $perPage,
        $statusFilter,
        $storeGroupFilter
    );
    $categoryError = Auth::getFlash('category_error');
    $toastMessage = Auth::getFlash('toast');
    $categorySummary = [
        'total' => (int) $pdo->query('SELECT COUNT(*) FROM danhmuc')->fetchColumn(),
        'active' => AdminCategoryRepository::count($pdo, '', 'active'),
        'inactive' => AdminCategoryRepository::count($pdo, '', 'inactive'),
        'products' => (int) $pdo->query('SELECT COUNT(*) FROM sanpham')->fetchColumn(),
    ];
    require $projectRoot . '/frontend/admin/categories/index.php';
    exit;
}

if (preg_match('#^/admin/(san-pham|don-hang|tai-khoan|cai-dat)$#', $normalizedPath, $moduleMatch) === 1) {
    Auth::requireRoles([Auth::ROLE_ADMIN], $basePath, $normalizedPath);
    $moduleDetails = [
        'san-pham' => ['key' => 'products', 'title' => 'Quản lý sản phẩm'],
        'don-hang' => ['key' => 'orders', 'title' => 'Quản lý đơn hàng'],
        'tai-khoan' => ['key' => 'accounts', 'title' => 'Quản lý tài khoản'],
        'cai-dat' => ['key' => 'settings', 'title' => 'Cài đặt hệ thống'],
    ];
    $module = $moduleDetails[$moduleMatch[1]];
    $appBase = $basePath;
    $currentUser = Auth::user();
    require $projectRoot . '/frontend/admin/module-placeholder.php';
    exit;
}

if (preg_match('#^/san-pham/([^/]+)$#', $normalizedPath, $matches) === 1) {
    $appBase = $basePath;
    $currentUser = Auth::user();
    $cartNotice = Auth::getFlash('cart_notice');
    $product = null;
    $relatedProducts = [];
    $databaseError = false;

    if (ctype_digit($matches[1])) {
        $productId = (int) $matches[1];
        try {
            $pdo = $connectDatabase();
            if (Auth::check()) {
                Auth::enforceActiveAccount($pdo, $basePath, null);
                $currentUser = Auth::user();
            }
            $product = ProductRepository::findDetailById($pdo, $productId);
            if ($product !== null) {
                $cartQuantities = Cart::quantitiesByVariant($pdo);
                foreach ($product['variants'] as &$variant) {
                    $variant['cart_quantity'] = (int) ($cartQuantities[(int) $variant['id']] ?? 0);
                }
                unset($variant);
                $relatedProducts = ProductRepository::findRelated($pdo, (int) $product['ma_danh_muc'], $productId, 4);
            }
        } catch (Throwable $exception) {
            $databaseError = true;
        }
    }

    if ($product === null && !$databaseError) {
        http_response_code(404);
    }

    require $projectRoot . '/frontend/products/detail.php';
    exit;
}

if ($normalizedPath === '/tim-kiem/goi-y' && $method === 'GET') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $query = trim((string) ($_GET['q'] ?? ''));
    if (preg_match('/^.{2}/us', $query) !== 1) {
        echo json_encode(['items' => []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    try {
        $pdo = $connectDatabase();
        echo json_encode(['items' => ProductRepository::suggest($pdo, $query)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    } catch (Throwable $exception) {
        http_response_code(500);
        echo json_encode(['items' => [], 'error' => 'Không thể tải gợi ý tìm kiếm lúc này.'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    exit;
}

if ($normalizedPath === '/san-pham' || $normalizedPath === '/danh-muc') {
    $appBase = $basePath;
    $currentUser = Auth::user();
    $pdo = null;
    try {
        $pdo = $connectDatabase();
        if (Auth::check()) {
            Auth::enforceActiveAccount($pdo, $basePath, null);
            $currentUser = Auth::user();
        }
    } catch (Throwable $exception) {
        // The catalog view explains when the database is not available.
    }
    require $projectRoot . '/frontend/products/list.php';
    exit;
}

if (Auth::check()) {
    try {
        $pdo = $connectDatabase();
        if (!Auth::enforceActiveAccount($pdo, $basePath, null)) {
            Auth::getFlash('error');
            Auth::setFlash('toast', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ.');
        }
    } catch (Throwable $exception) {
        // Keep storefront reachable if database is temporarily unavailable.
    }
}

require $projectRoot . '/frontend/index.php';
