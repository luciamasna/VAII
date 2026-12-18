<?php
/** @var \Framework\Support\LinkGenerator $link */
?>
<!-- uz spravovanie pacientov-->
<main class="page_main">
    <div class="patients_main">
        <div class="patients_header">
            <h1>Pacienti</h1>
            <a href="<?= $link->url('patient.add') ?>" class="manage_button">
                Pridať pacienta
            </a>
        </div>
        <!-- vyhladavanie pacientov -->
        <div class="patient_search">
            <label for="patient-search">Vyhľadať pacienta:</label>
            <input type="search"
                   id="patient-search"
                   name="search"
                   placeholder="Zadajte meno alebo priezvisko"
                   maxlength="100">
        </div>

        <div id="patient-list">
            <!-- ak este niesu oznamy tak nemam co vypisat-->
            <?php if (empty($patients)): ?>
                <p>Momentálne nie sú zaregistrovaní žiadni pacienti.</p>
            <?php else: ?>
                <?php foreach ($patients as $patient): ?>
                    <article class="patient">
                        <div class = "patient_header">
                            <h2>
                                <?= e($patient->getFirstName()) . ' ' . e($patient->getLastName()) ?>
                            </h2>
                            <div class="patient_actions">
                                <a href="<?= $link->url('patient.edit', ['id' => $patient->getId()]) ?>"
                                   class="manage_button">
                                    Upraviť
                                </a>
                                <!-- Formulár pre vymazanie oznamu -->
                                <form method="post" action="<?= $link->url('patient.delete') ?>">
                                    <input type="hidden" name="id" value="<?= e($patient->getId()) ?>">

                                    <button type="submit" class="manage_button">
                                        Vymazať
                                    </button>
                                </form>
                            </div>
                        </div>
                        <p>
                            Tel.č.:  <?= e($patient->getPhone()) ?> <br>
                            Email: <?= e($patient->getEmail()) ?> <br>
                            Adresa: <?= e($patient->getAddress()) ?> <br>
                        </p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>