<?php

class Model{
    function __construct($servername, $username, $password, $dbname){
        try {
            $this->conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            // set the PDO error mode to exception
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }

    function insert($table, $columns, $values){
        $this->conn->exec("
            INSERT INTO $table (".explode(", ",$columns).")
            VALUES (".explode(", ",$values).");");}

    function select($table, $condition=""){
        $a = $this->conn->prepare("
            SELECT * FROM $table $condition;");
        $a->execute();
        $ans = $a->fetchAll();
        return($ans);}

    // ...

    function update(){}
    function delete(){}

}

?>