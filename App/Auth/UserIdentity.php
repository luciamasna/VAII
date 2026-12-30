<?php

namespace App\Auth;

use Framework\Core\IIdentity;

//reprezentuje identitu prihlaseneho uzivatela, teda jeho ID, email a rolu
//
class UserIdentity implements IIdentity
{
    private int $id;
    private string $email;
    private string $role;

    public function __construct(int $id, string $email, string $role)
    {
        $this->id = $id;
        $this->email = $email;
        $this->role = $role;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}