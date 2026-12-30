<?php

/** @var \App\Models\Appointment $appointment */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Patient[] $patients */
/** @var string[] $errors */

?>
<!-- Zobrazenie chyb formulara terminu -->
<?php if (!empty($errors)): ?>
    <div class="errors">
        <?php foreach ($errors as $error): ?>
            <p><?= e($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= $link->url('appointment.save') ?>">

    <input type="hidden" name="id" value="<?= e($appointment->getId() ?? '') ?>">

    <div class="form_group">

        <label for="appointment_date">Dátum termínu</label>

        <input type="datetime-local"
               name="appointment_date"
               id="appointment_date"
               value="<?= e(str_replace(' ', 'T', substr($appointment->getAppointmentDate(), 0, 16))) ?>"
               required>
    </div>

    <div class="form_group">
        <label for="patient_id">Pacient</label>
        <select name="patient_id" id="patient_id">
            <option value="">Voľný termín</option>

            <?php foreach ($patients as $patient): ?>
                <option
                        value="<?= e($patient->getId()) ?>"
                        <?= $appointment->getPatientId() === $patient->getId()
                                ? 'selected'
                                : '' ?>
                >
                    <?= e($patient->getFirstName() . ' ' . $patient->getLastName()) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form_group">
        <label for="reason">Typ</label>
        <input type="text"
               name="reason"
               id="reason"
               value="<?= e($appointment->getReason() ?? '') ?>"
               maxlength="255">
    </div>


    <!-- div pre tlacidla ulozit a zrusit -->
    <div class="form_actions">
        <button type="submit"
                class="manage_button"> Uložiť
        </button>

        <a href="<?= $link->url('appointment.index') ?>" class="manage_button">
            Zrušiť
        </a>

    </div>

</form>
