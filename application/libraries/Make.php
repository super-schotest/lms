<?php


class Make {
    public function __construct() {
        $this->CI = &get_instance();
    }




    private $spams = [
        'sex','girl','sexe','girls','porn','women','bitcoin','money',
        'adult','dating','beautiful','tiny','$','binary', 'usa',
        'canada', 'telegram', 'cryptocurrency', 'night', 'win', 'iphone',
        '€', 'sexy', 'http', 'https', 'www', 'lorem', 'ipsum', 'party'
    ];

    private static $failed = 0;

    private static $success = 1;

    public function convertToUnderScore($data) {
        foreach ($data as $key => $value) {
            $data[strtolower(preg_replace('/([A-Z])/', '_$1$2', $key))] = $value;
            if (preg_match('/[A-Z]/', $key)) {
                unset($data[$key]);
            }
        }
        return $data;
    }

    public function stringInUnderScore($string) {
        return strtolower(preg_replace(['/([a-z\d])([A-Z])/', '/([^_])([A-Z][a-z])/'], '$1_$2', $string));
    }

    public function camelize($str) {
        $str = ucwords(str_replace(array('-', '_'), ' ', $str));
        $str = str_replace(' ', '', $str);
        $str = lcfirst($str);
        return $str;
    }

    public function formatDate($date) {
        $dateString = $date['day']['text'] . "-" . $date['month']['text'] . "-" . $date['year']['text'];
        return date("Y-m-d", strtotime($dateString));
    }

    public function convertToCamelCase($data, $list = true) {
        if ($list) {
            for ($i = 0; $i < count($data); $i++) {
                foreach ($data[$i] as $key => $value) {
                    $key = ucwords(str_replace(array('-', '_'), ' ', $key));
                    $key = str_replace(' ', '', $key);
                    $key = lcfirst($key);
                    $data[$i][$key] = $value;
                }
                foreach ($data[$i] as $key => $value) {
                    if (preg_match('/[_]/', $key)) {
                        unset($data[$i][$key]);
                    }
                }
            }
        } else {
            foreach ($data as $key => $value) {
                $key = ucwords(str_replace(array('-', '_'), ' ', $key));
                $key = str_replace(' ', '', $key);
                $key = lcfirst($key);
                $data[$key] = $value;
            }
            foreach ($data as $key => $value) {
                if (preg_match('/[_]/', $key)) {
                    unset($data[$key]);
                }
            }
        }
        return $data;
    }

    public function checkFileValidation($fileData, $allowedTypes = array('png', 'jpg', 'jpeg')) {
        $extension = strtolower(pathinfo($fileData['name'], 4));
        $maxsize = 2000000;
        //only document type file size check
        if (in_array($extension, array('pdf', 'doc', 'docx')) && $fileData['size'] > $maxsize) {
            return $response = array('status' => self::$failed, 'message' => 'File too large. File must be less than 2 megabytes.');
        }
        if (empty($fileData['name'])) {
            $response = array('status' => self::$failed, 'message' => 'File name is empty.');
        } else if (empty($fileData['tmp_name'])) {
            $response = array('status' => self::$failed, 'message' => 'Max. photo size should be of 1.5 MB.');
        } else if ($fileData['error'] != 0) {
            $response = array('status' => self::$failed, 'message' => 'File has some error.');
        } else if ($fileData['size'] <= 0) {
            $response = array('status' => self::$failed, 'message' => 'File size is not valid.');
        } else if (!in_array($extension, $allowedTypes)) {
            $response = array('status' => self::$failed, 'message' => implode(",", $allowedTypes) . ' extensions allowed.');
        }/* else if ($fileData['size'] > $maxsize) {
            $response = array('status' => self::$failed, 'message' => 'File too large. File must be less than 2 megabytes.');
        }*/ else {
            $response = array('status' => self::$success, 'data' => $fileData, 'extension' => $extension);
        }
        return $response;
    }

