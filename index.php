<?php

$pdo = new PDO("sqlite:students.db");

$sql = "SELECT * FROM students_table";

$stmt = $pdo->query($sql);

$stmt->execute();

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

function insertQuery($pdo, $firstName, $lastName, $middleName, $age, $createdAt) {
	$sql = 'insert into students_table(first_name, last_name, middle_name, age, created_at)
	values(:first_name, :last_name, :middle_name, :age, :created_at)';

	$stmt = $pdo->prepare($sql);

	$stmt->execute([
		':first_name' => $firstName,
		':last_name' => $lastName,
		':middle_name' => $middleName,
		':age' => $age,
		':created_at' => $createdAt,
	]);

	return $pdo->lastInsertId();
};

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$pdo = new PDO("sqlite:students.db");
	// insertQuery($pdo, 'Kyle Matthew', 'Poblete', 'Reyes', 22, date('Y-m-d H:m:s'));
	// insertQuery($pdo, 'Michael Angelo', 'Santos', 'Carro', 22, date('Y-m-d H:m:s'));
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') { 
	foreach ($row as $r) {
		var_dump($r);
	}
} else {
	echo "Invalid request method.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Students List</title>
	<style>
		h1 { text-align: center; margin-top: 20px; }
		table { width: 100%; border-collapse: collapse; }
		th, td { border: 1px solid black; padding: 8px; text-align: left; }
		th { background-color: #f2f2f2; }
	</style>
</head>
<body>
	<h1>Students List</h1>
	<?php if (!empty($rows)): ?>
		<table>
			<thead>
				<tr>
					<th>ID</th>
					<th>First Name</th>
					<th>Last Name</th>
					<th>Middle Name</th>
					<th>Age</th>
					<th>Created At</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($rows as $row): ?>
					<tr>
						<td><?php echo htmlspecialchars($row['id']); ?></td>
						<td><?php echo htmlspecialchars($row['first_name']); ?></td>
						<td><?php echo htmlspecialchars($row['last_name']); ?></td>
						<td><?php echo htmlspecialchars($row['middle_name']); ?></td>
						<td><?php echo htmlspecialchars($row['age']); ?></td>
						<td><?php echo htmlspecialchars($row['created_at']); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php else: ?>
		<p>No students found.</p>
	<?php endif; ?>
</body>
</html>