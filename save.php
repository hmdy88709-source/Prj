<?php

$name = $_POST["name"];
$department = $_POST["department"];
$service = $_POST["service"];
$rating = $_POST["rating"];
$notes = $_POST["notes"];

$host = "localhost";
$user = "root";
$pass = "";
$db = "university_feedback";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("خطأ في الاتصال بقاعدة البيانات");
}

$stmt = $conn->prepare("INSERT INTO feedback (name, department, service, rating, notes) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $department, $service, $rating, $notes);
$stmt->execute();

$stmt->close();
$conn->close();

echo "
<html lang='ar' dir='rtl'>
<head>
<meta charset='UTF-8'>
<link rel='stylesheet' href='style.css'>
</head>
<body>
<section class='container'>
<h2>تم استلام تقييمك بنجاح</h2>
<a href='index.php'>رجوع</a>
</section>
</body>
</html>
";
?>
