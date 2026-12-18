STUDENT ATTENDANCE MANAGEMENT SYSTEM - SETUP

1. Install XAMPP and start Apache and MySQL.
2. Copy the StudentAttendance folder into C:\xampp\htdocs\
3. Open phpMyAdmin (http://localhost/phpmyadmin), go to SQL tab,
   paste the contents of database/attendance.sql and click Go.
4. Open http://localhost/StudentAttendance/setup_admin.php once.
   Then DELETE setup_admin.php.
5. Login at http://localhost/StudentAttendance/
   Username: admin   Password: admin123
   (Change the password in production.)

Flow: Add Teacher -> Add Subject (assign teacher) -> Add Student ->
      Mark Attendance -> View Reports
