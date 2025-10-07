<?php
include 'dbconnection.php';

// Handle Add Student
if(isset($_POST['add'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $roll = $conn->real_escape_string($_POST['roll_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $major = $conn->real_escape_string($_POST['major']);

    $sql = "INSERT INTO students (name, roll_number, email, major) VALUES ('$name','$roll','$email','$major')";
    $conn->query($sql);
}

// Handle Delete Student
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
}

// Handle Search
$search = '';
if(isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM students WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM students";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Management</title>
<style>
body { font-family: Arial; background: #f0f2f5; padding: 20px; }
.container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
h2 { text-align: center; margin-bottom: 20px; }
form input, form button { padding: 8px; margin: 5px; border-radius: 5px; border: 1px solid #ccc; }
form button { cursor: pointer; background: #3498db; color: #fff; border: none; }
form button:hover { background: #2980b9; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
table, th, td { border: 1px solid #ccc; }
th, td { padding: 10px; text-align: left; }
a.delete { color: red; text-decoration: none; }
a.delete:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="container">
<h2>Student Management</h2>

<!-- Add Student Form -->
<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="text" name="roll_number" placeholder="Roll Number" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="major" placeholder="Major" required>
    <button type="submit" name="add">Add Student</button>
</form>

<!-- Search Form -->
<form method="GET">
    <input type="text" name="search" placeholder="Search by name" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<!-- Student Table -->
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Roll No</th>
        <th>Email</th>
        <th>Major</th>
        <th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['major']); ?></td>
        <td><a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this student?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>

</div>
</body>
</html>
