<html>
<head>
    <title>Student Detail</title>
</head>
<body>

<h2>List of S3 MCA Students</h2>

<?php
$students = array("arun", "adhish", "amarnath", "ajay");

echo "<table border='1'>";

echo "<tr>";
echo "<th>Sl No</th>";
echo "<th>Student Name</th>";
echo "</tr>";

for($i = 0; $i < count($students); $i++)
{
    echo "<tr>";
    echo "<td>".($i + 1)."</td>";
    echo "<td>".$students[$i]."</td>";
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>



