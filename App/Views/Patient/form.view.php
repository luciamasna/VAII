<?php

/** @var \App\Models\Patient $patient */
/** @var \Framework\Support\LinkGenerator $link */

?>


<!-- Zobrazenie chyb formulara pacientov -->
<?php if (!empty($errors)): ?>
    <div class="errors">
        <?php foreach ($errors as $error): ?>
            <p><?= e($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- method urcuje spôsob odosielania dát, a action urcuje URL, na ktorú sa form odosle -->
<form method="post" action="<?= $link->url('patient.save') ?>">

    <!-- skryte pole pre ID pacienta, aby sa vedelo, ktorý pacient sa upravuje alebo ci to je novy pacient-->
    <input type="hidden" name="id" value="<?= e($patient->getId() ?? '') ?>">

    <div class="form_group">
        <!-- label popisuje vstupne pole ktore ma id title -->

        <label for="first_name">Meno pacienta</label>
        <!--input vstupne pole pre nazov pacienta-->
        <!-- type="text" je jednoriadkove vstupne pole-->
        <!--name nazov pod ktorym sa hodnota odosle-->
        <!-- value  hodnota vo formulari bud je alebo ju uzivatel zada-->
        <!-- required pole musi byt vyplnene-->
        <input type="text"
               name="first_name"
               id="first_name"
               value="<?= e($patient->getFirstName() ?? '') ?>"
               maxlength="20"
               pattern=".*\S.*"
               required>
    </div>

    <div class="form_group">
        <label for="last_name">Priezvisko pacienta</label>
        <input type="text"
               name="last_name"
               id="last_name"
               value="<?= e($patient->getLastName() ?? '') ?>"
               maxlength="20"
               pattern=".*\S.*"
               required>
    </div>

    <div class="form_group">
        <label for="phone">Telefónne číslo</label>
        <input type="text"
               name="phone"
               id="phone"
               value="<?= e($patient->getPhone() ?? '') ?>"
               pattern="(0|\+421)[0-9]{9}"
               maxlength="13"
               required>
    </div>

    <div class="form_group">
        <label for="email">Email</label>
        <input type="email"
               name="email"
               id="email"
               value="<?= e($patient->getEmail() ?? '') ?>"
               maxlength="100"
               required>
    </div>

    <div class="form_group">
        <label for="address">Adresa</label>
        <input type="text"
               name="address"
               id="address"
               value="<?= e($patient->getAddress() ?? '') ?>"
               maxlength="255"
               required>
    </div>

    <!-- div pre tlacidla ulozit a zrusit -->
    <div class="form_actions">
        <!-- po kliknuti odosle formular podla toho co je vo form-->
        <button type="submit"
                class="manage_button"> Uložiť
        </button>

        <!-- tlacidlo zrusit, ktore presmeruje na stranku spravy oznamov, lebo nechceme nic ulozit -->
        <a href="<?= $link->url('patient.index') ?>" class="manage_button">
            Zrušiť
        </a>

    </div>

</form>
