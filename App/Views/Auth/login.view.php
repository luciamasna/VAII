<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */

?>

<main class="page_main">
    <div class="login_main">
        <h1>Prihlásenie</h1>

        <?php if ($message !== null): ?>
            <div class="errors">
                <p><?= e($message) ?></p>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $link->url('auth.login') ?>">
            <div class="form_group">
                <label for="username">E-mail</label>
                <input type="email" name="username" id="username"
                       required
                       maxlength="100">
            </div>

            <div class="form_group">
                <label for="password">Heslo</label>
                <input type="password" name="password" id="password"
                       required>
            </div>

            <div class="form_actions">
                <button type="submit" class="manage_button">
                    Prihlásiť sa
                </button>

                <a href="<?= $link->url('home.index') ?>" class="manage_button">
                    Zrušiť
                </a>
            </div>
        </form>

        <p>
            Ešte nemáte účet?
            <a href="<?= $link->url('registration.index') ?>">
                Zaregistrujte sa
            </a>
        </p>
    </div>
</main>