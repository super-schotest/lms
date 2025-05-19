<?php


class Common_model extends CI_Model {
    public $loginRules = [
        'username' => [
            'field' => 'username',
            'label' => 'Username',
            'rules' => 'trim|required|regex_match[/^[A-Z-0-9]+$/]',
            'errors' => [
                'regex_match' => 'Username is not valid.'
            ]
        ],
        'password' => [
            'field' => 'password',
            'label' => 'Password',
            'rules' => 'trim|required'
        ]
    ];

    public $adminLoginRules = [
        'username' => [
            'field' => 'username',
            'label' => 'Username',
            'rules' => 'trim|required|regex_match[/^[a-z]+$/]',
            'errors' => [
                'regex_match' => 'Username is not valid.'
            ]
        ],
        'password' => [
            'field' => 'password',
            'label' => 'Password',
            'rules' => 'trim|required'
        ]
    ];

    public function __construct() {
        parent::__construct();
    }

    public function username_check($str) {
        if (!preg_match('/^(BDE|SC|ST|STC|IN)-[0-9]+$/', $str)) {
            $this->form_validation->set_message('username_check', 'Username is not valid.');
            return false;
        } else {
            return true;
        }
    }

}