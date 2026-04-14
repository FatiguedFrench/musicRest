<?php
require_once __DIR__ . '/config.php';
/**
* Classe per la gestione della connessione al Database tramite PDO
*/
class Database{
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $charset = DB_CHARSET;
    public $conn;
    public function getConnection(){
        $this->conn = null;
        try{
            $dsn = "mysql:host=$this->host;dbname=$this->db_name";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            //error_log("[" . date("Y-m-d H:i:s") . "] Connection failed: " . $e->getMessage() . "\r\n", 3, '../logs/error.log');
        }
        return $this->conn;
    }
}

