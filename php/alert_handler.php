<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['message'])) {
    $msg = addslashes($_SESSION['message']);
    echo "<script>
        document.addEventListener('DOMContentLoaded', () => {
            alert('$msg');
        });
    </script>";
    unset($_SESSION['message']);
}
?>