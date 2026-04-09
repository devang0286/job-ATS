-- ============================================================
-- JAT System - Job Application Tracking System
-- Database: jat_system
-- ============================================================

CREATE DATABASE IF NOT EXISTS jat_system;
USE jat_system;

-- --------------------------------------------------------
-- Table: users
-- Stores job seekers, company accounts, and admin
-- role: 'user' | 'company' | 'admin'
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'company', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table: jobs
-- Stores job/internship listings posted by companies
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    company_id INT NOT NULL,
    company_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('Full-Time', 'Part-Time', 'Internship', 'Remote') NOT NULL DEFAULT 'Full-Time',
    location VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES users(id) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Table: applications
-- Stores job applications submitted by users
-- status: Applied > Under Review > Interview > Selected / Rejected
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_id INT NOT NULL,
    status ENUM('Applied', 'Under Review', 'Interview', 'Selected', 'Rejected') NOT NULL DEFAULT 'Applied',
    resume_path VARCHAR(255) NULL,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (user_id, job_id)
);

-- --------------------------------------------------------
-- Default Admin Account
-- Email: admin@jat.com | Password: admin123 (plaintext)
-- --------------------------------------------------------
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@jat.com', 'admin123', 'admin');
