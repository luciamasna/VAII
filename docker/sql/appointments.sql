


CREATE TABLE IF NOT EXISTS `appointments` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NULL,
    appointment_date DATETIME NOT NULL UNIQUE,
    reason VARCHAR(255)  NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(id)
    );

INSERT INTO appointments (patient_id, appointment_date, reason)
VALUES
    (NULL, '2026-12-07 08:00:00', NULL),
    (NULL, '2026-12-07 09:30:00', NULL),
    (NULL, '2026-12-07 11:00:00', NULL),

    (NULL, '2026-12-08 08:30:00', NULL),
    (NULL, '2026-12-08 10:00:00', NULL),

    (NULL, '2026-12-10 09:00:00', NULL),
    (NULL, '2026-12-10 10:30:00', NULL),
    (NULL, '2026-12-10 13:00:00', NULL),

    (NULL, '2026-12-14 08:00:00', NULL),
    (NULL, '2026-12-14 09:00:00', NULL),
    (NULL, '2026-12-14 11:30:00', NULL),

    (NULL, '2026-12-16 08:30:00', NULL),
    (NULL, '2026-12-16 10:00:00', NULL),

    (NULL, '2026-12-21 09:00:00', NULL),
    (NULL, '2026-12-21 11:00:00', NULL),

    (NULL, '2027-01-04 08:00:00', NULL),
    (NULL, '2027-01-04 10:00:00', NULL),
    (NULL, '2027-01-05 09:30:00', NULL);