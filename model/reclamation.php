<?php

class Reclamation {

    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Insert a reclamation
    public function store($nom, $email, $message)
    {
        $sql = "INSERT INTO reclamations (nom, email, message)
                VALUES (:nom, :email, :message)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':message' => $message
        ]);

        return true;
    }

    // Get all reclamations
    public function all()
    {
        $sql = "SELECT * FROM reclamations ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
