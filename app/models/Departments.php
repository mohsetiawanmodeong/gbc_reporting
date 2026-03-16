<?php

class Departments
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

    public function addData($name, $description)
    {
        $this->db->query("INSERT INTO departments (name, description) VALUES (:name, :description)");
        $this->db->bind(':name', $name);
        $this->db->bind(':description', $description);
        $this->db->execute();
    }

    public function updateData($name, $description, $id)
    {
        $this->db->query("UPDATE departments SET name = :name, description = :description WHERE id = :id");
        $this->db->bind(':name', $name);
        $this->db->bind(':description', $description);
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

    public function deleteData($id)
    {
        $this->db->query("DELETE FROM departments WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

}