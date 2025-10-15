<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pembuatan Surat</title>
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
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-2xl font-semibold mb-4">Daftar Surat</h2>
            <a href="add_surat.php" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 inline-block mb-4">
                Tambah Surat Baru
            </a>
            
            <div class="overflow-x-auto">
                <table class="w-full bg-white shadow-md rounded-lg">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-4 text-left font-semibold">Nomor Surat</th>
                            <th class="p-4 text-left font-semibold">Tanggal</th>
                            <th class="p-4 text-left font-semibold">Pegawai</th>
                            <th class="p-4 text-left font-semibold">Jenis</th>
                            <th class="p-4 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT s.*, p.nama AS pegawai_nama, j.nama_jenis 
                                        FROM surat s 
                                        JOIN pegawai p ON s.id_pegawai = p.id 
                                        JOIN jenis_surat j ON s.id_jenis = j.id 
                                        ORDER BY s.tanggal DESC");
                        
                        if ($stmt->rowCount() > 0) {
                            while ($row = $stmt->fetch()) {
                                echo "<tr class='border-b hover:bg-gray-50'>";
                                echo "<td class='p-4 font-medium'>{$row['nomor_surat']}</td>";
                                echo "<td class='p-4'>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>";
                                echo "<td class='p-4'>{$row['pegawai_nama']}</td>";
                                echo "<td class='p-4'>{$row['nama_jenis']}</td>";
                                echo "<td class='p-4 flex space-x-2'>";
                                echo "<a href='view_surat.php?id={$row['id']}' class='bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600' title='Lihat Detail'>";
                                echo "Lihat";
                                echo "</a>";
                                echo "<a href='edit_surat.php?id={$row['id']}' class='bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600'>Edit</a>";
                                echo "<a href='delete_surat.php?id={$row['id']}' onclick='return confirm(\"Yakin hapus surat {$row['nomor_surat']}?\")' class='bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600'> Hapus</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='p-8 text-center text-gray-500'>Belum ada surat yang dibuat.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>