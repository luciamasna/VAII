<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>

<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <!--Toto mi umožňuje správne zobrazenie stránky na rôznych zariadeniach -->
    <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
    <!-- asset automaticky vytvori cetu ku tomu suboru -->
    <link rel="stylesheet" href="<?= $link->asset('css/common.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/home.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/patientDashboard.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/announcements.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/patients.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/appointments.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/form.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/about.css') ?>">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- prilozenie js scriptov-->
    <!--prilozenie js kniznice pre kalendar-->
    <script src="<?= $link->asset('js/libraries/fullcalendar/index.global.min.js') ?>"></script>
    <script src="<?= $link->asset('js/appointmentCalendar.js') ?>"></script>
    <script src="<?= $link->asset('js/patientSearch.js')?>"></script>
    <script src="<?= $link->asset('js/navigation.js')?>"></script>
    <title>Zubná ambulancia</title>
</head>
<body>
    <header>
        <!-- Logo a nazov zubnej ambulancie -->
        <div class ="logo_name">
            <img class ="logo" src="<?= $link->asset('images/logo.png') ?>" alt="Logo zubnej ambulancie" width="1600" height="1700">
            <p class = "name">Zubná<br> ambulancia</p>
        </div>

        <!-- Hamburger menu tlacidlo pre mobilnu navigaciu -->
        <button type="button" class="hamburger"
                aria-label="Otvoriť navigáciu" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

        <!--navigacia ktora bude na mobile otvorena hamburgerom ale na pc v hlavicke-->
        <nav>
            <ul>
                <!--toto vidia vsetci uzivatelia-->
                <li><a href="<?= $link->url('home.index') ?>">Úvod</a></li>
                <li>Služby</li>
                <li><a href="<?= $link->url('about.index') ?>">O nás</a></li>
                <li>Naša práca</li>
                <li>Cenník</li>
                <li>Kariéra</li>
                <li>Kontakt</li>
                <!--toto sa zobrazi iba prihlasenym uzivatelom-->
                <?php if ($user->isLoggedIn()): ?>

                    <?php if ($user->getRole() === 'patient'): ?>
                        <li><a href="<?= $link->url('patientDashboard.index') ?>">Môj účet</a></li>

                    <?php elseif ($user->getRole() === 'assistant'): ?>
                        <li><a href="<?= $link->url('patient.index') ?>">Pacienti</a></li>
                        <li><a href="<?= $link->url('appointment.index') ?>">Termíny</a></li>
                    <?php endif; ?>

                <?php endif; ?>
            </ul>
        </nav>

        <!-- Prihlasenie a odhlasenie pouzivatela -->
        <?php if ($user->isLoggedIn()): ?>
            <form method="post" action="<?= $link->url('auth.logout') ?>">
                <button type="submit" class="login" aria-label="Odhlásiť sa">
                    <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                    <span>Odhlásiť sa</span>
                </button>
            </form>
        <?php else: ?>
            <a href="<?= $link->url('auth.login') ?>" class="login" aria-label="Prihlásiť sa">
                <i class="fa-regular fa-user" aria-hidden="true"></i>
                <span>Prihlásiť sa</span>
            </a>
        <?php endif; ?>

        <!--tlacidlo na otvorenie bocneho panelu-->
        <button type="button" class="sidebar_button"
                aria-label="Otvoriť bočný panel" aria-expanded="false">
            <i class="fa-solid fa-table-columns" aria-hidden="true"></i>
        </button>
    </header>


    <?= $contentHTML ?>


    <footer>
        <!-- Adresa ambulancie -->
        <div class = "adress">
            <h2>Adresa</h2>
            <address>
                Miesto pre adresu ambulancie<br>
                Mesto, PSČ
            </address>
        </div>
        <!-- Kontakty ambulancie -->
        <div class = "contact">
            <h2>Kontakt</h2>
            <address>
                <!--umozni dane udaje hned pouzit-->
                <a href="tel:+421900000000">+421 900 000 000</a>
                <a href="mailto:ambulancia@email.sk">ambulancia@email.sk</a>
            </address>
        </div>

        <!-- Spodna navigacia -->
        <nav>
            <ul>
                <li><a href="<?= $link->url('home.index') ?>">Úvod</a></li>
                <li>Služby</li>
                <li>O nás</li>
                <li>Naša práca</li>
                <li>Cenník</li>
                <li>Kariéra</li>
            </ul>
        </nav>
    </footer>
</body>
</html>
