<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'] ?? 0;
$jenis = null;

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM jenis_surat WHERE id = ?");
    $stmt->execute([$id]);
    $jenis = $stmt->fetch();
}

if (!$jenis) {
    header("Location: jenis_surat.php?msg=Jenis surat tidak ditemukan");
    exit;
}

if ($_POST) {
    $nama_jenis = $_POST['nama_jenis'];
    $deskripsi = $_POST['deskripsi'];
    
    try {
        $stmt = $pdo->prepare("UPDATE jenis_surat SET nama_jenis = ?, deskripsi = ? WHERE id = ?");
        $stmt->execute([$nama_jenis, $deskripsi, $id]);
        header("Location: jenis_surat.php?msg=Jenis surat berhasil diupdate");
        exit;
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jenis Surat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <header class="bg-blue-600 text-white p-4 shadow">
        <a href="jenis_surat.php" class="text-white hover:underline">← Kembali</a>
    </header>
    
    <main class="container mx-auto p-6 max-w-md">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Edit Jenis Surat</h2>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Jenis Surat</label>
                    <input type="text" name="nama_jenis" required 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="<?php echo htmlspecialchars($jenis['nama_jenis']); ?>">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" 
                              class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($jenis['deskripsi']); ?></textarea>
                </div>
                
                <button type="submit" class="w-full bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600">
                    Update Jenis Surat
                </button>
            </form>
        </div>
    </main>
</body>
</html>