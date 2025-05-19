<?php


$SERVER_SERVER = "localhost";
$SERVER_USER = "schotest";
$SERVER_PASSWORD = "nKNGTxsLazyIip2U";
$DATABASE_NAME = "school_list";



$con = mysqli_connect($SERVER_SERVER,$SERVER_USER,$SERVER_PASSWORD, $DATABASE_NAME);

//print_r($con);
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
	}
?>
