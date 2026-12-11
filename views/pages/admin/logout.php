<?php
require_once __DIR__ . '/../../../bootstrap.php';

logoutUser();
header('Location: ' . BASE_URL . '/views/pages/admin/login.php');
exit;
