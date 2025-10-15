<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM surat WHERE id_jenis = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            header("Location: jenis_surat.php?msg=Jenis surat tidak bisa dihapus karena masih digunakan");
        } else {
            $stmt = $pdo->prepare("DELETE FROM jenis_surat WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: jenis_surat.php?msg=Jenis surat berhasil dihapus");
        }
    } catch (PDOException $e) {
        header("Location: jenis_surat.php?msg=Error: " . urlencode($e->getMessage()));
    }
} else {
    header("Location: jenis_surat.php");
}
exit;
?>