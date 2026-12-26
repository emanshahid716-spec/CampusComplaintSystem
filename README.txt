CAMPUSCARE - CAMPUS COMPLAINT MANAGEMENT SYSTEM
================================================
Technology: PHP 8+, MySQL/MariaDB, Bootstrap 5, XAMPP.

SETUP
1. Extract CampusComplaintSystem into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin, Import database/campus_complaints.sql and execute it.
   IMPORTANT: this is a fresh-install schema and drops/recreates the project tables. Back up any existing database first.
4. Open http://localhost/CampusComplaintSystem/

DEMO LOGIN
Admin:   admin@campus.edu / Admin@12345
Student: student@campus.edu / Student@123

ADMIN SETUP
Login as admin, open Manage users, and create Faculty/Staff and Department Handler accounts.
Assign departments to users and assign complaints to handlers from Admin > All complaints > Manage.

FEATURES
Four roles (student, admin, staff, handler), complaint tracking IDs, categories, priority, anonymous-to-handlers option, evidence upload (JPG/PNG/PDF max 5 MB), department assignment, status history, notifications, feedback, profile/password updates, and reports (CSV export + print-to-PDF).

SECURITY NOTES
- Change demo passwords before deployment.
- Configure a strong MySQL account instead of root for production.
- Serve over HTTPS in production.
- Uploaded evidence is stored in uploads/complaints; protect this directory with web-server rules in production.
- Email delivery and automated password-reset email are not configured; notifications are in-app.

CURRENT BUILD NOTES / LIMITATIONS
- Notifications are stored and shown inside the website; SMTP/email and browser push are not configured.
- Forgot-password email flow is not configured. Users can change their password from Profile settings while logged in.
- Student evidence upload is implemented. Department resolution proof upload and formal reopen-request workflow are not yet included.
- Staff can review the campus complaint queue; handlers can update only complaints assigned to them.
- This package was syntax-checked with PHP CLI. Run it in your XAMPP/MySQL environment and test role workflows with the included demo accounts before submission.
