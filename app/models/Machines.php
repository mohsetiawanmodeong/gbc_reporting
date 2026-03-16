<?php

class Machines
{

    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function CountAllMachines()
    {
        $this->db->query("SELECT SUM(type = 1) AS command, SUM(type = 2) AS fleet, SUM(type = 0) AS unlist FROM machines");
        $this->db->execute();
        $row = $this->db->result();

        return [
            "command" => intval($row['command']),
            "fleet"   => intval($row['fleet']),
            "unlist"  => intval($row['unlist'])
        ];

    }

    public function CountAllRowMachines()
     {
        $this->db->query("SELECT COUNT(*) AS total FROM machines");
        $this->db->execute();

        $row = $this->db->results()[0];

        return intval($row['total']);
    }

    public function getAllMachines()
    {
        $this->db->query("SELECT * FROM machines ORDER BY number ASC");
        $this->db->execute();
        return $this->db->results();
    }

    public function getAllEquipmentStatus()
    {
        $this->db->query("SELECT * FROM equipment_status ORDER BY date DESC");
        $this->db->execute();
        return $this->db->results();
    }

    public function getAllEquipStatus()
    {
        $this->db->query("SELECT t1.equipment_no, t1.hmu,  t1.date, t1.condition, t1.location, t1.shift
                                FROM equipment_status t1
                                JOIN (
                                    SELECT equipment_no, MAX(created_at) AS latest
                                    FROM equipment_status
                                    GROUP BY equipment_no
                                ) t2 ON t1.equipment_no = t2.equipment_no 
                                    AND t1.created_at = t2.latest;
");
        $this->db->execute();
        return $this->db->results();
    }

    public function getAllMachinesHaulage()
    {
        $this->db->query("SELECT * FROM machines WHERE number LIKE '725%' ORDER BY number ASC");
        $this->db->execute();
        return $this->db->results();
    }

    public function addData($type, $sn, $model, $number)
    {
        $this->db->query("INSERT INTO machines (type, sn, model,number) VALUES (:type, :sn, :model, :number)");
        $this->db->bind(':type', $type);
        $this->db->bind(':sn', $sn);
        $this->db->bind(':model', $model);
        $this->db->bind(':number', $number);
        $this->db->execute();
    }

    public function addDataEquipment($date, $equipment_no, $hmu, $condition, $location, $shift)
    {
        $this->db->query("INSERT INTO equipment_status 
            (`date`, equipment_no, hmu, `condition`, location, shift) 
            VALUES (:date, :equipment_no, :hmu, :condition, :location, :shift)");

        $this->db->bind(':date', $date);
        $this->db->bind(':equipment_no', $equipment_no);
        $this->db->bind(':hmu', $hmu);
        $this->db->bind(':condition', $condition);
        $this->db->bind(':location', $location);
        $this->db->bind(':shift', $shift);

        return $this->db->execute();
    }


    // public function addDataEquipment($date, $equipment_no, $hmu, $condition, $location, $shift)
    // {
    //     $this->db->query("INSERT INTO equipment_status (`date`, equipment_no, hmu, `condition`, location, shift) VALUES (:date, :equipment_no, :hmu, :condition, :location, :shift)");
    //     $this->db->bind(':date', $date);
    //     $this->db->bind(':equipment_no', $equipment_no);
    //     $this->db->bind(':hmu', $hmu);
    //     $this->db->bind(':condition', $condition);
    //     $this->db->bind(':location', $location);
    //     $this->db->bind(':shift', $shift);
    //     $this->db->execute();
    // }

    public function updateData($type, $sn, $model, $number, $id)
    {
        $this->db->query("UPDATE machines SET type = :type, sn = :sn, model = :model, number = :number WHERE id = :id");
        $this->db->bind(':type', $type);
        $this->db->bind(':sn', $sn);
        $this->db->bind(':model', $model); 
        $this->db->bind(':number', $number);
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 
    
    public function updateDataEquipment($date, $equipment_no, $hmu, $condition, $location, $shift, $id)
    {
        $this->db->query("UPDATE equipment_status SET `date` = :date, equipment_no = :equipment_no, hmu = :hmu, `condition` = :condition, location = :location, shift = :shift WHERE id = :id");
        $this->db->bind(':date', $date);
        $this->db->bind(':equipment_no', $equipment_no);
        $this->db->bind(':hmu', $hmu);
        $this->db->bind(':condition', $condition);
        $this->db->bind(':location', $location);
        $this->db->bind(':shift', $shift);
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

    public function deleteData($id)
    {
        $this->db->query("DELETE FROM machines WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

    public function deleteDataEquipment($id)
    {
        $this->db->query("DELETE FROM equipment_status WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

    public function getEquipmentById($id)
    {
        $this->db->query("SELECT * FROM equipment_status WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->result();
    }


}