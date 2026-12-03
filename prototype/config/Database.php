<?php
/**
 * database configuration for the library application
 */
class Database {

    public const roleMemReg = "MEMB2026";
    public const roleLibReg = "LIBR2026";
    public const roleMemID = 1;
    public const roleLibID = 2;


    private $host = '127.0.0.1';
    private $db_name = 'library_db';
    private $username = 'root';
    private $password = '';
    
    /**
     * creates and returns a PDO connection to the library database
     * @return PDO
     */
    public function getConnection() {
        
        $DSN = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";    
    
        try {
            $conn = new PDO($DSN, $this->username, $this->password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Could not connect. " . $e->getMessage());
        }
        return $conn;
    }


}
