<?php
// logout.php — Encerra a sessão do usuário

session_start();
$_SESSION = [];
session_destroy();
header("Location: login.php");
exit;
