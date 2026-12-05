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

    public function login(Request $request): Response
    {
        $message = null;

        if ($request->isPost()) {
            $username = trim((string)$request->value('username'));
            $password = (string)$request->value('password');

            $logged = $this->app->getAuthenticator()->login(
                $username,
                $password
            );

            if ($logged) {
                session_regenerate_id(true);

                return $this->redirect($this->url('home.index'));
            }

            $message = 'Nesprávny e-mail alebo heslo.';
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
