<?php

class Order {

    private $conn;
    private $table = "orders";

    public function __construct($db){
        $this->conn = $db;
    }

    public function placeOrder($menu_id,$quantity){

        $query = "INSERT INTO orders(menu_id,quantity)
                  VALUES('$menu_id','$quantity')";

        return $this->conn->query($query);
    }

    public function getOrders(){

        $query = "SELECT orders.id, menu.name, orders.quantity, orders.status
                  FROM orders
                  JOIN menu ON orders.menu_id = menu.id";

        return $this->conn->query($query);
    }

}
?>