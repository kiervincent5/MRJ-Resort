<?php
function check_login($conn)
{

	if(isset($_SESSION['name'],$_SESSION['password']))
	{
		$username = $_SESSION['name'];
		$password = $_SESSION['password'];
		
		$query = "select * from user WHERE name = '$username' AND password = '$password'";

		$result = mysqli_query($conn,$query);
		if($result && mysqli_num_rows($result) > 0)
		{
			$user_data = mysqli_fetch_assoc($result);
			return $user_data;
		}
	
  }
	//redirect to login
	header("Location: login.php");
	die;
}

?>