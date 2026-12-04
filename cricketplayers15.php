<!DOCTYPE html>
<html>
<head>
<title>Cricket Players</title>
<style>
body { background:#fce4ec; text-align:center; font-family:Arial; }
.container { background:white; width:400px; margin:50px auto; padding:25px; border-radius:20px; }
h2 { color:#ad1457; }
table { width:100%; border-collapse:collapse; }
th { background:#c2185b; color:white; }
td,th { padding:10px; border:1px solid #ddd; }
</style>
</head>
<body>
<div class="container">
<h2>INDIAN CRICKET PLAYERS</h2>
<?php
$players = array(
    "Virat Kohli" => 21,
    "Rohit Sharma" => 18,
    "MS Dhoni" => 12,
    "Jasprit Bumrah" => 18,
    "Hardik Pandya" => 15
);

arsort($players);

echo "<table><tr><th>Sl.No</th><th>Player Name</th><th>Salary (Crore)</th></tr>";

$i = 1;
foreach ($players as $player => $salary) {
    echo "<tr><td>$i</td><td>$player</td><td>₹$salary Crore</td></tr>";
    $i++;
}
echo "</table>";
?>
</div>
</body>
</html>
