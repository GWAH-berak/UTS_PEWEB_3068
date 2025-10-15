<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Surat - Dashboard Utama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .animate-blur {
            animation: blur 10s ease-in-out infinite;
        }
        @keyframes blur {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 0.3; }
        }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <nav class="bg-gray-800/80 backdrop-blur-md fixed w-full z-50 border-b border-gray-700">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <i class="fas fa-file-alt text-blue-400 text-2xl mr-3"></i>
                    <h1 class="text-xl font-bold">Sistem Manajemen Surat</h1>
                </div>
                <div class="md:hidden">
                    <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg">
                        <i class="fas fa-sign-in-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-bg min-h-screen flex items-center relative overflow-hidden pt-20">
        <div class="absolute inset-0">
            <div class="absolute top-20 left-20 w-72 h-72 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blur"></div>
            <div class="absolute top-40 right-20 w-72 h-72 bg-pink-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-yellow-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse delay-1000"></div>
        </div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="animate-float">
                    <h2 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                        Kelola <span class="text-yellow-300">Surat</span><br>
                        <span class="text-3xl md:text-4xl">Digital Anda</span>
                    </h2>
                    <p class="text-xl text-blue-100 mb-8 max-w-lg">
                        Sistem manajemen surat terintegrasi dengan fitur CRUD lengkap, format resmi, dan cetak otomatis. 
                        Efisien, profesional, dan mudah digunakan.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="dashboard.php" class="bg-white text-gray-900 px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition transform hover:scale-105 shadow-xl">
                            <i class="fas fa-rocket mr-2"></i> Mulai Kelola Surat
                        </a>
                        <a href="#fitur" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-gray-900 transition">
                            <i class="fas fa-play-circle mr-2"></i> Fitur Lengkap
                        </a>
                    </div>
                    <div class="mt-8 flex items-center text-blue-100">
                        <i class="fas fa-check-circle text-green-400 mr-2"></i>
                        <span class="text-sm">Welcome</span>
                    </div>
                </div>
                <div class="relative">
                    <div class="glass-effect rounded-3xl p-8">
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-blue-500/20 p-4 rounded-xl text-center hover:bg-blue-500/30 transition">
                                <i class="fas fa-file-signature text-2xl mb-2 text-blue-300"></i>
                                <div class="font-semibold">Surat</div>
                                <div class="text-xs text-blue-200">CRUD Lengkap</div>
                            </div>
                            <div class="bg-green-500/20 p-4 rounded-xl text-center hover:bg-green-500/30 transition">
                                <i class="fas fa-users text-2xl mb-2 text-green-300"></i>
                                <div class="font-semibold">Pegawai</div>
                                <div class="text-xs text-green-200">100+ Data</div>
                            </div>
                            <div class="bg-purple-500/20 p-4 rounded-xl text-center hover:bg-purple-500/30 transition">
                                <i class="fas fa-tags text-2xl mb-2 text-purple-300"></i>
                                <div class="font-semibold">Jenis</div>
                                <div class="text-xs text-purple-200">15+ Kategori</div>
                            </div>
                            <div class="bg-yellow-500/20 p-4 rounded-xl text-center hover:bg-yellow-500/30 transition">
                                <i class="fas fa-print text-2xl mb-2 text-yellow-300"></i>
                                <div class="font-semibold">Cetak</div>
                                <div class="text-xs text-yellow-200">PDF Ready</div>
                            </div>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-6 text-center">
                            <i class="fas fa-chart-line text-3xl text-white mb-2"></i>
                            <div class="font-bold text-lg">Dashboard Profesional</div>
                            <div class="text-sm text-gray-300">Real-time Analytics</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-20 bg-gray-800/50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h3 class="text-4xl font-bold mb-4">Fitur Unggulan Sistem</h3>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Kelola semua aspek surat resmi dengan sistem terintegrasi yang powerful dan user-friendly
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-700/50 backdrop-blur-md rounded-2xl p-8 text-center hover:bg-gray-700/70 transition-all duration-300 group">
                    <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-file-alt text-2xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-semibold mb-4">Manajemen Surat</h4>
                    <p class="text-gray-300 mb-6">Buat, edit, lihat detail, dan hapus surat dengan format resmi yang standar.</p>
                    <ul class="space-y-2 text-left">
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Full CRUD Operations</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Format Surat Resmi</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Preview & Print Ready</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Arsip Digital</li>
                    </ul>
                </div>
                
                <div class="bg-gray-700/50 backdrop-blur-md rounded-2xl p-8 text-center hover:bg-gray-700/70 transition-all duration-300 group">
                    <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-users-cog text-2xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-semibold mb-4">Database Pegawai</h4>
                    <p class="text-gray-300 mb-6">Kelola data pegawai lengkap dengan jabatan dan informasi kontak terintegrasi.</p>
                    <ul class="space-y-2 text-left">
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>CRUD Pegawai Lengkap</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Integrasi dengan Surat</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Validasi & Duplikasi Check</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Search & Filter</li>
                    </ul>
                </div>
                
                <div class="bg-gray-700/50 backdrop-blur-md rounded-2xl p-8 text-center hover:bg-gray-700/70 transition-all duration-300 group">
                    <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-layer-group text-2xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-semibold mb-4">Jenis & Template</h4>
                    <p class="text-gray-300 mb-6">Kategorikan surat dengan jenis yang fleksibel dan template otomatis.</p>
                    <ul class="space-y-2 text-left">
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Custom Jenis Surat</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Deskripsi Detail</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Template Otomatis</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-400 mr-3"></i>Foreign Key Relations</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="stats" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-12">Statistik Sistem</h3>
            <div class="grid md:grid-cols-4 gap-8 text-center">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 hover:bg-white/20 transition">
                    <i class="fas fa-file-contract text-4xl text-blue-400 mb-4"></i>
                    <div class="text-4xl font-bold text-yellow-400">1.000+</div>
                    <div class="text-gray-300">Surat Tersimpan</div>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 hover:bg-white/20 transition">
                    <i class="fas fa-user-tie text-4xl text-green-400 mb-4"></i>
                    <div class="text-4xl font-bold text-yellow-400">50+</div>
                    <div class="text-gray-300">Pegawai Terdaftar</div>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 hover:bg-white/20 transition">
                    <i class="fas fa-tag text-4xl text-purple-400 mb-4"></i>
                    <div class="text-4xl font-bold text-yellow-400">15+</div>
                    <div class="text-gray-300">Jenis Surat</div>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 hover:bg-white/20 transition">
                    <i class="fas fa-print text-4xl text-orange-400 mb-4"></i>
                    <div class="text-4xl font-bold text-yellow-400">500+</div>
                    <div class="text-gray-300">Surat Dicetak</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 border-t border-gray-800 py-12">
        <div class="container mx-auto px-6 text-center">
            <div class="flex justify-center items-center mb-6">
                <i class="fas fa-file-alt text-blue-400 text-3xl mr-3"></i>
                <span class="text-xl font-semibold">Sistem Manajemen Surat</span>
            </div>
            <div class="flex justify-center space-x-6 text-gray-400 text-sm">
                <span>© 2025 </span>
                <span>•</span>
                <span>Rafi Maulana Fauzi</span>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-bg');
            if (hero) {
                hero.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.group').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>