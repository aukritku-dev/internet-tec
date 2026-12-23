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

// ===== 1) if / else : น้อยกว่า (<) และ มากกว่าหรือเท่ากับ (>=) =====
echo "<h2>Legal Status</h2>";
if ($age < 20) {
    echo "<p>อายุ $age ปี : ยังไม่บรรลุนิติภาวะ</p>";
} else { // $age >= 20
    echo "<p>อายุ $age ปี : บรรลุนิติภาวะแล้ว</p>";
}

// ===== 2) เปรียบเทียบกับ 20 : ไม่เท่ากับ (!=), มากกว่า (>), น้อยกว่า (<), เท่ากับ (==) =====
// แสดงผลแค่ 1 บรรทัดเสมอ
echo "<h2>Compare with 20</h2>";
if ($age != 20) {          // ไม่เท่ากับ 20
    if ($age > 20) {       // มากกว่า 20
        echo "<p>อายุมากกว่า 20 ปี</p>";
    } else {               // น้อยกว่า 20 ($age < 20)
        echo "<p>อายุน้อยกว่า 20 ปี</p>";
    }
} elseif ($age == 20) {    // เท่ากับ 20
    echo "<p>อายุเท่ากับ 20 ปีพอดี</p>";
}

// ===== 3) switch case : แสดงสถานะตามชั้นปี =====
echo "<h2>Year Level</h2>";
switch ($year) {
    case 1:
        echo "<p>ปี 1 : นักศึกษาใหม่</p>";
        break;
    case 2:
        echo "<p>ปี 2</p>";
        break;
    case 3:
        echo "<p>ปี 3</p>";
        break;
    case 4:
        echo "<p>ปี 4 : ใกล้จบการศึกษา</p>";
        break;
    default:
        echo "<p>ชั้นปีไม่ถูกต้อง</p>";
}

// ===== 4) switch (true) : ใช้เงื่อนไขอายุใน switch =====
echo "<h2>Legal Status (switch)</h2>";
switch (true) {
    case ($age < 20):
        echo "<p>ยังไม่บรรลุนิติภาวะ</p>";
        break;
    case ($age >= 20):
        echo "<p>บรรลุนิติภาวะแล้ว</p>";
        break;
}
?>
</body>
</html>