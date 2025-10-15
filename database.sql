 CREATE TABLE IF NOT EXISTS pegawai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS jenis_surat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

CREATE TABLE IF NOT EXISTS surat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_surat VARCHAR(50) NOT NULL,
    tanggal DATE NOT NULL,
    id_pegawai INT NOT NULL,
    id_jenis INT NOT NULL,
    isi TEXT NOT NULL,
    FOREIGN KEY (id_pegawai) REFERENCES pegawai(id),
    FOREIGN KEY (id_jenis) REFERENCES jenis_surat(id)
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, full_name) VALUES 
('admin', 'admin123', 'Administrator')
ON DUPLICATE KEY UPDATE password = 'admin123';

INSERT INTO pegawai (nama, jabatan, email) VALUES 
('Rafi', 'Manager', 'Rafi@gmail.com'),
('Nafisa', 'Staff Admin', 'pis@gmail.com'),
('Wildan', 'Kepala Bagian', 'wildan@gmail.com');

INSERT INTO jenis_surat (nama_jenis, deskripsi) VALUES 
('Surat Izin', 'Surat untuk izin cuti atau sakit'),
('Surat Tugas', 'Surat penugasan resmi'),
('Surat Edaran', 'Surat informasi kepada semua pihak');

INSERT INTO surat (nomor_surat, tanggal, id_pegawai, id_jenis, isi) VALUES 
('001/IZN/2025', '2025-10-01', 1, 1, 'Mohon izin cuti selama 3 hari...'),
('002/TGS/2025', '2025-10-02', 2, 2, 'Penugasan untuk mengikuti seminar...'),
('003/EDR/2025', '2025-10-03', 3, 3, 'Pemberitahuan kegiatan tahunan...');