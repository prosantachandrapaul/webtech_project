<?php
require_once __DIR__ . "/db.php";
class Admin
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    private function esc($v) {
         return mysqli_real_escape_string($this->conn, $v);
    }
    public function findUser($id)
    {
        $id = (int)$id;
        $sql = "SELECT * FROM user WHERE user_id=$id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }
    public function users($role, $search = "")
    {
        $r = $this->esc($role);
        $s = $this->esc($search);
        $sql = "SELECT * FROM user WHERE role='$r'
            AND (full_name LIKE '%$s%' OR email LIKE '%$s%') ORDER BY user_id DESC";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function emailTaken($email, $id)
    {
        $e = $this->esc($email);
        $id = (int)$id;
        $sql = "SELECT user_id FROM user WHERE email='$e' AND user_id<>$id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_num_rows($result) > 0;
    }
    public function updateUser($id, $name, $email, $phone)
    {
        $id = (int)$id;
        $n = $this->esc($name);
        $e = $this->esc($email);
        $p = $this->esc($phone);
        $sql = "UPDATE user SET full_name='$n', email='$e', phone='$p' WHERE user_id=$id";
        return mysqli_query($this->conn, $sql);
    }
    public function setStatus($id, $status)
    {
        $id = (int)$id;
        $s = $this->esc($status);
        $sql = "UPDATE user SET status='$s' WHERE user_id=$id";
        return mysqli_query($this->conn, $sql);
    }
    public function lawyers()
    {
        $sql = "SELECT l.*, u.full_name, u.email,
            (SELECT GROUP_CONCAT(s.name SEPARATOR ', ') FROM lawyer_specializations ls
             JOIN specializations s ON s.specialization_id=ls.specialization_id
             WHERE ls.lawyer_id=l.lawyer_id) AS skills
            FROM lawyers l JOIN user u ON u.user_id=l.user_id
            ORDER BY l.verification_status='pending' DESC, l.lawyer_id DESC";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function licenceTaken($licence, $lawyerId)
    {
        $l = $this->esc($licence);
        $id = (int)$lawyerId;
        $sql = "SELECT lawyer_id FROM lawyers WHERE bar_licence_no='$l' AND lawyer_id<>$id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_num_rows($result) > 0;
    }
    public function verifyLawyer($lawyerId, $status, $licence, $adminId)
    {
        $id = (int)$lawyerId;
        $a = (int)$adminId;
        $s = $this->esc($status);
        $l = $licence === "" ? "NULL" : "'" . $this->esc($licence) . "'";
        $sql = "UPDATE lawyers SET verification_status='$s', bar_licence_no=$l,
            verified_by=$a, verified_at=NOW() WHERE lawyer_id=$id";
        mysqli_query($this->conn, $sql);
        $sql = "SELECT user_id FROM lawyers WHERE lawyer_id=$id";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) $this->notify($a, $row["user_id"], "Verification", "Your profile was $status.");
    }
    public function notify($from, $to, $title, $message)
    {
        $f = (int)$from;
        $t = (int)$to;
        $h = $this->esc($title);
        $m = $this->esc($message);
        $sql = "INSERT INTO notifications (sender_id, receiver_id, title, message) VALUES ($f, $t, '$h', '$m')";
        mysqli_query($this->conn, $sql);
    }
    public function categories()
    {
        $sql = "SELECT * FROM case_categories ORDER BY name";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function categoryExists($name, $id)
    {
        $n = $this->esc($name);
        $id = (int)$id;
        $sql = "SELECT category_id FROM case_categories WHERE name='$n' AND category_id<>$id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_num_rows($result) > 0;
    }
    public function saveCategory($id, $name, $desc)
    {
        $id = (int)$id;
        $n = $this->esc($name);
        $d = $this->esc($desc);
        if ($id > 0) {
            $sql = "UPDATE case_categories SET name='$n', description='$d' WHERE category_id=$id";
        }
         else {
            $sql = "INSERT INTO case_categories (name, description) VALUES ('$n', '$d')";
        }
        return mysqli_query($this->conn, $sql);
    }
    public function deleteCategory($id)
    {
        $id = (int)$id;
        $sql = "SELECT request_id FROM hiring_requests WHERE category_id=$id";
        $result = mysqli_query($this->conn, $sql);
        if (mysqli_num_rows($result) > 0)
        return false;
        $sql = "DELETE FROM case_categories WHERE category_id=$id";
        return mysqli_query($this->conn, $sql);
    }
    public function cases($status)
    {
        $where = "c.status<>'closed'";
        if ($status == "all") $where = "1";
        else if ($status != "ongoing") $where = "c.status='" . $this->esc($status) . "'";
        $sql = "SELECT c.case_id, c.title, c.status, c.opened_at,
            cu.full_name AS client, lu.full_name AS lawyer, cc.name AS category
            FROM cases c
            LEFT JOIN hiring_requests h ON h.request_id=c.request_id
            LEFT JOIN client cl ON cl.client_id=h.client_id
            LEFT JOIN user cu ON cu.user_id=cl.user_id
            LEFT JOIN lawyers l ON l.lawyer_id=h.lawyer_id
            LEFT JOIN user lu ON lu.user_id=l.user_id
            LEFT JOIN case_categories cc ON cc.category_id=h.category_id
            WHERE $where ORDER BY c.opened_at DESC";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function caseUpdates($id)
    {
        $id = (int)$id;
        $sql = "SELECT created_at, status, note FROM case_updates WHERE case_id=$id ORDER BY created_at DESC";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function hearings($id)
    {
        $id = (int)$id;
        $sql = "SELECT hearing_date, hearing_time, court_name, status FROM hearing WHERE case_id=$id ORDER BY hearing_date";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function complaints()
    {
        $sql = "SELECT c.*, a.full_name AS sender, b.full_name AS against
            FROM complaints c
            LEFT JOIN user a ON a.user_id=c.complainant_id
            LEFT JOIN user b ON b.user_id=c.against_user_id
            ORDER BY c.status='resolved', c.created_at DESC";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function updateComplaint($id, $status, $note, $adminId)
    {
        $id = (int)$id;
        $a = (int)$adminId;
        $s = $this->esc($status);
        $n = $this->esc($note);
        $done = $status == "resolved" ? "resolved_by=$a, resolved_at=NOW()" : "resolved_by=NULL, resolved_at=NULL";
        $sql = "UPDATE complaints SET status='$s', resolution_note='$n', $done WHERE complaint_id=$id";
        mysqli_query($this->conn, $sql);
        $sql = "SELECT complainant_id FROM complaints WHERE complaint_id=$id";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row && $row["complainant_id"])
        $this->notify($a, $row["complainant_id"], "Complaint update", "Status: $status. $note");
    }
    public function countBy($table, $column)
    {
        $sql = "SELECT $column AS label, COUNT(*) AS total FROM $table GROUP BY $column";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function count($table, $where = "1")
    {
        $sql = "SELECT COUNT(*) AS t FROM $table WHERE $where";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result)["t"];
    }
    public function casesByCategory()
    {
        $sql = "SELECT cc.name AS label, COUNT(c.case_id) AS total FROM case_categories cc
            LEFT JOIN hiring_requests h ON h.category_id=cc.category_id
            LEFT JOIN cases c ON c.request_id=h.request_id GROUP BY cc.category_id, cc.name";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function recentUsers()
    {
        $sql = "SELECT full_name, role, status, created_at FROM user ORDER BY created_at DESC LIMIT 10";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
