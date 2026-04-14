<?php
require_once '../config/database.php';
/**
 * Classe Brano per la gestione delle operazioni sui dati musicali
 */
class ControllerBrani{
    private $conn;
    private $table_name = "brani";

    public function __construct()
    {
        try {
            $this->conn = (new Database())->getConnection();
        } catch (Exception $e) {
            $this->conn = null;
            echo json_encode(["message"=>"Connessione fallita: " . $e->getMessage()]);
            error_log("[" . date("Y-m-d H:i:s") . "] Connessione fallita: " . $e->getMessage(), 3, '../../logs/error.log');
        }
    }

    /**
     * Legge le informazioni di un certo brano dato l'id
     */
    public function read($id) {

    }

    /**
     * Legge tutti i brani
     */
    public function readAll() {

        try {
            $query = "select * from $this->table_name";

            if ($this->conn === null) {
                throw new Exception("Errore nella connessione al database.");
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $brani = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($brani);
        } catch (PDOException $e) {
            error_log("Query fallita: " . $e->getMessage(), 3, '../../logs/error.log');
            echo json_encode(["message"=>"Query fallita: " . $e->getMessage()]);
        }
    }

    /**
     * Crea un nuovo brano sanificando gli input
     */
    public function create($data) {

    }

    // Implementare analogamente update() e delete()
}

?>

