<?php
require "connection.php";

if(isset($_POST['btn1'])){

    $project_name = $_POST['addproject'];
    $user_id = 1; 

    $sql = "INSERT INTO projects (pro_name, us_id) VALUES ('$project_name', '$user_id')";
    $stmt = $connection -> prepare($sql);
    $stmt->execute();
    $project_id = $connection -> lastInsertId();

    header("Location: AddTask.php?project_id=" . $project_id);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="mb-4">Create Project</h3>
        
        <form method="POST" action="addProject.php">
            <div class="mb-3">
                <label for="projectName" class="form-label">Project Name</label>
                <input type="text" name="addproject" class="form-control" id="projectName"   placeholder="Enter project name" required>
            </div>

            <button name="btn1" type="submit" class="btn btn-primary">Submit</button>
        </form>

    </div>
</div>

</body>
</html>

