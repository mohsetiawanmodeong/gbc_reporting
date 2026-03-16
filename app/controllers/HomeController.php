<?php

class HomeController extends Controller
{ 
    private $machinesModel;
    private $locationsModel;
    private $ReportsModel;

    public function __construct() {
        $this->machinesModel = $this->loadModel("Machines");
        $this->locationsModel = $this->loadModel("Locations");
        $this->ReportsModel = $this->loadModel("Reports");
    }
    
    public function index()
    {
        $menu = "Dashboard";
        $countMachines = $this->machinesModel->CountAllRowMachines(); 
        $countLocations = $this->locationsModel->CountAllRowLocations(); 
        $countReports = $this->ReportsModel->CountAllRowReports();  
        $machinesData = $this->machinesModel->getAllEquipStatus();

        $this->renderView('Home/home', 
            [
                "menu" => $menu,
                "countMachines" => $countMachines,
                "countLocations" => $countLocations,
                "countReports" => $countReports,
                "machinesData" => $machinesData
            ]
        ); 
    }

    public function getData() {
        $data = $this->machinesModel->CountAllMachines(); 
        echo json_encode([
            "labels" => ["command", "Fleet", "Not Yet Set"],
            "data" => [
                intval($data['command']),
                intval($data['fleet']),
                intval($data['unlist'])
            ]
        ]);
    }

    public function get7Days() {
        $data  = $this->ReportsModel->getLast7DaysTotal();
        echo json_encode($data);
    }

}