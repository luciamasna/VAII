<?php
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="page_main">
    <div class="main_content">
        <div class="announcements_header">
            <h1>Oznamy</h1>
            <a href="<?= $link->url('announcement.add') ?>" class="manage_button">
                Pridať oznam
            </a>
        </div>
        <!-- ak este niesu oznamy tak nemam co vypisat-->
        <?php if (empty($announcements)): ?>
            <p>Momentálne nie sú zverejnené žiadne oznamy.</p>
        <?php else: ?>
            <?php foreach ($announcements as $announcement): ?>
                <article class="announcement">
                    <div class="announcement_header">
                        <h2>
                            <?= e($announcement->getTitle()) ?>
                        </h2>
                        <div class="announcement_actions">
                            <a href="<?= $link->url('announcement.edit', ['id' => $announcement->getId()]) ?>"
                               class="manage_button">
                                Upraviť
                            </a>
                            <!-- Formulár pre vymazanie oznamu -->
                            <form method="post" action="<?= $link->url('announcement.delete') ?>">
                                <input type="hidden" name="id" value="<?= e($announcement->getId()) ?>">

                                <button type="submit" class="manage_button">
                                    Vymazať
                                </button>
                            </form>
                        </div>
                    </div>
                    <p>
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
</main>