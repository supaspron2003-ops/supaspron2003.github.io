-- สร้างฐานข้อมูล
CREATE DATABASE IF NOT EXISTS office_vehicle;
USE office_vehicle;

-- ตารางเก็บข้อมูลรถ
CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    license_plate VARCHAR(50) NOT NULL
);

-- ข้อมูลรถตัวอย่าง
INSERT INTO vehicles (name, license_plate) VALUES
('รถตู้', 'นข-1234'),
('รถตู้', 'กข-5678'),
('รถกระบะ', 'ขค-9012'),
('รถบัส', 'ทบ-3344'),
('รถบรรทุกเล็ก', 'ศศ-7788');

-- ตารางเก็บการจอง
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(20),
    citizen_id VARCHAR(13),
    vehicle_id INT,
    date DATE,
    start_time TIME,
    end_time TIME,
    return_date DATE,
    status ENUM('รออนุมัติ','อนุมัติแล้ว','ยกเลิก','คืนแล้ว') DEFAULT 'รออนุมัติ',
    FOREIGN KEY(vehicle_id) REFERENCES vehicles(id)
);
