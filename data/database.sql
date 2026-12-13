CREATE DATABASE IF NOT EXISTS careconnect_db;
USE careconnect_db;

DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    username VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT,
    duration_minutes INT NOT NULL,
    price DECIMAL(8, 2) NOT NULL
);

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    specialty VARCHAR(120),
    bio TEXT
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(150) NOT NULL,
    client_email VARCHAR(150) NOT NULL,
    client_phone VARCHAR(40) NOT NULL,
    service_id INT NOT NULL,
    staff_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    notes TEXT,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_service FOREIGN KEY (service_id) REFERENCES services (id) ON DELETE CASCADE,
    CONSTRAINT fk_staff FOREIGN KEY (staff_id) REFERENCES staff (id) ON DELETE CASCADE,
    CONSTRAINT fk_creator FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL
);

INSERT INTO users (full_name, email, username, password_hash, role) VALUES
('Ava Thompson', 'ava@careconnect.com', 'admin', '$2y$10$87wuKxLqHlDHupRZMCbeBeENW6zROcn79RKjuyoq2yqmJc0f1QHoy', 'admin'),
('Leo Martinez', 'leo@careconnect.com', 'leo', '$2y$10$6SfnLNL8.NNygrSmrS6bFeB7Q0bHfTarNTSxtKkknPKBFuLdWuFWq', 'staff');

INSERT INTO services (name, description, duration_minutes, price) VALUES
('General Consultation', 'Comprehensive health check and care planning.', 30, 65.00),
('Pediatric Visit', 'Child wellness visit with vaccination review.', 45, 85.00),
('Dermatology Session', 'Skin assessment and personalized treatment plan.', 40, 120.00),
('Nutrition Coaching', 'Diet analysis and custom nutrition plan.', 60, 95.00),
('Physical Therapy', 'Mobility assessment and rehab exercises.', 50, 110.00);

INSERT INTO staff (name, specialty, bio) VALUES
('Dr. Maya Patel', 'Family Medicine', 'Holistic primary care physician with 12 years of experience.'),
('Dr. Ethan Ross', 'Dermatology', 'Board-certified dermatologist specializing in preventative care.'),
('Sofia Green', 'Nutritionist', 'Registered dietician passionate about sustainable habits.');

INSERT INTO appointments (client_name, client_email, client_phone, service_id, staff_id, appointment_date, appointment_time, status, notes, created_by) VALUES
('Liam Carter', 'liam@example.com', '555-111-2222', 1, 1, '2025-11-21', '10:00:00', 'Scheduled', 'Prefers morning slots.', 1),
('Nora Hale', 'nora@example.com', '555-333-4444', 3, 2, '2025-11-22', '13:30:00', 'Scheduled', NULL, 1),
('Elias Reed', 'elias@example.com', '555-555-6666', 2, 1, '2025-11-25', '09:15:00', 'Completed', 'Follow-up in 6 months.', 2),
('Ivy Shaw', 'ivy@example.com', '555-777-8888', 4, 3, '2025-11-26', '11:45:00', 'Scheduled', 'Vegetarian meal plan.', 1),
('Mateo Wolfe', 'mateo@example.com', '555-999-0000', 5, 1, '2025-11-27', '15:00:00', 'Scheduled', NULL, 2),
('Quinn Blake', 'quinn@example.com', '555-121-3434', 1, 1, '2025-11-28', '14:00:00', 'Cancelled', 'Rescheduled via phone.', 1),
('Ari Lane', 'ari@example.com', '555-565-7878', 3, 2, '2025-11-29', '09:45:00', 'Scheduled', NULL, 1),
('Nova Briggs', 'nova@example.com', '555-909-1010', 4, 3, '2025-12-01', '16:15:00', 'Scheduled', NULL, 1),
('Ezra King', 'ezra@example.com', '555-232-4545', 2, 1, '2025-12-02', '08:30:00', 'Completed', 'Send lab results via portal.', 2),
('Lena Wade', 'lena@example.com', '555-676-7878', 5, 1, '2025-12-03', '12:30:00', 'Scheduled', NULL, 1);


