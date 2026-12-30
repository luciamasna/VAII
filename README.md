# Webová aplikácia zubnej ambulancie

Lucia Masná

5ZYR32

## Stručný opis projektu
Táto webová aplikácia má riešiť evidenciu pacientov, plánovanie a správu termínov, ako aj poskytovanie informácií o službách zubnej ambulancie. Je určená pre pacientov, ktorí si chcú pohodlne rezervovať termíny online, a pre administrátorov ambulancie, ktorí potrebujú efektívne spravovať databázu pacientov a ich návštevy.

## Role v projekte
**Návštevník (neprihlásený používateľ)**: Má prístup k verejnej časti webovej stránky. Môže si prezerať základné informácie o ambulancii, fotografie, oznamy, kontaktné údaje a ordinačné hodiny. Má možnosť vytvoriť si pacientsky účet alebo sa prihlásiť do existujúceho účtu.

**Pacient**: Má prístup k svojmu používateľskému účtu, v ktorom si môže prezerať osobné a kontaktné údaje, dostupné termíny vyšetrení a rezervovať si voľný termín.

**Administrátor ambulancie**: Zodpovedá za správu pacientov, ich osobných a kontaktných údajov a termínov vyšetrení. Zároveň zabezpečuje správu oznamov a fotogalérie ambulancie.

## Prípady použitia podľa rolí ##
### Návštevník (neprihlásený používateľ) ###
- Zobrazenie základných informácií o zubnej ambulancii.
- Prezeranie fotografií ambulancie.
- Zobrazenie aktualít a oznamov.
- Zobrazenie kontaktných údajov a ordinačných hodín.
- Registrácia nového pacientskeho účtu.
- Prihlásenie do existujúceho používateľského účtu.

### Pacient ###
- Prihlásenie a odhlásenie z používateľského účtu.
- Zobrazenie vlastných osobných a kontaktných údajov.
- Zobrazenie kalendára s dostupnými termínmi vyšetrení.
- Zobrazenie dostupných časov vo vybraný deň.
- Výber voľného termínu a zadanie dôvodu návštevy.
- Rezervovanie voľného termínu

### Administrátor ambulancie ###
- Prihlásenie a odhlásenie z používateľského účtu.
- Zobrazenie zoznamu pacientov ambulancie.
- Dynamické vyhľadávanie pacientov podľa mena alebo priezviska.
- Pridávanie nových pacientov do evidencie ambulancie.
- Úprava osobných a kontaktných údajov pacientov.
- Odstraňovanie pacientov z evidencie.
- Zobrazenie kalendára ambulancie.
- Úprava existujúcich termínov.
- Vytváranie nových termínov vyšetrení.
- Úprava a odstraňovanie existujúcich termínov.
- Zobrazenie informácií o pacientoch priradených k jednotlivým termínom.
- Priraďovanie pacientov k voľným termínom.
- Uvoľňovanie obsadených termínov.
- Vytváranie, úprava a odstraňovanie oznamov.
- Nahrávanie a odstraňovanie fotografií ambulancie.

## Plánované entity ##
![Plánované entity](/tab.png)

### User (Používateľ) ###

Entita slúži na evidenciu používateľských účtov a zabezpečenie prihlasovania do webovej aplikácie. Obsahuje prihlasovacie údaje používateľov a ich rolu, na základe ktorej sa určujú prístupové oprávnenia.

Heslá používateľov sú v databáze uložené v hashovanej podobe.

**Hlavné atribúty:** id (primárny kľúč), email, username, password_hash, role.


### Patient (Pacient) ###

Entita slúži na evidenciu pacientov zubnej ambulancie a uchovávanie ich osobných a kontaktných údajov.

Pacient môže byť vytvorený registráciou používateľského účtu alebo priamo zubnou asistentkou. Pacient evidovaný asistentkou nemusí mať vytvorený používateľský účet.

**Hlavné atribúty:** id (primárny kľúč), user_id (cudzí kľúč), first_name, last_name, phone, address.


