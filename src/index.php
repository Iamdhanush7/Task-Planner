<?php
ob_start();
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (isset($_POST['task-name'])) {
		addTask(trim($_POST['task-name']));
	}
	if (isset($_POST['toggle'], $_POST['id'])) {
		markTaskAsCompleted($_POST['id'], $_POST['toggle'] === '1');
	}
	if (isset($_POST['delete'], $_POST['id'])) {
		deleteTask($_POST['id']);
	}
	if (isset($_POST['email'])) {
		subscribeEmail(trim($_POST['email']));
	}
	header("Location: index.php");
	exit;
}

$tasks = getAllTasks();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Task Planner</title>
	<style>
		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
		}
		body {
			font-family: 'Segoe UI', sans-serif;
			background: #E6E6FA;
			padding: 40px;
			color: #333;
		}
		h1, h2 {
			text-align: center;
			margin-bottom: 20px;
			color: #2c3e50;
		}
		form {
			margin-bottom: 20px;
			text-align: center;
		}
		input[type="text"], input[type="email"] {
			width: 60%;
			padding: 12px;
			margin: 8px 0;
			border: 1px solid #ccc;
			border-radius: 10px;
			font-size: 1em;
		}
		button {
			padding: 12px 20px;
			background: #2980b9;
			color: white;
			border: none;
			border-radius: 10px;
			cursor: pointer;
			font-weight: bold;
			transition: background 0.3s ease;
		}
		button:hover {
			background: #1c5980;
		}
		ul.tasks-list {
			list-style: none;
			padding: 0;
			max-width: 700px;
			margin: auto;
		}
		.task-item {
			background: white;
			padding: 15px;
			margin: 10px 0;
			border-radius: 10px;
			display: flex;
			justify-content: space-between;
			align-items: center;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
			transition: transform 0.2s;
		}
		.task-item:hover {
			transform: scale(1.01);
		}
		.task-item.completed {
			text-decoration: line-through;
			opacity: 0.6;
			color: #999;
		}
		.task-status {
			margin-right: 10px;
		}
		.delete-task {
			background-color: #e74c3c;
		}
		.delete-task:hover {
			background-color: #c0392b;
		}
		a {
			text-decoration: none;
			color: white;
			background: #27ae60;
			padding: 10px 20px;
			border-radius: 8px;
			transition: background 0.3s ease;
		}
		a:hover {
			background: #1e8449;
		}
		p {
			text-align: center;
			margin-top: 30px;
		}
	</style>
</head>
<body>
	<h1>🗓 Task Planner</h1>

	<form method="POST">
		<input type="text" id="task-name" name="task-name" placeholder="Enter new task" required>
		<button type="submit" id="add-task">Add Task</button>
	</form>

	<ul class="tasks-list" id="tasks-list">
		<?php foreach ($tasks as $t): ?>
			<li class="task-item <?= $t['completed'] ? 'completed' : '' ?>">
				<form method="POST" style="display:inline;">
					<input type="hidden" name="id" value="<?= $t['id'] ?>">
					<input type="checkbox" class="task-status" name="toggle" value="<?= $t['completed'] ? '0' : '1' ?>" onchange="this.form.submit();" <?= $t['completed'] ? 'checked' : '' ?>>
					<?= htmlspecialchars($t['name']) ?>
				</form>
				<form method="POST" style="display:inline;">
					<input type="hidden" name="id" value="<?= $t['id'] ?>">
					<button class="delete-task" name="delete" value="1">Delete</button>
				</form>
			</li>
		<?php endforeach; ?>
	</ul>

	<h2>📧 Subscribe for Task Reminders</h2>
	<form method="POST">
		<input type="email" name="email" placeholder="Your email" required>
		<button type="submit" id="submit-email">Submit</button>
	</form>
	<p>
		<a href="admin.php">🔐 Go to Admin Panel</a>
	</p>
</body>
</html>