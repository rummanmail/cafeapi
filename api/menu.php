<?php

include_once '../config/db.php';
include_once '../models/Menu.php';

$database = new Database();
$db = $database->connect();

$menu = new Menu($db);

$method = $_SERVER['REQUEST_METHOD'];

if($method == "GET"){

    $result = $menu->getMenu();

    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }

    echo json_encode($data);
}

if($method == "POST"){

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    if($menu->addMenu($name,$description,$price)){
        echo json_encode(["message"=>"Menu added"]);
    }

}
?>