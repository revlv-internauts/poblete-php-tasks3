<?php

$pdo = new PDO("sqlite:students.db");

// function insertQuery($pdo, $firstName, $lastName, $middleName, $age, $createdAt) {
// 	$sql = 'insert into students_table(first_name, last_name, middle_name, age)
// 	values(:first_name, :last_name, :middle_name, :age)';

// 	$stmt = $pdo->prepare($sql);

// 	$stmt->execute([
// 		':first_name' => $firstName,
// 		':last_name' => $lastName,
// 		':middle_name' => $middleName,
// 		':age' => $age,
// 	]);

// 	return $pdo->lastInsertId();
// };

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	// $pdo = new PDO("sqlite:students.db");
	// insertQuery($pdo, 'Kyle Matthew', 'Poblete', 'Reyes', 22);
	// insertQuery($pdo, 'Michael Angelo', 'Santos', 'Carro', 22);
	$firstName = $_POST['first_name'];
	$lastName = $_POST['last_name'];
	$middleName = $_POST['middle_name'];
	$age = $_POST['age'];

	$stmt = $pdo->prepare('insert into students_table (first_name, last_name, middle_name, age)
		values (?, ?, ?, ?)'
	);

	$stmt->execute([$firstName, $lastName, $middleName, $age]);
	
	header('Location: index.php');
	exit();
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') { 
	foreach ($row as $r) {
		var_dump($r);
	}
} else {
	echo "Invalid request method.";
}

$sql = "SELECT * FROM students_table";

$stmt = $pdo->query($sql);

$stmt->execute();

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Students List</title>
	<style>
		/* Table Design */
		h1 { text-align: center; margin-top: 20px; }
		table { width: 100%; border-collapse: collapse; margin-top: 20px; }
		th, td { border: 1px solid black; padding: 8px; text-align: left; }
		th { background-color: #f2f2f2; }
		/* Form Design */
		.my-form { text-align: center; padding: 4px; background-color: #CAEFD1; width: 300px; height: 400px; border-radius: 18px; margin: 0 auto; }
	</style>
</head>
<body>
	<div class="my-form">
		<h2>Add New Student</h2>
		<form action="index.php" method="post">
			<label for="first_name">First Name:</label><br>
			<input type="text" name="first_name" required><br><br>
			<label for="last_name">Last Name:</label><br>
			<input type="text" name="last_name" required><br><br>
			<label for="middle_name">Middle Name:</label><br>
			<input type="text" name="middle_name" required><br><br>
			<label for="age">Age:</label><br>
			<input type="number" name="age" required><br><br>
			<button type="submit">Add Student</button>
		</form>
	</div>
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