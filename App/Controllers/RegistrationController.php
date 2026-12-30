<?php


namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\User;
use App\Models\Patient;
use Framework\Http\HttpException;
use Framework\DB\Connection;

class RegistrationController extends BaseController
{
    //sluzi na autorizaciu, ci je uzivatel prihlaseny a ma pravo pristupu k danej akcii
    public function authorize(Request $request, string $action): bool
    {
        //akcie su dostupne len pre neprihlaseneho uzivatela
        return !$this->user->isLoggedIn();
    }
    public function index(Request $request): Response
    {
        return $this->html([
            'errors' => [],
            'values' => []
        ]);
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        //yiskanie udajov z registracie
        $firstName = $request->value('first_name');
        $lastName = $request->value('last_name');
        $phone = $request->value('phone');
        $email = $request->value('email');
        $address = $request->value('address');
        $password = $request->value('password');
        $passwordConfirm = $request->value('password_confirm');

        //kontrola povinnych udajov, lebo na strane klienta to nestaci
        $errors = [];

        // Kontrola mena
        if (!is_string($firstName) || trim($firstName) === '') {
            $errors[] = 'Zadajte meno.';
        } elseif (mb_strlen(trim($firstName)) > 20) {
            $errors[] = 'Meno môže obsahovať najviac 20 znakov.';
        }

        // Kontrola priezviska
        if (!is_string($lastName) || trim($lastName) === '') {
            $errors[] = 'Zadajte priezvisko.';
        } elseif (mb_strlen(trim($lastName)) > 20) {
            $errors[] = 'Priezvisko môže obsahovať najviac 20 znakov.';
        }

        // Kontrola telefonneho cisla
        if (!is_string($phone) || trim($phone) === '') {
            $errors[] = 'Zadajte telefónne číslo.';
        } elseif (mb_strlen(trim($phone)) > 13) {
            $errors[] = 'Telefónne číslo môže obsahovať najviac 13 znakov.';
        } elseif (!preg_match('/^(0|\+421)[0-9]{9}$/D', trim($phone))) {
            $errors[] = 'Zadajte platné telefónne číslo.';
        }

        // Kontrola emailu
        if (!is_string($email) || trim($email) === '') {
            $errors[] = 'Zadajte e-mail.';
        } elseif (mb_strlen(trim($email)) > 100) {
            $errors[] = 'E-mail môže obsahovať najviac 100 znakov.';
        } elseif (!filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Zadajte platnú e-mailovú adresu.';
        } else {
            $users = User::getAll('email = ?', [trim($email)]);

            if (count($users) > 0) {
                $errors[] = 'Tento e-mail je už zaregistrovaný.';
            }
        }

        // Kontrola adresy
        if (!is_string($address) || trim($address) === '') {
            $errors[] = 'Zadajte adresu.';
        } elseif (mb_strlen(trim($address)) > 255) {
            $errors[] = 'Adresa môže obsahovať najviac 255 znakov.';
        }

        // Kontrola hesla
        if (!is_string($password) || $password === '') {
            $errors[] = 'Zadajte heslo.';
        } elseif (mb_strlen($password) < 10) {
            $errors[] = 'Heslo musí obsahovať minimálne 10 znakov.';
        } elseif (strlen($password) > 72) {
            $errors[] = 'Heslo je príliš dlhé. Môže obsahovať najviac 72 bajtov.';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Heslo musí obsahovať aspoň jedno veľké písmeno.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Heslo musí obsahovať aspoň jednu číslicu.';
        }

// Kontrola potvrdenia hesla
        if (!is_string($passwordConfirm) || $passwordConfirm === '') {
            $errors[] = 'Zopakujte heslo.';
        } elseif ($password !== $passwordConfirm) {
            $errors[] = 'Zadané heslá sa nezhodujú.';
        }


        // Spracovanie validacnych chyb
        if (!empty($errors)) {
            return $this->html([
                'errors' => $errors,
                'values' => [
                    'first_name' => is_string($firstName) ? $firstName : '',
                    'last_name' => is_string($lastName) ? $lastName : '',
                    'phone' => is_string($phone) ? $phone : '',
                    'email' => is_string($email) ? $email : '',
                    'address' => is_string($address) ? $address : ''
                ]
            ], 'index');
        }

        // Odstranenie okrajovych medzier z validovanych udajov
        $firstName = trim($firstName);
        $lastName = trim($lastName);
        $phone = trim($phone);
        $email = trim($email);
        $address = trim($address);

        //ak nie su chyby, tak sa vytvori novy uzivatel a ulozi sa do DB
        $user = new User();
        $user->setEmail($email);
        $user->setPasswordHash(password_hash($password, PASSWORD_DEFAULT));
        $user->setRole('patient');

        //vytvorenie pacienta a ulozenie do DB
        $patient = new Patient();
        $patient->setFirstName($firstName);
        $patient->setLastName($lastName);
        $patient->setPhone($phone);
        $patient->setEmail($email);
        $patient->setAddress($address);


        //kedze user a patient su prepojene tabulkz 1:1 tak vkladanie do user a patient musi byt v transakcii,
        //aby sa zabezpecilo, ze ak sa nepodari vlozit user alebo patient, tak sa vsetko vrati spat
        $connection = Connection::getInstance();

        try {
            $connection->beginTransaction();

            $user->save();

            $patient->setUserId($user->getId());
            $patient->save();

            $connection->commit();

        } catch (\Exception $e) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            $errors[] = 'Registrácia sa nepodarila. Skúste to znova.';

            return $this->html([
                'errors' => $errors,
                'values' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'phone' => $phone,
                    'email' => $email,
                    'address' => $address
                ]
            ], 'index');
        }
        return $this->redirect($this->url('home.index'));//ak sa registracia podarila, tak sa presmeruje na hlavnu stranku
    }
}