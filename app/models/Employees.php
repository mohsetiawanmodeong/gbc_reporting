<?php

class Employees
{

    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllEmployees()
    {
        $this->db->query("SELECT * FROM employees");
        $this->db->execute();
        return $this->db->results();
    }

    public function addData($name, $id_ptfi, $position, $crew, $email, $phone, $department_id, $address, $password)
    {
        $hashed_password = hash_password($password);
        $this->db->query("INSERT INTO employees (name, id_ptfi, crew, position, email, phone, department_id, address, password) VALUES (:name, :id_ptfi, :crew, :position, :email, :phone, :department_id, :address, :password)");
        $this->db->bind(':name', $name);
        $this->db->bind(':id_ptfi', $id_ptfi);
        $this->db->bind(':crew', $crew);
        $this->db->bind(':position', $position);
        $this->db->bind(':email', $email);
        $this->db->bind(':phone', $phone);
        $this->db->bind(':department_id', $department_id);
        $this->db->bind(':address', $address);
        $this->db->bind(':password', $hashed_password);
        $this->db->execute();
    }

    public function updateData($name, $id_ptfi, $position, $crew, $email, $phone, $department_id, $address, $password, $employee_id)
    {
        if($password == ''){
            $this->db->query("UPDATE employees SET name = :name, id_ptfi = :id_ptfi, position = :position, crew = :crew, email = :email, phone = :phone, department_id = :department_id, address = :address WHERE id = :id");
        }else{
            $this->db->query("UPDATE employees SET name = :name, id_ptfi = :id_ptfi, position = :position, crew = :crew, email = :email, phone = :phone, department_id = :department_id, address = :address, password = :password WHERE id = :id");
        }
        $this->db->bind(':name', $name);
        $this->db->bind(':id_ptfi', $id_ptfi);
        $this->db->bind(':crew', $crew);
        $this->db->bind(':position', $position);
        $this->db->bind(':email', $email);
        $this->db->bind(':phone', $phone);
        $this->db->bind(':department_id', $department_id);
        $this->db->bind(':address', $address);
        $this->db->bind(':id', $employee_id);
        if($password != ''){
            $hashed_password = hash_password($password);
            $this->db->bind(':password', $hashed_password);
        }

        $this->db->execute();
    } 

    public function deleteData($id)
    {
        $this->db->query("DELETE FROM employees WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

    public function getEmployeeById($id)
    {
        $this->db->query("SELECT * FROM employees WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->result();
    }

    public function getEmployeesByCrew($crew)
    {
        $this->db->query("SELECT * FROM employees WHERE crew = :crew");
        $this->db->bind(':crew', $crew);
        $this->db->execute();
        return $this->db->results();
    }
 
    public function getNameEmployeesByCrew($crew)
    {
        $this->db->query("SELECT id, name  FROM employees WHERE crew = :crew ORDER BY name ASC");
        $this->db->bind(':crew', $crew);
        $this->db->execute();
        return $this->db->results();
    }

    

}