<?php

class Database
{

    private $HOST = "localhost";
    private $USER = "root";
    private $PASS = "";
    private $DB_NAME = "myusers";

    private function connect()
    {
        try {
            $string = "mysql:host=$this->HOST;dbname=$this->DB_NAME";
            $con = new PDO($string, $this->USER, $this->PASS);
            $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $con;
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }


    public function write($query, $data = array())
    {
        try {
            $con = $this->connect();
            $stm = $con->prepare($query);
            $result = $stm->execute($data);
            return $result;
        } catch (PDOException $e) {
            die("Query failed: " . $e->getMessage());
        }
    }
    public function read($query, $data = array())
    {
        try {
            $con = $this->connect();
            $stm = $con->prepare($query);
            $stm->execute($data);
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            if ($result && count($result) > 0) {
                return $result;
            }
            return false;
        } catch (PDOException $e) {
            die("Query failed: " . $e->getMessage());
        }
    }
}
