
<?php
/** @var \Framework\Support\LinkGenerator $link */
?>
<!-- zobrazuje sa iba zubnej asistentke/lekarovi -->
<!-- zoznam pacientov, iba zobrazenie -->
<main class="page_main">
    <div class="patients_main">
        <div class="patients_header">
            <h1>Pacienti</h1>
            <a href="<?= $link->url('patient.manage') ?>" class="manage_button">
                Spravovať pacientov
            </a>
        </div>
<!-- ak este niesu oznamy tak nemam co vypisat-->
        <?php if (empty($patients)): ?>
            <p>Momentálne nemáte žiadnych pacietnov.</p>
        <?php else: ?>
            <?php foreach ($patients as $patient): ?>
                <article class="patient">
                    <h2>
                        <?= e($patient->getFirstName()) . ' ' . e($patient->getLastName()) ?>
                    </h2>
                    <p>
                       Tel.č.:  <?= e($patient->getPhone()) ?> <br>
                        Email: <?= e($patient->getEmail()) ?> <br>
                        Adresa: <?= e($patient->getAddress()) ?> <br>
                    </p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>