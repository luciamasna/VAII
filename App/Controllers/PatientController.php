<?php

namespace App\Controllers;

use App\Models\Announcement;
use App\Models\Patient;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class PatientController extends BaseController
{
    public function index(Request $request): Response
    {
        try {
            //pokusi sa nacitat vsetkych pacientov z DB
            $patients = Patient::getAll();
            //potrebujem si nacitat oznamy z databazy a zobrazit ich na hlavnej stranke
            $announcements = Announcement::getAll();

            //zoradim oznamy podla id zostupne, aby sa najnovsi oznam zobrazil ako prvy
            usort($announcements, function ($a, $b) {
                return $b->getId() <=> $a->getId();//tu porovnava id oznamov a zoradi ich zostupne
            });

            //vyberiem len 3 najnovsie oznamy
            $latestAnnouncements = array_slice($announcements, 0, 3);

            //ako parameter do html() sa posle pole, ktore obsahuje vsetkych pacientov
            return $this->html([
                'patients' => $patients,
                'latestAnnouncements' => $latestAnnouncements,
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
        //najde pacienta v databaze podla id z requestu
        $patient = $this->findPatient($request);
        //vymaze pacienta z databazy
        $patient->delete();

        return $this->redirect($this->url('patient.manage'));
    }


}