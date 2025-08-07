<?php
require_once 'functions.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (isset($_POST['unsubscribe'])) {
		if (unsubscribeEmail($_POST['unsubscribe'])) {
			$msg = "✅ Unsubscribed " . htmlspecialchars($_POST['unsubscribe']);
		}
	}

	if (isset($_POST['verify_pending'])) {
		$email = $_POST['verify_pending'];
		$pending = loadJson(__DIR__ . '/pending_subscriptions.txt', []);
		if (isset($pending[$email])) {
			$code = $pending[$email]['code'];
			if (verifySubscription($email, $code)) {
				$msg = "✅ Manually verified $email";
			}
		}
	}

	if (isset($_POST['delete_pending'])) {
		$email = $_POST['delete_pending'];
		$pending = loadJson(__DIR__ . '/pending_subscriptions.txt', []);
		unset($pending[$email]);
		saveJson(__DIR__ . '/pending_subscriptions.txt', $pending);
		$msg = "🗑 Removed $email from pending";
	}
}

$subscribers = loadJson(__DIR__ . '/subscribers.txt', []);
$pending = loadJson(__DIR__ . '/pending_subscriptions.txt', []);
?>
<!DOCTYPE html>
<html>
<head>
	<title>Admin Panel - Subscribers</title>
	<style>
		body {
			font-family: 'Segoe UI', sans-serif;
			background: #E6E6FA;
			padding: 40px;
			color: #333;
		}
		h1 {
			text-align: center;
			margin-bottom: 30px;
			color: #2c3e50;
		}
		section {
			margin: 20px auto;
			background: white;
			padding: 25px 30px;
			border-radius: 15px;
			max-width: 900px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
		}
		table {
			width: 100%;
			border-collapse: collapse;
		}
		th, td {
			padding: 12px 14px;
			border-bottom: 1px solid #ddd;
			text-align: left;
			vertical-align: middle;
		}
		th {
			background-color: #f8f9fa;
		}
		form {
			display: inline;
		}
		button {
			padding: 6px 12px;
			border: none;
			border-radius: 6px;
			cursor: pointer;
			font-size: 14px;
		}
		.unsubscribe {
			background-color: #dc3545;
			color: white;
		}
		.verify {
			background-color: #28a745;
			color: white;
			margin-right: 5px;
		}
		.delete {
			background-color: #ffc107;
			color: black;
		}
		code {
			background-color: #fef3c7;
			color: #b45309;
			padding: 6px 12px;
			border-radius: 10px;
			font-size: 18px;
			font-weight: bold;
			display: inline-block;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
			letter-spacing: 1px;
		}
		a {
			color: #2980b9;
			text-decoration: underline;
			font-size: 14px;
		}
		.message {
			text-align: center;
			color: green;
			font-weight: bold;
			margin-bottom: 20px;
			font-size: 16px;
		}
		.back-link {
			text-align: center;
			margin-bottom: 30px;
		}
		.back-link a {
			text-decoration: none;
			padding: 10px 20px;
			background: #007bff;
			color: white;
			border-radius: 6px;
			display: inline-block;
		}
	</style>
</head>
<body>

<h1>🛠 Admin Panel - Task Planner</h1>

<div class="back-link">
	<a href="index.php">← Back to Task Planner</a>
</div>

<?php if ($msg): ?>
	<p class="message"><?= $msg ?></p>
<?php endif; ?>

<section>
	<h2>✅ Verified Subscribers</h2>
	<table>
		<tr><th>Email</th><th>Action</th></tr>
		<?php foreach ($subscribers as $email): ?>
			<tr>
				<td><?= htmlspecialchars($email) ?></td>
				<td>
					<form method="POST">
						<input type="hidden" name="unsubscribe" value="<?= htmlspecialchars($email) ?>">
						<button type="submit" class="unsubscribe">Unsubscribe</button>
					</form>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
</section>

<section>
	<h2>⏳ Pending Subscriptions</h2>
	<table>
		<tr>
			<th>Email</th>
			<th>Code</th>
			<th>Verification Link</th>
			<th>Actions</th>
		</tr>
		<?php foreach ($pending as $email => $data): 
			$link = "http://localhost:8000/verify.php?email=" . urlencode($email);
		?>
			<tr>
				<td><?= htmlspecialchars($email) ?></td>
				<td><code><?= htmlspecialchars($data['code']) ?></code></td>
				<td>
					<a href="<?= $link ?>" target="_blank">Open Verification Link</a>
				</td>
				<td>
					<form method="POST">
						<input type="hidden" name="verify_pending" value="<?= htmlspecialchars($email) ?>">
						<button class="verify" type="submit">✅ Manual Verify</button>
					</form>
					<form method="POST">
						<input type="hidden" name="delete_pending" value="<?= htmlspecialchars($email) ?>">
						<button class="delete" type="submit">🗑 Delete</button>
					</form>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
</section>

</body>
</html>
