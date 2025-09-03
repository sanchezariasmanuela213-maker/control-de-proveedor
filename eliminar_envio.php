<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }
require 'config.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM correos_enviados WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: enviados.php");
exit;
