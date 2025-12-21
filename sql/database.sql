CREATE DATABASE IF NOT EXISTS employee_db;
USE employee_db;

-- ADMIN
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(100)
) ENGINE=InnoDB;

-- EMPLOYEE (PARENT)
CREATE TABLE employee (
    emp_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    department VARCHAR(50),
    username VARCHAR(50),
    password VARCHAR(100)
) ENGINE=InnoDB;

-- ATTENDANCE
CREATE TABLE attendance (
    att_id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT,
    att_date DATE,
    status ENUM('Present','Absent','Leave'),
    CONSTRAINT fk_attendance_employee
      FOREIGN KEY (emp_id)
      REFERENCES employee(emp_id)
      ON DELETE CASCADE
) ENGINE=InnoDB;

-- LEAVES
CREATE TABLE leaves (
    leave_id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT,
    from_date DATE,
    to_date DATE,
    reason VARCHAR(255),
    status ENUM('Pending','Approved','Rejected'),
    CONSTRAINT fk_leaves_employee
      FOREIGN KEY (emp_id)
      REFERENCES employee(emp_id)
      ON DELETE CASCADE
) ENGINE=InnoDB;

-- PAYROLL
CREATE TABLE payroll (
    payroll_id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT,
    month VARCHAR(20),
    basic INT,
    hra INT,
    allowances INT,
    deductions INT,
    net_salary INT,
    CONSTRAINT fk_payroll_employee
      FOREIGN KEY (emp_id)
      REFERENCES employee(emp_id)
      ON DELETE CASCADE
) ENGINE=InnoDB;

-- PERFORMANCE
CREATE TABLE performance (
    perf_id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT,
    review_date DATE,
    rating INT,
    remarks VARCHAR(255),
    CONSTRAINT fk_performance_employee
      FOREIGN KEY (emp_id)
      REFERENCES employee(emp_id)
      ON DELETE CASCADE
) ENGINE=InnoDB;
insert into admin values('1','admin','admin123');