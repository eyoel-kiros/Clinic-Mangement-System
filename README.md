# Clinic Management System – Database Operations Guide

This project implements a Clinic Management System in PHP with MySQL. Below is a guide to where you can find all the main database operations (CRUD + Search) in the codebase.

## 1. Insert a Record
- **Patients:**
  - `admin/create_patient.php` (admin creates patient)
  - `register.php` (user self-registers)
- **Doctors:**
  - `admin/create_doctor.php`
- **Appointments:**
  - `doctor/appointments.php` (doctor creates appointment)
- **Prescriptions:**
  - `doctor/prescriptions.php`
- **Comments/Notes:**
  - `doctor/comments.php`

## 2. View All Records
- **Appointments:**
  - `doctor/appointments.php` (doctor views all their appointments)
  - `patient/appointments.php` (patient views their appointments)
- **Prescriptions:**
  - `doctor/prescriptions.php` (doctor views their prescriptions)
  - `patient/prescriptions.php` (patient views their prescriptions)
- **Comments/Notes:**
  - `doctor/comments.php` (doctor views their comments)
  - `patient/comments.php` (patient views comments about them)
- **Admin Dashboard:**
  - `admin/index.php` (counts of all patients, doctors, appointments)

## 3. Update a Record
- **Appointments:**
  - `doctor/appointments.php` (doctor can update appointment details inline in the table)

## 4. Delete a Record
- **Appointments:**
  - `doctor/appointments.php` (doctor can delete appointments inline in the table)

## 5. Search for a Specific Record
- **Appointments:**
  - `doctor/appointments.php` (search by patient name using the search bar above the table)

## 6. Supporting Files
- **Database Connection:**
  - `includes/config.php` (PDO connection and helper functions)
- **Authentication & Session:**
  - `includes/auth.php`


## Admin Login Credentials
- **Username:** admin
- **Password:** admin123

## How to Use
- Log in as the appropriate user (admin, doctor, or patient).
- Navigate to the relevant section (Doctor Panel, Admin Panel, etc.).
- Use the forms and tables to create, view, update, delete, or search records as described above.

---

For more details, refer to the comments and code in each PHP file. Each operation is implemented using secure PDO prepared statements.
