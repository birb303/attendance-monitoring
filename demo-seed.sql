-- Sample data for the public portfolio demo. All names and numbers are made up.
-- Demo logins: admin "demo-admin" / "demo1234", user "demo-user" / "demo1234"
INSERT INTO tbl_login (username, email, password_hash, usertype) VALUES
('demo-admin', 'demo-admin@example.com', '$2y$10$7HMDbR/aWeemtqfU0O6OCeUmARv3lsPDrkKKzzy8shnkqRs.LToYe', 'admin'),
('demo-user', 'demo-user@example.com', '$2y$10$7HMDbR/aWeemtqfU0O6OCeUmARv3lsPDrkKKzzy8shnkqRs.LToYe', 'user');

INSERT INTO student_tbl (UID, SID, fname, lname, year_section) VALUES
('A1B2C3D4', 2024001, 'Ana', 'Reyes', 'BSIT 3A'),
('B2C3D4E5', 2024002, 'Marco', 'Santos', 'BSIT 3A'),
('C3D4E5F6', 2024003, 'Lea', 'Cruz', 'BSIT 3A'),
('D4E5F6A7', 2024004, 'Paolo', 'Dela Rosa', 'BSIT 3B'),
('E5F6A7B8', 2024005, 'Bea', 'Mendoza', 'BSIT 3B'),
('F6A7B8C9', 2024006, 'Nico', 'Villanueva', 'BSIT 3B');

INSERT INTO tbl_student_details (SID, fname, lname, email, `contact no`) VALUES
(2024001, 'Ana', 'Reyes', 'ana.reyes@example.com', 9000000001),
(2024002, 'Marco', 'Santos', 'marco.santos@example.com', 9000000002),
(2024003, 'Lea', 'Cruz', 'lea.cruz@example.com', 9000000003),
(2024004, 'Paolo', 'Dela Rosa', 'paolo.delarosa@example.com', 9000000004),
(2024005, 'Bea', 'Mendoza', 'bea.mendoza@example.com', 9000000005),
(2024006, 'Nico', 'Villanueva', 'nico.villanueva@example.com', 9000000006);

INSERT INTO tbl_attendance (UID, SID, lname, fname, Status, Time, Date) VALUES
('A1B2C3D4', 2024001, 'Reyes', 'Ana', 'IN', '07:52:10', '2026-12-14'),
('B2C3D4E5', 2024002, 'Santos', 'Marco', 'IN', '07:55:41', '2026-12-14'),
('C3D4E5F6', 2024003, 'Cruz', 'Lea', 'IN', '08:01:03', '2026-12-14'),
('D4E5F6A7', 2024004, 'Dela Rosa', 'Paolo', 'IN', '08:04:27', '2026-12-14'),
('A1B2C3D4', 2024001, 'Reyes', 'Ana', 'OUT', '12:00:15', '2026-12-14'),
('B2C3D4E5', 2024002, 'Santos', 'Marco', 'OUT', '12:01:02', '2026-12-14'),
('C3D4E5F6', 2024003, 'Cruz', 'Lea', 'OUT', '12:02:48', '2026-12-14'),
('E5F6A7B8', 2024005, 'Mendoza', 'Bea', 'IN', '07:49:30', '2026-12-15'),
('F6A7B8C9', 2024006, 'Villanueva', 'Nico', 'IN', '07:58:12', '2026-12-15'),
('A1B2C3D4', 2024001, 'Reyes', 'Ana', 'IN', '08:00:00', '2026-12-15'),
('E5F6A7B8', 2024005, 'Mendoza', 'Bea', 'OUT', '11:58:40', '2026-12-15'),
('F6A7B8C9', 2024006, 'Villanueva', 'Nico', 'OUT', '12:03:05', '2026-12-15');
