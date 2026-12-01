<html>
<head>
<title>Indian cricket team </title>
</head>
<body>
<h2>Cricket player</h2>
<?php
$players = array("sachin tendhulkar", "virat koli", "ms dhoni", "suniln gavaskar");

echo"<table border ='1'>";


echo "<tr>";
echo "<th>Sl No</th>";
echo "<th>Cricketer Name</th>";
echo "</tr>";

for($i = 0; $i < count($players); $i++)
{
    echo "<tr>";
    echo "<td>".($i + 1)."</td>";
    echo "<td>".$players[$i]."</td>";
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>


