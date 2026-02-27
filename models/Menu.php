<?php

class Menu {

    private $conn;
    private $table = "menu";

    public function __construct($db){
        $this->conn = $db;
    }

    public function getMenu(){

        $query = "SELECT * FROM " . $this->table;
        $result = $this->conn->query($query);

        return $result;
    }

    public function addMenu($name,$description,$price){

        $query = "INSERT INTO menu (name,description,price)
                  VALUES ('$name','$description','$price')";

        return $this->conn->query($query);
    }

}
?>