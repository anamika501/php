<html>
<head>
<title>palindrome</title>
</head>
<body>
<form action="palindrome.php method="post">
<label for="string>Enter the string</label>
<input type="text" id="string" value="string" name="string">
<input type="submit" value="check">
</form>
<?php
if(isset($_POST['string'])){
$string=$_POST['string'];
$string_arr=str_split($sting);
      $reversed[];
for($i=count($string_arr)-1;$i>=0;$i-){
array_push($reversed,$sting_arr[$i]);}
if($string_arr== $reversed){
print("<strong>\"$string\"<strong>is a palindrom string</p>);
 }else{

 print("<strong>\"$string\"<strong>is a palindrom string</p>);
   }
}

?>
</body>
</html>