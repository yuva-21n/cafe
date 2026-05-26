<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>To-Do App</title>
</head>
<body>

<h2>My To-Do List</h2>

<!-- Add Task Form -->
<form method="POST">
    <input type="text" name="task" placeholder="Enter task" required>
    <button type="submit" name="add">Add</button>
</form>

<br>

<?php
// Add task
if (isset($_POST['add'])) {
    $task = $_POST['task'];
    $query = "INSERT INTO taskss (task, status) VALUES ('$task', 'pending')";
    mysqli_query($conn, $query);
}
?>

<!-- Show Tasks -->
<?php
$result = mysqli_query($conn, "SELECT * FROM taskss");

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['task'] . " - " . $row['status'];
    echo " <a href='delete.php?id=".$row['id']."'>Delete</a>";
    echo "<br>";
}
?>

</body>
</html>