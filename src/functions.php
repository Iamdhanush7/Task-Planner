<?php
require_once __DIR__ . '/mailer.php';

function loadJson($file, $default) {
	if (!file_exists($file)) file_put_contents($file, json_encode($default));
	$data = json_decode(file_get_contents($file), true);
	return $data ?? $default;
}

function saveJson($file, $data) {
	return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT)) !== false;
}

function addTask(string $task_name): bool {
	$file = __DIR__ . '/tasks.txt';
	$tasks = loadJson($file, []);
	foreach ($tasks as $t) {
		if (strcasecmp($t['name'], $task_name) === 0) return false;
	}
	$tasks[] = [
		'id' => uniqid(),
		'name' => $task_name,
		'completed' => false
	];
	return saveJson($file, $tasks);
}

function getAllTasks(): array {
	return loadJson(__DIR__ . '/tasks.txt', []);
}

function markTaskAsCompleted(string $task_id, bool $is_completed): bool {
	$file = __DIR__ . '/tasks.txt';
	$tasks = loadJson($file, []);
	foreach ($tasks as &$t) {
		if ($t['id'] === $task_id) {
			$t['completed'] = $is_completed;
			return saveJson($file, $tasks);
		}
	}
	return false;
}

function deleteTask(string $task_id): bool {
	$file = __DIR__ . '/tasks.txt';
	$tasks = loadJson($file, []);
	$new = array_filter($tasks, fn($t) => $t['id'] !== $task_id);
	return saveJson($file, array_values($new));
}

function generateVerificationCode(): string {
	return strval(random_int(100000, 999999));
}

function subscribeEmail(string $email): bool {
    $file = __DIR__ . '/pending_subscriptions.txt';
    $pending = loadJson($file, []);
    $code = generateVerificationCode();
    $pending[$email] = ['code' => $code, 'timestamp' => time()];
    if (!saveJson($file, $pending)) return false;

    $link = sprintf('http://localhost:8000/verify.php?email=%s', urlencode($email));

    $body = "Hello!\n\n";
    $body .= "Your verification code is: $code\n\n";
    $body .= "To verify your subscription, click this link:\n$link\n\n";
    $body .= "If you didn't request this, you can ignore this email.";

    return sendSmtpMail($email, 'Task Planner Email Verification', $body);
}


function verifySubscription(string $email, string $code): bool {
	$pending_file = __DIR__ . '/pending_subscriptions.txt';
	$subscribers_file = __DIR__ . '/subscribers.txt';

	$pending = loadJson($pending_file, []);
	if (!isset($pending[$email]) || $pending[$email]['code'] !== $code) return false;

	$subscribers = loadJson($subscribers_file, []);
	if (!in_array($email, $subscribers)) $subscribers[] = $email;

	unset($pending[$email]);
	saveJson($pending_file, $pending);
	return saveJson($subscribers_file, $subscribers);
}

function unsubscribeEmail(string $email): bool {
	$subscribers_file = __DIR__ . '/subscribers.txt';
	$subscribers = loadJson($subscribers_file, []);
	$subscribers = array_values(array_filter($subscribers, fn($e) => $e !== $email));
	return saveJson($subscribers_file, $subscribers);
}

function sendTaskEmail(string $email, array $pending_tasks): bool {
    $subject = 'Task Planner - Pending Tasks Reminder';

    $body = "🗓 Task Reminder - Here are your pending tasks:\n\n";
    foreach ($pending_tasks as $t) {
        $body .= "- " . $t['name'] . "\n";
		print_r($pending_tasks);

    }

    $body .= "\nTo unsubscribe from these reminders, visit the link below:\n";
    $body .= "http://localhost:8000/unsubscribe.php?email=" . urlencode($email);

    return sendSmtpMail($email, $subject, $body); 
}


function sendTaskReminders(): void {
	$subscribers = loadJson(__DIR__ . '/subscribers.txt', []);
	$tasks = loadJson(__DIR__ . '/tasks.txt', []);
	$pending = array_filter($tasks, fn($t) => $t['completed'] === false);

	foreach ($subscribers as $email) {
		if (!empty($pending)) {
			sendTaskEmail($email, $pending);
		}
	}
}
