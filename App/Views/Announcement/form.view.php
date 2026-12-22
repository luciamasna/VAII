<?php

/** @var \App\Models\Announcement $announcement */
/** @var \Framework\Support\LinkGenerator $link */
/** @var string[] $errors */

?>


<!-- Zobrazenie chyb formulara oznamu -->
<?php if (!empty($errors)): ?>
    <div class="errors">
        <?php foreach ($errors as $error): ?>
            <p><?= e($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- method urcuje spôsob odosielania dát, a action urcuje URL, na ktorú sa form odosle -->
<form method="post" action="<?= $link->url('announcement.save') ?>">

    <!-- skryte pole pre ID oznamu, aby sa vedelo, ktorý oznam sa upravuje alebo ci to je novy oznam-->
    <input type="hidden" name="id" value="<?= e($announcement->getId() ?? '') ?>">

    <div class="form_group">
        <!-- label popisuje vstupne pole ktore ma id title -->

        <label for="title">Názov oznamu</label>
        <!--input vstupne pole pre nazov oznamu-->
        <!-- type="text" je jednoriadkove vstupne pole-->
        <!--name nazov pod ktorym sa hodnota odosle-->
        <!-- value  hodnota vo formulari bud je alebo ju uzivatel zada-->
        <!-- required pole musi byt vyplnene-->
        <input type="text"
               name="title"
               id="title"
               value="<?= e($announcement->getTitle() ?? '') ?>"
               required
               maxlength="30">
    </div>

    <div class="form_group">
        <label for="text">Text oznamu</label>
        <!-- textarea je viacriadkove vstupne pole-->
        <!-- name nazov pod ktorym sa hodnota odosle-->
        <textarea name="text"
                  id="text"
                  rows="6"
                  required
                  maxlength="5000"><?= e($announcement->getText() ?? '') ?></textarea>
    </div>

    <!-- div pre tlacidla ulozit a zrusit -->
    <div class="form_actions">
        <!-- po kliknuti odosle formular podla toho co je vo form-->
        <button type="submit"
                class="manage_button"> Uložiť
        </button>

        <!-- tlacidlo zrusit, ktore presmeruje na stranku spravy oznamov, lebo nechceme nic ulozit -->
        <a href="<?= $link->url('announcement.manage') ?>" class="manage_button">
            Zrušiť
        </a>

    </div>

</form>
