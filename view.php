<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        a {
            text-decoration: none;
            color: blue;
        }
        a:hover {
            text-decoration: underline;
        }
        .top-links {
            margin: 20px auto;
            width: 80%;
            text-align: right;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Student List</h2>

<div class="top-links">
    <a href="add.php">➕ Add New Student</a> | 
    <a href="scp.php">🏠 Back to Control Panel</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Age</th>
        <th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM students ORDER BY id ASC");
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['email']."</td>";
            echo "<td>".$row['course']."</td>";
            echo "<td>".$row['age']."</td>";
            echo "<td>
                    <a href='edit.php?id=".$row['id']."'>Edit</a> | 
                    <a href='delete.php?id=".$row['id']."' onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No students found</td></tr>";
    }
    ?>
</table>

</body>
</html>