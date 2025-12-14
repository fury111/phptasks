<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To Do List</title>
</head>
<body>

<h2>To Do List</h2>

<form method="POST">
    <input type="text" name="tasks[]">
    <input type="text" name="tasks[]">
    <input type="text" name="tasks[]">
    <button type="submit">Add</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<ul>";
    foreach ($_POST['tasks'] as $task) {
        if (!empty($task)) {
            echo "<li>" . htmlspecialchars($task) . "</li>";
        }
    }
    echo "</ul>";
}
?>

</body>
</html>
