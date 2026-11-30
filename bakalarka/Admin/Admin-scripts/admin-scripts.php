<?php

require_once __DIR__ . '/../Controllers/AdminController.php';
require_once __DIR__ . '/../../databaseConections/database.php';

class DeleteDocument extends AdminController
{
    public function run(): never
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!$this->checkPermission(['admin', 'dev'])) {
            $this->respond(false, 'Nemáte oprávnenie mazať súbory', 403);
        }

        if (!$this->checkPostMethod()) {
            $this->respond(false, 'Neplatná požiadavka', 400);
        }

        if (!$this->csrfCheck()) {
            $this->respond(false, 'Neplatný token', 403);
        }
        $id = filter_input(INPUT_POST, 'id_document', FILTER_VALIDATE_INT);

        if (!$this->idCheck($id)) {
            $this->respond(false, 'ID súboru sa nenašlo', 404);
        }

        if (!$this->deleteFile($id)) {
            $this->respond(false, 'Chyba servera', 500);
        }

        $this->respond(true, 'Súbor úspešne vymazaný', 200);
    }

    /*private function checkPermission(): bool
    {
        if (
            !isset($_SESSION['admin_id']) ||
            !in_array($_SESSION['admin_role'] ?? '', ['admin', 'dev'], true)
        ) {
            return false;
        } else {
            return true;
        }
    }

    private function checkPostMethod(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        } else {
            return true;
        }
    }

    private function csrfCheck(): bool
    {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';
        if (
            !is_string($sessionToken) ||
            !is_string($submittedToken) ||
            $sessionToken === '' ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            return false;
        } else {
            return true;
        }
    }

    private function idCheck(int $id): bool
    {
        if (!$id || $id < 1) {
            return false;
        } else {
            return true;
        }
    }*/

    private function deleteFile(int $id): bool
    {
        try {
            $this->pdo->beginTransaction();
            $sql = "Delete from document where id_document = :id_document";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id_document' => $id
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            error_log($e->getMessage());

            return false;
        }
    }
}

class DeleteMessage extends AdminController
{
    public function run(): never
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!$this->checkPermission(['admin', 'dev'])) {
            $this->respond(false, 'Nemáte oprávnenie mazať súbory', 403);
        }

        if (!$this->checkPostMethod()) {
            $this->respond(false, 'Neplatná požiadavka', 400);
        }

        if (!$this->csrfCheck()) {
            $this->respond(false, 'Neplatný token', 403);
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$this->idCheck($id)) {
            $this->respond(false, 'ID správy sa nenašlo', 404);
        }

        if (!$this->deleteMessage($id)) {
            $this->respond(false, 'Chyba servera', 500);
        }

        $this->respond(true, 'Správa úspešne vymazaná', 200);
    }

    private function deleteMessage(int $id): bool
    {
        try {
            $this->pdo->beginTransaction();
            $sql = "Delete from contact where id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id' => $id
            ]);
            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $this->pdo->commit();

            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            error_log($e->getMessage());

            return false;
        }
    }
}

class UpdateMessage extends AdminController
{
    public function run(): never
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!$this->checkPermission(['admin', 'dev'])) {
            $this->respond(false, 'Nemáte oprávnenie mazať súbory', 403);
        }

        if (!$this->checkPostMethod()) {
            $this->respond(false, 'Neplatná požiadavka', 400);
        }

        if (!$this->csrfCheck()) {
            $this->respond(false, 'Neplatný token', 403);
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $isResolved = filter_input(INPUT_POST, 'is_resolved', FILTER_VALIDATE_INT);

        if (!$this->idCheck($id)) {
            $this->respond(false, 'ID správy sa nenašlo', 404);
        }

        if (!$this->updateMessage($id, $isResolved)) {
            $this->respond(false, 'Chyba servera', 500);
        }

        $this->respond(true, 'Správa úspešne upravená', 200);
    }

    private function updateMessage(int $id, int $isResolved)
    {
        try {
            $this->pdo->beginTransaction();

            $sql = "UPDATE contact
                SET is_resolved = :is_resolved
                WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                ':is_resolved' => $isResolved,
                ':id' => $id
            ]);

            $checkSql = "SELECT COUNT(*) FROM contact WHERE id = :id";
            $checkStmt = $this->pdo->prepare($checkSql);
            $checkStmt->execute([':id' => $id]);

            if ((int) $checkStmt->fetchColumn() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            error_log('UpdateMessage error: ' . $e->getMessage());

            return false;
        }
    }
}
class Login extends AdminController
{
    public function run(): never
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        try {
            if (!$this->checkPostMethod()) {
                $this->respond(false, 'Neplatná požiadavka', 400);
            }

            if (!$this->csrfCheck()) {
                $this->respond(false, 'Neplatný token', 403);
            }

            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!is_string($username) || !is_string($password)) {
                $this->respond(false, 'Neplatné vstupné údaje', 400);
            }

