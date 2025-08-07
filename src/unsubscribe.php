<?php
require_once 'functions.php';

$msg = '';
if (isset($_GET['email'])) {
    $email = urldecode($_GET['email']);
    $removed = unsubscribeEmail($email);
    $msg = $removed ? "✅ You have been unsubscribed." : "❌ Email not found in subscription list.";
} else {
    $msg = "❌ Missing email address.";
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Unsubscribe</title>
	<style>
		body { font-family: Arial; padding: 40px; background: #f9f9f9; text-align: center; }
		h2 { color: #333; }
	</style>
</head>
<body>
	<h2 id="unsubscription-heading">Unsubscribe from Task Updates</h2>
	<p><?= $msg ?></p>
	<a href="index.php">Back to Task Planner</a>
</body>
</html>
