-- NextGen Shield Security Operations Monitoring System
-- MySQL 8+ schema (MVP)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS ngs_security_ops;
CREATE DATABASE ngs_security_ops CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ngs_security_ops;

-- ============================================
-- Core multi-tenant structure
-- ============================================

CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    contact_person VARCHAR(100),
    contact_phone VARCHAR(30),
    contact_email VARCHAR(100),
    address TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE sites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,           -- e.g. "Lyceum International School - Nugegoda"
    short_code VARCHAR(20),               -- e.g. "LNNB", "LFC"
    location VARCHAR(200),
    notes TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Users & Access
-- ============================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    role ENUM('officer','supervisor','chairman','deputy_manager','hr_manager','admin','client_viewer','management') NOT NULL DEFAULT 'officer',
    phone VARCHAR(30),
    email VARCHAR(100),
    default_site_id INT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    FOREIGN KEY (default_site_id) REFERENCES sites(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Simple assignment: officers/supervisors can be limited to specific sites
CREATE TABLE user_sites (
    user_id INT NOT NULL,
    site_id INT NOT NULL,
    PRIMARY KEY (user_id, site_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Daily Occurrence Register (digitized)
-- ============================================

CREATE TABLE daily_occurrence_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_id INT NOT NULL,
    officer_user_id INT NOT NULL,
    log_date DATE NOT NULL,
    shift ENUM('morning','evening','night','day') NOT NULL DEFAULT 'day',
    weather VARCHAR(50),
    observations TEXT NOT NULL,               -- Main free-text or structured notes
    has_incident TINYINT(1) DEFAULT 0,
    incident_summary VARCHAR(500),            -- Quick flag details
    signed_off TINYINT(1) DEFAULT 0,
    signed_off_at TIMESTAMP NULL,
    signed_by_user_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(id),
    FOREIGN KEY (officer_user_id) REFERENCES users(id),
    FOREIGN KEY (signed_by_user_id) REFERENCES users(id),
    INDEX idx_site_date (site_id, log_date),
    INDEX idx_has_incident (has_incident)
) ENGINE=InnoDB;

-- ============================================
-- Mail & Parcel Register (combined for MVP)
-- ============================================

CREATE TABLE mail_parcel_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_id INT NOT NULL,
    logged_by_user_id INT NOT NULL,
    log_type ENUM('mail','parcel') NOT NULL DEFAULT 'mail',
    direction ENUM('in','out') NOT NULL DEFAULT 'in',
    serial_number VARCHAR(30),                 -- e.g. 2025-06-0001 (app can help generate)
    log_datetime DATETIME NOT NULL,
    sender_recipient VARCHAR(150) NOT NULL,
    contact_phone VARCHAR(30),
    description TEXT,
    tracking_number VARCHAR(60),
    security_check VARCHAR(100),               -- e.g. "Cleared", "Opened - OK", "Flagged"
    security_notes TEXT,
    disposition VARCHAR(100),                  -- delivered / collected / held / returned
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(id),
    FOREIGN KEY (logged_by_user_id) REFERENCES users(id),
    INDEX idx_site_type (site_id, log_type, log_datetime)
) ENGINE=InnoDB;

-- ============================================
-- Attachments (photos, scanned docs, PDFs)
-- Shared by both log types
-- ============================================

CREATE TABLE attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    related_type ENUM('daily_occurrence','mail_parcel') NOT NULL,
    related_id INT NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    stored_filename VARCHAR(255) NOT NULL,
    mime_type VARCHAR(100),
    file_size INT,
    file_path VARCHAR(500) NOT NULL,          -- relative to uploads/
    uploaded_by_user_id INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Note: We use related_type + related_id for polymorphism (simple, no extra joins for MVP)

-- ============================================
-- Complaints (visible to all management)
-- ============================================

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_id INT NOT NULL,
    reported_by_user_id INT NULL,               -- internal reporter (officer/supervisor)
    complainant_name VARCHAR(120) NOT NULL,     -- who complained (staff, visitor, client, anonymous)
    complainant_phone VARCHAR(30),
    complainant_email VARCHAR(100),
    complaint_date DATE NOT NULL,
    category VARCHAR(80),                       -- e.g. Guard Behaviour, Theft, Delay, Facility, Other
    description TEXT NOT NULL,
    priority ENUM('low','medium','high','critical') DEFAULT 'medium',
    status ENUM('open','investigating','resolved','closed') DEFAULT 'open',
    assigned_to_user_id INT NULL,
    resolution_notes TEXT,
    resolved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(id),
    FOREIGN KEY (reported_by_user_id) REFERENCES users(id),
    FOREIGN KEY (assigned_to_user_id) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_site (site_id)
) ENGINE=InnoDB;

-- ============================================
-- Basic audit / activity log (optional expansion)
-- ============================================

CREATE TABLE activity_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,             -- create_log, sign_off, upload_attachment, etc.
    entity_type VARCHAR(50),
    entity_id INT,
    site_id INT,
    details JSON,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id, created_at)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- End of schema
