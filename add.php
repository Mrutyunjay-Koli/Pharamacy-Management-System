<?php
$name=$_POST['t1'];

$stock=$_POST['t2'];

$server ="localhost";
$username ="root";
$password ="";
$dbname ="stockupdate";
$connect= mysqli_connect($server,$username,$password,$dbname);
if(!$connect)
{
    echo "not connected";
}
mysqli_query($connect,"insert into medicinesup values ('$name',$stock)");

 mysqli_close($connect);
 header('Location: add medicine.html');
exit();

?>
