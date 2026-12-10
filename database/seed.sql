INSERT INTO users (name, email, password_hash, role, email_verified_at) VALUES
('Admin', 'admin@gsf.local', '$2y$12$prD2E.wZROUK6FDdwVTGlOC4HsVuH.Ip3jlG190pjQS.7dk.Gk89m', 'administrateur', datetime('now')),
('Gestion', 'gestion@gsf.local', '$2y$12$4dsx5TFseTgwUeGsGfXSB.gG4biBN3Lub5iJx8HQoEDtGHnXu8QvK', 'gestionnaire', datetime('now')),
('Employe', 'employe@gsf.local', '$2y$12$m4ORY8sGPIxeE4vfRqNhAuGy/mvKN5fQ8R/k.HlCpnZNXax12sUWm', 'utilisateur', datetime('now'));

INSERT INTO categories (name) VALUES
('Crampons'),
('Chaussures de salle'),
('Chaussures de terrain');

INSERT INTO products (category_id, name, brand, size, price, stock) VALUES
(1, 'Predator Elite FG', 'Adidas', 42, 189.90, 12),
(1, 'Mercurial Superfly', 'Nike', 41, 219.90, 8),
(2, 'Copa Sense IN', 'Adidas', 40, 99.90, 20),
(3, 'Tiempo Legend', 'Nike', 43, 149.90, 5);

INSERT INTO customers (first_name, last_name, email, phone, address) VALUES
('Jean', 'Rakoto', 'jean.rakoto@mail.local', '0340000001', 'Antananarivo'),
('Marie', 'Rasoa', 'marie.rasoa@mail.local', '0340000002', 'Antananarivo');

INSERT INTO orders (customer_id, user_id, status, total) VALUES
(1, 1, 'validated', 189.90),
(2, 1, 'draft', 219.90);

INSERT INTO order_lines (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 1, 189.90),
(2, 2, 1, 219.90);