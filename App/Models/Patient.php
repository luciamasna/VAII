<?php

namespace App\Models;

use Framework\Core\Model;

class Patient extends Model
{
    //definule, ktore atributy mozu byt hromadne nastavene pri vytvarani alebo aktualizacii modelu
    protected static ?array $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address'
    ];

    protected ?int $id = null;
    protected string $first_name = '';
    protected string $last_name = '';
    protected string $phone = '';
    protected string $email = '';
    protected string $address = '';
    protected ?int $user_id = null;

    /**
     * @return int
     */
    public function getUserId(): int
    {
        return $this->user_id;
    }

    /**
     * @param int $user_id
     */
    public function setUserId(int $user_id): void
    {
        $this->user_id = $user_id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): string
    {
        return $this->first_name;
    }

    public function setFirstName(string $first_name): void
    {
        $this->first_name = $first_name;
    }

    public function getLastName(): string
    {
        return $this->last_name;
    }

    public function setLastName(string $last_name): void
    {
        $this->last_name = $last_name;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function setAddress(string $address): void
    {
        $this->address = $address;
    }
    public function getUser(): ?User
    {
        if ($this->user_id === null) {
            return null;
        }

        return User::getOne($this->user_id);
    }

}