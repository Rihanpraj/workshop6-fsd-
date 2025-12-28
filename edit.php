<?php 
include 'db.php'; 

// Step 1: Get student ID from URL
$id = $_GET['id'];

// Step 2: Fetch student record
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

// Step 3: Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $course = $_POST['course'];
    $age    = $_POST['age'];

    $sql = "UPDATE students SET 
                name='$name', 
                email='$email', 
                course='$course', 
                age='$age' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Student updated successfully!";
        header("Location: view.php"); // redirect back to list
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!-- Step 4: Display form with current values -->
<form method="post">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br>
    Course: <input type="text" name="course" value="<?php echo $row['course']; ?>"><br>
    Age: <input type="number" name="age" value="<?php echo $row['age']; ?>"><br>
    <button type="submit">Update Student</button>
</form>