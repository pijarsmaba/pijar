CREATE DATABASE db_sekolah;
USE db_sekolah;

CREATE TABLE pengaturan (
id INT AUTO_INCREMENT PRIMARY KEY,
nama_sekolah VARCHAR(100),
alamat TEXT,
email VARCHAR(100),
telepon VARCHAR(20),
tahun_ajaran VARCHAR(20)
);

CREATE TABLE admin (
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(100),
email VARCHAR(100),
hp VARCHAR(20),
alamat TEXT,
password VARCHAR(100)
);

INSERT INTO admin (nama,email,hp,alamat,password)
VALUES ('Admin','admin@email.com','08123456789','Alamat Admin','admin123');
