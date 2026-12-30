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

<!-- Formulár na pridanie alebo úpravu oznamu -->
<form method="post" action="<?= $link->url('announcement.save') ?>">
    <input type="hidden" name="id" value="<?= e($announcement->getId() ?? '') ?>">

    <!--nazov oznamu-->
    <div class="form_group">
        <label for="title">Názov oznamu</label>
        <input type="text"
               name="title"
               id="title"
               value="<?= e($announcement->getTitle() ?? '') ?>"
               required
               maxlength="30">
    </div>
    <!--text oznamu-->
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

    <!-- tlacidla ulozit a zrusit -->
    <div class="form_actions">
        <button type="submit"
                class="manage_button"> Uložiť
        </button>

        <a href="<?= $link->url('announcement.manage') ?>" class="manage_button">
            Zrušiť
        </a>

    </div>

</form>
