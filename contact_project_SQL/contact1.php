<?php
// database connection code
if(isset($_POST['txtName']))
{
// $con = mysqli_connect('localhost', 'database_user', 'database_password','database');
$con = mysqli_connect('localhost', 'root', '','db_contact');

// get the post records

$txtName = $_POST['txtName'];
$txtEmail = $_POST['txtEmail'];
$txtPhone = $_POST['txtPhone'];
$txtMessage = $_POST['txtMessage'];
$txtpassword = $_POST['txtpassword'];
$txtdatedebut = $_POST['txtdatedebut'];
$txtdatefin = $_POST['txtdatefin'];


// database insert SQL code

$sql = "INSERT INTO `tbl_contact` (`Id`, `fldName`, `fldEmail`, `fldPhone`, `password`, `fldMessage`,`flddatedebut`,`flddatefin`) VALUES ('0', '$txtName', '$txtEmail', '$txtPhone', '$txtpassword', '$txtMessage','$txtdatedebut','$txtdatefin')";


// insert in database 
$rs = mysqli_query($con, $sql);
if($rs)
{
	echo "Contact Records Inserted";
}
}
else
{
	echo "Are you a genuine visitor?";
	
}
?>
