<?php if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Set the referer URL as a temporary session variable
    $_SESSION['temp_url'] = "http://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";

    // Output JavaScript to handle the redirection
    echo '<script type="text/javascript">
        // Redirect to login.php using window.location
        window.location.href = "login.php";
    </script>';
    exit;
}
