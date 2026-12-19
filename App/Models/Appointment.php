<?php

namespace App\Models;

use Framework\Core\Model;
use Framework\DB\Connection;

class Appointment extends Model
{
    //definule, ktore atributy mozu byt hromadne nastavene pri vytvarani alebo aktualizacii modelu
    protected static ?array $fillable = [
        'appointment_date',
        'reason'
    ];

    protected ?int $id = null;
    protected ?int $patient_id = null;
    protected string $appointment_date = '';
    protected ?string $reason = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPatientId(): ?int
    {
        return $this->patient_id;
    }

    public function setPatientId(?int $patient_id): void
    {
        $this->patient_id = $patient_id;
    }

    public function getAppointmentDate(): string
    {
        return $this->appointment_date;
    }

    public function setAppointmentDate(string $appointment_date): void
    {
        $this->appointment_date = $appointment_date;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): void
    {
        $this->reason = $reason;
    }
    public function getPatient(): ?Patient
    {
        if ($this->patient_id === null) {
            return null;
        }

        return Patient::getOne($this->patient_id);
    }

    //metoda na rezervovanie terminu pre pacienta, vracia true ak sa podarilo rezervovat, inak false
    public function book(int $patientId, string $reason): bool
    {
        $connection = Connection::getInstance();

        $statement = $connection->prepare(
            'UPDATE appointments
         SET patient_id = ?, reason = ?
         WHERE id = ?
         AND patient_id IS NULL
         AND appointment_date > NOW()'
        );

        $statement->execute([
            $patientId,
            $reason,
            $this->getId()
        ]);

        return $statement->rowCount() === 1;
    }
}