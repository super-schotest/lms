<?php
class Website extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function increaseSiteVisitors(){
        $this->crud->customQuery("UPDATE site_visitor SET number_of_visitor = number_of_visitor + 1 WHERE id = 1");
    }

}
