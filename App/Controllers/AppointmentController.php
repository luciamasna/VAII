<?php

namespace App\Controllers;


use App\Models\Appointment;

use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Patient;

//Sluzi na spravu terminov, teda pridavanie, editovanie a mazanie terminov
//Zobrazuje sa iba asistentke
class AppointmentController extends BaseController
{

    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn()
            && $this->user->getRole() === 'assistant';
    }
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

    public function add(Request $request): Response {
        return $this->html( ['appointment' => new Appointment(),
                             'patients' => Patient::getAll()
                            ]);
    }

    public function save(Request $request): Response {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $appointmentDate = $request->value('appointment_date');
        $patientId = $request->value('patient_id');
        $reason = $request->value('reason');

        $errors = [];

        // Kontrola datumu a casu terminu
        if (!is_string($appointmentDate) || trim($appointmentDate) === '') {
            $errors[] = 'Zadajte dátum a čas termínu.';
        } else {
            $date = \DateTime::createFromFormat('!Y-m-d\TH:i', $appointmentDate);

            if ($date === false || $date->format('Y-m-d\TH:i') !== $appointmentDate) {
                $errors[] = 'Zadajte platný dátum a čas termínu.';
            }
        }


        // Kontrola priradeneho pacienta
        if ($patientId === null || $patientId === '') {
            $patientId = null;
        } else {
            $patientId = filter_var($patientId, FILTER_VALIDATE_INT);

            if ($patientId === false || $patientId <= 0) {
                $errors[] = 'Neplatný identifikátor pacienta.';
                $patientId = null;
            } elseif (Patient::getOne($patientId) === null) {
                $errors[] = 'Vybraný pacient neexistuje.';
                $patientId = null;
            }
        }

        // Kontrola dovodu navstevy
        if ($reason !== null) {
            if (!is_string($reason)) {
                $errors[] = 'Neplatný dôvod návštevy.';
                $reason = null;
            } else {
                $reason = trim($reason);

                if (mb_strlen($reason) > 255) {
                    $errors[] = 'Dôvod návštevy môže obsahovať maximálne 255 znakov.';
                }
            }
        }

        $id = $request->value('id');

        $appointment = ($id === null || $id === '')
            ? new Appointment()
            : $this->findAppointment($request);

        // Kontrola duplicity terminu
        if (empty($errors)) {
            $existingAppointments = Appointment::getAll(
                'appointment_date = ?',
                [$date->format('Y-m-d H:i:s')]
            );

            foreach ($existingAppointments as $existingAppointment) {
                if ($existingAppointment->getId() !== $appointment->getId()) {
                    $errors[] = 'Na tento dátum a čas už existuje termín.';
                    break;
                }
            }
        }
        // Spracovanie validacnych chyb
        if (!empty($errors)) {
            $appointment->setAppointmentDate(is_string($appointmentDate) ? $appointmentDate : '');
            $appointment->setPatientId($patientId);
            $appointment->setReason($reason);

            return $this->html([
                'appointment' => $appointment,
                'patients' => Patient::getAll(),
                'errors' => $errors
            ], $appointment->getId() === null ? 'add' : 'edit');
        }

        // Nastavenie validovanych udajov terminu
        $appointment->setAppointmentDate($date->format('Y-m-d H:i:s'));
        $appointment->setPatientId($patientId);
        $appointment->setReason($patientId === null || $reason === '' ? null : $reason);

        $appointment->save();

        return $this->redirect($this->url('appointment.index'));
    }

    private function findAppointment(Request $request): Appointment
    {
        // Kontrola identifikatora terminu
        $id = filter_var($request->value('id'), FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0 ) {
            throw new HttpException(400, 'Neplatný identifikátor termínu.');
        }

        // Vyhladanie terminu v databaze
        $appointment = Appointment::getOne($id);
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
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        //najde pacienta v databaze podla id z requestu
        $appointment = $this->findAppointment($request);
        //vymaze pacienta z databazy
        $appointment->delete();

        return $this->redirect($this->url('appointment.index'));
    }


}