### Appointment (Termín) ###

Entita slúži na evidenciu voľných a rezervovaných termínov vyšetrení. Každý termín obsahuje dátum a čas konania. Obsadenosť termínu je určená priradením pacienta.

**Hlavné atribúty:** id (primárny kľúč), appointment_date, pacient_id (cudzí kľúč, môže byť NULL), reason.


### Announcement (Oznam) ###

Entita slúži na evidenciu aktualít a oznamov zubnej ambulancie. Oznamy sú dostupné všetkým návštevníkom webovej stránky a ich správu zabezpečuje zubná asistentka.

**Hlavné atribúty:** id (primárny kľúč), title, text, date.

### Photo (Fotografia) ###

Entita slúži na evidenciu fotografií zobrazovaných vo fotogalérii ambulancie. Samotné fotografie sú uložené v súborovom systéme a databáza obsahuje ich názvy.

**Hlavné atribúty:**  id (primárny kľúč), picture, description.

## Vzťahy medzi entitami
 ### User – Patient (1:1) ###

Jeden používateľský účet môže byť prepojený najviac s jedným pacientom. Pacient môže existovať aj bez používateľského účtu, pokiaľ bol do evidencie pridaný zubnou asistentkou.

Používateľský účet zubnej asistentky nie je prepojený s entitou Patient.

Vzťah je realizovaný prostredníctvom jedinečného cudzieho kľúča user_id v tabuľke patients.
### Patient – Appointment (N:1) ###

Jeden pacient môže mať priradených viacero termínov, pričom každý termín môže byť priradený najviac jednému pacientovi.

Termín môže existovať aj bez priradeného pacienta, čo znamená, že je voľný.

Vzťah je realizovaný prostredníctvom cudzieho kľúča patient_id v tabuľke appointments.

Entity Announcement a Photo sú samostatné entity bez priamych databázových vzťahov s ostatnými entitami.

## Hlavné stránky aplikácie
**1. Úvodná stránka**

Úvodná stránka obsahuje základný obsah webovej aplikácie a navigáciu umožňujúcu prechod na ďalšie stránky. Súčasťou stránky je bočný panel s ordinačnými hodinami, najnovšími oznamami a často kladenými otázkami.

**2. O nás**

Stránka obsahuje základné informácie o zubnej ambulancii a dynamickú fotogalériu. Prihlásená zubná asistentka má možnosť pridávať a odstraňovať fotografie.
**3. Oznamy**

Stránka zobrazuje aktuálne oznamy a novinky týkajúce sa zubnej ambulancie. Oznamy sú načítavané z databázy a zoradené od najnovších.

**4. Prihlásenie a registrácia**

Prihlasovací formulár umožňuje používateľom prihlásiť sa do existujúceho účtu. Registračný formulár umožňuje novým pacientom vytvoriť si používateľský účet.

Po úspešnom prihlásení sa používateľovi sprístupnia funkcionality podľa jeho používateľskej roly.

**5. Môj účet (Pacient)**

Stránka obsahuje osobné a kontaktné údaje prihláseného pacienta a interaktívny kalendár s dostupnými termínmi vyšetrení.

Pacient si môže vybrať voľný termín, zadať dôvod návštevy a vytvoriť rezerváciu bez opätovného načítania celej stránky.

**6. Správa termínov (Zubná asistentka)**

Stránka umožňuje zubnej asistentke spravovať termíny vyšetrení prostredníctvom interaktívneho kalendára.

Asistentka môže vytvárať, upravovať a odstraňovať termíny, zobrazovať ich obsadenosť a informácie o objednaných pacientoch.

**7. Správa pacientov (Zubná asistentka)**

Stránka umožňuje zobrazovať zoznam evidovaných pacientov, dynamicky vyhľadávať pacientov podľa mena alebo priezviska a spravovať ich osobné a kontaktné údaje.

Asistentka môže pridávať, upravovať a odstraňovať záznamy pacientov.

**8. Správa oznamov (Zubná asistentka)**

