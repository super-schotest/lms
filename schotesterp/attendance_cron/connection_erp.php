<?php
//$school_id = addslashes($_REQUEST["school_id"]);
$folder_url = '';

$school_id = "vbpsc";
$SERVER_SERVER = "localhost";
$SERVER_USER = "eduexper_vbps_erp";
$SERVER_PASSWORD = "eduexper_vbps_erp";
$sender_id='';
$result_visivility = '0';
$fees_visivility= '0';
$admin_result_visivility = '0';
$admin_fees_visivility= '1';



if($school_id=='vbpsc')
{
$DATABASE_NAME = "eduexper_vbps_erp";
$sender_id='VBPSJL';
$folder_url = '../../vbpsc/';
$user_name = "safvisalman";
$user_pass = "9889234979";
}



$con = mysqli_connect($SERVER_SERVER,$SERVER_USER,$SERVER_PASSWORD, $DATABASE_NAME);
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
	}
?>
