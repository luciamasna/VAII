<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class AppAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $users = User::getAll('email = ?', [$username]);//vyhlada medzi vsetkych userov a vyberie toho, ktory ma email rovnaky ako username

        if (count($users) !== 1) {
            return null;    //ak sa nenajde ziadny user alebo sa najdu viacery, tak sa vrati null
        }

        $user = $users[0];

        if (!password_verify($password, $user->getPasswordHash())) {
            return null;
        }

        return new UserIdentity(
            $user->getId(),
            $user->getEmail(),
            $user->getRole()
        );
    }
}