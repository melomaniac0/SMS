# Student Management System (SMS)

Simple PHP Student Management System structure.

## Project Structure

```bash
SMS/
│
├── index.php
├── login.php
├── dashboard.php
├── logout.php
│
├── database/
│   ├── connection.php
│   └── sms.sql
│
├── sessions/
│   └── session_check.php
│
├── uploads/
│   ├── students/
│   ├── teachers/
│   └── documents/
│
├── images/
│   ├── logo/
│   ├── icons/
│   └── banners/
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   └── sidebar.php
│
├── students/
│   ├── add_student.php
│   ├── edit_student.php
│   ├── delete_student.php
│   └── view_students.php
│
├── teachers/
│   ├── add_teacher.php
│   ├── edit_teacher.php
│   └── view_teachers.php
│
├── courses/
│   ├── add_course.php
│   └── view_courses.php
│
├── attendance/
│   ├── mark_attendance.php
│   └── attendance_report.php
│
└── README.md