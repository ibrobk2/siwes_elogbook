siwes-e-logbook/
│
├── config/
│   ├── config.php
│   └── database.php
│
├── public/
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── dashboard/
│   │   ├── student.php
│   │   ├── supervisor.php
│   │   ├── admin.php
│   │   └── institution.php
│   ├── logbook/
│   │   ├── add_log.php
│   │   ├── view_logs.php
│   │   └── approve_log.php
│   └── assets/
│       ├── css/
│       ├── js/
│       ├── images/
│       └── uploads/
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── sidebar.php
│   └── navbar.php
│
├── api/
│   ├── add_log.php
│   ├── get_logs.php
│   └── ai_helper.php  ← optional for AI automation
│
├── reports/
│   ├── generate_pdf.php
│   └── export_excel.php
│
├── vendor/ ← (if using composer)
│
└── README.md
