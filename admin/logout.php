<?php
/**
 * Logout Admin – logout.php
 * Dibuat oleh: Kelompok 2
 */
require_once __DIR__ . '/../api/config.php';
initSession();
session_unset();
session_destroy();
header('Location: login.php?logout=1');
exit;
