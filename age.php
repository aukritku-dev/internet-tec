<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Information</title>
</head>
<body>
<?php
$firstName = "Aukrit";
$lastName  = "Kumpairun";
$studentId = "6630207521";
$year      = 4;
$major     = "Digital Science and Technology";

// Calculate age with + - * /
$a = 10 + 5;     // 15
$b = $a * 2;     // 30
$c = 18 / 2;     // 9
$age = $b - $c;  // 21

echo "<h1>Student Information</h1>";
echo "<p>First name: $firstName</p>";
echo "<p>Last name: $lastName</p>";
echo "<p>Student ID: $studentId</p>";
echo "<p>Year: $year</p>";
echo "<p>Major: $major</p>";
echo "<p>Age: $age</p>";
?>
</body>
</html>