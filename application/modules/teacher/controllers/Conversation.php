<?php

class Conversation extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->module('common/common');
        if (!$this->common->checkLogin(TEACHER)) {
            $message = messageLoad('You have to login to access this page.', DELETE);
            $this->session->set_flashdata('msg', $message);
            redirect('logout', 'refresh');
        } else
            $this->load->model('Teacher', 'teacher');
    }

    public function getNewMessages()
    {
        $conversation_id = $this->getConversationId($this->input->get());

        $data = $this->db->where(array(
            'id >' => $this->input->get('last_id'),
            'conversation_id' => $conversation_id,
            'from' => $this->input->get('user_id'),
        ))->get('institute_conversations')->result_array();


        if ($this->db->affected_rows() > 0) {
            // read the messages
            $this->readConversation($conversation_id, $this->input->get('user_id'));
            // send data to api
            echo json_encode(array('status' => 'success', 'data' => $data));
        } else
            echo json_encode(array('status' => 'empty'));
        exit;
    }

    public function getUnreadConversation()
    {
        $conversation_id = $this->getConversationId($this->input->get());

        $data = $this->db->where(array(
            'conversation_id' => $conversation_id,
            'from' => $this->input->get('user_id'),
            'read' => 0
        ))->get('institute_conversations')->num_rows();

        if ($this->db->affected_rows() > 0)
            echo json_encode(array('status' => 'success', 'data' => $data));
        else
            echo json_encode(array('status' => 'success', 'data' => 0));
        exit;
    }

    public function readConversation($conversation_id, $user_id, $id = 0)
    {
        $this->db->where(array(
            'conversation_id' => $conversation_id,
            'from' => $user_id,
            'read' => 0
        ))->update('institute_conversations', array(
            'read' => 1
        ));
    }


    public function getConversation()
    {
        $conversation_id = $this->getConversationId($this->input->get());

        $data =  $this->db->where('conversation_id', $conversation_id)->get('institute_conversations')->result_array();
        if ($this->db->affected_rows() > 0) {
            // read the messages
            $this->readConversation($conversation_id, $this->input->get('user_id'));
            // send data to api
            echo json_encode(array('status' => 'success', 'data' => $data));
        } else
            echo json_encode(array('status' => 'empty'));
        exit;
    }

    public function getConversationId($data)
    {
        $my_id = $this->session->userdata('id');

        if ($data['announcement_id'])
            return ($data['user_id'] > $my_id) ? $data['announcement_id'] . '-' .  $data['user_id'] . '-' . $my_id : $data['announcement_id'] . '-' .  $my_id  . '-' . $data['user_id'];
        else
            return ($data['user_id'] > $my_id) ? $data['user_id'] . '-' . $my_id : $my_id  . '-' . $data['user_id'];
    }

    public function sendMessage()
    {
        $status = false;
        $error = null;
        $announcement_id = $this->input->post('announcement_id');

        $insert_data = array(
            'conversation_id' => $this->getConversationId($this->input->post()),
            'announcement_id' => ($announcement_id) ? $announcement_id : null,
            'from' => $this->session->userdata('id'),
            'to' => $this->input->post('user_id'),
            'time' => time()
        );

        switch ($this->input->post('type')) {
            case 'text': {
                    $insert_data['text'] = $this->input->post('text');
                    $insert_data['type'] = 'text';
                    $status = true;
                    break;
                }
            case 'image': {
                    $response =  $this->upload('images');

                    if ($response['status']) {
                        $insert_data['file'] = $response['file_name'];
                        $insert_data['type'] = 'image';
                        $status = true;
                    } else
                        $error = $response['error'];

                    break;
                }
            case 'file': {
                    $response =  $this->upload('files');
                    if ($response['status']) {
                        $insert_data['file'] = $response['file_name'];
                        $insert_data['type'] = 'file';
                        $status = true;
                    } else
                        $error = $response['error'];

                    break;
                }
        }

        if ($status) {
            $this->db->insert('institute_conversations', $insert_data);

            if ($this->db->affected_rows() > 0) {
                $data = $this->db->where('id', $this->db->insert_id())->get('institute_conversations')->row_array();
                echo json_encode(array('status' => 'success', 'data' => $data));
            } else
                echo json_encode(array('status' => 'error'));
            exit;
        } else {
            echo json_encode(array('status' => 'error', 'error' => $error));
        }
    }

    function upload($folder)
    {
        $config['upload_path']          =  'assets/uploads/conversations/' . $folder;
        $config['allowed_types']        = 'jpg|png|docx|zip|pdf|txt|jpeg';
        // $config['file_name']            = uniqid();
        $config['max_size']             =  2024;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file'))
            return ['status' => false, 'error' => $this->upload->display_errors('', '')];
        else
            return ['status' => true, 'file_name' => $this->upload->data('file_name')];
    }
}
