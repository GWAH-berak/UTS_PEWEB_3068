<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'] ?? 0;
$surat = null;

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT s.*, p.nama AS pegawai_nama, p.jabatan, p.email, j.nama_jenis, j.deskripsi AS jenis_deskripsi 
                           FROM surat s 
                           JOIN pegawai p ON s.id_pegawai = p.id 
                           JOIN jenis_surat j ON s.id_jenis = j.id 
                           WHERE s.id = ?");
    $stmt->execute([$id]);
    $surat = $stmt->fetch();
}

if (!$surat) {
    header("Location: dashboard.php?msg=Surat tidak ditemukan");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Surat - <?php echo htmlspecialchars($surat['nomor_surat']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-blue-600 text-white p-4 shadow no-print">
        <div class="container mx-auto flex justify-between items-center">
            <a href="dashboard.php" class="text-white hover:underline">← Kembali ke Daftar Surat</a>
            <div>
                <button onclick="window.print()" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 mr-2">
                    Cetak
                </button>
                <a href="edit_surat.php?id=<?php echo $surat['id']; ?>" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                    Edit
                </a>
            </div>
        </div>
    </header>
    
    <main class="container mx-auto p-6 max-w-4xl">
        <div class="bg-white rounded-lg shadow p-8 mb-6">
            <div class="text-center border-b pb-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-800">SURAT RESMI</h1>
                <p class="text-lg text-gray-600 mt-2"><?php echo htmlspecialchars($surat['nama_jenis']); ?></p>
            </div>
            
            <div class="flex justify-between items-start mb-6">
                <div>
                    <p class="text-sm text-gray-600">Nomor: <strong><?php echo htmlspecialchars($surat['nomor_surat']); ?></strong></p>
                    <p class="text-sm text-gray-600">Lampiran: -</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-600">Jakarta, <?php echo date('d F Y', strtotime($surat['tanggal'])); ?></p>
                </div>
            </div>
            
            <div class="mb-6">
                <p class="text-sm font-semibold text-gray-700">Perihal: <?php echo htmlspecialchars($surat['nama_jenis']); ?></p>
            </div>
            
            <div class="mb-8">
                <p class="text-justify leading-relaxed text-gray-800">
                    <?php 
                    $isi_paragraphs = explode("\n", $surat['isi']);
                    foreach ($isi_paragraphs as $paragraph) {
                        if (trim($paragraph)) {
                            echo "<p class='mb-4'>" . nl2br(htmlspecialchars(trim($paragraph))) . "</p>";
                        }
                    }
                    ?>
                </p>
            </div>
            
            <div class="flex justify-end">
                <div class="text-right w-48">
                    <p class="text-sm text-gray-600 mb-8"><?php echo htmlspecialchars($surat['jenis_deskripsi']); ?></p>
                    <div class="border-t pt-4">
                        <p class="font-semibold"><?php echo htmlspecialchars($surat['pegawai_nama']); ?></p>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($surat['jabatan']); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6 no-print">
            <h3 class="text-xl font-semibold mb-4">Informasi Detail</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p><strong>Pengirim:</strong> <?php echo htmlspecialchars($surat['pegawai_nama']); ?></p>
                    <p><strong>Jabatan:</strong> <?php echo htmlspecialchars($surat['jabatan']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($surat['email']); ?></p>
                </div>
                <div>
                    <p><strong>Jenis Surat:</strong> <?php echo htmlspecialchars($surat['nama_jenis']); ?></p>
                    <p><strong>Deskripsi Jenis:</strong> <?php echo htmlspecialchars($surat['jenis_deskripsi']); ?></p>
                    <p><strong>Tanggal Dibuat:</strong> <?php echo date('d-m-Y H:i', strtotime($surat['tanggal'])); ?></p>
                </div>
            </div>
            
            <div class="mt-4 flex space-x-2">
                <a href="edit_surat.php?id=<?php echo $surat['id']; ?>" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                    Edit Surat
                </a>
                <a href="delete_surat.php?id=<?php echo $surat['id']; ?>" 
                   onclick="return confirm('Yakin hapus surat ini?')" 
                   class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                    Hapus
                </a>
                <button onclick="window.print()" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Cetak Surat
                </button>
            </div>
        </div>
    </main>
    
    <script>
        window.addEventListener('beforeprint', function() {
            document.querySelector('header').style.display = 'none';
        });
        
        window.addEventListener('afterprint', function() {
            document.querySelector('header').style.display = 'block';
        });
    </script>
</body>
</html>