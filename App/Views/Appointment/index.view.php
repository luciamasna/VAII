
<!-- vidi iba zubna asistentka/lekar, lebo toto sluzi na spravu terminov, pacient to bude mat vo svojom profile-->
<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Appointment[] $appointments */
?>

<main class="page_main">
    <div class="appointments_main">
        <div class="appointments_header">
            <h1>Termíny</h1>
            <a href="<?= $link->url('appointment.add') ?>" class="manage_button">
                Pridať termín
            </a>
        </div>

        <?php require __DIR__ . '/../Components/calendar.view.php'; ?>

        <!-- Skryty zoznam termínov, ktorý sa používa na zobrazenie dátumov v kalendári pomocou JavaScriptu -->
        <div hidden>
            <?php foreach ($appointments as $appointment): ?>
                <?php $patient = $appointment->getPatient(); ?>

                <article class="appointment">
                    <time class="appointment_date"
                          datetime="<?= e($appointment->getAppointmentDate()) ?>">
                    </time>

                    <?php if ($patient !== null): ?>
                        <span class="appointment_patient">
                            <?= e($patient->getFirstName() . ' ' . $patient->getLastName()) ?>
                        </span>

                        <span class="appointment_reason">
                            <?= e($appointment->getReason() ?? '') ?>
                        </span>
                    <?php endif; ?>
                    <a class="appointment_edit"
                       href="<?= $link->url('appointment.edit', ['id' => $appointment->getId()]) ?>">
                        Upraviť
                    </a>
                    <form class="appointment_delete" method="post"
                          action="<?= $link->url('appointment.delete') ?>">
                        <input type="hidden" name="id" value="<?= e($appointment->getId()) ?>">
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</main>