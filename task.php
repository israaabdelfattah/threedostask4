<?php
require "connection.php";

$priority = $_GET['priority'] ?? null;

$sql = "
SELECT 
    tasks.*,
    pro_name AS project_name
FROM tasks
JOIN projects ON tasks.project_id = projects.project_id
WHERE 1=1
";

$params = [];

if($priority){
    $sql .= " AND tasks.priority = ?";
    $params[] = $priority;
}

$stmt = $connection->prepare($sql);
$stmt->execute($params);

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tasks List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4">Tasks</h2>

    <form method="GET" class="mb-4">
        <div class="row">

            <div class="col-md-4">
                <select name="priority" class="form-control">
                    <option value="">All Priorities</option>
                    <option value="High">High</option>
                    <option value="Medium">Medium</option>
                    <option value="Low">Low</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary">Filter</button>
            </div>

        </div>
    </form>

    <div class="row">

        <?php if(count($tasks) > 0){ ?>

            <?php foreach($tasks as $task){ ?>

                <div class="col-md-4 mb-3">

                    <div class="card p-3 shadow">

                        <h5><?= $task['name'] ?></h5>

                        <p><b>Description:</b> <?= $task['description'] ?></p>

                        <p><b>Project:</b> <?= $task['project_name'] ?></p>

                        <p><b>Priority:</b> <?= $task['priority'] ?></p>

                        <p><b>Status:</b> <?= $task['status'] ?></p>

                        <p><b>Category:</b> <?= $task['category'] ?></p>

                        <p><b>Start:</b> <?= $task['start_date'] ?></p>

                        <p><b>End:</b> <?= $task['end_date'] ?></p>

                        <?php if($task['archived'] == 1){ ?>
                            <span class="badge bg-secondary">Archived</span>
                        <?php } ?>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No tasks found</p>

        <?php } ?>

    </div>

</div>

</body>
</html>