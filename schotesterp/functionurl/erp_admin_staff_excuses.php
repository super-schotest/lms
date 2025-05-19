<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "SELECT a.*,b.name as role_name,c.name , c.surname from staff_excuses a , roles b, staff c ,staff_roles d where a.staff_id = d.staff_id and d.role_id = b.id and c.id = a.staff_id order by a.id desc ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){




array_push($response,
array('staff_name'=>$row['name'].' '.$row['surname'].' ('.$row['role_name'].')',
'reason'=>$row['reason'],
'submitted_date'=>$row['date'],
'address'=>$row['address'],
'city'=>$row['city'],
'state'=>$row['state'],
'pin'=>$row['pin']

));
}

echo json_encode(array("admin_staff_excuses_array"=>$response));
}
else {
echo json_encode(array("admin_staff_excuses_array"=>$response));
}

mysqli_close($con);



?>
