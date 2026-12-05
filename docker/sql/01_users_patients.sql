CREATE TABLE IF NOT EXISTS `users` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL
    );

CREATE TABLE IF NOT EXISTS `patients` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL UNIQUE,
    first_name VARCHAR(20) NOT NULL,
    last_name VARCHAR(20) NOT NULL,
    phone VARCHAR(13) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
    );


INSERT INTO users (email, password_hash, role)
VALUES (
           'asistentka@ambulancia.sk',
           '$2y$12$SzjgcaHoMH9pmIWDyW4oC.VPyVvv7xTH/uynqkX1alRON3VBP6.Pi',
           'assistant'
       );

INSERT INTO users (email, password_hash, role)
VALUES
    ('martin@example.com', '$2y$12$DrE0ReBpWbst7bFSt6tCzOQq.V0dbmTfjGMw5G7st2OtsO8FKwRSy', 'patient'),
    ('lucia@example.com', '$2y$12$BB/XJXISDOfSYrQMD4rNeuw4rA6v.S5rXZibQdFjY75LUQXql.Qwq', 'patient'),
    ('peter@example.com', '$2y$12$TTYIQCOW7xot30xk/OJTYe9O8..UEuAj1xEqxi7wJepqUDPmY4j1C', 'patient');

INSERT INTO patients (user_id, first_name, last_name, phone, email, address)
VALUES
    (
        (SELECT id FROM users WHERE email = 'martin@example.com'),
        'Martin',
        'Novák',
        '0900000001',
        'martin@example.com',
        'Jarná 12, Prievidza'
    ),
    (
        (SELECT id FROM users WHERE email = 'lucia@example.com'),
        'Lucia',
        'Kováčová',
        '0900000002',
        'lucia@example.com',
        'Letná 8, Bojnice'
    ),
    (
        (SELECT id FROM users WHERE email = 'peter@example.com'),
        'Peter',
        'Horváth',
        '0900000003',
        'peter@example.com',
        'Záhradná 15, Handlová'
    );