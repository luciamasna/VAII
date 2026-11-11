<?php
/** @var \Framework\Support\LinkGenerator $link */
?>
<!-- uz spravovanie pacientov-->
<main class="page_main">
    <div class="appointments_main">
        <div class="appointments_header">
            <h1>Termíny</h1>
            <a href="<?= $link->url('appointment.add') ?>" class="manage_button">
                Pridať termín
            </a>
        </div>
        <!-- ak este niesu oznamy tak nemam co vypisat-->
        <?php if (empty($appointments)): ?>
            <p>Momentálne nie sú zaregistrované žiadne termíny.</p>
        <?php else: ?>
            <?php foreach ($appointments as $appointment): ?>
                <?php $patient = $appointment->getPatient(); ?>
                <article class="appointment">
                    <div class = "appointment_header">
                        <h2>
                            <?= e(date('d.m.Y H:i', strtotime($appointment->getAppointmentDate()))) ?>
                        </h2>
                        <div class="appointment_actions">
                            <a href="<?= $link->url('appointment.edit', ['id' => $appointment->getId()]) ?>"
                               class="manage_button">
                                Upraviť
                            </a>
                            <!-- Formulár pre vymazanie oznamu -->
                            <form method="post" action="<?= $link->url('appointment.delete') ?>">
                                <input type="hidden" name="id" value="<?= e($appointment->getId()) ?>">

                                <button type="submit" class="manage_button">
                                    Vymazať
                                </button>
                            </form>
                        </div>
                    </div>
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