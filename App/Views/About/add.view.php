<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var string[]|null $errors */
?>

<main class="page_main">
    <div class="about_main">
        <h1>Pridanie fotografie</h1>

        <?php foreach ($errors ?? [] as $error): ?>
            <div class="alert alert-danger" role="alert">
                <?= e($error) ?>
            </div>
        <?php endforeach; ?>

        <form method="post" action="<?= $link->url('about.save') ?>"
              enctype="multipart/form-data">

            <label for="picture">Vyberte fotografiu</label>

            <input type="file" name="picture" id="picture"
                   accept="image/jpeg,image/png" required>

            <button type="submit" class="manage_button">
                Pridať fotografiu
            </button>
        </form>
    </div>
</main>