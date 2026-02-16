<?php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Preserve the exact path + query so user can continue after auth/profile completion.
    $requestUri = $_SERVER['REQUEST_URI'] ?? 'index.php';
    $parsedPath = parse_url($requestUri, PHP_URL_PATH);
    $parsedPath = $parsedPath ? basename($parsedPath) : 'index.php';
    $query = parse_url($requestUri, PHP_URL_QUERY);
    $safeReturn = $parsedPath . (!empty($query) ? ('?' . $query) : '');

    $_SESSION['temp_url'] = $safeReturn;

    echo '<script type="text/javascript">window.location.href = "login.php";</script>';
    exit;
}
