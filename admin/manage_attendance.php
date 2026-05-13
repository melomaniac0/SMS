<?php
require __DIR__ . '/../includes/auth.php';
require_login('admin');

header('Location: attendance_sheet.php');
exit;
