<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/db.php";

$user_id = $_SESSION["user_id"];

// Check if task ID is provided
if (!isset($_GET["id"])) {
    die("Task ID not found.");
}

$task_id = (int) $_GET["id"];

// Fetch only the logged-in user's task
$sql = "SELECT * FROM tasks WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $task_id, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Task not found.");
}

$task = mysqli_fetch_assoc($result);

// Update task
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $status = $_POST["status"];
    $due_date = $_POST["due_date"];

    $updateSql = "UPDATE tasks
                  SET title = ?, description = ?, status = ?, due_date = ?
                  WHERE id = ? AND user_id = ?";

    $updateStmt = mysqli_prepare($conn, $updateSql);

    mysqli_stmt_bind_param(
        $updateStmt,
        "ssssii",
        $title,
        $description,
        $status,
        $due_date,
        $task_id,
        $user_id
    );

    if (mysqli_stmt_execute($updateStmt)) {
        header("Location: view.php");
        exit();
    } else {
        echo "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>

<h2>Edit Task</h2>

<form method="POST">

    Title <br>
    <input
        type="text"
        name="title"
        value="<?php echo htmlspecialchars($task["title"]); ?>"
        required
    >

    <br><br>

    Description <br>

    <textarea
        name="description"
        rows="5"
        cols="40"
    ><?php echo htmlspecialchars($task["description"]); ?></textarea>

    <br><br>

    Status

    <br>

    <select name="status">

        <option value="Pending"
            <?php if($task["status"]=="Pending") echo "selected"; ?>>
            Pending
        </option>

        <option value="Completed"
            <?php if($task["status"]=="Completed") echo "selected"; ?>>
            Completed
        </option>

    </select>

    <br><br>

    Due Date

    <br>

    <input
        type="date"
        name="due_date"
        value="<?php echo $task["due_date"]; ?>"
    >

    <br><br>

    <button type="submit">
        Update Task
    </button>

</form>

<br>

<a href="view.php">← Back to Tasks</a>

</body>
</html>