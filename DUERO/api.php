<?php
header("Content-Type: application/json");

$host = "localhost";
$user = "root"; 
$pass = ""; // Default for XAMPP is empty
$db   = "task_db";

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Fetch all tasks
        $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case 'POST':
        // Add a new task
        $data = json_decode(file_get_contents("php://input"), true);
        $name = $conn->real_escape_string($data['task_name']);
        $conn->query("INSERT INTO tasks (task_name) VALUES ('$name')");
        echo json_encode(["status" => "success"]);
        break;

    case 'DELETE':
        // Delete a task by ID
        $id = intval($_GET['id']);
        $conn->query("DELETE FROM tasks WHERE id = $id");
        echo json_encode(["status" => "deleted"]);
        break;
}

$conn->close();
?>