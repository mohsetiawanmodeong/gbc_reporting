<?php

class Auth
{

    private $db;
    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllDepartments()
    {
        $this->db->query("SELECT * FROM departments");
        $this->db->execute();
        return $this->db->results();
    }

    public function exportDB()
    {
        $this->db->query("SELECT * FROM departments");
        $this->db->execute();
        return $this->db->results();
    }

}