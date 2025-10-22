<?php
require_once __DIR__ . '/config/config.php';

// One-time seeder – adds demo users if they don't already exist
try {
	$pdo = getDBConnection();

	$demoUsers = [
		['jdoe', 'John', 'Doe', false],
		['asmith', 'Alice', 'Smith', false],
		['bwayne', 'Bruce', 'Wayne', true],
		['ckent', 'Clark', 'Kent', false],
		['dprince', 'Diana', 'Prince', true],
		['pparker', 'Peter', 'Parker', false],
		['tstark', 'Tony', 'Stark', true],
		['ssmith', 'Sam', 'Smith', false],
		['rrogers', 'Steve', 'Rogers', false],
		['nromanoff', 'Natasha', 'Romanoff', false],
		['bbanner', 'Bruce', 'Banner', false],
		['thor', 'Thor', 'Odinson', false],
		['lluthor', 'Lex', 'Luthor', false],
		['wwilson', 'Wade', 'Wilson', false],
		['srogue', 'Sarah', 'Rogue', false],
	];

	$insert = $pdo->prepare(
		"INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)"
	);
	$exists = $pdo->prepare("SELECT id FROM users WHERE username = ?");

	$added = 0;
	$defaultPasswordHash = password_hash('password123', PASSWORD_DEFAULT);

	foreach ($demoUsers as [$u, $f, $l, $admin]) {
		$exists->execute([$u]);
		if ($exists->fetch()) {
			continue; // already there
		}
		$insert->execute([$u, $f, $l, $admin ? 1 : 0, $defaultPasswordHash]);
		$added++;
	}

	echo "Seed complete. Added $added users. Default password: password123";
} catch (Throwable $e) {
	http_response_code(500);
	echo 'Error seeding users: ' . $e->getMessage();
}
