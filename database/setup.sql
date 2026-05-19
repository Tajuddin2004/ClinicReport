-- ============================================================
-- Clinic Report Management System - Complete Database Setup
-- Run this file in phpMyAdmin to recreate the database
-- ============================================================

-- Drop and recreate database
DROP DATABASE IF EXISTS clinic_report;
CREATE DATABASE clinic_report CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinic_report;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'receptionist', 'technician', 'doctor') NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: patients
-- ============================================================
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    care_of VARCHAR(255),
    age INT NOT NULL,
    gender ENUM('male', 'female', 'other'),
    address TEXT,
    mobile VARCHAR(20),
    email VARCHAR(255),
    referred_by VARCHAR(255),
    registration_date DATE NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: test_templates
-- ============================================================
CREATE TABLE test_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    test_name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: test_parameters
-- ============================================================
CREATE TABLE test_parameters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    test_template_id INT NOT NULL,
    parameter_name VARCHAR(255) NOT NULL,
    normal_range VARCHAR(255),
    unit VARCHAR(50),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (test_template_id) REFERENCES test_templates(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: reports (includes sample_collection_date, sample_type, referred_by)
-- ============================================================
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_number VARCHAR(50) UNIQUE NOT NULL,
    patient_id INT NOT NULL,
    test_template_id INT NOT NULL,
    referred_by VARCHAR(255),
    sample_collection_date DATE,
    sample_type VARCHAR(100),
    status ENUM('draft', 'approved', 'finalized') DEFAULT 'draft',
    remarks TEXT,
    total_amount DECIMAL(10, 2) NOT NULL,
    discount DECIMAL(10, 2) DEFAULT 0,
    final_amount DECIMAL(10, 2) NOT NULL,
    payment_status ENUM('paid', 'unpaid') DEFAULT 'unpaid',
    payment_method ENUM('cash', 'online', 'upi', 'card'),
    receipt_number VARCHAR(50),
    created_by INT,
    approved_by INT,
    approved_at TIMESTAMP NULL,
    finalized_at TIMESTAMP NULL,
    pdf_path VARCHAR(255),
    qr_code_path VARCHAR(255),
    verification_token VARCHAR(255) UNIQUE,
    email_sent_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (test_template_id) REFERENCES test_templates(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: report_results
-- ============================================================
CREATE TABLE report_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    test_parameter_id INT NOT NULL,
    result_value VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (test_parameter_id) REFERENCES test_parameters(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: expenses
-- ============================================================
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    amount DECIMAL(10, 2) NOT NULL,
    expense_date DATE NOT NULL,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: audit_logs
-- ============================================================
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    model_type VARCHAR(100),
    model_id INT,
    old_values TEXT,
    new_values TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- DEFAULT DATA: Users
-- All passwords are: admin123
-- ============================================================
INSERT INTO users (name, email, password, role) VALUES
('Admin User',        'admin@clinic.com',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Dr. P. Mandal',     'doctor@clinic.com',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor'),
('Receptionist',      'receptionist@clinic.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'receptionist'),
('Lab Technician',    'technician@clinic.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'technician');

-- ============================================================
-- DEFAULT DATA: Test Templates
-- ============================================================
INSERT INTO test_templates (test_name, price) VALUES
('Complete Blood Count (CBC)',   500.00),
('Lipid Profile',                800.00),
('Liver Function Test (LFT)',    600.00),
('Kidney Function Test (KFT)',   550.00),
('Blood Sugar (Fasting)',        150.00),
('Thyroid Profile (T3/T4/TSH)', 900.00),
('Urine Routine Examination',   200.00),
('HbA1c',                       350.00);

-- ============================================================
-- DEFAULT DATA: Test Parameters
-- ============================================================

-- CBC Parameters (template_id = 1)
INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) VALUES
(1, 'Hemoglobin',    '13.0 - 17.0',      'g/dL',    1),
(1, 'RBC Count',     '4.5 - 5.5',        'mill/cmm', 2),
(1, 'WBC Count',     '4000 - 11000',     '/cmm',    3),
(1, 'Platelets',     '150000 - 450000',  '/cmm',    4),
(1, 'Hematocrit',    '40 - 50',          '%',       5),
(1, 'MCV',           '80 - 96',          'fL',      6),
(1, 'MCH',           '27 - 32',          'pg',      7),
(1, 'MCHC',          '32 - 36',          'g/dL',    8),
(1, 'Neutrophils',   '40 - 70',          '%',       9),
(1, 'Lymphocytes',   '20 - 40',          '%',       10),
(1, 'Monocytes',     '2 - 10',           '%',       11),
(1, 'Eosinophils',   '1 - 6',            '%',       12);

-- Lipid Profile (template_id = 2)
INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) VALUES
(2, 'Total Cholesterol', '< 200',  'mg/dL', 1),
(2, 'Triglycerides',     '< 150',  'mg/dL', 2),
(2, 'HDL Cholesterol',   '> 40',   'mg/dL', 3),
(2, 'LDL Cholesterol',   '< 100',  'mg/dL', 4),
(2, 'VLDL Cholesterol',  '< 30',   'mg/dL', 5);

-- LFT (template_id = 3)
INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) VALUES
(3, 'Total Bilirubin',   '0.2 - 1.2',  'mg/dL',  1),
(3, 'Direct Bilirubin',  '0.0 - 0.3',  'mg/dL',  2),
(3, 'SGOT (AST)',        '10 - 40',    'U/L',     3),
(3, 'SGPT (ALT)',        '7 - 56',     'U/L',     4),
(3, 'Alkaline Phosphatase', '44 - 147','U/L',     5),
(3, 'Total Protein',     '6.3 - 8.2',  'g/dL',   6),
(3, 'Albumin',           '3.5 - 5.0',  'g/dL',   7);

-- KFT (template_id = 4)
INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) VALUES
(4, 'Blood Urea',        '15 - 45',    'mg/dL',   1),
(4, 'Serum Creatinine',  '0.7 - 1.3',  'mg/dL',   2),
(4, 'Uric Acid',         '3.5 - 7.2',  'mg/dL',   3),
(4, 'Sodium',            '135 - 145',  'mEq/L',   4),
(4, 'Potassium',         '3.5 - 5.0',  'mEq/L',   5),
(4, 'Chloride',          '98 - 107',   'mEq/L',   6);

-- Blood Sugar (template_id = 5)
INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) VALUES
(5, 'Fasting Blood Sugar', '70 - 100', 'mg/dL', 1);

