<?php
require "connection.php";

if(isset($_POST['btn2'])){
    $name = $_POST['task_name'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $priority = $_POST['priority'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    $archived = 0;
    $project_id = $_POST['project_id'];
    
    $insert = "INSERT INTO tasks (name,description,start_date,end_date, priority, category, status, archived, project_id)
    VALUES ('$name','$description','$start_date','$end_date', '$priority','$category','$status','$archived','$project_id')";

    $stmt = $connection -> prepare($insert);

    $stmt->execute();

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="mb-4">Add Task</h3>

        <form method="POST" action="AddTask.php">

            <!-- Task Name -->
            <div class="mb-3">
                <label class="form-label">Task Name</label>
                <input name="task_name"type="text" class="form-control" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>

            <!-- Start Date -->
            <div class="mb-3">
                <label class="form-label">Start Date</label>
                <input name="start_date" type="date"  class="form-control" required>
            </div>

            <!-- End Date -->
            <div class="mb-3">
                <label class="form-label">End Date</label>
                <input name="end_date" type="date"  class="form-control" required>
            </div>

            <!-- Priority -->
            <div class="mb-3">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-control" required>
                    <option value="">Select</option>
                    <<option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                </select>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="">Select</option>
                    <option value="To Do">To Do</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Done">Done</option>
                </select>
            </div>
            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select  name="category" class="form-control" required>
                    <option value="">Select</option>
                    <option value="Bug">Bug</option>
                    <option value="Fix">Fix</option>
                </select>
            </div>

            <!-- Project ID -->
            <div class="mb-3">
                <label class="form-label">Project ID</label>
                <input type="number" name="project_id" class="form-control"  required> 
            </div>

            <button name="btn2" type="submit" class="btn btn-primary">Add Task</button>
        </form>
    </div>
</div>

</body>
</html>