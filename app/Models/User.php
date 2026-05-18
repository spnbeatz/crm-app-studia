<?php
require_once __DIR__ . '/../Core/Database.php';

// klasa zarządzająca zapytaniami do bazy danych związanymi z użytkownikami
class User
{
    public int $id;
    public string $email;
    public string $password;
    public string $role;

    // próba zalogowania użytkownika, pobiera na podstawie email dane z bazy
    // następnie porównuje hasła
    public static function attempt(string $email, string $password): ?self
    {
        $db = Database::connect(); // mysqli

        $stmt = $db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        if (!$stmt) {
            throw new Exception($db->error);
        }

        $stmt->bind_param('s', $email);
        $stmt->execute();

        $result = $stmt->get_result(); // <-- mysqli_result
        $user = $result->fetch_assoc(); // <-- array lub null

        $stmt->close();

        if (!$user) {
            return null;
        }

        // 🔐 weryfikacja hasła
        if (!password_verify($password, $user['password'])) {
            return null;
        }

        return self::fromArray($user);
    }

    protected static function fromArray(array $data): self
    {
        $user = new self();
        $user->id = $data['id'];
        $user->email = $data['email'];
        $user->password = $data['password'];
        $user->role = $data['role'];

        return $user;
    }

    public function permissions(): array
    {
        // prosty przykład
        return match ($this->role) {
            'admin' => ['visit.edit', 'visit.delete'],
            'user' => ['visit.edit'],
            default => []
        };
    }

    // tworzy nowego użytkownika w bazie danych
    public static function register(
        string $email,
        string $password,
        string $role = 'user'
    ): ?self {
        $db = Database::connect(); // mysqli

        // sprawdzenie, czy email istnieje
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        if (!$stmt) {
            throw new Exception($db->error);
        }

        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $stmt->close();
            return null; // email zajęty
        }
        $stmt->close();

        // hash hasła
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $emailTrimmed = trim($email);

        $stmt = $db->prepare('INSERT INTO users (email, password, role) VALUES (?, ?, ?)');
        if (!$stmt) {
            throw new Exception($db->error);
        }

        $stmt->bind_param('sss', $emailTrimmed, $hash, $role);
        $stmt->execute();

        $id = $db->insert_id; // ostatni id w mysqli
        $stmt->close();

        if (!$id) {
            return null; // coś poszło nie tak przy INSERT
        }

        // zwraca od razu obiekt User
        $user = new self();
        $user->id = $id;
        $user->email = $emailTrimmed;
        $user->password = $hash;
        $user->role = $role;

        return $user;
    }



}
