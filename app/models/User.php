<?php
class User
{
    public function findByEmail($email)
    {
        $stmt = db()->prepare("
            SELECT u.*, r.name AS role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.email = :email
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function findById($id)
    {
        $stmt = db()->prepare("
            SELECT u.*, r.name AS role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($name, $email, $passwordHash, $roleId)
    {
        $stmt = db()->prepare("
            INSERT INTO users (name, email, password_hash, role_id)
            VALUES (:name, :email, :password_hash, :role_id)
        ");
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password_hash' => $passwordHash,
            ':role_id' => $roleId,
        ]);
    }

    public function roleIdByName($roleName)
    {
        $stmt = db()->prepare("SELECT id FROM roles WHERE name = :name LIMIT 1");
        $stmt->execute([':name' => $roleName]);
        $row = $stmt->fetch();
        return $row ? (int)$row['id'] : null;
    }

    public function allStaff()
    {
        // Staff role only
        $stmt = db()->query("
            SELECT u.id, u.name, u.email
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.name = 'Staff'
            ORDER BY u.name
        ");
        return $stmt->fetchAll();
    }

    public function allUsers()
    {
        $stmt = db()->query("
            SELECT u.id, u.name, u.email, r.name AS role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            ORDER BY u.id DESC
        ");
        return $stmt->fetchAll();
    }
}
