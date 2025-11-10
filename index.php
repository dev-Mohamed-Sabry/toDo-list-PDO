<?php require_once __DIR__ . "/inc/connection.php" ?>
<?php require_once __DIR__ . "/inc/header.php"; ?>
<?php require_once __DIR__ . "/App.php" ?>

<body>

    <h2>To Do List APP</h2>

    <!-- Error & Success Handling -->
    <?php
    require_once __DIR__ . "/inc/errors.php";
    require_once __DIR__ . "/inc/success.php";
    ?>

    <!-- إدخال ملاحظة جديدة -->
    <form action="handle/addToDo.php" method="post">
        <textarea name="title" placeholder="enter your note here"></textarea><br>
        <button type="submit" name="submit" class="button">Add To Do</button>
    </form>

    <!-- الأقسام الثلاثة -->
    <div class="container">
        <!-- ALL القسم الأول -->
        <div class="section">
            <h2>All Notes</h2>
            <div class="note">


                <!-- Get All Date -->
                <?php

                $statement = $conn->query("SELECT * FROM todo WHERE `status`= 'all' ORDER BY id DESC");

                if ($statement->rowCount() > 0) {
                    $allNotes = $statement->fetchAll(PDO::FETCH_OBJ);

                    foreach ($allNotes as $all) {
                ?>
                        <div class="note" style="background-color: aliceblue;">
                            <div>
                                <h3><?php echo ($all->title) ?></h3>
                                <h3><?php echo ($all->created_at) ?></h3>
                                <a href="edit.php?id=<?php echo $all->id ?> " class="button">Edit</a>
                                <a href="handle/goto.php?name=doing&id=<?php echo $all->id ?>" class="button">Doing</a>
                            </div>
                        </div>
                    <?php
                    }
                } else {    ?>
                    <div class="note-header">
                        empty to do
                    </div>
                <?php    } ?>


            </div>
        </div>


        <!-- Doing القسم الثاني -->
        <div class="section">
            <h2>Doing</h2>

            <!-- Get All Date -->
            <?php
            $statement =    $conn->query("SELECT * FROM todo WHERE status='doing'");
            if ($statement->rowCount() > 0) {
                $allDoing =  $statement->fetchAll(PDO::FETCH_OBJ);

                foreach ($allDoing as $doing) { ?>
                    <div class="note doing">

                        <div class="note-body">
                            <h3><?php echo $doing->title ?></h3>
                            <p><?php echo $doing->created_at ?></p>
                            <a href="handle/goto.php?name=done&id=<?php echo $doing->id ?>" class="button">Done</a>
                        </div>
                    </div>
                <?php }
            } else { ?>
                <div class="note-header">empty to do</div>
            <?php }

            ?>


        </div>

        <!-- Done القسم الثالث -->
        <div class="section">
            <h2>Done</h2>

            <!-- Get All Date -->
            <?php
            $statement = $conn->query("SELECT * FROM todo WHERE `status`= 'done' ORDER BY id desc");

            if ($statement->rowCount() > 0) {
                $allDone = $statement->fetchAll(PDO::FETCH_OBJ);

                foreach ($allDone as $done) { ?>
                    <div class="note done">
                        <div class="note-body">
                            <a href="handle/delete.php?id=<?php echo $done->id ?>" class="deleteBtn"
                                onclick="return confirm('Are You Sure?')">✖</a>
                            <h3><?php echo $done->title ?> </h3>
                            <p><?php echo $done->created_at ?> </p>
                        </div>
                    </div>
                <?php
                }
            } else { ?>
                <div class="note-header">empty to do </div>
            <?php    }
            ?>

        </div>
    </div>
</body>

</html>