<?php

namespace App\Controllers;


use App\Models\Patient;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Appointment;
use Framework\DB\Connection;


class PatientController extends BaseController
{

    //sluzi na autorizaciu, ci je uzivatel prihlaseny a ma pravo pristupu k danej akcii
    public function authorize(Request $request, string $action): bool
    {
        //akcie su dostupne len pre prihlaseneho uzivatela s rola "assistant"
        return $this->user->isLoggedIn()
            && $this->user->getRole() === 'assistant';
    }

    public function index(Request $request): Response
    {
        try {
            //pokusi sa nacitat vsetkych pacientov z DB
            $patients = Patient::getAll();

            //ako parameter do html() sa posle pole, ktore obsahuje vsetkych pacientov
            return $this->html([
                'patients' => $patients,
            ]);

        } catch (\Exception $e) {
            throw new HttpException(500, "DB chyba: " . $e->getMessage());
        }
    }

    public function add(Request $request): Response {
        return $this->html( ['patient' => new Patient()]);
    }

    //ulozi pacienta do databazy
    public function save(Request $request): Response {

        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $firstName = $request->value('first_name');
        $lastName = $request->value('last_name');
        $phone = $request->value('phone');
        $email = $request->value('email');
        $address = $request->value('address');

        $errors = [];

        // Kontrola mena
        if (!is_string($firstName) || trim($firstName) === '') {
            $errors[] = 'Zadajte meno pacienta.';
        } elseif (mb_strlen(trim($firstName)) > 20) {
            $errors[] = 'Meno môže obsahovať maximálne 20 znakov.';
        }

        // Kontrola priezviska
        if (!is_string($lastName) || trim($lastName) === '') {
            $errors[] = 'Zadajte priezvisko pacienta.';
        } elseif (mb_strlen(trim($lastName)) > 20) {
            $errors[] = 'Priezvisko môže obsahovať maximálne 20 znakov.';
        }

        // Kontrola telefonneho cisla
        if (!is_string($phone) || trim($phone) === '') {
            $errors[] = 'Zadajte telefónne číslo.';
        } elseif (mb_strlen(trim($phone)) > 13) {
            $errors[] = 'Telefónne číslo môže obsahovať maximálne 13 znakov.';
        } elseif (!preg_match('/^(0|\+421)[0-9]{9}$/D', trim($phone))) {
            $errors[] = 'Zadajte telefónne číslo v správnom formáte.';
        }

        // Kontrola emailovej adresy
        if (!is_string($email) || trim($email) === '') {
            $errors[] = 'Zadajte e-mailovú adresu.';
        } elseif (mb_strlen(trim($email)) > 100) {
            $errors[] = 'E-mail môže obsahovať maximálne 100 znakov.';
        } elseif (!filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Zadajte platnú e-mailovú adresu.';
        }

        // Kontrola adresy
        if (!is_string($address) || trim($address) === '') {
            $errors[] = 'Zadajte adresu pacienta.';
        } elseif (mb_strlen(trim($address)) > 255) {
            $errors[] = 'Adresa môže obsahovať maximálne 255 znakov.';
        }

        //ziska id pacienta z requestu
        $id = $request->value('id');
        //ak id pacienta je null alebo prazdny retezec, tak sa pokusi najst pacienta v databaze, inak vytvori noveho pacienta
        $patient = ($id === null || $id === '')
            ? new Patient()
            : $this->findPatient($request);

        // Spracovanie validacnych chyb
        if (!empty($errors)) {
            $patient->setFirstName(is_string($firstName) ? $firstName : '');
            $patient->setLastName(is_string($lastName) ? $lastName : '');
            $patient->setPhone(is_string($phone) ? $phone : '');
            $patient->setEmail(is_string($email) ? $email : '');
            $patient->setAddress(is_string($address) ? $address : '');

            return $this->html([
                'patient' => $patient,
                'errors' => $errors
            ], $patient->getId() === null ? 'add' : 'edit');
        }

        //nastavi hodnoty pacienta z requestu a ulozi ho do databazy
        // Nastavenie validovanych udajov pacienta
        $patient->setFirstName(trim($firstName));
        $patient->setLastName(trim($lastName));
        $patient->setPhone(trim($phone));
        $patient->setEmail(trim($email));
        $patient->setAddress(trim($address));

        $patient->save();


        //presmeruje na stranku so zoznamom pacientov
        return $this->redirect($this->url('patient.index'));
    }

    //pomocna metoda, ktora najde pacienta v databaze podla id z requestu
    private function findPatient(Request $request): Patient
    {
        // Kontrola identifikatora pacienta
        $id = filter_var($request->value('id'), FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0 || $id > 2147483647) {
            throw new HttpException(400, 'Neplatný identifikátor pacienta.');
        }

        // Vyhladanie pacienta v databaze
        $patient = Patient::getOne($id);
        //ak pacient neexistuje, tak vyhodi 404 chybu
        if ($patient === null) {
            throw new HttpException(404, 'Pacient neexistuje.');
        }
        return $patient;
    }


    public function edit(Request $request): Response
    {
        //najde pacienta v databaze podla id z requestu a posle ho do view
        return $this->html(['patient' => $this->findPatient($request)]);
    }

    //akcia pre vymazanie pacienta
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $patient = $this->findPatient($request);
        $user = $patient->getUser();

        $connection = Connection::getInstance();

        try {
            $connection->beginTransaction();

            // Načíta všetky termíny
            $appointments = Appointment::getAll();

            // Uvoľní termíny patriace vymazávanému pacientovi
            foreach ($appointments as $appointment) {
                if ($appointment->getPatientId() === $patient->getId()) {
                    $appointment->setPatientId(null);
                    $appointment->setReason(null);
                    $appointment->save();
                }
            }

            // Vymaže pacienta
            $patient->delete();

            // Ak má pacient používateľský účet, vymaže aj ten
            if ($user !== null) {
                $user->delete();
            }

            $connection->commit();

        } catch (\Exception $e) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            throw new HttpException(500, 'Pacienta sa nepodarilo vymazať.');
        }

        return $this->redirect($this->url('patient.index'));
    }

    //akcia pre vyhladavanie pacientov podla mena alebo priezviska
    public function search(Request $request): Response {
        // Ziskanie hladaneho textu
        $search = $request->value('search') ?? '';

        // Validacia vstupu
        if (!is_string($search) || mb_strlen($search) > 100) {
            throw new HttpException(400, 'Neplatný vyhľadávací text.');
        }

        $search = trim($search);

        // Vyhladanie pacientov
        if ($search === '') {
            $patients = Patient::getAll();
        } else {
            $patients = Patient::getAll(
                'first_name LIKE ? OR last_name LIKE ?', //SQL dotaz na vyhladanie pacientov podla mena alebo priezviska
                ['%' . $search . '%', '%' . $search . '%']//parametre pre SQL dotaz, ? sa nahradi %search%
            );
        }

        // Vratenie vysledkov vo formate JSON
        return $this->json($patients);
    }


}