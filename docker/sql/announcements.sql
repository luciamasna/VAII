CREATE TABLE IF NOT EXISTS `announcements` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL,
    date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    );

INSERT INTO announcements (title, text, date)
VALUES
    (
        'Zmena ordinačných hodín',
        'V piatok 11.12.2026 bude ambulancia otvorená iba do 12:00. Ďakujeme za pochopenie.',
        '2026-12-01 08:00:00'
    ),
    (
        'Preventívne prehliadky',
        'Pripomíname pacientom dôležitosť pravidelných preventívnych prehliadok. Na prehliadku sa môžete objednať telefonicky.',
        '2026-12-02 09:00:00'
    ),
    (
        'Prijímame nových pacientov',
        'Naša zubná ambulancia aktuálne prijíma nových pacientov. V prípade záujmu nás kontaktujte telefonicky alebo e-mailom.',
        '2026-12-03 10:00:00'
    ),
    (
        'Dentálna hygiena',
        'Ponúkame voľné termíny na profesionálnu dentálnu hygienu. Doprajte svojim zubom pravidelnú starostlivosť.',
        '2026-12-04 08:30:00'
    ),
    (
        'Vianočné sviatky',
        'V období od 24.12.2026 do 3.1.2027 bude ambulancia zatvorená. Opäť ordinujeme od 4.1.2027. Prajeme vám príjemné sviatky.',
        '2026-12-05 09:00:00'
    );