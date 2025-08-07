<?php
require_once 'functions.php';

$email = $_GET['email'] ?? '';
$email = urldecode($email);
$msg = '';
$verified = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $code = $_POST['code'] ?? '';
    if ($email && $code) {
        $verified = verifySubscription($email, $code);
        $msg = $verified ? "✅ Your subscription has been verified!" : "❌ Invalid verification code.";
    } else {
        $msg = "❌ Both email and code are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Email Verification</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<style>
		* {
			box-sizing: border-box;
			font-family: 'Segoe UI', sans-serif;
		}
		body {
			background: linear-gradient(135deg, #8EC5FC, #E0C3FC);
			display: flex;
			align-items: center;
			justify-content: center;
			height: 100vh;
			margin: 0;
		}
		.card {
			background: #fff;
			padding: 30px 40px;
			border-radius: 20px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.15);
			max-width: 400px;
			width: 100%;
			text-align: center;
		}
		h2 {
			color: #2c3e50;
			margin-bottom: 20px;
		}
		input[type="text"] {
			width: 100%;
			padding: 12px 16px;
			margin-bottom: 15px;
			border-radius: 10px;
			border: 1px solid #ccc;
			font-size: 16px;
			transition: border-color 0.3s;
		}
		input[type="text"]:focus {
			border-color: #8e44ad;
			outline: none;
		}
		button {
			width: 100%;
			padding: 12px;
			background-color: #8e44ad;
			color: #fff;
			font-size: 16px;
			border: none;
			border-radius: 10px;
			cursor: pointer;
			transition: background 0.3s ease;
		}
		button:hover {
			background-color: #6c3483;
		}
		.message {
			margin-top: 20px;
			font-size: 15px;
			color: #444;
		}
		.success { color: #27ae60; }
		.error { color: #e74c3c; }
		a {
			display: inline-block;
			margin-top: 25px;
			text-decoration: none;
			color: #2980b9;
		}
	</style>
</head>
<body>
	<div class="card">
		<h2>🔐 Verify Your Email</h2>
		<p>Enter the 6-digit code sent to your email address</p>

		<?php if (!$verified): ?>
		<form method="POST">
			<input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
			<input type="text" name="code" maxlength="6" pattern="\d{6}" placeholder="Enter 6-digit code" required>
			<button type="submit">Verify</button>
		</form>
		<?php endif; ?>

		<?php if ($msg): ?>
			<p class="message <?= $verified ? 'success' : 'error' ?>"><?= $msg ?></p>
		<?php endif; ?>

		<a href="index.php">← Back to Task Planner</a>
	</div>
</body>
</html>
