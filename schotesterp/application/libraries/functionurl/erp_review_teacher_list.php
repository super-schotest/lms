<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '19';
$section_id = $_REQUEST["section_id"];
//$section_id = '2';
$session_id=$_REQUEST["session_id"];
//$session_id='13';
$subject_id=$_REQUEST["subject_id"];
//$subject_id='5';
$response = array();
   $sql = "select * from class_sections where class_id='".$class_id ."' and section_id='".$section_id."' ";
 $result = mysqli_query($con,$sql);
 



if(mysqli_num_rows($result)>0)
{ 
    
    
    while($row = mysqli_fetch_array($result))
   {	
     
     
    
   $sql_subject = "select a.teacher_id , b.name , b.surname from  teacher_subjects a ,staff b where a.teacher_id=b.id and a.class_section_id='".$row['id']."' and a.subject_id='$subject_id' and a.session_id='".$session_id."'";
    $result_subject = mysqli_query($con,$sql_subject);
      if(mysqli_num_rows($result_subject)>0)
      {
    	while($result_row = mysqli_fetch_array($result_subject))
    	{
    	   array_push($response,
            array('teacher_name'=>$result_row['name']." ".$result_row['surname'],
            'teacher_id'=>$result_row['teacher_id'])
            ); 
    	}
    }
    else
    {
         array_push($response,
             array('teacher_name'=>"",
            'teacher_id'=>0));
    }
  }
}
else
{
    array_push($response,
             array('teacher_name'=>"",
            'teacher_id'=>0));
}



mysqli_close($con);
echo json_encode(array("teacher_array"=>$response));



?>