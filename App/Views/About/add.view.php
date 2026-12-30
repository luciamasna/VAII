<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var string[]|null $errors */
?>

<main class="page_main">
    <div class="main_content">
        <h1>Pridanie fotografie</h1>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $link->url('about.save') ?>"
              enctype="multipart/form-data">



            <div class='form_group'>
                <label for="picture">Vyberte fotografiu</label>

                <input type="file" name="picture" id="picture"
                       accept="image/jpeg,image/png" required>
            </div>
            <div class="form_group">
                <label for="description">Popis fotografie</label>
                <input type="text" name="description" id="description"
                       maxlength="255"  required>
            </div>
            <button type="submit" class="manage_button">
                Pridať fotografiu
            </button>
        </form>
    </div>
</main>