    public function resizeImage($tmp_filename, $w, $h, $ext) {
        if ($ext === 'png') {
            $src = imagecreatefrompng($tmp_filename);
        } elseif ($ext === 'jpg' || $ext === 'jpeg') {
            $src = imagecreatefromjpeg($tmp_filename);
        }
        list($width, $height) = getimagesize($tmp_filename);
        $h = floor($height * ($w / $width));
        $dst = imagecreatetruecolor($w, $h);
        $aa = imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $width, $height);
        if ($aa == NULL) {
            return false;
        }
        return $dst;
    }


    public function delete_ranking_info($table, $field, $id, $folder) {
        $fields = implode(",", $field);
        $data = $this->CI->crud->getWhereCustomSelect($table, $fields, ['id' => $id])->row_array();
        if ($data[$fields]) unlink($folder . $data[$fields]);
        return true;
    }

    public function randomString($len = 10) {
        $string = "";
        $chars = "1234567890abcdefghjklmnopqrstuvwxyABCDEFGHJKLMNOPQRSTUVWXYZ";
        for ($i = 1; $i <= $len; $i++) {
            $string .= $chars[rand(0, strlen($chars))];
        }
        return $string;
    }

    public function getAmount($couponType) {
        if ($couponType == 1) {
            return 0;
        } else {
            return 200 * 100;
        }
    }

    public function auto_gen_code_from_db() {
        $sql = "show columns from users";
        $query = $this->crud->customQuery($sql);
        foreach ($query->result() as $row) {
            $column_name = $row->Field;
            if ($column_name != 'id') {
                echo '$data[\'' . $column_name . '\'] = $this->input->post(\'' . $column_name . '\');<br>';
            }
        }
        exit;
    }

    public function auto_gen_code_from_post() {
        foreach ($_POST as $row) {
            echo '$data[\'' . $row . '\'] = $this->input->post(\'' . $row . '\');<br>';
        }
        exit;
    }

    public function fetch_data_from_post($postData) {
        foreach ($postData as $key => $form_value) {
            if ($key === 'csrf_test_name') {
                continue;
            }
            if (is_string($form_value)) {
                $data[$key] = htmlspecialchars(strip_tags(trim($form_value)));
            } else {
                $data[$key] = $form_value;
            }
        }
        return (isset($data)) ? $data : [];
    }

    public function fetch_data_from_db($update_id, $fieldArray) {
        if (!is_numeric($update_id)) {
            exit('Not allowed direct script!');
        }
        $query = $this->CI->crud->getWhere('users', $update_id);
        foreach ($query->result_array() as $key => $row) {
            if (in_array($key, $fieldArray)) {
                $data[$key] = $row[$key];
            }
        }
        if (!isset($data) || empty($data)) {
            $data = "";
        }
        return $data;
    }

    public  function callApi($method, $url, $data) {
        $curl = curl_init();
        switch ($method) {
            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'APIKEY: 111111111111111111111',
            'Content-Type: application/json',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        // EXECUTE:
        $result = curl_exec($curl);
        if (!$result) {
            die("Connection Failure");
        }
        curl_close($curl);
        return $result;
    }

    public function createPaginationLinks($config) {
        $html = '';
        if ($config['total_links'] > 0) {
            $html .= '<nav class="text-center"><ul class="pagination">';
            $page = '';
            for ($i = 0; $i < $config['total_links']; $i++) {
                $link = $config['base_url'] . $i;
                $active = $i === (int)$config['page'] ? "active" : '';
                $j = $i + 1;
                $page .= "<li class='$active'>";
                $page .= "<a href='$link'>$j</a>";
                $page .= '</li>';
            }
            $html .= $page;
            $html .= "</ul></nav>";
        }
        return $html;
    }

    public function createPaginationLinksForWebsite($config) {
        $html = "";
        if ($config['total_links'] > 0) {
            $html .= '<div class="d-flex justify-content-center"><ul class="custom-pagination">';
            $page = '';
            for ($i = 0; $i < $config['total_links']; $i++) {
                $link = $config['base_url'] . $i;
                $active = $i === (int)$config['page'] ? "active" : '';
                $j = $i + 1;
                $page .= "<li class='page-item'>
						      <a class='page-link $active' href='$link'>$j</a>
                          </li>";
            }
            $html .= $page;
            $html .= '</ul></div>';
        }
        return $html;
    }

    private function get_curl_handle($payment_id, $amount)  {
        $url = 'https://api.razorpay.com/v1/payments/'.$payment_id.'/capture';
        $key_id = RAZOR_KEY_ID;
        $key_secret = RAZOR_KEY_SECRET;
        $fields_string = "amount=$amount";
        //cURL Request
        $ch = curl_init();
        //set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $key_id.':'.$key_secret);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_CAINFO, dirname(__FILE__).'/ca-bundle.crt');
        return $ch;
    }

    public function checkValueExistOrNot($table, $field, $value, $id = false) {
        $conditions = ($id) ? [$field => $value, 'id !=', $id] : [$field => $value];
        return $this->CI->crud->getWhereCustomSelect($table, $field, $conditions)->row_array()[$field] == $value;
    }

    public function checkSpam($data) {
        foreach ($this->spams as $spam) {
            if (strpos(strtolower($data['name']), $spam) !== false) {
                $this->CI->crud->updateSS();
                $this->CI->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
                redirect('contact');
            }
            if (strpos(strtolower($data['email']), $spam) !== false) {
                $this->CI->crud->updateSS();
                $this->CI->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
                redirect('contact');
            }
            if (strpos(strtolower($data['mobile']), $spam) !== false) {
                $this->CI->crud->updateSS();
                $this->CI->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
                redirect('contact');
            }
            if (strpos(strtolower($data['subject']), $spam) !== false) {
                $this->CI->crud->updateSS();
                $this->CI->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
                redirect('contact');
            }
            if (strpos(strtolower($data['message']), $spam) !== false) {
                $this->CI->crud->updateSS();
                $this->CI->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
                redirect('contact');
            }
        }
        if (!preg_match("/.+@(gmail)\.com$/", $data['email'])) {
            $this->CI->crud->updateSS();
            $this->CI->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
            redirect('contact');
        }
        if (!preg_match("/^[0-9]{10}$/", $data['mobile'])) {
            $this->CI->crud->updateSS();
            $this->CI->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
            redirect('contact');
        }
        return;
    }
}