<?php

namespace App\Controllers;


use App\Models\Appointment;

use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Patient;

class AppointmentController extends BaseController
{
    public function index(Request $request): Response
    {
        try {
            //pokusi sa nacitat vsetky terminy z DB
            $appointments = Appointment::getAll();

            //ako parameter do html() sa posle pole, ktore obsahuje vsetkych pacientov
            return $this->html([
                'appointments' => $appointments
            ]);

        } catch (\Exception $e) {
            throw new HttpException(500, "DB chyba: " . $e->getMessage());
        }
    }

    public function manage(Request $request): Response
    {
        try {
            //pokusi sa nacitat vsetkych pacientov z DB
            $appointments = Appointment::getAll();

            //ako parameter do html() sa posle pole, ktore obsahuje vsetkych pacientov
            return $this->html([
                'appointments' => $appointments
            ]);

        } catch (\Exception $e) {
            throw new HttpException(500, "DB chyba: " . $e->getMessage());
        }
    }

    public function add(Request $request): Response {
        return $this->html( ['appointment' => new Appointment(),
                             'patients' => Patient::getAll()
                            ]);
    }

    public function save(Request $request): Response {
        $appointment = (int)$request->value('id') > 0
            ? $this->findAppointment($request)
            : new Appointment();

        $appointment->setFromRequest($request);

        // Ak nebol vybraný pacient, termín zostane voľný
        $patientId = $request->value('patient_id');

        if ($patientId === null || $patientId === '') {
            $appointment->setPatientId(null);
        } else {
            $appointment->setPatientId((int)$patientId);
        }
        if ($appointment->getPatientId() === null) {
            $appointment->setReason(null);
        } else {
            $reason = trim((string)$request->value('reason'));
            $appointment->setReason($reason !== '' ? $reason : null);
        }

        $appointment->save();

        return $this->redirect($this->url('appointment.manage'));
    }

    private function findAppointment(Request $request): Appointment
    {
        //ziska id pacienta z requestu a pokusi sa najst pacienta v databaze
        $appointment = Appointment::getOne((int)$request->value('id'));
        //ak pacient neexistuje, tak vyhodi 404 chybu
        if ($appointment === null) {
            throw new HttpException(404, 'Termin neexistuje.');
        }
        return $appointment;
    }

    public function edit(Request $request): Response
    {
        //najde pacienta v databaze podla id z requestu a posle ho do view
        return $this->html(['appointment' => $this->findAppointment($request),
                            'patients' => Patient::getAll()]);

    }

    public function delete(Request $request): Response
    {
        //najde pacienta v databaze podla id z requestu
        $appointment = $this->findAppointment($request);
        //vymaze pacienta z databazy
        $appointment->delete();

        return $this->redirect($this->url('appointment.manage'));
    }
}