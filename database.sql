-- Step-by-step SQL commands to create the uni_portal database and tables
-- Copy-paste these commands into your MySQL console or phpMyAdmin

-- 1. Create the database
CREATE DATABASE IF NOT EXISTS uni_portal;
USE uni_portal;

-- 2. Create students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    department VARCHAR(255),
    roll_no VARCHAR(50),
    token TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Create notices table
CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Create fees table
CREATE TABLE IF NOT EXISTS fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('paid', 'unpaid') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- 5. Create departments table
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT
);

-- 6. Create teachers table
CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    department_id INT,
    email VARCHAR(255),
    subjects TEXT,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- 7. Create scholarships table
CREATE TABLE IF NOT EXISTS scholarships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    eligibility TEXT,
    deadline DATE
);

-- Optional: Insert sample data for testing
-- Insert sample departments
INSERT INTO departments (name, description) VALUES
('Computer Science', 'Department of Computer Science'),
('Artificial Intelligence', 'Department of AI'),
('Data Science', 'Department of Data Science'),
('English', 'Department of English'),
('Urdu', 'Department of Urdu');

-- Insert sample teachers
INSERT INTO teachers (name, department_id, email, subjects) VALUES
('Sir Ali Ahmed', 1, 'sirali@gcuh.edu.pk', 'Programming Fundamentals, Data Structures'),
('Miss Ayesha Khan', 1, 'missayesha@gcuh.edu.pk', 'Software Engineering, OOP'),
('Sir Hamza Shakeel', 2, 'sirhamza@gcuh.edu.pk', 'Machine Learning, Neural Networks'),
('Miss Shifa Batool', 2, 'missshifa@gcuh.edu.pk', 'NLP, AI Systems'),
('Sir Usman Tariq', 3, 'sirusman@gcuh.edu.pk', 'Data Analysis, Pandas'),
('Miss Zainab Farooq', 3, 'misszainab@gcuh.edu.pk', 'Big Data, Power BI'),
('Sir Imran Malik', 4, 'sirimran@gcuh.edu.pk', 'Grammar, Literature'),
('Miss Sana Qureshi', 5, 'misssana@gcuh.edu.pk', 'Poetry, Essay Writing');

-- Insert sample notices
INSERT INTO notices (title, content) VALUES
('Welcome to GCUH', 'Welcome new students! Please check your emails for orientation details.'),
('Fee Payment Deadline', 'Last date to pay semester fees is 15th October 2023.');

-- Insert sample scholarships
INSERT INTO scholarships (name, description, eligibility, deadline) VALUES
('Merit Scholarship', 'For students with GPA above 3.5', 'GPA > 3.5, Full-time student', '2023-12-31'),
('Need-Based Scholarship', 'For financially needy students', 'Income below threshold, Good academic record', '2023-11-30');
