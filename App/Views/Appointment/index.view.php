
<!-- vidi iba zubna asistentka/lekar, lebo toto sluzi na spravu terminov, pacient to bude mat vo svojom profile-->
<?php
/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="page_main">
    <div class="appointments_main">
        <div class="appointments_header">
            <h1>Termíny</h1>
            <a href="<?= $link->url('appointment.manage') ?>" class="manage_button">
                Spravovať termíny
            </a>
        </div>
        <!-- ak este niesu termíny tak nemam co vypisat-->
        <?php if (empty($appointments)): ?>
            <p>Momentálne nie sú zverejnené žiadne termíny.</p>
        <?php else: ?>
            <?php foreach ($appointments as $appointment): ?>
                <?php $patient = $appointment->getPatient(); ?>

                <article class="appointment">
                    <h2>
                        <?= e(date('d.m.Y H:i', strtotime($appointment->getAppointmentDate()))) ?>
                    </h2>

                    <p>
                        <?php if ($patient !== null): ?>
                            Pacient: <?= e($patient->getFirstName() . ' ' . $patient->getLastName()) ?> <br>
                            Typ: <?= e($appointment->getReason() ?? '') ?>
                        <?php else: ?>
                            Termín je voľný
                        <?php endif; ?>
                    </p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>