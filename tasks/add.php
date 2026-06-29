<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $due_date = $_POST["due_date"];
    $user_id = $_SESSION["user_id"];

    if (empty($title)) {
        $message = "Task title is required!";
    } else {

        $sql = "INSERT INTO tasks(user_id, title, description, due_date)
                VALUES(?,?,?,?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "isss",
            $user_id,
            $title,
            $description,
            $due_date
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Task Added Successfully!";
        } else {
            $message = "Something went wrong!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Task</title>
</head>
<body>

<h2>Add New Task</h2>

<p style="color:green;">
<?= $message ?>
</p>

<form method="POST">

Title<br>
<input
type="text"
name="title"
required
><br><br>

Description<br>

<textarea
name="description"
rows="5"
cols="40"
></textarea><br><br>

Due Date<br>

<input
type="date"
name="due_date"
><br><br>

<button type="submit">

Add Task

</button>

</form>

<br>

<a href="../dashboard.php">

Back to Dashboard

</a>

</body>
</html>