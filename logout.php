<?php
session_start();
include 'config.php';

if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    session_destroy();
    header("Location: index.php?msg=Anda berhasil logout");
    exit;
}

if (isset($_SESSION['admin_logged_in'])) {
    $username = $_SESSION['admin_username'] ?? 'Admin';
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Konfirmasi Logout</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <style>
            body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        </style>
    </head>
    <body class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Konfirmasi Logout</h2>
                <p class="text-gray-600">Apakah Anda yakin ingin logout?</p>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <p class="text-sm text-gray-700">
                    <strong>Akun:</strong> <span class="font-semibold"><?php echo htmlspecialchars($username); ?></span><br>
                    <strong>Sesi:</strong> Akan diakhiri dan Anda akan kembali ke halaman beranda
                </p>
            </div>
            
            <div class="flex space-x-4">
                <a href="?confirm=yes" 
                   class="flex-1 bg-red-600 text-white py-3 px-6 rounded-lg hover:bg-red-700 flex items-center justify-center font-semibold transition">
                    <i class="fas fa-sign-out-alt mr-2"></i>
                    Ya, Logout
                </a>
                <a href="dashboard.php" 
                   class="flex-1 bg-gray-500 text-white py-3 px-6 rounded-lg hover:bg-gray-600 flex items-center justify-center font-semibold transition">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
            </div>
            
        </div>
    </body>
    </html>
    <?php
    exit;
}
session_destroy();
header("Location: index.php");
exit;
?>