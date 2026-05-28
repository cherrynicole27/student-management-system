<?php
// 1. DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "school_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. ACTIONS (ADD, UPDATE, DELETE)
$id = $name = $email = $course = "";
$update_mode = false;

// Add or Update Student
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    if ($_POST['id'] != '') {
        // Update existing record
        $id = $_POST['id'];
        $conn->query("UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id");
    } else {
        // Insert new record
        $conn->query("INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')");
    }
    header("Location: index.php");
}

// Delete Student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: index.php");
}

// Fetch Student Data for Editing
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update_mode = true;
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $email = $row['email'];
        $course = $row['course'];
    }
}

// Fetch All Students for Display
$students = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Simple Student System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f4f9; }
        form, table { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; color: white; }
        .btn-add { background-color: #4CAF50; border: none; cursor: pointer; padding: 10px 20px; }
        .btn-edit { background-color: #2196F3; }
        .btn-delete { background-color: #f44336; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; }
        .input-group input { width: 95%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>

    <h2>🎓 Student Management System</h2>

    <form action="index.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <div class="input-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $name; ?>" required>
        </div>
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $email; ?>" required>
        </div>
        <div class="input-group">
            <label>Course</label>
            <input type="text" name="course" value="<?php echo $course; ?>" required>
        </div>
        
        <button type="submit" name="save" class="btn btn-add">
            <?php echo $update_mode ? "Update Student" : "Add Student"; ?>
        </button>
        <?php if ($update_mode): ?>
            <a href="index.php" style="margin-left: 10px; color: #555;">Cancel</a>
        <?php endif; ?>
    </form>

    <h3>📋 Student Records</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $students->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['course']; ?></td>
                <td>
                    <a href="index.php?edit=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="index.php?delete=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>