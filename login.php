<?php
    if(isset($_POST['username']))
	{
	$uname = $_POST['username'];
	$pwd1 =$_POST['password'];
	$con = mysqli_connect('localhost','root','');
		if(!$con)
		{
			die('Unable to connect..!!');
		}
		mysqli_select_db($con,'project');
	
	
		$stmt = mysqli_prepare($con, "select * from user where username=? and password=?");
		mysqli_stmt_bind_param($stmt, "ss", $uname, $pwd1);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_store_result($stmt);
		$num=mysqli_stmt_num_rows($stmt);
		
		if($num==1)
		{
			echo 'Login Successfully...!!';
			header("refresh:2; url=mainpage.html");
		}
		else
		{
			echo 'Failed to login';	
		}
	}
	
	


?>