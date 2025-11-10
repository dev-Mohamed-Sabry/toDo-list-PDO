<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . "/inc/connection.php";
require_once __DIR__ . "/App.php";
?>


<?php
if ($request->checkGet("id")) {
    $id = $request->get("id");
    $statement = $conn->prepare("SELECT * FROM todo WHERE id=:id");
    $statement->bindParam("id", $id, PDO::PARAM_INT);
    $statement->execute();

    if ($statement->rowCount() > 0) {
        $todo = $statement->fetch(PDO::FETCH_ASSOC);
    } else {
        $session->set("errors", ["Note Not Found"]);
        require_once __DIR__ . "/inc/errors.php";
        exit;
    }
} else {
    require_once __DIR__ . "/inc/errors.php";
    $session->set("errors", ["Note Not Found"]);

    $request->header("index.php");
    exit;
}

?>



<h2>Edit Note</h2>
<?php require_once __DIR__ . "/inc/errors.php" ?>
<form action="handle/edit.php?id=<?php echo $todo["id"] ?>" method="post">
    <textarea name="title" placeholder="enter your note here"><?php echo $todo["title"] ?></textarea><br>
    <button type="submit" name="submit" class="button">Update</button>
</form>