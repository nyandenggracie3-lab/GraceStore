<?php
require_once __DIR__ . '/functions.php';

if (!isLoggedIn()) {
    header("Location: /GraceStore/auth/login.php");
    exit;
}
