<?php

/** @var \Framework\Support\LinkGenerator $link */
use App\Configuration;
?>




<!-----------Hlavna cast stranky---------->
<main class = "page_main">
    <div class = "home_main">
        <h1>O nás</h1>

        <section class="about_description">
            <h2>Naša zubná ambulancia</h2>

            <p>
                Naším cieľom je poskytovať kvalitnú stomatologickú
                starostlivosť v príjemnom a pokojnom prostredí.
                Ku každému pacientovi pristupujeme individuálne
                s dôrazom na jeho potreby a pohodlie.
            </p>

            <p>
                Zameriavame sa na prevenciu, diagnostiku a liečbu
                ochorení zubov a ústnej dutiny.
                Našou prioritou je zdravý úsmev a spokojnosť pacientov.
            </p>
        </section>

        <section class="about_gallery">
            <h2>Fotogaléria ambulancie</h2>
            <?php if ($user->isLoggedIn() && $user->getRole() === 'assistant'): ?>
                <a class="manage_button" href="<?= $link->url('about.add') ?>">
                    Pridať fotografiu
                </a>
            <?php endif; ?>

            <?php if (empty($photos)): ?>
                <p>Momentálne nie sú pridané žiadne fotografie.</p>
            <?php else: ?>
                <div class="gallery_photos">
                    <?php foreach ($photos as $photo): ?>
                        <article class="gallery_photo">
                            <img src="<?= e(Configuration::UPLOAD_URL . $photo->getPicture()) ?>"
                                 alt="Fotografia ambulancie">

                            <?php if ($user->isLoggedIn() && $user->getRole() === 'assistant'): ?>
                                <form method="post" action="<?= $link->url('about.delete') ?>">
                                    <input type="hidden" name="id" value="<?= $photo->getId() ?>">

                                    <button type="submit" class="manage_button">
                                        Vymazať
                                    </button>
                                </form>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </section>
    </div>

    <!--Bocny panel stranky-->
    <aside>
        <!-- Ordinačné hodiny -->
        <div class = " sidebar_card sidebar_card_first">
            <h2>Ordinačné hodiny</h2>
            <dl>
                <dt>Pondelok:</dt><dd>7:00 - 15:00</dd>
                <dt>Utorok:</dt><dd>7:00 - 15:00</dd>
                <dt>Streda:</dt><dd>7:00 - 15:00</dd>
                <dt>Štvrtok:</dt><dd>7:00 - 15:00</dd>
                <dt>Piatok:</dt><dd>7:00 - 14:00</dd>
                <dt>Sobota - Nedeľa:</dt><dd>Zatvorené</dd>
            </dl>
        </div>
        <!-- Oznamy -->
        <div class = "sidebar_card">
            <a href="<?= $link->url('announcement.index') ?>"><h2>Oznamy</h2></a>

            <?php if (empty($latestAnnouncements)): ?>
                <p>Momentálne nie sú žiadne oznamy.</p>
            <?php else: ?>
                <?php foreach ($latestAnnouncements as $announcement): ?>
                    <div class="sidebar_announcement">
                        <h3><?= e($announcement->getTitle()) ?></h3>
                        <p><?= e($announcement->getText()) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <!-- Často kladené otázky -->
        <div class = "sidebar_card">
            <h2>Často kladené otázky</h2>
            <div class = "question">
                <h3>Otázka 1</h3>
            </div>
            <div class = "question">
                <h3>Otázka 2</h3>
            </div>
            <div class = "question">
                <h3>Otázka 3</h3>
            </div>
        </div>
    </aside>
</main>

