<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

use App\Configuration;

?>


<!-----------Hlavna cast stranky---------->
<main class="page_main">
    <div class="main_content">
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
                                 alt="<?= e($photo->getDescription()) ?>">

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

    <?php require __DIR__ . '/../Components/sidebar.view.php'; ?>
</main>

