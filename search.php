<?php
include 'includes/header.php';
require_login();
$q = trim($_GET['q'] ?? '');
header('Location: search_results.php?q=' . urlencode($q));
exit;
