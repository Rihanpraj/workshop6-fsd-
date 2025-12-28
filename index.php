<?php

require 'db.php';

try{
    $sql = "SELECT * FROM students";
    $stmt = $pdo->query($sql);
    $students = $stmt->fetchAll();
}catch(PDOException $e){
    die("Unable to get students".$e->getMessage());
}
?>



  <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Database</title>
    <style>
        input{
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <h1 style='color: red;'>Welcome to student database!</h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
        </tr>
        <?php foreach ($students as $student):?>
        <tr>
            <td><?=$student['name']?></td>
            <td><?=$student['email']?></td>
            <td><?=$student['course ']?></td>
        </tr>
        <a>EDIT</a>
        <a>DELETE</a>
     <?php endforeach?>
</body>
</html>
