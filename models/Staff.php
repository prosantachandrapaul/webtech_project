<?php
require_once __DIR__ . "/db.php";

class Staff
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    private function esc($value)
    {
        return mysqli_real_escape_string($this->conn, $value);
    }

    public function findUser($userId)
    {
        $id = (int)$userId;
        $result = mysqli_query($this->conn, "SELECT * FROM user WHERE user_id=$id");
        return $result ? mysqli_fetch_assoc($result) : null;
    }

    public function findStaff($userId)
    {
        $id = (int)$userId;
        $result = mysqli_query($this->conn, "SELECT * FROM staff WHERE user_id=$id");
        return $result ? mysqli_fetch_assoc($result) : null;
    }

    public function login($email, $password)
    {
        $email = $this->esc($email);
        $result = mysqli_query($this->conn, "SELECT * FROM user WHERE email='$email' AND role='staff' LIMIT 1");
        $user = $result ? mysqli_fetch_assoc($result) : null;

        if ($user && $user["status"] == "active" && password_verify($password, $user["password_hash"])) {
            return $user;
        }
        return false;
    }


    // Automatically make existing, unassigned database cases available to the
    // logged-in staff member. Cases already assigned to another staff member
    // are left untouched.
    public function assignAvailableCases($staffId)
    {
        $id = (int)$staffId;
        $sql = "INSERT INTO case_assignments (case_id, staff_id)
                SELECT c.case_id, $id
                FROM cases c
                WHERE NOT EXISTS (
                    SELECT 1 FROM case_assignments ca
                    WHERE ca.case_id = c.case_id
                )";
        return mysqli_query($this->conn, $sql);
    }

    public function dashboard($staffId)
    {
        $id = (int)$staffId;
        $cases = $this->countAssignedCases($id);
        $open = $this->countAssignedOpenCases($id);
        $result = mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM hearing h
            INNER JOIN case_assignments ca ON ca.case_id=h.case_id
            WHERE ca.staff_id=$id AND h.hearing_date >= CURDATE() AND h.status='scheduled'");
        $hearings = $result ? (int)mysqli_fetch_assoc($result)["total"] : 0;

        $result = mysqli_query($this->conn, "SELECT MIN(h.hearing_date) AS next_date FROM hearing h
            INNER JOIN case_assignments ca ON ca.case_id=h.case_id
            WHERE ca.staff_id=$id AND h.hearing_date >= CURDATE() AND h.status='scheduled'");
        $row = $result ? mysqli_fetch_assoc($result) : null;

        return ["cases"=>$cases, "open"=>$open, "hearings"=>$hearings,
            "next"=>($row && $row["next_date"]) ? $row["next_date"] : "None"];
    }

    public function countAssignedCases($staffId)
    {
        $id = (int)$staffId;
        $result = mysqli_query($this->conn, "SELECT COUNT(DISTINCT case_id) AS total FROM case_assignments WHERE staff_id=$id");
        return $result ? (int)mysqli_fetch_assoc($result)["total"] : 0;
    }

    public function countAssignedOpenCases($staffId)
    {
        $id = (int)$staffId;
        $result = mysqli_query($this->conn, "SELECT COUNT(DISTINCT c.case_id) AS total
            FROM cases c INNER JOIN case_assignments ca ON ca.case_id=c.case_id
            WHERE ca.staff_id=$id AND c.status<>'closed'");
        return $result ? (int)mysqli_fetch_assoc($result)["total"] : 0;
    }

    public function cases($staffId, $search = "")
    {
        $id = (int)$staffId;
        $s = $this->esc($search);
        $sql = "SELECT c.case_id, c.title, c.status, c.opened_at,
                    cu.full_name AS client, lu.full_name AS lawyer
                FROM cases c
                INNER JOIN case_assignments ca ON ca.case_id=c.case_id
                LEFT JOIN hiring_requests hr ON hr.request_id=c.request_id
                LEFT JOIN client cl ON cl.client_id=hr.client_id
                LEFT JOIN user cu ON cu.user_id=cl.user_id
                LEFT JOIN lawyers l ON l.lawyer_id=hr.lawyer_id
                LEFT JOIN user lu ON lu.user_id=l.user_id
                WHERE ca.staff_id=$id
                  AND (c.title LIKE '%$s%' OR cu.full_name LIKE '%$s%' OR lu.full_name LIKE '%$s%')
                ORDER BY c.opened_at DESC";
        $result = mysqli_query($this->conn, $sql);
        return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    }

    public function isAssigned($caseId, $staffId)
    {
        $caseId = (int)$caseId;
        $staffId = (int)$staffId;
        $result = mysqli_query($this->conn, "SELECT assignment_id FROM case_assignments WHERE case_id=$caseId AND staff_id=$staffId");
        return $result && mysqli_num_rows($result) > 0;
    }

    public function addCase($staffId, $title, $clientName, $lawyerName)
    {
        $staffId = (int)$staffId;
        $title = $this->esc($title);
        $clientName = $this->esc($clientName);
        $lawyerName = $this->esc($lawyerName);

        $clientResult = mysqli_query($this->conn, "SELECT cl.client_id FROM client cl
            INNER JOIN user u ON u.user_id=cl.user_id
            WHERE u.full_name='$clientName' AND u.role='client' LIMIT 1");
        $lawyerResult = mysqli_query($this->conn, "SELECT lawyer_id FROM lawyers l
            INNER JOIN user u ON u.user_id=l.user_id
            WHERE u.full_name='$lawyerName' AND u.role='lawyer' LIMIT 1");

        if (!$clientResult || !$lawyerResult || mysqli_num_rows($clientResult)==0 || mysqli_num_rows($lawyerResult)==0) {
            return "Please enter an existing client name and lawyer name from the database.";
        }

        $client = mysqli_fetch_assoc($clientResult);
        $lawyer = mysqli_fetch_assoc($lawyerResult);

        mysqli_begin_transaction($this->conn);
        $description = $this->esc("Case created by staff.");
        $ok = mysqli_query($this->conn, "INSERT INTO hiring_requests (client_id, lawyer_id, description, status)
            VALUES (".(int)$client["client_id"].", ".(int)$lawyer["lawyer_id"].", '$description', 'accepted')");
        if ($ok) {
            $requestId = mysqli_insert_id($this->conn);
            $ok = mysqli_query($this->conn, "INSERT INTO cases (request_id, title, description, status)
                VALUES ($requestId, '$title', '$description', 'open')");
        }
        if ($ok) {
            $caseId = mysqli_insert_id($this->conn);
            $ok = mysqli_query($this->conn, "INSERT INTO case_assignments (case_id, staff_id) VALUES ($caseId, $staffId)");
        }
        if ($ok) {
            mysqli_commit($this->conn);
            return true;
        }
        mysqli_rollback($this->conn);
        return "Could not add the case. Please check the database.";
    }

    public function updateCase($caseId, $staffId, $userId, $title, $status)
    {
        $caseId = (int)$caseId;
        $staffId = (int)$staffId;
        $title = $this->esc($title);
        $status = $this->esc($status);
        if (!$this->isAssigned($caseId, $staffId)) return false;
        $ok = mysqli_query($this->conn, "UPDATE cases SET title='$title', status='$status',
            closed_at=" . ($status == "closed" ? "NOW()" : "NULL") . " WHERE case_id=$caseId");
        if ($ok) {
            $userId = (int)$userId;
            $note = $this->esc("Case details/status updated by staff.");
            mysqli_query($this->conn, "INSERT INTO case_updates (case_id, updated_by, status, note)
                VALUES ($caseId, $userId, '$status', '$note')");
        }
        return $ok;
    }

    public function deleteAssignment($caseId, $staffId)
    {
        $caseId = (int)$caseId;
        $staffId = (int)$staffId;
        return mysqli_query($this->conn, "DELETE FROM case_assignments WHERE case_id=$caseId AND staff_id=$staffId");
    }

    public function documents($staffId)
    {
        $id = (int)$staffId;
        $sql = "SELECT d.*, c.title FROM documents d
            INNER JOIN cases c ON c.case_id=d.case_id
            INNER JOIN case_assignments ca ON ca.case_id=c.case_id
            WHERE ca.staff_id=$id ORDER BY d.uploaded_at DESC";
        $result = mysqli_query($this->conn, $sql);
        return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    }

    public function addDocument($caseId, $staffId, $userId, $fileName, $filePath, $fileType)
    {
        if (!$this->isAssigned($caseId, $staffId)) return false;
        $caseId = (int)$caseId;
        $staffId = (int)$staffId;
        $userId = (int)$userId;
        $fileName = $this->esc($fileName);
        $filePath = $this->esc($filePath);
        $fileType = $this->esc($fileType);
        return mysqli_query($this->conn, "INSERT INTO documents (case_id, uploaded_by, file_name, file_path, file_type)
            VALUES ($caseId, $userId, '$fileName', '$filePath', '$fileType')");
    }

    public function deleteDocument($documentId, $staffId)
    {
        $documentId = (int)$documentId;
        $staffId = (int)$staffId;
        $result = mysqli_query($this->conn, "SELECT d.file_path FROM documents d
            INNER JOIN case_assignments ca ON ca.case_id=d.case_id
            WHERE d.document_id=$documentId AND ca.staff_id=$staffId");
        if (!$result || mysqli_num_rows($result)==0) return false;
        $row = mysqli_fetch_assoc($result);
        $ok = mysqli_query($this->conn, "DELETE FROM documents WHERE document_id=$documentId");
        if ($ok && $row["file_path"] && file_exists(__DIR__ . "/../" . $row["file_path"])) {
            unlink(__DIR__ . "/../" . $row["file_path"]);
        }
        return $ok;
    }

    public function hearings($staffId)
    {
        $id = (int)$staffId;
        $sql = "SELECT h.*, c.title FROM hearing h
            INNER JOIN cases c ON c.case_id=h.case_id
            INNER JOIN case_assignments ca ON ca.case_id=c.case_id
            WHERE ca.staff_id=$id ORDER BY h.hearing_date, h.hearing_time";
        $result = mysqli_query($this->conn, $sql);
        return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    }

    public function addHearing($caseId, $staffId, $date, $time, $location)
    {
        if (!$this->isAssigned($caseId, $staffId)) return false;
        $caseId = (int)$caseId;
        $staffId = (int)$staffId;
        $date = $this->esc($date);
        $time = $this->esc($time);
        $location = $this->esc($location);
        return mysqli_query($this->conn, "INSERT INTO hearing (case_id, scheduled_by, hearing_date, hearing_time, court_name, location)
            VALUES ($caseId, $staffId, '$date', '$time', '$location', '$location')");
    }

    public function updateHearing($hearingId, $staffId, $date, $time, $location)
    {
        $hearingId = (int)$hearingId;
        $staffId = (int)$staffId;
        $date = $this->esc($date);
        $time = $this->esc($time);
        $location = $this->esc($location);
        return mysqli_query($this->conn, "UPDATE hearing h
            INNER JOIN case_assignments ca ON ca.case_id=h.case_id
            SET h.hearing_date='$date', h.hearing_time='$time', h.court_name='$location', h.location='$location'
            WHERE h.hearing_id=$hearingId AND ca.staff_id=$staffId");
    }

    public function deleteHearing($hearingId, $staffId)
    {
        $hearingId = (int)$hearingId;
        $staffId = (int)$staffId;
        return mysqli_query($this->conn, "DELETE h FROM hearing h
            INNER JOIN case_assignments ca ON ca.case_id=h.case_id
            WHERE h.hearing_id=$hearingId AND ca.staff_id=$staffId");
    }

    public function caseOptions($staffId)
    {
        $id = (int)$staffId;
        $result = mysqli_query($this->conn, "SELECT c.case_id, c.title FROM cases c
            INNER JOIN case_assignments ca ON ca.case_id=c.case_id
            WHERE ca.staff_id=$id ORDER BY c.title");
        return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    }

    public function sendNotification($caseId, $staffId, $userId, $sendTo, $message)
    {
        if (!$this->isAssigned($caseId, $staffId)) return false;
        $caseId = (int)$caseId;
        $staffId = (int)$staffId;
        $userId = (int)$userId;
        $message = $this->esc($message);
        $result = mysqli_query($this->conn, "SELECT cl.user_id AS client_user, lu.user_id AS lawyer_user
            FROM cases c
            LEFT JOIN hiring_requests hr ON hr.request_id=c.request_id
            LEFT JOIN client cl ON cl.client_id=hr.client_id
            LEFT JOIN lawyers l ON l.lawyer_id=hr.lawyer_id
            LEFT JOIN user lu ON lu.user_id=l.user_id
            WHERE c.case_id=$caseId");
        if (!$result) return false;
        $row = mysqli_fetch_assoc($result);
        $recipients = [];
        if (($sendTo == "Client" || $sendTo == "Client and Lawyer") && !empty($row["client_user"])) $recipients[] = (int)$row["client_user"];
        if (($sendTo == "Lawyer" || $sendTo == "Client and Lawyer") && !empty($row["lawyer_user"])) $recipients[] = (int)$row["lawyer_user"];
        if (!$recipients) return false;
        foreach ($recipients as $receiver) {
            mysqli_query($this->conn, "INSERT INTO notifications (sender_id, receiver_id, case_id, title, message)
                VALUES ($userId, $receiver, $caseId, 'Staff notification', '$message')");
        }
        return true;
    }

    public function notifications($userId)
    {
        $id = (int)$userId;
        $result = mysqli_query($this->conn, "SELECT n.*, c.title FROM notifications n
            LEFT JOIN cases c ON c.case_id=n.case_id
            WHERE n.sender_id=$id ORDER BY n.created_at DESC");
        return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    }
}
?>