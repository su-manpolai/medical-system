CREATE DATABASE IF NOT EXISTS medical_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medical_management;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS admissions;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS patients;
SET FOREIGN_KEY_CHECKS=1;
 
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL UNIQUE,
    age TINYINT UNSIGNED NOT NULL,
    email VARCHAR(120) NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    qualification VARCHAR(120) NOT NULL,
    experience_years TINYINT UNSIGNED NOT NULL DEFAULT 0,
    consultation_fee DECIMAL(10,2) NOT NULL DEFAULT 300.00,
    available_days VARCHAR(120) NOT NULL DEFAULT 'Mon-Sat',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
 
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    time_slot VARCHAR(30) NOT NULL,
    reason VARCHAR(255) NULL,
    status ENUM('Pending','Confirmed','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointment_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_appointment_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE RESTRICT,
    INDEX idx_doctor_schedule (doctor_id, appointment_date, time_slot, status)
) ENGINE=InnoDB;

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(20) NOT NULL,
    room_type ENUM('General','Semi-Private','Private','ICU') NOT NULL DEFAULT 'General',
    bed_number VARCHAR(20) NOT NULL,
    daily_charge DECIMAL(10,2) NOT NULL DEFAULT 1000.00,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY unique_bed (room_number, bed_number)
) ENGINE=InnoDB;

CREATE TABLE admissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    room_id INT NOT NULL,
    admission_date DATE NOT NULL,
    discharge_date DATE NULL,
    status ENUM('Admitted','Discharged') NOT NULL DEFAULT 'Admitted',
    CONSTRAINT fk_admission_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_admission_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE RESTRICT,
    INDEX idx_admission_room (room_id, status)
) ENGINE=InnoDB;

INSERT INTO doctors (full_name, specialty, qualification, experience_years, consultation_fee, available_days) VALUES
('Dr. Ananya Sharma','Cardiologist','MBBS, MD (Cardiology)',12,700,'Mon-Fri'),
('Dr. Rahul Das','General Physician','MBBS, MD (Medicine)',8,400,'Mon-Sat'),
('Dr. Priya Mohanty','Dermatologist','MBBS, MD (Dermatology)',7,500,'Mon-Sat'),
('Dr. Arjun Patnaik','Orthopedic','MBBS, MS (Orthopedics)',10,600,'Tue-Sat'),
('Dr. Sneha Rao','Pediatrician','MBBS, DCH',9,450,'Mon-Fri');

INSERT INTO rooms (room_number, room_type, bed_number, daily_charge) VALUES
('101','General','A',800),('101','General','B',800),
('102','General','A',800),('102','General','B',800),
('201','Semi-Private','A',1500),('201','Semi-Private','B',1500),
('202','Private','A',2500),('301','ICU','A',5000);

-- Demo admin account. Password: Admin@123
-- This row is stored in patients so the same secure password verification can be used.
INSERT INTO patients (full_name, mobile, age, email, password_hash)
VALUES ('System Administrator','9999999999',30,'admin@medicare.local',
'$2y$12$pta5Ikw1NPOAQYjp.fVY3.blZnXYHE1uRTDMw/dRFJHQirKsUv306');
