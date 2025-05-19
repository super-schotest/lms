<?php
$school_id = addslashes($_REQUEST["school_id"]);
//$school_id = "F683412134";
$SERVER_SERVER = "localhost";
$SERVER_USER = "schoovtz_erp_use";
$SERVER_PASSWORD = "-v4yFd#wz4Sd";
if($school_id=='F683412133')
{
$DATABASE_NAME = "bharod61_erp_app";
}
if($school_id=='F683412134')
{
$DATABASE_NAME = "schoovtz_erp_demo";
}

if($school_id=='sai0318')
{
$DATABASE_NAME = "schoovtz_erp_spsm";
}
if($school_id=='bws0318')
{
$DATABASE_NAME = "schoovtz_erp_bws";
}

if($school_id=='manas0318')
{
$DATABASE_NAME = "schoovtz_erp_manasbharti";
}
if($school_id=='navbharti0418')
{
$DATABASE_NAME = "schoovtz_nbps";
}

$con = mysqli_connect($SERVER_SERVER,$SERVER_USER,$SERVER_PASSWORD, $DATABASE_NAME);
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
	}
?>

