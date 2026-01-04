# 🧾 SIWES E-Logbook Web-Based System

## 📘 Project Overview
The **SIWES E-Logbook Web-Based System** is a digital platform designed to manage and automate the **Student Industrial Work Experience Scheme (SIWES)** logbook process.  
It allows **students**, **supervisors**, and **coordinators** to record, monitor, and evaluate industrial training activities online.

Built with **PHP**, **MySQL**, **HTML**, **CSS**, **JavaScript**, and **Bootstrap**, the system supports multi-role authentication, automated report generation, supervisor evaluation, and optional **AI-assisted summaries**.

---

## 🎯 Core Objectives
- Automate the manual SIWES logbook recording process  
- Enable supervisors to approve and grade logs online  
- Provide coordinators with full monitoring and reporting tools  
- Enhance accuracy, accessibility, and accountability  
- Optionally use AI to summarize and analyze logs

---

## 👥 User Roles & Features

### 👨‍🎓 Student
- Register and log in to the system  
- Record daily or weekly activities  
- Upload evidence (PDF, images, DOC)  
- View supervisor comments and grades  
- Generate printable logbook PDF reports  
- (Optional) Use AI to format or summarize logs  

### 🧑‍🏭 Industry Supervisor
- View assigned students  
- Approve or reject logs  
- Comment and rate performance weekly  
- Generate evaluation reports  

### 👩‍🏫 Institution Supervisor
- View students under supervision  
- Verify student progress  
- Validate or reject logs  
- Provide final grading and remarks  

### 🧑‍💼 Admin / Coordinator
- Manage users (students, supervisors, coordinators)  
- Assign supervisors to students  
- Manage departments and sessions  
- Monitor analytics and reports  
- Export data to PDF/Excel  
- Send notifications and announcements  
- (Optional) AI monitoring for performance summaries  

---

## 🧩 System Modules

| Module | Description |
|--------|--------------|
| **Authentication** | Secure login, registration, password reset |
| **Student Module** | Add/view logs, upload attachments, track feedback |
| **Supervisor Module** | Approve logs, comment, grade |
| **Coordinator/Admin** | Manage users, sessions, departments, assignments |
| **Notifications** | In-app and email alerts |
| **Reports** | Generate PDF/Excel reports |
| **AI Integration (Optional)** | Log summarization, evaluation hints |

---

## 🏗️ Project Folder Structure

siwes-e-logbook/
│
├── config/
│ ├── config.php
│ └── database.php
│
├── public/
│ ├── index.php
│ ├── login.php
│ ├── register.php
│ ├── dashboard/
│ │ ├── student.php
│ │ ├── supervisor.php
│ │ ├── admin.php
│ │ └── institution.php
│ ├── logbook/
│ │ ├── add_log.php
│ │ ├── view_logs.php
│ │ └── approve_log.php
│ └── assets/
│ ├── css/
│ ├── js/
│ ├── images/
│ └── uploads/
│
├── includes/
│ ├── header.php
│ ├── footer.php
│ ├── sidebar.php
│ └── navbar.php
│
├── api/
│ ├── add_log.php
│ ├── get_logs.php
│ └── ai_helper.php
│
├── reports/
│ ├── generate_pdf.php
│ └── export_excel.php
│
├── vendor/ ← (if using Composer)
│
└── README.md