<?php 
$connect=mysqli_connect("localhost","root","","stockupdate");
mysqli_query($connect,"delete from medicinesup where name='bloodmachine' ");
mysqli_close($connect);
?>