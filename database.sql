-- =======================================================
-- SIWES E-LOGBOOK WEB-BASED SYSTEM DATABASE STRUCTURE
-- Developed by: Ibrahim Yusuf
-- Database: siwes_logbook
-- Created: 2025-10-22
-- =======================================================

CREATE DATABASE IF NOT EXISTS siwes_logbook;
USE siwes_logbook;

-- =======================================================
-- 1. USERS TABLE
-- =======================================================
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(150) NOT NULL,
  email VARCHAR(150) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','industry_supervisor','institution_supervisor','admin') NOT NULL,
  phone VARCHAR(20),
  department_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 2. DEPARTMENTS TABLE
-- =======================================================
CREATE TABLE departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 3. STUDENTS TABLE
-- =======================================================
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  matric_no VARCHAR(50) UNIQUE NOT NULL,
  course_of_study VARCHAR(100),
  level VARCHAR(20),
  company_name VARCHAR(150),
  company_address TEXT,
  start_date DATE,
  end_date DATE,
  status ENUM('active','completed','pending') DEFAULT 'active',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 4. SUPERVISORS TABLE
-- =======================================================
CREATE TABLE supervisors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  type ENUM('industry','institution') NOT NULL,
  company_name VARCHAR(150),
  designation VARCHAR(100),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 5. LOGBOOK ENTRIES TABLE
-- =======================================================
CREATE TABLE logbook_entries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  week_no INT NOT NULL,
  activity_date DATE NOT NULL,
  activity_title VARCHAR(255) NOT NULL,
  activity_description TEXT NOT NULL,
  attachment VARCHAR(255),
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  supervisor_comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 6. EVALUATIONS TABLE
-- =======================================================
CREATE TABLE evaluations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  supervisor_id INT NOT NULL,
  week_no INT NOT NULL,
  performance_score INT CHECK (performance_score BETWEEN 0 AND 100),
  remarks TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (supervisor_id) REFERENCES supervisors(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 7. NOTIFICATIONS TABLE
-- =======================================================
CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  type ENUM('info','alert','warning') DEFAULT 'info',
  status ENUM('read','unread') DEFAULT 'unread',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 8. SESSIONS TABLE
-- =======================================================
CREATE TABLE sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_name VARCHAR(20) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  is_active BOOLEAN DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 9. ASSIGNMENTS TABLE (For linking students to supervisors)
-- =======================================================
CREATE TABLE assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  industry_supervisor_id INT NOT NULL,
  institution_supervisor_id INT NOT NULL,
  session_id INT NOT NULL,
  assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (industry_supervisor_id) REFERENCES supervisors(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (institution_supervisor_id) REFERENCES supervisors(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 10. REPORTS TABLE (For auto-generated summaries or final submissions)
-- =======================================================
CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  session_id INT NOT NULL,
  report_title VARCHAR(255),
  report_summary TEXT,
  file_path VARCHAR(255),
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- 11. ADMIN LOGS TABLE (Optional for audit trail)
-- =======================================================
CREATE TABLE admin_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  action VARCHAR(255) NOT NULL,
  ip_address VARCHAR(50),
  log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================================================
-- INSERT DEFAULT DATA
-- =======================================================

-- Default Admin Account
INSERT INTO users (fullname, email, password, role, phone)
VALUES ('System Administrator', 'admin@siwes.com', MD5('admin123'), 'admin', '08000000000');

-- Default Department
INSERT INTO departments (department_name) VALUES ('Computer Science');

-- Default Academic Session
INSERT INTO sessions (session_name, start_date, end_date, is_active)
VALUES ('2025/2026', '2025-03-01', '2026-02-28', 1);

-- =======================================================
-- END OF DATABASE SCHEMA
-- =======================================================
