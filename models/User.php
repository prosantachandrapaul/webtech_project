<?php
require_once __DIR__ . "/db.php";
class User
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function login($email, $password)
    {
        $email = mysqli_real_escape_string($this->conn, $email);
        $sql = "SELECT * FROM user WHERE email='$email' LIMIT 1";
        $result = mysqli_query($this->conn, $sql);
        if ($result && mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if (password_verify($password, $row["password_hash"])) {
                return $row;
            }
        }
        return null;
    }
    public function findById($id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);
        $sql = "SELECT * FROM user WHERE user_id='$id'";
        $result = mysqli_query($this->conn, $sql);
        if ($result && mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
    public function findByEmail($email)
    {
        $email = mysqli_real_escape_string($this->conn, $email);
        $sql = "SELECT * FROM user WHERE email='$email' LIMIT 1";
        $result = mysqli_query($this->conn, $sql);
        if ($result && mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
    public function insert($fullName, $email, $passwordHash, $role = "client", $status = "active")
    {
        $fullName = mysqli_real_escape_string($this->conn, $fullName);
        $email = mysqli_real_escape_string($this->conn, $email);
        $passwordHash = mysqli_real_escape_string($this->conn, $passwordHash);
        $role = mysqli_real_escape_string($this->conn, $role);
        $status = mysqli_real_escape_string($this->conn, $status);
        $sql = "INSERT INTO user(full_name, email, password_hash, role, status)
                VALUES('$fullName', '$email', '$passwordHash', '$role', '$status')";
        return mysqli_query($this->conn, $sql);
    }
    public function register($name, $email, $password, $role)
    {
        $name = mysqli_real_escape_string($this->conn, $name);
        $email = mysqli_real_escape_string($this->conn, $email);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $status = $role == "admin" ? "pending" : "active";
        $sql = "INSERT INTO user (full_name, email, password_hash, role, status)
                VALUES ('$name', '$email', '$hash', '$role', '$status')";
        if (!mysqli_query($this->conn, $sql)) return false;
        $id = mysqli_insert_id($this->conn);
        $tables = ["client" => "client", "lawyer" => "lawyers", "staff" => "staff"];
        if (isset($tables[$role]))
        mysqli_query($this->conn, "INSERT INTO {
            $tables[$role]
        }
         (user_id) VALUES ($id)");
        return true;
    }
    public function getAll()
    {
        $sql = "SELECT * FROM user";
        return mysqli_query($this->conn, $sql);
    }
    public function search($value)
    {
        $value = mysqli_real_escape_string($this->conn, $value);
        $sql = "SELECT * FROM user
                WHERE user_id LIKE '%$value%'
                OR full_name LIKE '%$value%'
                OR email LIKE '%$value%'
                OR role LIKE '%$value%'";
        return mysqli_query($this->conn, $sql);
    }
    public function updateProfile($id, $fullName, $email, $role, $status)
    {
        $id = mysqli_real_escape_string($this->conn, $id);
        $fullName = mysqli_real_escape_string($this->conn, $fullName);
        $email = mysqli_real_escape_string($this->conn, $email);
        $role = mysqli_real_escape_string($this->conn, $role);
        $status = mysqli_real_escape_string($this->conn, $status);
        $sql = "UPDATE user
                SET full_name='$fullName',
                    email='$email',
                    role='$role',
                    status='$status'
                WHERE user_id='$id'";
        return mysqli_query($this->conn, $sql);
    }
    public function changePassword($id, $newPasswordHash)
    {
        $id = mysqli_real_escape_string($this->conn, $id);
        $newPasswordHash = mysqli_real_escape_string($this->conn, $newPasswordHash);
        $sql = "UPDATE user SET password_hash='$newPasswordHash' WHERE user_id='$id'";
        return mysqli_query($this->conn, $sql);
    }
    public function delete($id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);
        $sql = "DELETE FROM user WHERE user_id='$id'";
        return mysqli_query($this->conn, $sql);
    }
}
?>