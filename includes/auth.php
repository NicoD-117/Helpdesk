<?php

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /Helpdesk/login.php");
    exit;
}
?>