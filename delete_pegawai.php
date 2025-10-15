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
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM surat WHERE id_pegawai = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            header("Location: pegawai.php?msg=Pegawai tidak bisa dihapus karena masih digunakan di surat");
        } else {
            $stmt = $pdo->prepare("DELETE FROM pegawai WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: pegawai.php?msg=Pegawai berhasil dihapus");
        }
    } catch (PDOException $e) {
        header("Location: pegawai.php?msg=Error: " . urlencode($e->getMessage()));
    }
} else {
    header("Location: pegawai.php");
}
exit;
?>