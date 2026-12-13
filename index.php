<?php
session_start();
if (isset($_SESSION['nama_pengguna'])) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;
