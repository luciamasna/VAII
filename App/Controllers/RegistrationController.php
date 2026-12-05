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
    public function authorize(Request $request, string $action): bool
    {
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
        $firstName = trim((string)$request->value('first_name'));
        $lastName = trim((string)$request->value('last_name'));
        $phone = trim((string)$request->value('phone'));
        $email = trim((string)$request->value('email'));
        $address = trim((string)$request->value('address'));
        $password = (string)$request->value('password');
        $passwordConfirm = (string)$request->value('password_confirm');


        //kontrola povinnych udajov, lebo na strane klienta to nestaci
        $errors = [];

        if ($firstName === '') {
            $errors[] = 'Zadajte meno.';
        } elseif (mb_strlen($firstName) > 20) {
            $errors[] = 'Meno môže obsahovať najviac 20 znakov.';
        }

        if ($lastName === '') {
            $errors[] = 'Zadajte priezvisko.';
        } elseif (mb_strlen($lastName) > 20) {
            $errors[] = 'Priezvisko môže obsahovať najviac 20 znakov.';
        }

        if ($phone === '') {
            $errors[] = 'Zadajte telefónne číslo.';
        } elseif (mb_strlen($phone) > 13) {
            $errors[] = 'Telefónne číslo môže obsahovať najviac 13 znakov.';
        } elseif (!preg_match('/^(0|\+421)[0-9]{9}$/D', $phone)) { //kontrola ci je cislo vo formate 0xxxxxxxx alebo +421xxxxxxxx
            //^ zaciatok reťazca, (0|\+421) buď 0 alebo +421, [0-9]{9} 9 číslic, $ koniec reťazca, D ukončenie reťazca
            $errors[] = 'Zadajte platné telefónne číslo.';
        }

        if ($email === '') {
            $errors[] = 'Zadajte e-mail.';
        } elseif (mb_strlen($email) > 100) {
            $errors[] = 'E-mail môže obsahovať najviac 100 znakov.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { //kontrola ci je email platny pomocou vstavanej funkcie filter_var
            $errors[] = 'Zadajte platnú e-mailovú adresu.';
        } else {
            $users = User::getAll('email = ?', [$email]); //kontrola ci uzivatel s tymto emailom uz existuje v DB

            if (count($users) > 0) {
                $errors[] = 'Tento e-mail je už zaregistrovaný.';
            }
        }

        if ($address === '') {
            $errors[] = 'Zadajte adresu.';
        } elseif (mb_strlen($address) > 255) {
            $errors[] = 'Adresa môže obsahovať najviac 255 znakov.';
        }

        if ($password === '') {
            $errors[] = 'Zadajte heslo.';
        } elseif (mb_strlen($password) < 10) {
            $errors[] = 'Heslo musí obsahovať aspoň 10 znakov.';
        }

        if ($passwordConfirm === '') {
            $errors[] = 'Zopakujte heslo.';
        } elseif ($password !== $passwordConfirm) {
            $errors[] = 'Zadané heslá sa nezhodujú.';
        }


        if (count($errors) > 0) {
            return $this->html([
                'errors' => $errors,
                'values' => [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'phone' => $phone,
                    'email' => $email,
                    'address' => $address
                ]
            ], 'index'); //ak su chyby, tak sa zobrazi formular(zakl index.view) s chybami
        }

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