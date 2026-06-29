<h1>Welcome <?= htmlspecialchars($_SESSION["name"]); ?></h1>

<hr>

<a href="tasks/add.php">
➕ Add Task
</a>

<br><br>

<a href="tasks/view.php">
📋 View Tasks
</a>

<br><br>

<a href="auth/logout.php">
Logout
</a>