<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS student_db");

// Select database
$conn->select_db("student_db");

// Create table
$sql = "CREATE TABLE IF NOT EXISTS student (
    id INT PRIMARY KEY,
    name VARCHAR(30),
    mark INT
)";
$conn->query($sql);

// Insert student records
$sql = "INSERT IGNORE INTO student VALUES
(1, 'Anu', 95),
(2, 'Tara', 80),
(3, 'Clara', 94),
(4, 'Arjun', 66),
(5, 'Rahul', 80)";

$conn->query($sql);

// Retrieve records
$sql = "SELECT * FROM student";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            text-align: center;
            margin: 0;
            padding: 30px;
        }

        h2 {
            color: #333;
        }

        table {
            margin: 20px auto;
            width: 50%;
            border-collapse: collapse;
            background-color: white;
        }

        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }
    </style>
</head>

<body>

<h2>Student Details</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Mark</th>
</tr>

<?php
while ($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo $row["name"]; ?></td>
    <td><?php echo $row["mark"]; ?></td>
</tr>
<?php
}
?>

</table>

</body>
</html>
