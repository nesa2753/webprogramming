<!DOCTYPE html>
<html>
<head>
 <title>Student Names</title>
</head>
<body>

<h2>Student Names Array</h2>

<?php

$name=["pachu", "Anu","Neenu"];
$t=$name;
echo"<h3>Displaying using print_r()</h3>";
print_r($name);
echo "<br><br>";

echo"<h3>Sorting using assort()</h3>";
assort($name);
print_r($name);
echo "<br><br>";

echo"<h3>Sorting using arsort()</h3>";
arsort($name);
print_r($name);

?>

</body>
</html>
