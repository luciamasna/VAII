<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>
<!-- zobrazuje sa kazdemu -->
<main class="page_main">
    <div class="main_content">
        <div class="announcements_header">
            <h1>Oznamy</h1>
            <?php if ($user->isLoggedIn() && $user->getRole() === 'assistant'): ?>

                <a href="<?= $link->url('announcement.manage') ?>" class="manage_button">
                    Spravovať oznamy
                </a>

            <?php endif; ?>
        </div>
        <!-- ak este niesu oznamy tak nemam co vypisat-->
        <?php if (empty($announcements)): ?>
            <p>Momentálne nie sú zverejnené žiadne oznamy.</p>
        <?php else: ?>
            <?php foreach ($announcements as $announcement): ?>
                <article class="announcement">
                    <h2>
                        <?= e($announcement->getTitle()) ?>
                    </h2>
                    <p>
                        <!-- nl2br() funkcia prekonvertuje znaky noveho riadku na <br> tagy, aby sa text oznamu zobrazil s novymi riadkami -->
                        <?= nl2br(e($announcement->getText())) ?>
                    </p>
                    <p class="announcement_date">
                        Dátum zverejnenia:
                        <?= date('d.m.Y', strtotime($announcement->getDate())) ?>
                    </p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/../Components/sidebar.view.php'; ?>
</main>