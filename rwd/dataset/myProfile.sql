CREATE DATABASE IF NOT EXISTS myProfile;
USE myProfile;

CREATE TABLE level (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
);

CREATE TABLE studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    idlevel INT NOT NULL,
    keterangan TEXT,
    tahun_lulus YEAR,
    foto_sekolah VARCHAR(100),
    FOREIGN KEY (idlevel) REFERENCES level(id)
);

CREATE TABLE member (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
);

INSERT INTO member (fullname, username, password, role) VALUES
('Administrator', 'admin', SHA1(MD5('admin123')), 'admin'),
('User Biasa', 'user', SHA1(MD5('user123')), 'user');

INSERT INTO level (nama) VALUES ('TK'), ('SD'), ('SMP'), ('SMA'), ('S1');
