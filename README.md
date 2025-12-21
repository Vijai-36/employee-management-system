# Employee Management System
- A role-based Employee Management System developed using PHP, MySQL, HTML, and CSS.The system supports Admin and Employee logins with complete management of employees, attendance, leave requests, payroll, and performance.

## Technologies used;
- Frontend: HTML, CSS
- Backend: PHP
- Database: MySQL
- Server: WAMP

## Features:

- **Admin Module**
  - Admin login authentication
  - Add new employees
  - Update employee details
  - Delete employees
  - View all employees
  - Mark employee attendance
  - View & approve / reject leave requests
  - Generate payroll
  - Add employee performance reviews

- **Employee Module**
  - Employee login authentication
  - View personal attendance
  - Apply for leave
  - View leave status
  - View payroll details
  - View performance reviews

## Implementation:

- The Directory should be placed in ```C:wamp/www/```
- **Database setup**
  - Start Wamp server
  - Open MySQl Console
  - Copy and Paste the query present in the sql/database.sql

- **Run the project**
  - Open Browser and run the admin module by
    ```
    http://localhost/employee-management-system/html/admin_login.html
    ```
    - Credentials
      ```
      Username: admin
      password: admin123
      ```
    - Add employee
  - Open New tab in Browser and run the employee module by
    ```
    http://localhost/employee-management-system/html/employee_login.html
    ```
    - Login with the employee credentials(employee credentials are created when adding employee by the admin) 

## Demo video:

https://github.com/user-attachments/assets/5fd3c940-f55e-48a8-a242-abb6e19d528e

