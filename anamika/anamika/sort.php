<?php
$name=["Abhina","Vismaya","Malavika","Amaya"];
echo "<h3>Displaying using print_r()</h3>";
print_r($name);
echo "<br> <br>";

echo "<h3>Sorting using asort()</h3>";
asort($name);
print_r($name);
echo"<br><br>";

echo "<h3>Sorting using arsort()</h3>";
arsort($name);
print_r($name);
echo"<br><br>";

?>