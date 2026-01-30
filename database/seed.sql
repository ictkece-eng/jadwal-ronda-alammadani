-- Seed data for local development
-- Passwords: admin12345 / almadani12345

INSERT INTO users (username, name, role, password_hash) VALUES
('admin', 'Administrator', 'admin', '$2y$10$jF0gbK0KZypFZBZAYYmhd.Em6iCvxVwXs1wcuwEU2GaW2e8tBDuAe'),
('almadani', 'User Almadani', 'almadani', '$2y$10$/GY4aw1g8BsaiGpE3kURO.QOAZO5JBwAjE9iprINn3T2iPqwY3iY2')
ON DUPLICATE KEY UPDATE
	name = VALUES(name),
	role = VALUES(role),
	password_hash = VALUES(password_hash);

-- Schedules (insert if not exists)
INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 1, 'Senin',  '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Senin' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 2, 'Selasa', '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Selasa' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 3, 'Rabu',   '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Rabu' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 4, 'Kamis',  '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Kamis' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 5, 'Jumat',  '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Jumat' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 6, 'Sabtu',  '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Sabtu' AND start_time='22:00' AND end_time='02:00');

INSERT INTO schedules (sort_order, day_name, start_time, end_time, notes)
SELECT 7, 'Minggu', '22:00', '02:00', 'Shift 1'
WHERE NOT EXISTS (SELECT 1 FROM schedules WHERE day_name='Minggu' AND start_time='22:00' AND end_time='02:00');

-- Coordinators (insert if not exists by name)
INSERT INTO coordinators (name, phone, area)
SELECT 'Pak Budi', '0812-0000-0001', 'Blok A'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Pak Budi');

INSERT INTO coordinators (name, phone, area)
SELECT 'Bu Sari',  '0812-0000-0002', 'Blok B'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Bu Sari');

INSERT INTO coordinators (name, phone, area)
SELECT 'Mas Andi', '0812-0000-0003', 'Blok C'
WHERE NOT EXISTS (SELECT 1 FROM coordinators WHERE name='Mas Andi');
