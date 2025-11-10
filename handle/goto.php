<?php
require_once __DIR__ . "/../inc/connection.php";
require_once __DIR__ . "/../App.php";





//submit    ,   id

if ($request->checkGet('id') && $request->checkGet("name")) {
    $id = $request->get("id");
    $name = $request->get("name");

    // UPDATE
    $statement =  $conn->prepare("SELECT id FROM todo WHERE `id`=:id");
    $statement->bindParam(":id", $id, PDO::PARAM_INT);
    $statement->execute();

    if ($statement->rowCount() > 0) {
        $statement = $conn->prepare("UPDATE todo SET `status`= :status WHERE id=:id");
        $statement->bindParam(":status", $name, PDO::PARAM_STR);
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $output =  $statement->execute();
        if ($output) {
            $session->set("success", "Status Updated Successfully");
            $request->header("../index.php");
            exit;
        } else {
            $session->set("errors", ["Error While Updating"]);
            $request->header("../index.php");
            exit;
        }
    } else {
        $session->set("errors", ["Note Not Found"]);
        $request->header("../index.php");
        exit;
    }
} else {
    $session->set("errors", ["Note Not Found"]);
    $request->header("../index.php");
    exit;
}
