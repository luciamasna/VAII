<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Announcement;


class HomeController extends BaseController
{
    //sluzi na autorizaciu, ci je uzivatel prihlaseny a ma pravo pristupu k danej akcii
    public function authorize(Request $request, string $action): bool
    {
        //akcia index je dostupna kazdemu, aj neprihlasenemu uzivatelovi
        return $action === 'index';
    }


    public function index(Request $request): Response
    {
        //---------------------------------na bocny panel-------------------------------
        //potrebujem si nacitat oznamy z databazy a zobrazit ich na hlavnej stranke
        try {
            $announcements = Announcement::getAll();
        } catch (\Exception $e) {
            throw new HttpException(500, "DB chyba: " . $e->getMessage());
        }
        //zoradim oznamy podla id zostupne, aby sa najnovsi oznam zobrazil ako prvy
        usort($announcements, function ($a, $b) {
            return $b->getId() <=> $a->getId();//tu porovnava id oznamov a zoradi ich zostupne
        });

        //vyberiem len 3 najnovsie oznamy
        $latestAnnouncements = array_slice($announcements, 0, 3);
        //-------------------------------------------------------------------------------

        return $this->html([
            'latestAnnouncements' => $latestAnnouncements
        ]);
    }


}
