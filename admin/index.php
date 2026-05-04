<?php
session_start();
header('Location: ' . (!empty($_SESSION['admin_user']) ? 'dashboard.php' : 'login.php'));
exit;
