<?php

namespace App\Services;
use App\Models\Manga;
use App\Exceptions\UserException;
use Illuminate\Database\QueryException;
use App\Http\Controllers\MangaController;

class MangaService
{
    public function getListMangas()
    {
        try {
            $liste = Manga::query()
                ->select('manga.*', 'genre.lib_genre', 'dessinateur.nom_dessinateur', 'scenariste.nom_scenariste')
                ->join('genre', 'genre.id_genre', '=', 'manga.id_genre')
                ->join('dessinateur', 'dessinateur.id_dessinateur', '=', 'manga.id_dessinateur')
                ->join('scenariste', "scenariste.id_scenariste", '=', 'manga.id_scenariste')
                ->get();
            return $liste;
        }  catch (QueryException $Exception) {
            $userMessage = "Impossible d'accéder à la base de données.";
            throw new UserException($userMessage, $Exception->getMessage(), $Exception->getCode());
        }
    }

    public function saveManga(Manga $manga)
    {
        try {
            $manga->save();
        } catch (QueryException $Exception) {
            $userMessage = "Impossible de mettre à jour la base de données.";
            throw new UserException($userMessage, $Exception->getMessage(), $Exception->getCode());
        }
    }
}
