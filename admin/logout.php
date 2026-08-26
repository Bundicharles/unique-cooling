<?php
require_once __DIR__ . '/auth.php';
adminLogout();
header('Location: ' . BASE_PATH . 'admin/login.php');
exit;
