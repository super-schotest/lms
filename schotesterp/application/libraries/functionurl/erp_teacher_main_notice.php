<?php

$response = array();
echo json_encode(array("teacher_main_notice_array"=>$response));


array_push($response,
array('status'=>1,
'title'=>'Diwali Notice !',
'message'=>'
Dear Teacher, 
All the lights of the world cannot be compared even to a ray of the inner light of the self. Merge yourself in this light and enjoy the festival of lights. Happy Diwali. 
Regards
Principal
===========
The classes will remain suspended online and offline from 13/11/12 to 16/11/12 on the occassion of Diwali. The school will reopen from 17/11/20 i.e Tuesday.
Regards
Principal
'
));


echo json_encode(array("teacher_main_notice_array"=>$response));



?>
