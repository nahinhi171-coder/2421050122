<?php
require_once 'includes/functions.php';

// Xoá toàn bộ session rồi quay về trang đăng nhập
session_destroy();
chuyen_trang('login.php');
