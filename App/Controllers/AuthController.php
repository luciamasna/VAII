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
    //sluzi na autorizaciu, ci je uzivatel prihlaseny a ma pravo pristupu k danej akcii
    public function authorize(Request $request, string $action): bool
    {
        // Akcia 'index' a 'login' sú dostupné len pre neprihlásených používateľov
        if ($action === 'index' || $action === 'login') {
            return !$this->user->isLoggedIn();
        }

        //akcia 'logout' je dostupná len pre prihlásených používateľov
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

        // Kontrola, ci je request typu POST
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

                //zavolam metodu login() z Authenticator, ktora overi prihlasovacie udaje a vrati true alebo false
                //v metode login zavola metodu authenticate z AppAuthenticator, ktora overi, ci existuje pouzivatel s danym emailom a heslom
                //ak taky uzivatel existuje, vytvori sa UserIdentity a ulozi sa do session
                //vdaka tomu ze sa ta UserIdentity ulozi do session mozem pouzivat to $user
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
