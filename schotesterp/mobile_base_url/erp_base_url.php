<?php

$response = array();

array_push($response,
array('base_url'=>"http://edu-experts.in/vbps_api/",
'result_download_url'=>"http://edu-experts.in/vbpscnew/result/",
'answer_sheet_mage_url'=>"http://edu-experts.in/vbpscnew/answer_sheet/"

));

echo json_encode(array("base_url_array"=>$response));

?>
