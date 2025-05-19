<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$school_id = addslashes($_REQUEST["school_id"]);
$folder_url = '';
$school_id = $school_id;
$school_id = $school_id;
$SERVER_SERVER = "localhost";
$SERVER_USER = "schotest";
$SERVER_PASSWORD = "nKNGTxsLazyIip2U";
$sender_id='';
$result_visivility = '0';
$fees_visivility= '0';
$admin_result_visivility = '0';
$admin_fees_visivility= '0';



if($school_id=='SCH0001')
{
$DATABASE_NAME = "schotesterp";
$sender_id='VBPSJL';
$folder_url = '../schotest/';
$user_name = "safvisalman";
$user_pass = "9889234979";
}

if($school_id=='SCH0002')
{
$DATABASE_NAME = "SCH0002erp";
$sender_id='VBPSJL';
$folder_url = '../schotest/';
$user_name = "safvisalman";
$user_pass = "9889234979";
}


$con = mysqli_connect($SERVER_SERVER,$SERVER_USER,$SERVER_PASSWORD, $DATABASE_NAME);
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
	}


?>
