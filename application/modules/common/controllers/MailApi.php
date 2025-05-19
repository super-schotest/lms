<?php
class MailApi extends MX_Controller{
    public function send_mail()
    {
        if($this->input->server('REQUEST_METHOD') == "POST"){           

            extract($this->input->post());
            
            $this->load->library('email');
            $config['protocol']    = 'smtp';
            $config['smtp_host']    = 'ssl://smtp.gmail.com';
            $config['smtp_port']    = '465';
            $config['smtp_timeout'] = '7';
            $config['smtp_user']    = $smtp_user;
            $config['smtp_pass']    = $smtp_pass;
            $config['charset']    = 'utf-8';
            $config['newline']    = "\r\n";
            $config['mailtype'] = 'html'; // or text
            $config['validation'] = TRUE; // bool whether to validate email or not      
    
            $this->email->initialize($config);   
           
            $this->email->from($mail_from, $from_name);  

           $this->email->to($to); 
           $this->email->subject($sub);
            $this->email->message($msg);
    
           if($this->email->send()){
               $mess_resp = true;
           }else{
               $mess_resp = false;
           }


           $this->output
           ->set_content_type('application/json')
           ->set_output(json_encode(['statusText'=> $mess_resp,"SEND_ERROR"=>$this->email->print_debugger()]));

           

        }else{
            $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(['statusText'=> "ONLY_POST_METHOD"]));

        }        
        
    }
}
