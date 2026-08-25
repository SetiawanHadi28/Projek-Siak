<?php
require 'config/database.php';
require 'includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    redirectTo('login.php');
}

switch ($_SESSION['role']) {
    case 'admin': redirectTo('admin/index.php');
    case 'dosen': redirectTo('dosen/index.php');
    case 'mahasiswa': redirectTo('mahasiswa/index.php');
    default: redirectTo('login.php');
}
