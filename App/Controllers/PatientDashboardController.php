<?php
namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Patient;
use Framework\Http\HttpException;
use App\Models\Appointment;


//Sluzi na zobrazenie uctu pacienta a rezervovanie terminov
//Zobrazuje sa iba prihlasenemu pacientovi
class PatientDashboardController extends BaseController {

    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn()
            && $this->user->getRole() === 'patient';
    }
    public function index(Request $request): Response
    {
        $patient = $this->findCurrentPatient();

        $appointments = Appointment::getAll(
            'patient_id IS NULL AND appointment_date > NOW()'
        );

        return $this->html([
            'patient' => $patient,
            'appointments' => $appointments
        ]);
    }

    public function book(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        //toto ziskavame zo servera
        $patient = $this->findCurrentPatient();

        //toto ziskavame z POST requestu
        $id = filter_var($request->value('id'), FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new HttpException(400, 'Neplatný identifikátor termínu.');
        }

        $appointment = Appointment::getOne($id);

        if ($appointment === null) {
            throw new HttpException(404, 'Termín neexistuje.');
        }

        $reason = $request->value('reason');

        if (!is_string($reason) || trim($reason) === '') {
            throw new HttpException(400, 'Zadajte dôvod návštevy.');
        }

        $reason = trim($reason);

        if (mb_strlen($reason) > 255) {
            throw new HttpException(400, 'Dôvod návštevy môže obsahovať najviac 255 znakov.');
        }

        if ($appointment->getPatientId() !== null) {
            throw new HttpException(409, 'Termín je už obsadený.');
        }

        if (new \DateTime($appointment->getAppointmentDate()) <= new \DateTime()) {
            throw new HttpException(400, 'Nie je možné rezervovať termín v minulosti.');
        }

        //pokusi sa rezervovat termin pre pacienta, ak sa nepodari, tak vyhodi chybu 409
        if (!$appointment->book($patient->getId(), $reason)) {//tu sa vola metoda bool co je metoda modulu
            throw new HttpException(409, 'Termín už nie je dostupný.');
        }

        return $this->json([
            'success' => true,
            'appointment_id' => $appointment->getId()
        ]);
    }

    private function findCurrentPatient(): Patient
    {
        $patients = Patient::getAll('user_id = ?', [$this->user->getId()]);

        if (count($patients) !== 1) {
            throw new HttpException(404, 'Profil pacienta neexistuje.');
        }

        return $patients[0];
    }

}