            $username = trim($username);

            if ($username === '' || $password === '') {
                $this->respond(false, 'Nie je zadané meno alebo heslo', 400);
            }

            if (!$this->login($username, $password)) {
                $this->respond(false, 'Zadané meno alebo heslo sú nesprávne', 403);
            }
            header('Location: ../../Pages/index.php');
            exit;

        } catch (Throwable $e) {
            error_log('Login error: ' . $e->getMessage());

            $this->respond(false, 'Nastala interná chyba servera', 500);
        }
    }

    private function login(string $username, string $password): bool
    {
        $sql = "SELECT id, username, password_hash, role
                FROM admins
                WHERE username = :username
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['username' => $username]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_role'] = $admin['role'];

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return true;
    }
}

class Logout extends AdminController
{
    public function run(): never
    {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        try {
            if (!$this->checkPostMethod()) {
                $this->respond(false, 'Neplatná požiadavka', 400);
            }

            if (!$this->csrfCheck()) {
                $this->respond(false, 'Neplatný token', 403);
            }
            $_SESSION = [];

            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }

            session_destroy();

            header('Location: ../../Pages/index.php');
            exit;
        } catch (Throwable $e) {
            error_log('Logout error: ' . $e->getMessage());

            $this->respond(false, 'Nastala interná chyba servera', 500);
        }
    }
}

class CreateProduct extends AdminController
{
    public function run(): never
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_FILES['product_img_form']) || $_FILES['product_img_form']['error'] !== UPLOAD_ERR_OK) {
            $this->respond(false, 'Obrázok sa nepodarilo nahrať', 500);
        }

        $file = $_FILES['product_img_form'];

        if ($file['size'] > (5 * 1024 * 1024)) {
            $this->respond(false, 'Obrázok môže mať maximálne 5MB', 402);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            $this->respond(false, 'Obrázok nie je v podporovanom formáte', 402);
        }

        $uploadDirectory = __DIR__ . '/../../../shared/imgs';

        $imageName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];

        $uploadPath = $uploadDirectory . $imageName;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $this->respond(false, 'Obrázok sa nepodarilo uložiť', 500);
        }

        try {
        $this->pdo->beginTransaction();
        $sql = "INSERT INTO products
        (id_translation, nazov, popisok, obrazok, cena, dostupnost)
        VALUES
        (:id_translation, :nazov, :popisok, :obrazok, :cena, :dostupnost)";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                //'id_translation' => $idTranslation,
                'nazov' => $_POST['product_name_form'],
                'popisok' => $_POST['product_note_form'],
                'obrazok' => $imageName,
                'cena' => $_POST['product_price_form'],
                'dostupnost' => $_POST['product_stored_form']
            ]);

            $this->respond(true, 'Obrázok sa úspešne uložil', 200);
        } catch (Throwable $e) {
            error_log('Logout error: ' . $e->getMessage());

            $this->respond(false, 'Nastala interná chyba servera', 500);
        }
    }
}

class UpdateProduct extends AdminController
{

}

class DeleteProduct extends AdminController
{

}


class UpdateLanguage extends AdminController
{

}

class UploadDocument extends AdminController
{

}

class UpdateDocument extends AdminController
{

}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'delete-document':
        (new DeleteDocument($pdo))->run();
        break;

    case 'delete-message':
        (new DeleteMessage($pdo))->run();
        break;

    case 'update-language':
        (new UpdateLanguage($pdo))->run();
        break;

    case 'update-message':
        (new UpdateMessage($pdo))->run();
        break;

    case 'upload-document':
        (new UploadDocument($pdo))->run();
        break;

    case 'update-document':
        (new UpdateDocument($pdo))->run();
        break;

    case 'login':
        (new Login($pdo))->run();
        break;
    case 'logout':
        (new Logout($pdo))->run();
        break;
    case 'create-product':
        (new CreateProduct($pdo))->run();
        break;
    case 'update-product':
        (new UpdateProduct($pdo))->run();
        break;
    case 'delete-product':
        (new DeleteProduct($pdo))->run();
        break;
    default:
        http_response_code(400);
        exit('Neznáma akcia.');
}