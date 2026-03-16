<?php

class Locations
{

    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function CountAllRowLocations()
     {
        $this->db->query("SELECT COUNT(*) AS total FROM locations");
        $this->db->execute();

        $row = $this->db->results()[0];

        return intval($row['total']);
    }

    public function getAllLocations()
    {
        $this->db->query("SELECT * FROM locations ORDER BY location ASC");
        $this->db->execute();
        return $this->db->results();
    }

    public function addData($location)
    {
        $this->db->query("INSERT INTO locations (location) VALUES (:location)");
        $this->db->bind(':location', $location);
        $this->db->execute();
    }

    public function updateData($location, $id)
    {
        $this->db->query("UPDATE locations SET location = :location WHERE id = :id");
        $this->db->bind(':location', $location);
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

    public function deleteData($id)
    {
        $this->db->query("DELETE FROM locations WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 


}