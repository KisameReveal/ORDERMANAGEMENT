<?php
require_once 'inc/functions.php';
session_unset();
session_destroy();
header('Location: login.php');
exit;
