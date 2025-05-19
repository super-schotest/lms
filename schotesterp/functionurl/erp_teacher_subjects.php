
<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '1';


$sql = "select * from teacher_subjects where teacher_id = '".$teacher_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){


		$sql_1 = "select * from class_sections where id = '".$row['class_section_id']."'";
        $result_1 = mysqli_query($con,$sql_1);
        $row_1 = mysqli_fetch_array($result_1);

		$sql_sub = "select * from subjects where id = '".$row['subject_id']."'";
        $result_sub = mysqli_query($con,$sql_sub);
        $row_sub = mysqli_fetch_array($result_sub);

		$sql_class = "select * from classes where id = '".$row_1['class_id']."'";
        $result_class = mysqli_query($con,$sql_class);
        $row_class = mysqli_fetch_array($result_class);

		$sql_section = "select * from sections where id = '".$row_1['section_id']."'";
        $result_section = mysqli_query($con,$sql_section);
        $row_section = mysqli_fetch_array($result_section);

		array_push($response,
array('class_name'=>$row_class['class'],
'section_name'=>$row_section['section'],
'subject_name'=>$row_sub['name']

));

	}


echo json_encode(array("erp_teacher_subjects_array"=>$response));
}
 else {

 echo json_encode(array("erp_teacher_subjects_array"=>$response));
 }

mysqli_close($con);




?>
