<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string[] $errors */
/** @var array $values */
?>

<main class="page_main">
    <div class="registration_main">
        <h1>Registrácia pacienta</h1>
        <!-- Zobrazenie chýb registrácie -->
        <?php if (count($errors) > 0): ?>
            <div class="errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $link->url('registration.save') ?>" >

            <div class="form_group">
                <label for="first_name">Meno</label>
                <input type="text" name="first_name" id="first_name"
                       value="<?= e($values['first_name'] ?? '') ?>"
                       pattern=".*\S.*"
                       required
                       maxlength="20">
            </div>

            <div class="form_group">
                <label for="last_name">Priezvisko</label>
                <input type="text" name="last_name" id="last_name"
                       value="<?= e($values['last_name'] ?? '') ?>"
                       pattern=".*\S.*"
                       required
                       maxlength="20">
            </div>

            <div class="form_group">
                <label for="phone">Telefón</label>
                <input type="tel" name="phone" id="phone"
                       value="<?= e($values['phone'] ?? '') ?>"
                       pattern="(0|\+421)[0-9]{9}"
                       required
                       maxlength="13">
            </div>

            <div class="form_group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email"
                       value="<?= e($values['email'] ?? '') ?>"
                       required
                       maxlength="100">
            </div>

            <div class="form_group">
                <label for="address">Adresa</label>
                <input type="text" name="address" id="address"
                       value="<?= e($values['address'] ?? '') ?>"
                       pattern=".*\S.*"
                       required
                       maxlength="255">
            </div>

            <div class="form_group">
                <label for="password">Heslo</label>
                <input type="password" name="password" id="password"
                       required
                       pattern="(?=.*[A-Z])(?=.*[0-9]).*"
                       minlength="10"
                       maxlength="72">
            </div>

            <div class="form_group">
                <label for="password_confirm">Zopakovať heslo</label>
                <input type="password" name="password_confirm" id="password_confirm"
                       required
                       pattern="(?=.*[A-Z])(?=.*[0-9]).*"
                       minlength="10"
                       maxlength="72">
            </div>

            <div class="form_actions">
                <button type="submit" class="manage_button">
                    Zaregistrovať sa
                </button>

                <a href="<?= $link->url('home.index') ?>" class="manage_button">
                    Zrušiť
                </a>
            </div>

        </form>
    </div>
</main>