-- Thyroid Profile (template_id = 6)
INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) VALUES
(6, 'T3 (Triiodothyronine)', '60 - 200',    'ng/dL',  1),
(6, 'T4 (Thyroxine)',         '4.5 - 12.5',  'mcg/dL', 2),
(6, 'TSH',                    '0.5 - 5.0',   'mIU/L',  3);

-- Urine Routine (template_id = 7)
INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) VALUES
(7, 'Colour',       'Light Yellow', '',      1),
(7, 'Appearance',   'Clear',        '',      2),
(7, 'pH',           '4.5 - 8.0',    '',      3),
(7, 'Specific Gravity', '1.005 - 1.030', '', 4),
(7, 'Protein',      'Negative',     '',      5),
(7, 'Glucose',      'Negative',     '',      6),
(7, 'RBC',          '0 - 2',        '/HPF',  7),
(7, 'WBC/Pus Cells','0 - 5',        '/HPF',  8);

-- HbA1c (template_id = 8)
INSERT INTO test_parameters (test_template_id, parameter_name, normal_range, unit, display_order) VALUES
(8, 'HbA1c',            '< 5.7',  '%',      1),
(8, 'Estimated Average Glucose', '< 117', 'mg/dL', 2);

-- ============================================================
-- SETUP COMPLETE
-- ============================================================
