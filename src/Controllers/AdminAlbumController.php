<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Label;
use App\Models\Genre;
use App\Models\Supplier;

class AdminAlbumController extends Controller
{
    public function create(): void
    {
        $this->requireAdmin();

        $this->render('admin.album_form', [
            'title' => 'Adicionar Álbum - Painel Administrativo',
            'album' => null,
            'artists' => Artist::all(),
            'labels' => Label::all(),
            'genres' => Genre::all(),
            'suppliers' => Supplier::all(),
            'isEdit' => false
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();

        $title = trim((string)($_POST['title'] ?? ''));
        $releaseDate = $_POST['release_date'] ?? null;
        $trackCount = (int)($_POST['track_count'] ?? 0);
        $duration = trim((string)($_POST['duration'] ?? ''));
        $labelId = !empty($_POST['label_id']) ? (int)$_POST['label_id'] : null;

        $artistIds = $_POST['artist_ids'] ?? [];
        $genreIds = $_POST['genre_ids'] ?? [];
        $formats = $_POST['formats'] ?? [];

        if (empty($title)) {
            Session::setFlash('error', 'O título do álbum é obrigatório.');
            $this->redirect('/admin/albuns/novo');
        }

        // Upload da Imagem de Capa
        $coverImage = null;
        if (!empty($_FILES['cover_image']['tmp_name'])) {
            $coverImage = $this->handleUpload($_FILES['cover_image']);
        }

        try {
            $albumId = Album::create([
                'title' => $title,
                'release_date' => $releaseDate,
                'track_count' => $trackCount,
                'duration' => $duration,
                'cover_image' => $coverImage,
                'label_id' => $labelId
            ], (array)$artistIds, (array)$genreIds, (array)$formats);

            Session::setFlash('success', "Álbum '{$title}' cadastrado com sucesso!");
            $this->redirect('/');

        } catch (\Exception $e) {
            Session::setFlash('error', 'Erro ao salvar álbum: ' . $e->getMessage());
            $this->redirect('/admin/albuns/novo');
        }
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $albumId = (int)$id;

        $album = Album::findById($albumId);
        if (!$album) {
            Session::setFlash('error', 'Álbum não encontrado.');
            $this->redirect('/');
        }

        $this->render('admin.album_form', [
            'title' => "Editar Álbum: {$album['title']} - Painel Administrativo",
            'album' => $album,
            'artists' => Artist::all(),
            'labels' => Label::all(),
            'genres' => Genre::all(),
            'suppliers' => Supplier::all(),
            'isEdit' => true
        ]);
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        $albumId = (int)$id;

        $title = trim((string)($_POST['title'] ?? ''));
        $releaseDate = $_POST['release_date'] ?? null;
        $trackCount = (int)($_POST['track_count'] ?? 0);
        $duration = trim((string)($_POST['duration'] ?? ''));
        $labelId = !empty($_POST['label_id']) ? (int)$_POST['label_id'] : null;

        $artistIds = $_POST['artist_ids'] ?? [];
        $genreIds = $_POST['genre_ids'] ?? [];
        $formats = $_POST['formats'] ?? [];

        $data = [
            'title' => $title,
            'release_date' => $releaseDate,
            'track_count' => $trackCount,
            'duration' => $duration,
            'label_id' => $labelId
        ];

        // Novo upload de imagem, se houver
        if (!empty($_FILES['cover_image']['tmp_name'])) {
            $data['cover_image'] = $this->handleUpload($_FILES['cover_image']);
        }

        try {
            Album::update($albumId, $data, (array)$artistIds, (array)$genreIds, (array)$formats);
            Session::setFlash('success', "Álbum '{$title}' atualizado com sucesso!");
            $this->redirect('/');
        } catch (\Exception $e) {
            Session::setFlash('error', 'Erro ao atualizar álbum: ' . $e->getMessage());
            $this->redirect("/admin/albuns/editar/{$albumId}");
        }
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        $albumId = (int)$id;

        Album::delete($albumId);
        Session::setFlash('success', 'Álbum removido com sucesso.');
        $this->redirect('/');
    }

    // Endpoints para criação On-The-Fly via Modais AJAX
    public function quickAddArtist(): void
    {
        $this->requireAdmin();
        $name = trim((string)($_POST['name'] ?? ''));
        $birthDate = $_POST['birth_date'] ?? null;

        if (empty($name)) {
            $this->json(['status' => 'error', 'message' => 'Nome do artista é obrigatório.'], 400);
        }

        $id = Artist::create($name, $birthDate);
        $this->json(['status' => 'success', 'id' => $id, 'name' => $name]);
    }

    public function quickAddLabel(): void
    {
        $this->requireAdmin();
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));

        if (empty($name)) {
            $this->json(['status' => 'error', 'message' => 'Nome da gravadora é obrigatório.'], 400);
        }

        $id = Label::create($name, $email);
        $this->json(['status' => 'success', 'id' => $id, 'name' => $name]);
    }

    public function quickAddGenre(): void
    {
        $this->requireAdmin();
        $name = trim((string)($_POST['name'] ?? ''));

        if (empty($name)) {
            $this->json(['status' => 'error', 'message' => 'Nome do gênero é obrigatório.'], 400);
        }

        $id = Genre::create($name);
        $this->json(['status' => 'success', 'id' => $id, 'name' => $name]);
    }

    public function quickAddSupplier(): void
    {
        $this->requireAdmin();
        $cnpj = preg_replace('/\D/', '', (string)($_POST['cnpj'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = preg_replace('/\D/', '', (string)($_POST['phone'] ?? ''));

        if (empty($cnpj) || empty($name)) {
            $this->json(['status' => 'error', 'message' => 'CNPJ e Nome do fornecedor são obrigatórios.'], 400);
        }

        Supplier::create($cnpj, $name, $email, $phone);
        $this->json(['status' => 'success', 'cnpj' => $cnpj, 'name' => $name]);
    }

    private function handleUpload(array $file): string
    {
        $uploadDir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('cover_') . '.' . $extension;
        $destination = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \RuntimeException("Falha ao salvar a imagem enviada.");
        }

        return 'uploads/' . $filename;
    }
}
