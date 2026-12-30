<?php

namespace App\Controllers;

use App\Models\Photo;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\HttpException;
use App\Models\Announcement;
use App\Configuration;


/** @var \Framework\Auth\AppUser $user */

class AboutController extends BaseController
{
    //sluzi na autorizaciu, ci je uzivatel prihlaseny a ma pravo pristupu k danej akcii
    public function authorize(Request $request, string $action): bool
    {
        //akcia index je dostupna kazdemu, aj neprihlasenemu uzivatelovi
        if ($action === 'index') {
            return true;
        }

        //ostatne akcie su dostupne len pre prihlaseneho uzivatela s rola "assistant"
        return $this->user->isLoggedIn()
            && $this->user->getRole() === 'assistant';
    }

    public function index(Request $request): Response
    {
        //---------------------------------na bocny panel-------------------------------
        //potrebujem si nacitat oznamy z databazy a zobrazit ich na hlavnej stranke
        try {
            $announcements = Announcement::getAll();
            $photos = Photo::getAll();
        } catch (\Exception $e) {
            throw new HttpException(500, "DB chyba: " . $e->getMessage());
        }

        //zoradim oznamy podla id zostupne, aby sa najnovsi oznam zobrazil ako prvy
        usort($announcements, function ($a, $b) {
            return $b->getId() <=> $a->getId();//tu porovnava id oznamov a zoradi ich zostupne
        });

        //vyberiem len 3 najnovsie oznamy
        $latestAnnouncements = array_slice($announcements, 0, 3);

        return $this->html([
            'photos' => $photos,
            'latestAnnouncements' => $latestAnnouncements
        ]);
    }

    //akcia pre pridanie novej fotografie
    public function add(Request $request): Response
    {
        return $this->html();
    }

    //akcia pre ulozenie novej fotografie
    public function save(Request $request): Response
    {
        //kontrola, ci je request typu POST
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        //validacia popisuforogtafie
        $description = $request->value('description');

        if (!is_string($description) || trim($description) === ''|| mb_strlen(trim($description)) > 255) {
            return $this->html([
                'errors' => ['Popis fotografie je povinný a môže obsahovať maximálne 255 znakov.']
            ], 'add');
        }

        //validacia suboru fotografie
        $file = $request->file('picture');

        if ($file === null || $file->getName() === '') {
            return $this->html([
                'errors' => ['Vyberte fotografiu.']
            ], 'add');
        }

        if ($file->getError() === UPLOAD_ERR_INI_SIZE) {
            return $this->html([
                'errors' => ['Fotografia je príliš veľká. Maximálna veľkosť je '
                    . ini_get('upload_max_filesize') . 'B.']
            ], 'add');
        }

        if (!$file->isOk()) {
            return $this->html([
                'errors' => ['Fotografiu sa nepodarilo nahrať.']
            ], 'add');
        }

        //kontrola typu suboru - vygenerovane chatGPT
        $mimeType = mime_content_type($file->getFileTempPath());

        $extension = match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => null
        };

        if ($extension === null) {
            return $this->html([
                'errors' => ['Fotografia musí byť typu JPG alebo PNG.']
            ], 'add');
        }

        //vygenerovanie nahodneho nazvu suboru, aby sa predišlo kolíziám - vygenerovane chatgpt
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        //ulozenie suboru do adresara
        if (!$file->store(Configuration::UPLOAD_DIR . $fileName)) {
            throw new HttpException(500, 'Fotografiu sa nepodarilo uložiť.');
        }

        try {
            $photo = new Photo();
            $photo->setPicture($fileName);
            $photo->setDescription($description);
            $photo->save();
        } catch (\Throwable $e) {
            $this->deletePictureFromDisk($fileName);

            throw new HttpException(500, 'Fotografiu sa nepodarilo uložiť do databázy.');
        }

        return $this->redirect($this->url('about.index'));
    }

    private function findPhoto(Request $request): Photo
    {
        $id = filter_var($request->value('id'), FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new HttpException(400, 'Neplatný identifikátor fotografie.');
        }

        $photo = Photo::getOne($id);

        if ($photo === null) {
            throw new HttpException(404, 'Fotografia neexistuje.');
        }

        return $photo;
    }

    //odstrani subor fotografie z disku - prevzane z cvicenia a upravene
    private function deletePictureFromDisk(string $fileName): void
    {
        $path = Configuration::UPLOAD_DIR . $fileName;

        if ($fileName !== '' && is_file($path)) {
            if (!unlink($path)) {
                throw new HttpException(500, 'Fotografiu sa nepodarilo odstrániť z disku.');
            }
        }
    }
    //akcia pre vymazanie fotografie
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $photo = $this->findPhoto($request);

        $photo->delete();

        $this->deletePictureFromDisk($photo->getPicture());

        return $this->redirect($this->url('about.index'));
    }
}