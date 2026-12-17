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
<!-- method urcuje spôsob odosielania dát, a action urcuje URL, na ktorú sa form odosle -->
<form method="post" action="<?= $link->url('appointment.save') ?>">

    <!-- skryte pole pre ID terminu, aby sa vedelo, ktorý pacient sa upravuje alebo ci to je novy pacient-->
    <input type="hidden" name="id" value="<?= e($appointment->getId() ?? '') ?>">

    <div class="form_group">
        <!-- label popisuje vstupne pole ktore ma id title -->

        <label for="appointment_date">Dátum termínu</label>
        <!--input vstupne pole pre nazov pacienta-->
        <!-- type="text" je jednoriadkove vstupne pole-->
        <!--name nazov pod ktorym sa hodnota odosle-->
        <!-- value  hodnota vo formulari bud je alebo ju uzivatel zada-->
        <!-- required pole musi byt vyplnene-->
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
        <!-- po kliknuti odosle formular podla toho co je vo form-->
        <button type="submit"
                class="manage_button"> Uložiť </button>

        <!-- tlacidlo zrusit, ktore presmeruje na kalendar lebo nechceme nic ulozit -->
        <a href="<?= $link->url('appointment.index') ?>" class="manage_button">
            Zrušiť
        </a>

    </div>

</form>
