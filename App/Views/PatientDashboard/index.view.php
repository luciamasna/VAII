<?php
/**
 * @var \Framework\Support\LinkGenerator $link
 */
?>
<!-- profil prihlaseneho uzivatela-->
<!-----------Hlavna cast stranky - Kalendar---------->
<main class = "page_main">
        <div class = "patientDashboard_main">
            <h1>Rezervácia termínov</h1>
            <?php require __DIR__ . '/../Components/calendar.view.php'; ?>
        </div>

        <!--Bocny panel stranky-->
        <aside>

            <!-- Informacie o prihlasenom pouzivatelovi -->
            <div class =  "sidebar_card sidebar_card_first">
                <h2>Osobné informácie</h2>
                <!-- Pouzitie definition list na zobrazenie udajov kde dt je názov a dd je hodnota -->
                <dl>
                    <dt>Meno:</dt>
                    <dd>menoUzivatela</dd>
                    <dt>Priezvisko:</dt>
                    <dd>priezviskoUzivatela</dd>
                    <dt>Tel. c:</dt>
                    <dd>+421 900 000 000</dd>
                    <dt>Adresa:</dt>
                    <dd>adresaUzivatela</dd>
                </dl>
                <button>Upraviť údaje</button>
            </div>

            <!--Datum poslednej preventivnej prehliadky prihlaseneho uzivatela-->
            <div class= "sidebar_card">
                <h2>Posledná preventivná prehliadka</h2>
                <time datetime="2024-01-01">01.01.2024</time>
            </div>

            <div class = "sidebar_card">
                <h2>Často kladené otázky</h2>
                <div class = "question">
                    <h3>Otázka 1</h3>
                </div>
                <div class = "question">
                    <h3>Otázka 2</h3>
                </div>
                <div class = "question">
                    <h3>Otázka 3</h3>
                </div>
            </div>
        </aside>
</main>