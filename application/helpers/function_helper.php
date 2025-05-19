<?php

/*All Functions of Schotest application*/

function stringToArray($string)
{
    $array = explode(",", $string);
    return $array;
}

function arrayToString($array)
{
    $string = implode(",", $array);
    return $string;
}

function dateFormat($format, $date)
{
    $basic = NULL;
    switch ($format) {
        case 'basic':
            $basic = date('d-m-Y', strtotime($date));
            break;
        case 'basicText':
            $basic = date('d M, Y', strtotime($date));
            break;
        case 'standard':
            $basic = date('d/m/Y', strtotime($date));
            break;
        case 'basicTime':
            $basic = date('d-m-Y H:i:s', strtotime($date));
            break;
        case 'standardTime':
            $basic = date('d-m-Y h:i:s a', strtotime($date));
            break;
        default:
            $basic = date('d-m-Y', strtotime($date));
            break;
    }

    return $basic;
}

function timeFormat($format = 'Basic', $time)
{
    $basic = NULL;
    switch ($format) {
        case 'basic':
            $basic = date('H:i:s', strtotime($time));
            break;
        case 'extended':
            $basic = date('H:i:s a', strtotime($time));
            break;
        default:
            $basic = date('H:I:S', strtotime($time));
            break;
    }
    return $basic;
}

function doHash($string)
{
    $hashed = password_hash($string, PASSWORD_DEFAULT);
    return $hashed;
}

function hashVerify($string, $hashString)
{
    return password_verify($string, $hashString) ? true : false;
}

function checkFileType($type)
{
    $fileType = ["png", "jpg", "jpeg", "PNG", "JPG", "JPEG"];
    if (in_array($type, $fileType, true)) {
        return true;
    }
    return false;
}

function optionFormat(array $data, $start, $valueName, $keyName = 'id', $capital = true)
{
    $return = [];
    foreach ($data as $r) {
        $return[$r[$keyName]] = ($capital) ? ucwords($r[$valueName]) : $r[$valueName];
    }
    $return = ($start) ? $start + $return : $return;
    return $return;
}

function messageLoad($message, $type)
{
    $return = <<<MSG
    <div role="alert" class="alert {$type} alert-dismissible">
										<a href="#" class="close" data-dismiss="alert" aria-label="close">x</a>
										{$message} 
										</div>
MSG;
    return $return;
}

function messageToast($message, $type)
{
    $return = <<<MSG
    
MSG;
}

function key_values_intersect($values, $keys)
{
    foreach ($keys as $key) {
        $key_val_int[$key] = $values[$key];
    }
    return $key_val_int;
}

function hashP($string, $type = null, $salt = false)
{
    if (empty($type)) {
        //$type = static::$hashType;
    }
    $type = strtolower($type);
    if ($salt) {
        if (!is_string($salt)) {
            $salt = 'DYhkp93b0qyJfIxfs2guVoUubWwvniR2G0FgaC9mi';
        }
        $string = $salt . $string;
    }
    if (!$type || $type === 'sha1') {
        if (function_exists('sha1')) {
            return sha1($string);
        }
        $type = 'sha256';
    }
    if ($type === 'sha256' && function_exists('mhash')) {
        return bin2hex(mhash(MHASH_SHA256, $string));
    }
    if (function_exists('hash')) {
        return hash($type, $string);
    }
    return md5($string);
}

function makeUsername($type)
{
    if ($type == SCHOOL) {
        $username = 'SC-' . $code = rand(0, 9999999999) + time();
    }
    else if ($type == INSTITUTE) {
        $username = 'IN-' . $code = rand(0, 9999999999) + time();
    }
     else if ($type == STUDENT) {
        $username = 'ST-' . $code = rand(0, 9999999999) + time();
    } else if ($type == BDE) {
        $username = 'BDE-' . $code = rand(0, 9999999999) + time();
    } else if ($type == SU) {
        $username = 'SU-' . $code = rand(0, 9999999999) + time();
    } else if ($type == SE) {
        $username = 'SE-' . $code = rand(0, 9999999999) + time();
    } else if ($type == TEACHER) {
        $username = 'TS-' . $code = rand(0, 9999999999) + time();
    } else {
        $username = 'STC-' . $code = rand(0, 9999999999) + time();
    }
    return $username;
}

function makePassword()
{
    $alphabet = 'abcdefghijkmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
    $pass = [];
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 8; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
    return implode($pass);
}

function clear($str)
{
    return (!is_array($str)) ? trim(htmlspecialchars(strip_tags($str))) : $str;
}

function sortString($string)
{
    $string = substr($string, 0, 100);
    $string = substr($string, 0, strrpos($string, " "));
    return $string;
}