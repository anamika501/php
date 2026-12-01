
<html>
<head>
<title>Attendance</title>
</head>
<body>

<h2>Attendance</h2>

<form method="post" action="">
    Name: <input name="name">
    Percentage: <input name="percentage">
    <button type="submit">Send</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'] ?? "";
    $attper = (int)($_POST['percentage'] ?? 0);

    echo "Name: " . $name;

    if ($attper >= 91) {
        echo "<br>" . $attper . " = Attendance mark .8 marks";
    }
    elseif ($attper >= 86 && $attper < 91) {
        echo "<br>" . $attper . " = Attendance mark 7 marks";
    }
    else {
        echo "<br>" . $attper . " = Attendance mark";
    }
}
?>

</body>
</html>
