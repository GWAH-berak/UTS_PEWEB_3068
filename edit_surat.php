<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'] ?? 0;
$surat = null;
$pegawai_list = $pdo->query("SELECT * FROM pegawai ORDER BY nama")->fetchAll();
$jenis_list = $pdo->query("SELECT * FROM jenis_surat ORDER BY nama_jenis")->fetchAll();

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM surat WHERE id = ?");
    $stmt->execute([$id]);
    $surat = $stmt->fetch();
}

if (!$surat) {
    header("Location: index.php?msg=Surat tidak ditemukan");
    exit;
}

if ($_POST) {
    $nomor_surat = $_POST['nomor_surat'];
    $tanggal = $_POST['tanggal'];
    $id_pegawai = $_POST['id_pegawai'];
    $id_jenis = $_POST['id_jenis'];
    $isi = $_POST['isi'];
    
    try {
        $stmt = $pdo->prepare("UPDATE surat SET nomor_surat = ?, tanggal = ?, id_pegawai = ?, id_jenis = ?, isi = ? WHERE id = ?");
        $stmt->execute([$nomor_surat, $tanggal, $id_pegawai, $id_jenis, $isi, $id]);
        header("Location: dashboard.php?msg=Surat berhasil diupdate");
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
    <title>Edit Surat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <header class="bg-blue-600 text-white p-4 shadow">
        <a href="index.php" class="text-white hover:underline">← Kembali ke Daftar Surat</a>
    </header>
    
    <main class="container mx-auto p-6 max-w-2xl">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-6">Edit Surat</h2>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nomor Surat</label>
                        <input type="text" name="nomor_surat" required 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="<?php echo htmlspecialchars($surat['nomor_surat']); ?>">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal</label>
                        <input type="date" name="tanggal" required 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="<?php echo $surat['tanggal']; ?>">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pegawai Pengirim</label>
                    <select name="id_pegawai" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Pegawai</option>
                        <?php foreach ($pegawai_list as $pegawai): ?>
                            <option value="<?php echo $pegawai['id']; ?>" 
                                    <?php echo ($surat['id_pegawai'] == $pegawai['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($pegawai['nama']) . ' - ' . $pegawai['jabatan']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Surat</label>
                    <select name="id_jenis" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Jenis Surat</option>
                        <?php foreach ($jenis_list as $jenis): ?>
                            <option value="<?php echo $jenis['id']; ?>" 
                                    <?php echo ($surat['id_jenis'] == $jenis['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($jenis['nama_jenis']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Isi Surat</label>
                    <textarea name="isi" rows="8" required 
                              class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($surat['isi']); ?></textarea>
                </div>
                
                <button type="submit" class="w-full bg-blue-500 text-white py-3 px-4 rounded-lg hover:bg-blue-600 font-semibold">
                    Update Surat
                </button>
            </form>
        </div>
    </main>
</body>
</html>