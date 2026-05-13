# Student Management System (SMS)

Simple PHP Student Management System with role-based dashboards.

## Project Structure

```bash
SMS/
│
├── index.php
├── login.php
├── logout.php
│
├── database/
│   ├── connection.php
│   └── sms.sql
│
├── sessions/
│   ├── session_check.php
│   ├── student_session.php
│   ├── teacher_session.php
│   └── admin_session.php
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
├── admin/
│   ├── admin_dashboard.php
│   ├── manage_students.php
│   ├── manage_teachers.php
│   ├── manage_courses.php
│   └── manage_attendance.php
│
├── students/
│   ├── student_dashboard.php
│   ├── student_profile.php
│   ├── student_courses.php
│   ├── student_attendance.php
│   └── student_results.php
│
├── teachers/
│   ├── teacher_dashboard.php
│   ├── teacher_profile.php
│   ├── teacher_courses.php
│   ├── mark_attendance.php
│   └── teacher_students.php
│
├── courses/
│   ├── add_course.php
│   ├── edit_course.php
│   └── view_courses.php
│
├── attendance/
│   ├── mark_attendance.php
│   └── attendance_report.php
│
└── README.md