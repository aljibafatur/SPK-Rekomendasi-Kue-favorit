<?php
require 'config.php';
require 'includes/auth.php';

session_unset();
session_destroy();

header('Location: ' . BASE_URL . '/login.php');
exit;
