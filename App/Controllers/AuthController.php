<?php

namespace App\Controllers;

use App\Configuration;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\HttpException;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if ($action === 'index' || $action === 'login') {
            return !$this->user->isLoggedIn();
        }

        if ($action === 'logout') {
            return $this->user->isLoggedIn();
        }

        return false;
    }

    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    public function login(Request $request): Response {
        $message = null;

        if ($request->isPost()) {
            $username = $request->value('username');
            $password = $request->value('password');

            // Kontrola emailu
            if (!is_string($username) || trim($username) === '') {
                $message = 'Zadajte e-mail.';
            } elseif (mb_strlen(trim($username)) > 100) {
                $message = 'E-mail môže obsahovať najviac 100 znakov.';
            } elseif (!filter_var(trim($username), FILTER_VALIDATE_EMAIL)) {
                $message = 'Zadajte platnú e-mailovú adresu.';
            }

            // Kontrola hesla
            elseif (!is_string($password) || $password === '') {
                $message = 'Zadajte heslo.';
            }

            // Overenie prihlasovacich udajov
            else {
                $logged = $this->app->getAuthenticator()->login(
                    trim($username),
                    $password
                );

                if ($logged) {
                    session_regenerate_id(true);

                    return $this->redirect($this->url('home.index'));
                }

                $message = 'Nesprávny e-mail alebo heslo.';
            }
        }

        return $this->html([
            'message' => $message
        ]);
    }

    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->app->getAuthenticator()->logout();

        return $this->redirect($this->url('home.index'));
    }
}
