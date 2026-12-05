<?php
namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Patient;
use Framework\Http\HttpException;
use App\Models\Appointment;


class PatientDashboardController extends BaseController {

    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn()
            && $this->user->getRole() === 'patient';
    }
    public function index(Request $request): Response
    {
        $patients = Patient::getAll('user_id = ?', [$this->user->getId()]);

        if (count($patients) !== 1) {
            throw new HttpException(404, 'Profil pacienta neexistuje.');
        }

        $patient = $patients[0];

        $appointments = Appointment::getAll(
            'patient_id IS NULL AND appointment_date > NOW()'
        );

        return $this->html([
            'patient' => $patient,
            'appointments' => $appointments
        ]);
    }

}
