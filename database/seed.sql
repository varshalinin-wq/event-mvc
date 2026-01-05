-- Roles
INSERT INTO roles (name) VALUES ('User');
INSERT INTO roles (name) VALUES ('Coordinator');
INSERT INTO roles (name) VALUES ('Staff');
INSERT INTO roles (name) VALUES ('Admin');

-- Password is: admin123 (bcrypt hash)
INSERT INTO users (name, email, password_hash, role_id) VALUES
('Admin', 'admin@demo.com', '$2b$10$a9c6wT6LpQmurOC36W/VguRgSewSYfkCmbInbaYt0njgFhW5YznfS', 4),
('Coordinator One', 'coord@demo.com', '$2b$10$a9c6wT6LpQmurOC36W/VguRgSewSYfkCmbInbaYt0njgFhW5YznfS', 2),
('Staff One', 'staff@demo.com', '$2b$10$a9c6wT6LpQmurOC36W/VguRgSewSYfkCmbInbaYt0njgFhW5YznfS', 3),
('User One', 'user@demo.com', '$2b$10$a9c6wT6LpQmurOC36W/VguRgSewSYfkCmbInbaYt0njgFhW5YznfS', 1);

-- Services
INSERT INTO services (name, description) VALUES
('Photo Studio', 'Professional indoor/outdoor shoots, editing, albums.'),
('Birthday Arrangements', 'Decorations, balloons, cake table setup, photography add-on.'),
('Wedding Hall Arrangements', 'Hall decor, lighting, stage setup, coordination team.'),
('Other', 'Custom event solutions for any occasion.');

-- Packages
INSERT INTO packages (service_id, name, price) VALUES
(1, 'Basic Shoot', 15000),
(1, 'Premium Shoot + Album', 35000),
(2, 'Basic Birthday Decor', 20000),
(2, 'Birthday Decor + Photo', 45000),
(3, 'Wedding Hall Basic', 120000),
(3, 'Wedding Hall Premium', 250000),
(4, 'Custom Package (Call)', 10000);
