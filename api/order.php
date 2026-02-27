<?php

include_once '../config/db.php';
include_once '../models/Order.php';

$database = new Database();
$db = $database->connect();

$order = new Order($db);

$method = $_SERVER['REQUEST_METHOD'];

if($method == "GET"){

    $result = $order->getOrders();

    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }

    echo json_encode($data);
}

if($method == "POST"){

    $menu_id = $_POST['menu_id'];
    $quantity = $_POST['quantity'];

    if($order->placeOrder($menu_id,$quantity)){
        echo json_encode(["message"=>"Order placed"]);
    }

}
?>