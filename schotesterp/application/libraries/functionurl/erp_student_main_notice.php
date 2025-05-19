<?php

$response = array();
echo json_encode(array("student_main_notice_array"=>$response));

array_push($response,
array('status'=>1,
'title'=>'|| Notice ||',
'message'=>'Dear Parents, 
All the lights of the world cannot be compared even to a ray of the inner light of the self. Merge yourself in this light and enjoy the festival of lights. Happy Diwali. 
Regards
Principal
============
Dear Student,
Each and every child is blessed with some unique qualities and talents and they contribute to the world in their special way. Warm wishes on Children’s Day to all the kids.
Regards
Principal
============
Dear Parents, 
The classes will remain suspended online and offline from 13/11/12 to 16/11/12 on the occassion of Diwali. The school will reopen from 17/11/20 i.e Tuesday.
Regards
Principal
'
));

echo json_encode(array("student_main_notice_array"=>$response));



?>
