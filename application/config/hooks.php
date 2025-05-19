<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/user_guide/general/hooks.html
|

array(
    'class' => '',
    'function' => 'compress',
    'filename' => 'compress.php',
    'filepath' => 'hooks',
    'param'     => array();
);


*/
// compress output
//$hook['pre_system'][] = array(); //only benchmark and hooks class loaded no routing
//$hook['pre_controller'][] = array(); //Called immediately before controller routing done
//$hook['post_controller_constructor'][] = array(); //Called immediately after controller is initiated
//// before call any method
//$hook['post_controller'][] = array();//Called immediately after your controller is fully executed.

$hook['display_override'][] = array(
    'class' => '',
    'function' => 'compress',
    'filename' => 'compress.php',
    'filepath' => 'hooks'
);

// override the view page

/*
$hook['cache_override'][] = array(); // make your own cache display mechanism
$hook['post_system'] = array(); //Called after the final rendered page with data is sent to the browser*/