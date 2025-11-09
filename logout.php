<?php
require_once 'config.php';

// Destroy session and logout
session_destroy();
redirect('login.php');
?>
