<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Album;
use App\Models\Genre;
use App\Models\Artist;
use App\Models\Cart;

class HomeController extends Controller
{
    public function index(): void
    {
        $search = $_GET['search'] ?? null;
        $genreId = !empty($_GET['genre_id']) ? (int)$_GET['genre_id'] : null;
        $artistId = !empty($_GET['artist_id']) ? (int)$_GET['artist_id'] : null;

        $filters = [];
        if (!empty($search)) $filters['search'] = trim((string)$search);
        if (!empty($genreId)) $filters['genre_id'] = $genreId;
        if (!empty($artistId)) $filters['artist_id'] = $artistId;

        $albums = Album::all($filters);
        $genres = Genre::all();
        $artists = Artist::all();

        $cartCount = 0;
        if (Session::isLoggedIn() && Session::isClient()) {
            $cartCount = Cart::countItems(Session::getUserId());
        }

        $this->render('home.index', [
            'title' => 'ēkhos - Catálogo de Discos e CDs',
            'albums' => $albums,
            'genres' => $genres,
            'artists' => $artists,
            'filters' => [
                'search' => $search ?? '',
                'genre_id' => $genreId,
                'artist_id' => $artistId
            ],
            'cartCount' => $cartCount
        ]);
    }
}
