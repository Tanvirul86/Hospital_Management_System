-- Hospital Management System Database Schema
-- Create database and tables

CREATE DATABASE IF NOT EXISTS hospital_management;
USE hospital_management;

-- User table
CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('admin', 'doctor', 'patient') NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Doctor table
CREATE TABLE IF NOT EXISTS doctor (
    user_id INT PRIMARY KEY,
    doctor_ref VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    specialization VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    verified_by_admin TINYINT(1) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE,
    INDEX idx_verified (verified_by_admin),
    INDEX idx_specialization (specialization)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Patient table
CREATE TABLE IF NOT EXISTS patient (
    user_id INT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    dob DATE NOT NULL,
    contact VARCHAR(20) NOT NULL,
    address TEXT,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Appointment table
CREATE TABLE IF NOT EXISTS appointment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    requested_datetime DATETIME NOT NULL,
    scheduled_datetime DATETIME NULL,
    status ENUM('Pending', 'Accepted', 'Rejected', 'Completed') DEFAULT 'Pending',
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patient(user_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctor(user_id) ON DELETE CASCADE,
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_status (status),
    INDEX idx_scheduled (scheduled_datetime)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Prescription table
CREATE TABLE IF NOT EXISTS prescription (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NULL,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    type ENUM('online', 'offline') NOT NULL,
    notes TEXT,
    pdf_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointment(id) ON DELETE SET NULL,
    FOREIGN KEY (patient_id) REFERENCES patient(user_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctor(user_id) ON DELETE CASCADE,
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_appointment (appointment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Medicine table
CREATE TABLE IF NOT EXISTS medicine (
    medicine_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    generic_name VARCHAR(255) NOT NULL,
    description TEXT,
    INDEX idx_name (name),
    INDEX idx_generic (generic_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- PrescriptionItem table
CREATE TABLE IF NOT EXISTS prescription_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prescription_id INT NOT NULL,
    medicine_id INT NOT NULL,
    dosage VARCHAR(100) NOT NULL,
    frequency VARCHAR(100) NOT NULL,
    duration_days INT NOT NULL,
    notes TEXT,
    FOREIGN KEY (prescription_id) REFERENCES prescription(id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_id) REFERENCES medicine(medicine_id) ON DELETE CASCADE,
    INDEX idx_prescription (prescription_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shop table
CREATE TABLE IF NOT EXISTS shop (
    shop_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    contact VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ShopInventory table
CREATE TABLE IF NOT EXISTS shop_inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    medicine_id INT NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (shop_id) REFERENCES shop(shop_id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_id) REFERENCES medicine(medicine_id) ON DELETE CASCADE,
    UNIQUE KEY unique_shop_medicine (shop_id, medicine_id),
    INDEX idx_shop (shop_id),
    INDEX idx_medicine (medicine_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order table
CREATE TABLE IF NOT EXISTS `order` (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    shop_id INT NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Dispatched', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    total_amount DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patient(user_id) ON DELETE CASCADE,
    FOREIGN KEY (shop_id) REFERENCES shop(shop_id) ON DELETE CASCADE,
    INDEX idx_patient (patient_id),
    INDEX idx_shop (shop_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- OrderItem table
CREATE TABLE IF NOT EXISTS order_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    medicine_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES `order`(order_id) ON DELETE CASCADE,
    FOREIGN KEY (medicine_id) REFERENCES medicine(medicine_id) ON DELETE CASCADE,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- LabReport table
CREATE TABLE IF NOT EXISTS lab_report (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    uploaded_by_admin_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    report_type VARCHAR(100) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patient(user_id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by_admin_id) REFERENCES user(id) ON DELETE CASCADE,
    INDEX idx_patient (patient_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notification table
CREATE TABLE IF NOT EXISTS notification (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    related_type VARCHAR(50) NULL,
    related_id INT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ambulance table
CREATE TABLE IF NOT EXISTS ambulance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ambulance_number VARCHAR(50) UNIQUE NOT NULL,
    registration_number VARCHAR(50) UNIQUE NOT NULL,
    status ENUM('Available', 'Busy', 'Maintenance') DEFAULT 'Available',
    equipment TEXT NULL,
    capacity INT DEFAULT 2,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_number (ambulance_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ambulance Driver table
CREATE TABLE IF NOT EXISTS ambulance_driver (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    license_number VARCHAR(50) UNIQUE NOT NULL,
    ambulance_id INT NULL,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ambulance_id) REFERENCES ambulance(id) ON DELETE SET NULL,
    INDEX idx_available (is_available),
    INDEX idx_ambulance (ambulance_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ambulance Request table
CREATE TABLE IF NOT EXISTS ambulance_request (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    ambulance_id INT NULL,
    driver_id INT NULL,
    pickup_location VARCHAR(500) NOT NULL,
    destination_location VARCHAR(500) NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('Requested', 'Assigned', 'Dispatched', 'In_Transit', 'Arrived', 'Completed', 'Cancelled') DEFAULT 'Requested',
    priority ENUM('Normal', 'Urgent', 'Emergency') DEFAULT 'Normal',
    pickup_time DATETIME NULL,
    completion_time DATETIME NULL,
    estimated_arrival_time DATETIME NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patient(user_id) ON DELETE CASCADE,
    FOREIGN KEY (ambulance_id) REFERENCES ambulance(id) ON DELETE SET NULL,
    FOREIGN KEY (driver_id) REFERENCES ambulance_driver(id) ON DELETE SET NULL,
    INDEX idx_patient (patient_id),
    INDEX idx_status (status),
    INDEX idx_ambulance (ambulance_id),
    INDEX idx_driver (driver_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (password: admin123)
-- Password hash generated using PHP password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO user (role, email, password_hash, is_active) 
VALUES ('admin', 'admin@hospital.com', '$2y$10$lFkLZFh4jv0lvTr/Eb7hLeFrzm69E3ql2WEUbRlRLKKNuNhM3h2gy', 1);

-- Note: If login doesn't work, run fix_admin_password.php from your browser

-- Insert some sample medicines
INSERT INTO medicine (name, generic_name, description) VALUES
('Paracetamol 500mg', 'Paracetamol', 'Pain reliever and fever reducer'),
('Amoxicillin 250mg', 'Amoxicillin', 'Antibiotic for bacterial infections'),
('Ibuprofen 400mg', 'Ibuprofen', 'Anti-inflammatory and pain reliever'),
('Omeprazole 20mg', 'Omeprazole', 'Reduces stomach acid production'),
('Cetirizine 10mg', 'Cetirizine', 'Antihistamine for allergies'),
('Metformin 500mg', 'Metformin', 'Diabetes medication'),
('Aspirin 75mg', 'Acetylsalicylic Acid', 'Blood thinner and pain reliever'),
('Azithromycin 500mg', 'Azithromycin', 'Antibiotic for various infections'),
('Pantoprazole 40mg', 'Pantoprazole', 'Proton pump inhibitor'),
('Losartan 50mg', 'Losartan', 'Blood pressure medication');

-- Insert sample ambulances
INSERT INTO ambulance (ambulance_number, registration_number, status, equipment, capacity) VALUES
('AMB-001', 'DH-01-AB-0001', 'Available', 'Oxygen, Stretcher, First Aid Kit, Defibrillator, Monitor', 2),
('AMB-002', 'DH-01-AB-0002', 'Available', 'Oxygen, Stretcher, First Aid Kit, Suction Device', 2),
('AMB-003', 'DH-01-AB-0003', 'Available', 'Oxygen, Stretcher, First Aid Kit, Defibrillator', 2);

-- Insert sample ambulance drivers
INSERT INTO ambulance_driver (name, phone, license_number, ambulance_id, is_available) VALUES
('Ahmed Khan', '01712345678', 'DL0012345', 1, 1),
('Karim Hassan', '01812345678', 'DL0012346', 2, 1),
('Fatima Ali', '01912345678', 'DL0012347', 3, 1),
('Rashed Ahmad', '01612345678', 'DL0012348', NULL, 1);
