CREATE DATABASE IF NOT EXISTS student_crud
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE student_crud;

CREATE TABLE IF NOT EXISTS student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR (150) NOT NULL UNIQUE, /*NOT NULL là không để trống, unique không được trùng*/
    phone VARCHAR (20),
    gender ENUM('Male','Female','other') DEFAULT 'other',
    major VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO student (name, email, phone,gender,major,address)
VALUES
('Nguyễn Thanh Nhàn','nhan@gmail.com','0853430787','Male','Software Engineer','Cà Mau'),
('Trần Văn B','b@gmail.com','0853437878','Female','Information systems','Đà Lạt'),
('Nguyễn Tiến C','c@gmail.com','0914214839','Female','Computer Science','Nha Trang');

