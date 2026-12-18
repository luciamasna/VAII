<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Announcement;

class AnnouncementController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $action === 'index'
            || ($this->user->isLoggedIn()
                && $this->user->getRole() === 'assistant');
    }
    public function index(Request $request): Response
    {
        try {
            //pokusi sa nacitat vsetky oznamy z DB
            $announcements = Announcement::getAll();

            //---------------------------------na bocny panel-------------------------------
            //zoradim oznamy podla id zostupne, aby sa najnovsi oznam zobrazil ako prvy
            //function ($a, $b) je callback, ktora porovnava id oznamov
            // a vracia -1, 0 alebo 1 podla toho, ci je $a mensi, rovny alebo vacsi ako $b
            usort($announcements, function ($a, $b) {
                return $b->getId() <=> $a->getId();//tu porovnava id oznamov a zoradi ich zostupne
            });

            //vyberiem len 3 najnovsie oznamy
            $latestAnnouncements = array_slice($announcements, 0, 3);
            //-------------------------------------------------------------------------------
            //ako parameter do html() sa posle pole, ktore obsahuje vsetky oznamy a 3 najnovsie oznamy
            return $this->html([
                'announcements' => $announcements,
                'latestAnnouncements' => $latestAnnouncements
            ]);

        } catch (\Exception $e) {
            throw new HttpException(500, "DB chyba: " . $e->getMessage());
        }
    }

    public function manage(Request $request): Response
    {
        try {
            //pokusi sa nacitat vsetky oznamy z DB
            $announcements = Announcement::getAll();

            //zoradim oznamy podla id zostupne, aby sa najnovsi oznam zobrazil ako prvy
            usort($announcements, function ($a, $b) {
                return $b->getId() <=> $a->getId();//tu porovnava id oznamov a zoradi ich zostupne
            });

            return $this->html([
                'announcements' => $announcements
            ]);

        } catch (\Exception $e) {
            throw new HttpException(500, "DB chyba: " . $e->getMessage());
        }
    }

    public function add(Request $request): Response {
        return $this->html( ['announcement' => new Announcement()]);
    }

    public function save(Request $request): Response {

        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $title = $request->value('title');
        $text = $request->value('text');
        $errors = [];

        // Kontrola nadpisu oznamu
        if (!is_string($title) || trim($title) === '') {
            $errors[] = 'Zadajte nadpis oznamu.';
        } elseif (mb_strlen(trim($title)) > 30) {
            $errors[] = 'Nadpis môže obsahovať maximálne 30 znakov.';
        }

        // Kontrola textu oznamu
        if (!is_string($text) || trim($text) === '') {
            $errors[] = 'Zadajte text oznamu.';
        } elseif (mb_strlen(trim($text)) > 5000) {
            $errors[] = 'Text oznamu môže obsahovať maximálne 5000 znakov.';
        }

        //ziska id oznamu z requestu, prevedie ho na int
        //ak je id oznamu vacsie ako 0, tak sa pokusi najst oznam v databaze, inak vytvori novy oznam
        $id = $request->value('id');

        $id = $request->value('id');

        $announcement = ($id === null || $id === '')
            ? new Announcement()
            : $this->findAnnouncement($request);

        // Ak formular obsahuje chyby, znovu ho zobrazime
        if (!empty($errors)) {

            $announcement->setTitle(is_string($title) ? $title : '');
            $announcement->setText(is_string($text) ? $text : '');

            return $this->html([
                'announcement' => $announcement,
                'errors' => $errors
            ], $announcement->getId() === null ? 'add' : 'edit');//urcim ktory view sa ma zobrazit
        }
        // Nastavenie skontrolovanych hodnot oznamu
        $announcement->setTitle(trim($title));
        $announcement->setText(trim($text));

        //ak je id oznamu null, teda vytvara novy oznam, tak sa nastavi datum zverejnenia na aktualny datum a cas
        if ($announcement->getId() === null) {
            $announcement->setDate(date('Y-m-d H:i:s'));
        }

        $announcement->save();

        //presmeruje na stranku so zoznamom oznamov
        return $this->redirect($this->url('announcement.index'));
    }

    private function findAnnouncement(Request $request): Announcement
    {
        //ziska id oznamu z requestu a pokusi sa najst oznam v databaze
        $id = filter_var($request->value('id'), FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0 ) {
            throw new HttpException(400, 'Neplatný identifikátor oznamu.');
        }

        $announcement = Announcement::getOne($id);
        //ak oznam neexistuje, tak vyhodi 404 chybu
        if ($announcement === null) {
            throw new HttpException(404, 'Oznam neexistuje.');
        }
        return $announcement;
    }


    public function edit(Request $request): Response
    {
        //najde oznam v databaze podla id z requestu a posle ho do view
        return $this->html(['announcement' => $this->findAnnouncement($request)]);
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        //najde oznam v databaze podla id z requestu
        $announcement = $this->findAnnouncement($request);
        //vymaze oznam z databazy
        $announcement->delete();

        return $this->redirect($this->url('announcement.manage'));
    }
}