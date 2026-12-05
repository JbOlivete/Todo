<?php
require_once("connect.php");

$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

if(isset($data["task"], $data["date"])){
    $taskValue = $data["task"];
    $date = $data["date"];
    $listId = intval($data["id"]);

    if(empty($listId)){
        $sql = $conn->prepare("INSERT INTO task (Task, date_created) VALUES (?,?)");
        $sql->bind_param("ss", $taskValue, $date);
        $sql->execute();
    }else{
        $sql = $conn->prepare("INSERT INTO task (Task, date_created, group_list) VALUES (?,?,?)");
        $sql->bind_param("ssi", $taskValue, $date, $listId);
        $sql->execute();
    }
}

$conn->close();
?>