Stránka umožňuje vytvárať, upravovať a odstraňovať oznamy zobrazované vo verejnej časti webovej aplikácie.


## Rozdelenie funkcionality

### Základné funkcie ###

Základné funkcie predstavujú hlavné funkcionality webovej aplikácie, ktoré sú nevyhnutné na zabezpečenie jej správneho fungovania a splnenie požiadaviek semestrálnej práce.

#### Verejná časť aplikácie ####

- Zobrazenie základných informácií o ambulancii.
- Zobrazenie oznamov.
- Zobrazenie troch najnovších oznamov v bočnom paneli.
- Zobrazenie fotogalérie ambulancie.
- Zobrazenie kontaktných údajov a ordinačných hodín.
- Registrácia pacientov a prihlasovanie používateľov.

#### Funkcie pacienta ####

- Zobrazenie vlastných osobných a kontaktných údajov.
- Zobrazenie kalendára s dostupnými termínmi.
- Výber konkrétneho dátumu a času vyšetrenia.
- Zadanie dôvodu návštevy.
- Rezervácia voľného termínu

#### Funkcie zubnej asistentky (administrátora ambulancie) ####

- Evidencia a správa pacientov.
- Dynamické vyhľadávanie pacientov.
- Správa voľných a obsadených termínov.
- Priraďovanie pacientov k termínom vyšetrení.
- Správa oznamov ambulancie.
- Nahrávanie a odstraňovanie fotografií.

 #### Technické a bezpečnostné funkcie ####

- Autentifikácia používateľov a riadenie prístupových oprávnení podľa používateľských rolí.
- Validácia používateľských vstupov na strane klienta aj servera.
- Hashovanie a overovanie hesiel používateľov.
- Ochrana pred SQL injection pomocou parametrizovaných SQL požiadaviek.
- Ochrana pred XSS útokmi prostredníctvom escapovania používateľských vstupov.
- Regenerovanie identifikátora session po úspešnom prihlásení.
- Implementácia nahrávania a správy fotografií ambulancie.
- Kontrola povolených HTTP metód pri operáciách meniacich údaje.
- Používanie databázových transakcií pri vybraných operáciách.
- Kontrola duplicity termínov vyšetrení.
- Ochrana pred súbežnou rezerváciou rovnakého voľného termínu.
- Kontrola typu a veľkosti nahrávaných fotografií na strane servera.
- Generovanie náhodných názvov nahrávaných súborov.
- Responzívne používateľské rozhranie prispôsobené rôznym zariadeniam.

### Rozširujúce funkcie ###

Rozširujúce funkcie predstavujú doplnkové možnosti aplikácie, ktoré môžu byť implementované v závislosti od časových možností po dokončení základnej funkcionality.

- Filtrovanie dostupných termínov podľa dátumu a typu vyšetrenia.
- Zobrazenie dátumu poslednej absolvovanej preventívnej prehliadky pacienta.
- Farebné rozlíšenie voľných a obsadených termínov v kalendári.
- Zobrazenie prehľadových štatistík o počte pacientov, rezervácií a absolvovaných vyšetrení.
- Možnosť pridávania, úpravy a odstraňovania aktualít a oznamov prostredníctvom administračného rozhrania.
- Možnosť správy pracovných ponúk v sekcii Kariéra.
- Automatické odosielanie e-mailových potvrdení o vytvorení alebo zrušení rezervácie.
- Export zoznamu rezervovaných termínov.
- Rozšírené vyhľadávanie a filtrovanie pacientov podľa viacerých kritérií.

# Prihlasovacie udaje pre testvanie aplikacie #
##Zubná asistentka (administrátor ambulancie)##
- Email: asistentka@ambulancia.sk
- Heslo: Asistentka123456

## Pacienti ##
Pacient 1:
- Email: martin@example.com
- Heslo: MartinTest123456
Pacient 2:
- Email: lucia@example.com
- Heslo: LuciaTest123456
Pacient 3:
- Email: peter@example.com
- Heslo: PeterTest123456
