USE careconnect_db;

-- Insert random appointments
INSERT INTO appointments (client_name, client_email, client_phone, service_id, staff_id, appointment_date, appointment_time, status, notes, created_by) VALUES
('Sarah Johnson', 'sarah.johnson@email.com', '555-0101', 1, 1, '2025-01-15', '09:00:00', 'Scheduled', 'First-time patient', 1),
('Michael Chen', 'michael.chen@email.com', '555-0102', 2, 1, '2025-01-15', '10:30:00', 'Scheduled', 'Follow-up visit', 1),
('Emily Rodriguez', 'emily.rodriguez@email.com', '555-0103', 3, 2, '2025-01-16', '14:00:00', 'Scheduled', NULL, 2),
('David Kim', 'david.kim@email.com', '555-0104', 4, 3, '2025-01-16', '11:00:00', 'Scheduled', 'Diet consultation', 1),
('Jessica Martinez', 'jessica.martinez@email.com', '555-0105', 5, 1, '2025-01-17', '15:30:00', 'Scheduled', 'Physical therapy session', 2),
('Robert Taylor', 'robert.taylor@email.com', '555-0106', 1, 1, '2025-01-17', '08:30:00', 'Completed', 'Annual checkup completed', 1),
('Amanda White', 'amanda.white@email.com', '555-0107', 2, 1, '2025-01-18', '13:00:00', 'Scheduled', 'Pediatric consultation', 1),
('James Brown', 'james.brown@email.com', '555-0108', 3, 2, '2025-01-18', '16:00:00', 'Scheduled', NULL, 2),
('Lisa Anderson', 'lisa.anderson@email.com', '555-0109', 4, 3, '2025-01-19', '10:00:00', 'Scheduled', 'Nutrition plan review', 1),
('Christopher Lee', 'christopher.lee@email.com', '555-0110', 5, 1, '2025-01-19', '14:30:00', 'Cancelled', 'Rescheduled for next week', 1),
('Maria Garcia', 'maria.garcia@email.com', '555-0111', 1, 1, '2025-01-20', '09:30:00', 'Scheduled', 'General consultation', 2),
('Daniel Wilson', 'daniel.wilson@email.com', '555-0112', 2, 1, '2025-01-20', '11:30:00', 'Scheduled', 'Child wellness check', 1),
('Jennifer Davis', 'jennifer.davis@email.com', '555-0113', 3, 2, '2025-01-21', '15:00:00', 'Scheduled', 'Skin assessment', 1),
('Matthew Moore', 'matthew.moore@email.com', '555-0114', 4, 3, '2025-01-21', '12:00:00', 'Completed', 'Diet plan created', 2),
('Ashley Thompson', 'ashley.thompson@email.com', '555-0115', 5, 1, '2025-01-22', '08:00:00', 'Scheduled', 'Rehab session', 1),
('Ryan Jackson', 'ryan.jackson@email.com', '555-0116', 1, 1, '2025-01-22', '13:30:00', 'Scheduled', NULL, 1),
('Nicole Harris', 'nicole.harris@email.com', '555-0117', 2, 1, '2025-01-23', '10:15:00', 'Scheduled', 'Vaccination review', 2),
('Kevin Clark', 'kevin.clark@email.com', '555-0118', 3, 2, '2025-01-23', '14:45:00', 'Scheduled', 'Dermatology consultation', 1),
('Rachel Lewis', 'rachel.lewis@email.com', '555-0119', 4, 3, '2025-01-24', '11:45:00', 'Scheduled', 'Meal planning session', 1),
('Brandon Walker', 'brandon.walker@email.com', '555-0120', 5, 1, '2025-01-24', '16:30:00', 'Cancelled', 'Patient requested cancellation', 2),
('Stephanie Hall', 'stephanie.hall@email.com', '555-0121', 1, 1, '2025-01-25', '09:45:00', 'Scheduled', 'Health checkup', 1),
('Tyler Allen', 'tyler.allen@email.com', '555-0122', 2, 1, '2025-01-25', '12:15:00', 'Scheduled', 'Pediatric visit', 1),
('Lauren Young', 'lauren.young@email.com', '555-0123', 3, 2, '2025-01-26', '15:15:00', 'Completed', 'Treatment completed', 2),
('Justin King', 'justin.king@email.com', '555-0124', 4, 3, '2025-01-26', '10:30:00', 'Scheduled', 'Nutrition coaching', 1),
('Megan Wright', 'megan.wright@email.com', '555-0125', 5, 1, '2025-01-27', '13:00:00', 'Scheduled', 'Physical therapy', 1),
('Jordan Scott', 'jordan.scott@email.com', '555-0126', 1, 1, '2025-01-27', '08:15:00', 'Scheduled', 'General consultation', 2),
('Brittany Green', 'brittany.green@email.com', '555-0127', 2, 1, '2025-01-28', '11:00:00', 'Scheduled', 'Child wellness', 1),
('Nathan Adams', 'nathan.adams@email.com', '555-0128', 3, 2, '2025-01-28', '14:00:00', 'Scheduled', NULL, 1),
('Samantha Baker', 'samantha.baker@email.com', '555-0129', 4, 3, '2025-01-29', '09:00:00', 'Completed', 'Diet consultation done', 1),
('Austin Nelson', 'austin.nelson@email.com', '555-0130', 5, 1, '2025-01-29', '15:45:00', 'Scheduled', 'Rehabilitation session', 2);


