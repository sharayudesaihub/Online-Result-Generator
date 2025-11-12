<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school";

echo "Connecting to database: " . $dbname;


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$department = $_GET['department']; // Get department name from the request

$sql = "";
if ($department == "department1") {
    $sql = "SELECT * FROM students_cse"; // Computer Science and Engineering
} elseif ($department == "department2") {
    $sql = "SELECT * FROM students_ee"; // Electrical Engineering
} elseif ($department == "department3") {
    $sql = "SELECT * FROM students_ce"; // Data Science and Engineering
} elseif ($department == "department4") {
    $sql = "SELECT * FROM students_dse"; // Civil Engineering
}

$result = $conn->query($sql);

if ($result === false) {
    die("SQL query failed: " . $conn->error);
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data); // Return data as JSON
$conn->close();
?>
