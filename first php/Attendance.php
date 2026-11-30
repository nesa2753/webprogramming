<form method="post"action="">
 Name:<input name="name">
percentage:<input name="percentage">
 <button type="submit">Send</button>
</form>

<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
$name=$_POST['name']??"";
$attper=(int)($_POST['percentage']??0);
echo "Name:".$name;
if($attper>=91){
  echo"<br>" .$attper." =Attendancemark 8 Marks";
}
elseif($attper >=86 && $attper <91){
  echo "<br>" .$attper."=Attendance mark 7 Marks";
}
else {
  echo "<br>" .$attper. "=Attendance mark";
}
}
?>
</body>
</html