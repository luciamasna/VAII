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

    public function authorize(Request $request, string $action): bool
    {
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

    public function manage(Request $request): Response
    {
        try {
            //pokusi sa nacitat vsetkych pacientov z DB
            $patients = Patient::getAll();

            //ako parameter do html() sa posle pole, ktore obsahuje vsetkych pacientov
            return $this->html([
                'patients' => $patients
            ]);

        } catch (\Exception $e) {
            throw new HttpException(500, "DB chyba: " . $e->getMessage());
        }
    }

    public function add(Request $request): Response {
        return $this->html( ['patient' => new Patient()]);
    }

    public function save(Request $request): Response {

        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        //ziska id pacienta z requestu, prevedie ho na int
        //ak je id pacienta vacsie ako 0, tak sa pokusi najst pacienta v databaze, inak vytvori noveho pacienta
        $patient = (int)$request->value('id') > 0 ? $this->findPatient($request) : new Patient();

        //nastavi hodnoty pacienta z requestu a ulozi ho do databazy
        $patient->setFromRequest($request);

        $patient->save();


        //presmeruje na stranku so zoznamom pacientov
        return $this->redirect($this->url('patient.index'));
    }

    private function findPatient(Request $request): Patient
    {
        //ziska id pacienta z requestu a pokusi sa najst pacienta v databaze
        $patient = Patient::getOne((int)$request->value('id'));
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

        return $this->redirect($this->url('patient.manage'));
    }


}