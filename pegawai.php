<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}$message = '';
if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <header class="bg-blue-600 text-white p-4 shadow">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Dashboard - Sistem Surat</h1>
            <nav class="mt-2">
                <a href="dashboard.php" class="mr-4 hover:underline font-semibold">Surat</a>
                <a href="pegawai.php" class="mr-4 hover:underline">Pegawai</a>
                <a href="jenis_surat.php" class="hover:underline">Jenis Surat</a>
                <a href="logout.php" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600">Logout</a>

            </nav>
        </div>
    </header>
    
    <main class="container mx-auto p-6">
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">👥 Daftar Pegawai</h2>
            <a href="add_pegawai.php" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 inline-block mb-4">
                ➕ Tambah Pegawai
            </a>
            
            <table class="w-full bg-white shadow-md rounded-lg">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4 text-left font-semibold">Nama</th>
                        <th class="p-4 text-left font-semibold">Jabatan</th>
                        <th class="p-4 text-left font-semibold">Email</th>
                        <th class="p-4 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM pegawai ORDER BY nama");
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch()) {
                            echo "<tr class='border-b hover:bg-gray-50'>";
                            echo "<td class='p-4 font-medium'>{$row['nama']}</td>";
                            echo "<td class='p-4'>{$row['jabatan']}</td>";
                            echo "<td class='p-4'>{$row['email']}</td>";
                            echo "<td class='p-4'>
                                    <a href='edit_pegawai.php?id={$row['id']}' class='bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 mr-2'>✏️ Edit</a>
                                    <a href='delete_pegawai.php?id={$row['id']}' 
                                       onclick='return confirm(\"Yakin hapus pegawai {$row['nama']}?\")' 
                                       class='bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600'>Hapus</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='p-8 text-center text-gray-500'>Belum ada data pegawai.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>