<?php
require_once __DIR__ . '/../model/reclamation.php';

class ReclamationController {

    private $db;

    public function __construct($db)
    {
        $this->db = $db; // store the single connection
    }

    // Store a reclamation
    public function store($postData)
    {
        $reclamation = new Reclamation($this->db);

        $nom = $postData['nom'];
        $email = $postData['email'];
        $message = $postData['message'];

        $reclamation->store($nom, $email, $message);

        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    }

    // Get all reclamations
    public function index()
    {
        $reclamation = new Reclamation($this->db);
        return $reclamation->all(); // return data, don't include view here
    }
}
