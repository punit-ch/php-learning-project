<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/db.php";

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
</head>
<body>

<h1>My Tasks</h1>

<a href="../dashboard.php">🏠 Dashboard</a> |
<a href="add.php">➕ Add Task</a>

<hr>

<?php

if(mysqli_num_rows($result) > 0){

    while($task = mysqli_fetch_assoc($result)){

        ?>

        <div style="border:1px solid black; padding:15px; margin-bottom:15px;">

            <h3>
                <?php echo htmlspecialchars($task["title"]); ?>
            </h3>

            <p>
                <?php echo nl2br(htmlspecialchars($task["description"])); ?>
            </p>

            <p>

                <strong>Status:</strong>

                <?php echo $task["status"]; ?>

            </p>

            <p>

                <strong>Due Date:</strong>

                <?php echo $task["due_date"]; ?>

            </p>

            <a href="edit.php?id=<?php echo $task["id"]; ?>">
                Edit
            </a>

            |

            <a href="delete.php?id=<?php echo $task["id"]; ?>">
                Delete
            </a>

        </div>

        <?php

    }

}else{

    echo "<h3>No Tasks Found</h3>";

}

?>

</body>
</html>