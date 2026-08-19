<?php
session_start();
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard/index.php");
} else {
    header("Location: login.php");
}
exit;
?>