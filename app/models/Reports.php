<?php

class Reports
{
 
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function CountAllRowReports()
     {
        $this->db->query("SELECT COUNT(*) AS total FROM daily_report_onboard");
        $this->db->execute();

        $row = $this->db->results()[0];

        return intval($row['total']); 
    }

    private function formatDate($date) {
        $hariInggris = date("l", strtotime($date));
        return $hariInggris . ", " . date("d-M-Y", strtotime($date));
    }

    public function getLast7DaysTotal() {

        $this->db->query("
            SELECT 
                date,
                COUNT(*) AS total
            FROM daily_report_onboard
            WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY date
            ORDER BY date ASC
        ");

        $this->db->execute();
        $rows = $this->db->results();

        $labels = [];
        $data   = [];

        foreach ($rows as $r) {
            $labels[] = $this->formatDate($r['date']);
            $data[]   = intval($r['total']);
        }

        return [
            "labels" => $labels,
            "data"   => $data
        ];
    }

    public function getReportsOnboard($crew_shift_2) {
        $this->db->query("SELECT r.*, m.number, l.location, e1.name AS tech1_name, e2.name AS tech2_name, e3.name AS tech3_name, e4.name AS tech4_name, e5.name AS tech5_name, e6.name AS tech6_name, e7.name AS tech7_name FROM daily_report_onboard r LEFT JOIN machines m ON r.id_machine = m.id LEFT JOIN locations l ON r.id_location = l.id LEFT JOIN employees e1 ON r.technician1 = e1.id LEFT JOIN employees e2 ON r.technician2 = e2.id LEFT JOIN  employees e3 ON r.technician3 = e3.id LEFT JOIN  employees e4 ON r.technician4 = e4.id LEFT JOIN  employees e5 ON r.technician5 = e5.id LEFT JOIN employees e6 ON r.technician6 = e6.id LEFT JOIN  employees e7 ON r.technician7 = e7.id WHERE r.crew LIKE '$crew_shift_2' ");
        $this->db->execute();
        return $this->db->results();
    }

    public function getReportsHaulage($crew_shift_2) {
        $this->db->query("SELECT r.*, m.number, l.location, e1.name AS tech1_name, e2.name AS tech2_name, e3.name AS tech3_name, e4.name AS tech4_name, e5.name AS tech5_name, e6.name AS tech6_name, e7.name AS tech7_name FROM daily_report_haulage r LEFT JOIN machines m ON r.id_machine = m.id LEFT JOIN locations l ON r.id_location = l.id LEFT JOIN employees e1 ON r.technician1 = e1.id LEFT JOIN employees e2 ON r.technician2 = e2.id LEFT JOIN  employees e3 ON r.technician3 = e3.id LEFT JOIN  employees e4 ON r.technician4 = e4.id LEFT JOIN  employees e5 ON r.technician5 = e5.id LEFT JOIN employees e6 ON r.technician6 = e6.id LEFT JOIN  employees e7 ON r.technician7 = e7.id WHERE r.crew LIKE '$crew_shift_2' ");
        $this->db->execute();
        return $this->db->results();
    }

    public function getReportById($id)
    {
        $this->db->query("SELECT * FROM `daily_report_onboard` WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->result(); 
    }

    public function getReportById3($id)
    {
        $this->db->query("SELECT * FROM `daily_report_haulage` WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->result(); 
    }

    public function getReportById2($id)
    {
        $this->db->query("SELECT * FROM `daily_report_offboard` WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->result(); 
    }

    public function getManpowerByDate($start, $finish)
    {
        $this->db->query("SELECT * FROM `daily_manpower` WHERE datetime BETWEEN :start AND :finish");
        $this->db->bind(':start', $start);
        $this->db->bind(':finish', $finish);
        $this->db->execute();
        return $this->db->results();  
    }

     public function addData($date, $id_machine, $smu, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created)
    {
        $hashed_password = hash_password($password); 
        $this->db->query("INSERT INTO daily_report_onboard (date, id_machine, smu, job_description, id_location, job_status, challenge, start, finish, crew, technician1, technician2, technician3, technician4, technician5, technician6, technician7, id_created) VALUES (:date, :id_machine, :smu, :job_description, :id_location, :job_status, :challenge, :start, :finish, :crew, :technician1, :technician2, :technician3, :technician4, :technician5, :technician6, :technician7, :id_created)");
        $this->db->bind(':date', $date);
        $this->db->bind(':id_machine', $id_machine);
        $this->db->bind(':smu', $smu);
        $this->db->bind(':job_description', $job_desc);
        $this->db->bind(':id_location', $id_location);
        $this->db->bind(':job_status', $job_status);
        $this->db->bind(':challenge', $challenge);
        $this->db->bind(':start', $start);
        $this->db->bind(':finish', $finish);
        $this->db->bind(':crew', $crew);
        $this->db->bind(':technician1', $id_technician1);
        $this->db->bind(':technician2', $id_technician2);
        $this->db->bind(':technician3', $id_technician3);
        $this->db->bind(':technician4', $id_technician4);
        $this->db->bind(':technician5', $id_technician5);
        $this->db->bind(':technician6', $id_technician6);
        $this->db->bind(':technician7', $id_technician7);
        $this->db->bind(':id_created', $id_created);
        $this->db->execute();
    }
     public function addData3($date, $id_machine, $smu, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created)
    {
        $hashed_password = hash_password($password); 
        $this->db->query("INSERT INTO daily_report_haulage (date, id_machine, smu, job_description, id_location, job_status, start, finish, crew, technician1, technician2, technician3, technician4, technician5, technician6, technician7, id_created) VALUES (:date, :id_machine, :smu, :job_description, :id_location, :job_status, :start, :finish, :crew, :technician1, :technician2, :technician3, :technician4, :technician5, :technician6, :technician7, :id_created)");
        $this->db->bind(':date', $date);
        $this->db->bind(':id_machine', $id_machine);
        $this->db->bind(':smu', $smu);
        $this->db->bind(':job_description', $job_desc);
        $this->db->bind(':id_location', $id_location);
        $this->db->bind(':job_status', $job_status);
        $this->db->bind(':challenge', $challenge);
        $this->db->bind(':start', $start);
        $this->db->bind(':finish', $finish);
        $this->db->bind(':crew', $crew);
        $this->db->bind(':technician1', $id_technician1);
        $this->db->bind(':technician2', $id_technician2);
        $this->db->bind(':technician3', $id_technician3);
        $this->db->bind(':technician4', $id_technician4);
        $this->db->bind(':technician5', $id_technician5);
        $this->db->bind(':technician6', $id_technician6);
        $this->db->bind(':technician7', $id_technician7);
        $this->db->bind(':id_created', $id_created);
        $this->db->execute();
    }

     public function addData2($date, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created)
    {
        $this->db->query("INSERT INTO daily_report_offboard (date, job_description, id_location, job_status, challenge, start, finish, crew, technician1, technician2, technician3, technician4, technician5, technician6, technician7, id_created) VALUES (:date, :job_description, :id_location, :job_status, :challenge, :start, :finish, :crew, :technician1, :technician2, :technician3, :technician4, :technician5, :technician6, :technician7, :id_created)");
        $this->db->bind(':date', $date);
        $this->db->bind(':job_description', $job_desc);
        $this->db->bind(':id_location', $id_location);
        $this->db->bind(':job_status', $job_status);
        $this->db->bind(':challenge', $challenge);
        $this->db->bind(':start', $start);
        $this->db->bind(':finish', $finish);
        $this->db->bind(':crew', $crew);
        $this->db->bind(':technician1', $id_technician1);
        $this->db->bind(':technician2', $id_technician2);
        $this->db->bind(':technician3', $id_technician3);
        $this->db->bind(':technician4', $id_technician4);
        $this->db->bind(':technician5', $id_technician5);
        $this->db->bind(':technician6', $id_technician6);
        $this->db->bind(':technician7', $id_technician7);
        $this->db->bind(':id_created', $id_created);
        $this->db->execute();
    }

    public function updateData($date, $id_machine, $smu, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created, $id_report)
    {
        $this->db->query("UPDATE daily_report_onboard SET date = :date, id_machine = :id_machine, smu = :smu, job_description = :job_description, id_location = :id_location, job_status = :job_status, challenge = :challenge, start = :start, finish = :finish, crew = :crew, technician1 = :technician1, technician2 = :technician2, technician3 = :technician3, technician4 = :technician4, technician5 = :technician5, technician6 = :technician6, technician7 = :technician7, id_created = :id_created WHERE id = :id");
        $this->db->bind(':date', $date);
        $this->db->bind(':id_machine', $id_machine);
        $this->db->bind(':smu', $smu);
        $this->db->bind(':job_description', $job_desc);
        $this->db->bind(':id_location', $id_location);
        $this->db->bind(':job_status', $job_status);
        $this->db->bind(':challenge', $challenge);
        $this->db->bind(':start', $start);
        $this->db->bind(':finish', $finish);
        $this->db->bind(':crew', $crew);
        $this->db->bind(':technician1', $id_technician1);
        $this->db->bind(':technician2', $id_technician2);
        $this->db->bind(':technician3', $id_technician3);
        $this->db->bind(':technician4', $id_technician4);
        $this->db->bind(':technician5', $id_technician5);
        $this->db->bind(':technician6', $id_technician6);
        $this->db->bind(':technician7', $id_technician7);
        $this->db->bind(':id_created', $id_created);
        $this->db->bind(':id', $id_report);
        $this->db->execute();
    } 

    public function updateData3($date, $id_machine, $smu, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created, $id_report)
    {
        $this->db->query("UPDATE daily_report_haulage SET date = :date, id_machine = :id_machine, smu = :smu, job_description = :job_description, id_location = :id_location, job_status = :job_status, challenge = :challenge, start = :start, finish = :finish, crew = :crew, technician1 = :technician1, technician2 = :technician2, technician3 = :technician3, technician4 = :technician4, technician5 = :technician5, technician6 = :technician6, technician7 = :technician7, id_created = :id_created WHERE id = :id");
        $this->db->bind(':date', $date);
        $this->db->bind(':id_machine', $id_machine);
        $this->db->bind(':smu', $smu);
        $this->db->bind(':job_description', $job_desc);
        $this->db->bind(':id_location', $id_location);
        $this->db->bind(':job_status', $job_status);
        $this->db->bind(':challenge', $challenge);
        $this->db->bind(':start', $start);
        $this->db->bind(':finish', $finish);
        $this->db->bind(':crew', $crew);
        $this->db->bind(':technician1', $id_technician1);
        $this->db->bind(':technician2', $id_technician2);
        $this->db->bind(':technician3', $id_technician3);
        $this->db->bind(':technician4', $id_technician4);
        $this->db->bind(':technician5', $id_technician5);
        $this->db->bind(':technician6', $id_technician6);
        $this->db->bind(':technician7', $id_technician7);
        $this->db->bind(':id_created', $id_created);
        $this->db->bind(':id', $id_report);
        $this->db->execute();
    } 

    public function updateData2($date, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created, $id_report)
    {
        $this->db->query("UPDATE daily_report_offboard SET date = :date,  job_description = :job_description, id_location = :id_location, job_status = :job_status, challenge = :challenge, start = :start, finish = :finish, crew = :crew, technician1 = :technician1, technician2 = :technician2, technician3 = :technician3, technician4 = :technician4, technician5 = :technician5, technician6 = :technician6, technician7 = :technician7, id_created = :id_created WHERE id = :id");
        $this->db->bind(':date', $date);
        $this->db->bind(':job_description', $job_desc);
        $this->db->bind(':id_location', $id_location);
        $this->db->bind(':job_status', $job_status);
        $this->db->bind(':challenge', $challenge);
        $this->db->bind(':start', $start);
        $this->db->bind(':finish', $finish);
        $this->db->bind(':crew', $crew);
        $this->db->bind(':technician1', $id_technician1);
        $this->db->bind(':technician2', $id_technician2);
        $this->db->bind(':technician3', $id_technician3);
        $this->db->bind(':technician4', $id_technician4);
        $this->db->bind(':technician5', $id_technician5);
        $this->db->bind(':technician6', $id_technician6);
        $this->db->bind(':technician7', $id_technician7);
        $this->db->bind(':id_created', $id_created);
        $this->db->bind(':id', $id_report);
        $this->db->execute();
    } 

    public function deleteData($id)
    {
        $this->db->query("DELETE FROM daily_report_onboard WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

    public function deleteData3($id)
    {
        $this->db->query("DELETE FROM daily_report_haulage WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 
   
    public function deleteData2($id)
    {
        $this->db->query("DELETE FROM daily_report_offboard WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 

    public function changeStatus($id_employee, $date, $date_man, $status) {
        $this->db->query(" INSERT INTO daily_manpower (date, datetime, id_employee, status) VALUES (:date, :datetime, :id_employee, :status) ON DUPLICATE KEY UPDATE datetime = VALUES(datetime), status = VALUES(status) ");

        $this->db->bind(':id_employee', $id_employee);
        $this->db->bind(':date', $date);
        $this->db->bind(':datetime', $date_man); 
        $this->db->bind(':status', $status);

        $this->db->execute();

    }

    public function getAllHandover($type)
    {
        $this->db->query("SELECT * FROM handover WHERE type = :type"); 
        $this->db->bind(':type', $type);
        $this->db->execute();
        return $this->db->results(); 
    }

    public function addDataHandover($type, $no_panel, $task_description, $schedule_plan, $location, $urgently)
    {
        $this->db->query("INSERT INTO handover (type, no_panel, task_description, schedule_plan, location, urgently, id_created) VALUES (:type, :no_panel, :task_description, :schedule_plan, :location, :urgently, :id_created)");
        $this->db->bind(':type', $type);
        $this->db->bind(':no_panel', $no_panel);
        $this->db->bind(':task_description', $task_description);
        $this->db->bind(':schedule_plan', $schedule_plan);
        $this->db->bind(':location', $location);
        $this->db->bind(':urgently', $urgently);
        $this->db->bind(':id_created', $_SESSION["user_id"]);
        $this->db->execute();
    }

    public function updateDataHandover($type, $no_panel, $task_description, $schedule_plan, $location, $urgently, $id)
    {
        $this->db->query("UPDATE handover SET type = :type, no_panel = :no_panel, task_description = :task_description, schedule_plan = :schedule_plan, location = :location, urgently = :urgently WHERE id = :id");
        $this->db->bind(':type', $type);
        $this->db->bind(':no_panel', $no_panel);
        $this->db->bind(':task_description', $task_description);
        $this->db->bind(':schedule_plan', $schedule_plan);
        $this->db->bind(':location', $location);
        $this->db->bind(':urgently', $urgently);

        $this->db->bind(':id', $id);
        
        $this->db->execute();
    }

    public function deleteDataHandover($id)
    {
        $this->db->query("DELETE FROM handover WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
    } 
 
}