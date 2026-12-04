<?php
session_start();
require 'includes/api_client.php';

if (isset($_SESSION['token'])) {
    apiRequest('/auth/logout', 'POST', [], $_SESSION['token']);
}

session_destroy();
header('Location: index.php');
exit;