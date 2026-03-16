<?php

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportsController extends Controller
{
    public function index()
    {
        $menu = "Reports";

        $this->renderView('Reports/reports',
            [
                "menu" => $menu
            ]
        );
    }

    public function set_up_manpower()
    {
        if (!is_logged_in()) {
            Flash::set('error', 'The Set Up Manpower page cannot be accessed. You must log in first.');
            redirect(BASE_URL."reports");
        }
        $menu = "Manpower Reports";
        $crew = intval($_SESSION["crew"]);

        $employeesModel = $this->loadModel("Employees");
        $employees = $employeesModel->getNameEmployeesByCrew($crew);

        $check_shift = date("H:i");
        $reportsModel = $this->loadModel("Reports"); 
        if($check_shift >= "06:01" && $check_shift <= "18:00"){
            $date_shift = date("Y-m-d"); // today
            $shift = "Day Shift";
            $reports = $reportsModel->getManpowerByDate($date_shift. " 06:01:00", $date_shift." 18:00:00");

        }else{
            if ($check_shift >= "00:01" && $check_shift <= "06:00") {
                $date_shifty = date("Y-m-d", strtotime("-1 day")); // yesterday
                $date_shift = date("Y-m-d"); // yesterday
                $shift = "Night Shift";
                $reports = $reportsModel->getManpowerByDate($date_shifty. " 18:01:00",$date_shift. " 06:00:00");

            } else {
                $shift = "Night Shift";
                $date_shift = date("Y-m-d"); // today
                $reports = $reportsModel->getManpowerByDate($date_shift. " 18:01:00", $date_shift." 23:49:00");
            }
        }
        
        $this->renderView('Reports/set_up_manpower',
            [
                "menu" => $menu,
                "date_shift" => $date_shift,
                "shift" => $shift,
                "employees" => $employees,
                "reports" => $reports 
            ]
        );
    }

    public function onboard()
    {
        $menu = "Onboard Reports";

        $check_shift = date("H:i");
        if ($check_shift >= "06:00" && $check_shift <= "18:00") {
            $date_shift = date("Y-m-d"); // today
            $shift = "DS";
        } else {
            $date_shift = date("Y-m-d", strtotime("-1 day")); // yesterday
            $shift = "NS";
        }
        $crew_shift = 'ALL';
        $crew_shift_2 = "%S%";

        $machinesModel = $this->loadModel("Machines");
        $machines = $machinesModel->getAllMachines();

        $locationsModel = $this->loadModel("Locations");
        $locations = $locationsModel->getAllLocations();

        $employeesModel = $this->loadModel("Employees");
        $employees = $employeesModel->getEmployeesByCrew($crew_shift);

        $reportsModel = $this->loadModel("Reports");
        $reports = $reportsModel->getReportsOnboard($crew_shift_2);

        
        $this->renderView('Reports/onboard',
            [
                "menu" => $menu,
                "machines" => $machines,
                "locations" => $locations,
                "employees" => $employees,
                "reports" => $reports,
                "shift" => $shift,
                "date_shift" => $date_shift
            ]
        );
    }

    public function haulage()
    {
        $menu = "Haulage Reports";

        $check_shift = date("H:i");
        if ($check_shift >= "06:00" && $check_shift <= "18:00") {
            $date_shift = date("Y-m-d"); // today
            $shift = "DS";
        } else {
            $date_shift = date("Y-m-d", strtotime("-1 day")); // yesterday
            $shift = "NS";
        }
        $crew_shift = 'ALL';
        $crew_shift_2 = "%S%";

        $machinesModel = $this->loadModel("Machines");
        $machines = $machinesModel->getAllMachinesHaulage();

        $locationsModel = $this->loadModel("Locations");
        $locations = $locationsModel->getAllLocations();

        $employeesModel = $this->loadModel("Employees");
        $employees = $employeesModel->getEmployeesByCrew($crew_shift);

        $reportsModel = $this->loadModel("Reports");
        $reports = $reportsModel->getReportsHaulage($crew_shift_2);

        
        $this->renderView('Reports/haulage',
            [
                "menu" => $menu,
                "machines" => $machines,
                "locations" => $locations,
                "employees" => $employees,
                "reports" => $reports,
                "shift" => $shift,
                "date_shift" => $date_shift
            ]
        );
    }

    public function handover_onboard()
    {
        $menu = "Handover Onboard Reports";

        $reportsModel = $this->loadModel("Reports");
        $handover = $reportsModel->getAllHandover(1); 
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $type = sanitize_input($_POST["type"]);
            $no_panel = sanitize_input($_POST["no_panel"]);
            $task_description = sanitize_input($_POST["task_description"]);
            $schedule_plan = sanitize_input($_POST["schedule_plan"]);
            $location = sanitize_input($_POST["location"]);
            $urgently = sanitize_input($_POST["urgently"]);

            $report_id = isset($_POST["report_id"]) ? sanitize_input($_POST["report_id"]) : null;
            
            if ($report_id) {
                try {
                    $reportsModel->updateDataHandover($type, $no_panel, $task_description, $schedule_plan, $location, $urgently, $report_id); 
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."reports/handover_onboard");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/handover_onboard");
                }
                
            } else {
                try {
                    $reportsModel->addDataHandover($type, $no_panel, $task_description, $schedule_plan, $location, $urgently); 
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."reports/handover_onboard");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/handover_onboard");
                }
            }
        }

        // Handle Delete
        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            $department_id = sanitize_input($_GET["id"]);
            try {
                $reportsModel->deleteDataHandover($department_id); 
                Flash::set('success', 'Handover data successfully deleted.');
                redirect(BASE_URL."reports/handover_onboard");
            } catch (PDOException $e) {
                Flash::set('error', $e->getMessage());
                redirect(BASE_URL."reports/handover_onboard");
            }
        }

        if (isset($_GET["to_crew"])) {
            try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Ambil filter
            $to_crew = $_GET['to_crew'];
            $check_shift = date("H:i"); 
            $continue = "";
            // Query
            $sql = "FROM handover
            WHERE 1=1 AND type = 1";

            $params = [];

            $query = "SELECT * " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/handover.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 6;

            foreach ($data as $item) {
                
                // Jika crew mengandung "NS"
                $lineCount = substr_count($item['task_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['task_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 20);


               
                $sheet->setCellValue('A'.$row, html_entity_decode($item['no_panel']));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['task_description']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['schedule_plan']));
                $sheet->setCellValue('D'.$row, html_entity_decode($item['location']));
                // $sheet->setCellValue('E'.$row, html_entity_decode($item['urgently']));
                // ambil nilai urgently
                $urgently = (int)$item['urgently'];
                $cell     = 'E' . $row;

                switch ($urgently) {
                    case 1:
                        $sheet->setCellValue($cell, 'P1');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FF0000'); // merah
                        break;
                    case 2:
                        $sheet->setCellValue($cell, 'P2');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF00'); // kuning
                        break;
                    case 3:
                        $sheet->setCellValue($cell, 'P3');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('00BFFF'); // biru muda
                        break;
                    default:
                        $sheet->setCellValue($cell, html_entity_decode($item['urgently']));
                        // tanpa warna khusus
                        break;
                }

                
                $row++;
            }

            $check_shift = date("H:i");
            $date_shift = "";
            if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                $date_shift = "DS";
                $date_shift2 = "NS";
                $continue = "Descriptions: Continue Job from ". $date_shift ." Crew " . $_SESSION['crew'] . " to " . $date_shift2 . " Crew " . $to_crew;
            } else {
                $date_shift = "NS";
                $date_shift2 = "DS";
                $continue = "Descriptions: Continue Job from ". $date_shift ." Crew " . $_SESSION['crew'] . " to " . $date_shift2 . " Crew " . $to_crew;

            }

            $check_shift = date("H:i");
            $datee3 ="Date : " .  date('F d, Y', strtotime(date('Y-m-d')));

            $sheet->setCellValue('A3', $continue);
            $sheet->setCellValue('E3', $datee3);


            $lastRow = $row - 1; // baris terakhir data
            $range = 'A5:E' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);


            $rowttd  = $row + 2;
            $ttd     = 'A' . $rowttd;
            $text_ttd  = "Crew " . $_SESSION['crew'] . " " . $date_shift;;
            $text_ttd2 = "GBC Command & Fleet Daily Ops";

            // merge A–E untuk baris pertama
            $sheet->mergeCells("A{$rowttd}:E{$rowttd}");
            $sheet->setCellValue($ttd, $text_ttd);

            // merge A–E untuk baris kedua
            $ttd2 = 'A' . ($rowttd + 1);
            $sheet->mergeCells("A" . ($rowttd+1) . ":E" . ($rowttd+1));
            $sheet->setCellValue($ttd2, $text_ttd2);

            // contoh styling (opsional, bisa dipakai di kedua baris)
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getFont()->setSize(14);

                
            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Handover Onboard On '.date('M d, Y').'.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;

        }


        $this->renderView('Reports/handover_onboard',
            [
                "menu" => $menu,
                "handover" =>$handover
            ]
        );
    }

    public function handover_haulage()
    {
        $menu = "Handover Haulage Reports";

        $reportsModel = $this->loadModel("Reports");
        $handover = $reportsModel->getAllHandover(3); 
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $type = sanitize_input($_POST["type"]);
            $no_panel = sanitize_input($_POST["no_panel"]);
            $task_description = sanitize_input($_POST["task_description"]);
            $schedule_plan = sanitize_input($_POST["schedule_plan"]);
            $location = sanitize_input($_POST["location"]);
            $urgently = sanitize_input($_POST["urgently"]);

            $report_id = isset($_POST["report_id"]) ? sanitize_input($_POST["report_id"]) : null;
            
            if ($report_id) {
                try {
                    $reportsModel->updateDataHandover($type, $no_panel, $task_description, $schedule_plan, $location, $urgently, $report_id); 
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."reports/handover_haulage");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/handover_haulage");
                }
                
            } else {
                try {
                    $reportsModel->addDataHandover($type, $no_panel, $task_description, $schedule_plan, $location, $urgently); 
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."reports/handover_haulage");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/handover_haulage");
                }
            }
        }

        // Handle Delete
        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            $department_id = sanitize_input($_GET["id"]);
            try {
                $reportsModel->deleteDataHandover($department_id); 
                Flash::set('success', 'Handover data successfully deleted.');
                redirect(BASE_URL."reports/handover_haulage");
            } catch (PDOException $e) {
                Flash::set('error', $e->getMessage());
                redirect(BASE_URL."reports/handover_haulage");
            }
        }

        if (isset($_GET["to_crew"])) {
            try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Ambil filter
            $to_crew = $_GET['to_crew'];
            $check_shift = date("H:i"); 
            $continue = "";
            // Query
            $sql = "FROM handover
            WHERE 1=1 AND type = 3";

            $params = [];

            $query = "SELECT * " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/handover.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 6;

            foreach ($data as $item) {
                $lineCount = substr_count($item['task_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['task_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);

               
                $sheet->setCellValue('A'.$row, html_entity_decode($item['no_panel']));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['task_description']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['schedule_plan']));
                $sheet->setCellValue('D'.$row, html_entity_decode($item['location']));
                // $sheet->setCellValue('E'.$row, html_entity_decode($item['urgently']));
                // ambil nilai urgently
                $urgently = (int)$item['urgently'];
                $cell     = 'E' . $row;

                switch ($urgently) {
                    case 1:
                        $sheet->setCellValue($cell, 'P1');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FF0000'); // merah
                        break;
                    case 2:
                        $sheet->setCellValue($cell, 'P2');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF00'); // kuning
                        break;
                    case 3:
                        $sheet->setCellValue($cell, 'P3');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('00BFFF'); // biru muda
                        break;
                    default:
                        $sheet->setCellValue($cell, html_entity_decode($item['urgently']));
                        // tanpa warna khusus
                        break;
                }

                
                $row++;
            }

            $check_shift = date("H:i");
            $date_shift = "";
            if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                $date_shift = "DS";
                $date_shift2 = "NS";
                $continue = "Descriptions: Continue Job from ". $date_shift ." Crew " . $_SESSION['crew'] . " to " . $date_shift2 . " Crew " . $to_crew;
            } else {
                $date_shift = "NS";
                $date_shift2 = "DS";
                $continue = "Descriptions: Continue Job from ". $date_shift ." Crew " . $_SESSION['crew'] . " to " . $date_shift2 . " Crew " . $to_crew;

            }

            $check_shift = date("H:i");
            $datee3 ="Date : " .  date('F d, Y', strtotime(date('Y-m-d')));

            $sheet->setCellValue('A3', $continue);
            $sheet->setCellValue('E3', $datee3);


            $lastRow = $row - 1; // baris terakhir data
            $range = 'A5:E' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);


            $rowttd  = $row + 2;
            $ttd     = 'A' . $rowttd;
            $text_ttd  = "Crew " . $_SESSION['crew'] . " " . $date_shift;;
            $text_ttd2 = "GBC Minetec, Truck Daily Ops";

            // merge A–E untuk baris pertama
            $sheet->mergeCells("A{$rowttd}:E{$rowttd}");
            $sheet->setCellValue($ttd, $text_ttd);

            // merge A–E untuk baris kedua
            $ttd2 = 'A' . ($rowttd + 1);
            $sheet->mergeCells("A" . ($rowttd+1) . ":E" . ($rowttd+1));
            $sheet->setCellValue($ttd2, $text_ttd2);

            // contoh styling (opsional, bisa dipakai di kedua baris)
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getFont()->setSize(14);

                
            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();
            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Hand Over Job Minetec THS GBC '.date('M d, Y').'.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;

        }


        $this->renderView('Reports/handover_haulage',
            [
                "menu" => $menu,
                "handover" =>$handover
            ]
        );
    }

    public function handover_offboard()
    {
        $menu = "Handover Offboard Reports";

        $reportsModel = $this->loadModel("Reports");
        $handover = $reportsModel->getAllHandover(2); 
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $type = sanitize_input($_POST["type"]);
            $no_panel = sanitize_input($_POST["no_panel"]);
            $task_description = sanitize_input($_POST["task_description"]);
            $schedule_plan = sanitize_input($_POST["schedule_plan"]);
            $location = sanitize_input($_POST["location"]);
            $urgently = sanitize_input($_POST["urgently"]);

            $report_id = isset($_POST["report_id"]) ? sanitize_input($_POST["report_id"]) : null;
            
            if ($report_id) {
                try {
                    $reportsModel->updateDataHandover($type, $no_panel, $task_description, $schedule_plan, $location, $urgently, $report_id); 
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."reports/handover_offboard");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/handover_offboard");
                }
                
            } else {
                try {
                    $reportsModel->addDataHandover($type, $no_panel, $task_description, $schedule_plan, $location, $urgently); 
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."reports/handover_offboard");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/handover_offboard");
                }
            }
        }

        // Handle Delete
        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            $department_id = sanitize_input($_GET["id"]);
            try {
                $reportsModel->deleteDataHandover($department_id); 
                Flash::set('success', 'Handover data successfully deleted.');
                redirect(BASE_URL."reports/handover_offboard");
            } catch (PDOException $e) {
                Flash::set('error', $e->getMessage());
                redirect(BASE_URL."reports/handover_offboard");
            }
        }

        if (isset($_GET["to_crew"])) {
            try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Ambil filter
            $to_crew = $_GET['to_crew'];
            $check_shift = date("H:i"); 
            $continue = "";
            // Query
            $sql = "FROM handover
            WHERE 1=1 AND type = 2";

            $params = [];

            $query = "SELECT * " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/handover.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 6;

            foreach ($data as $item) {
                
                // Jika crew mengandung "NS"
                $lineCount = substr_count($item['task_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['task_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);

               
                $sheet->setCellValue('A'.$row, html_entity_decode($item['no_panel']));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['task_description']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['schedule_plan']));
                $sheet->setCellValue('D'.$row, html_entity_decode($item['location']));
                // $sheet->setCellValue('E'.$row, html_entity_decode($item['urgently']));
                // ambil nilai urgently
                $urgently = (int)$item['urgently'];
                $cell     = 'E' . $row;

                switch ($urgently) {
                    case 1:
                        $sheet->setCellValue($cell, 'P1');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FF0000'); // merah
                        break;
                    case 2:
                        $sheet->setCellValue($cell, 'P2');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF00'); // kuning
                        break;
                    case 3:
                        $sheet->setCellValue($cell, 'P3');
                        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('00BFFF'); // biru muda
                        break;
                    default:
                        $sheet->setCellValue($cell, html_entity_decode($item['urgently']));
                        // tanpa warna khusus
                        break;
                }

                
                $row++;
            }

            $check_shift = date("H:i");
            $date_shift = "";
            if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                $date_shift = "DS";
                $date_shift2 = "NS";
                $continue = "Descriptions: Continue Job from ". $date_shift ." Crew " . $_SESSION['crew'] . " to " . $date_shift2 . " Crew " . $to_crew;
            } else {
                $date_shift = "NS";
                $date_shift2 = "DS";
                $continue = "Descriptions: Continue Job from ". $date_shift ." Crew " . $_SESSION['crew'] . " to " . $date_shift2 . " Crew " . $to_crew;

            }

            $check_shift = date("H:i");
            $datee3 ="Date : " .  date('F d, Y', strtotime(date('Y-m-d')));

            $sheet->setCellValue('A3', $continue);
            $sheet->setCellValue('E3', $datee3);


            $lastRow = $row - 1; // baris terakhir data
            $range = 'A5:E' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);


            $rowttd  = $row + 2;
            $ttd     = 'A' . $rowttd;
            $text_ttd  = "Crew " . $_SESSION['crew'] . " " . $date_shift;
            $text_ttd2 = "GBC Command & Fleet Infrastructure Daily Ops";

            // merge A–E untuk baris pertama
            $sheet->mergeCells("A{$rowttd}:E{$rowttd}");
            $sheet->setCellValue($ttd, $text_ttd);

            // merge A–E untuk baris kedua
            $ttd2 = 'A' . ($rowttd + 1);
            $sheet->mergeCells("A" . ($rowttd+1) . ":E" . ($rowttd+1));
            $sheet->setCellValue($ttd2, $text_ttd2);

            // contoh styling (opsional, bisa dipakai di kedua baris)
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getFont()->setSize(14);

                
            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Handover Offboard On '.date('M d, Y').'.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;

        }


        $this->renderView('Reports/handover_offboard',
            [
                "menu" => $menu,
                "handover" =>$handover
            ]
        );
    }

    public function offboard()
    {
        $menu = "Offboard Reports";
        $check_shift = date("H:i");
        if ($check_shift >= "06:00" && $check_shift <= "18:00") {
            $date_shift = date("Y-m-d"); // today
            $shift = "DS";
        } else {
            $date_shift = date("Y-m-d", strtotime("-1 day")); // yesterday
            $shift = "NS";
        }
        $crew_shift = 'ALL';
        $crew_shift_2 = "%S%";


        $locationsModel = $this->loadModel("Locations");
        $locations = $locationsModel->getAllLocations();

        $employeesModel = $this->loadModel("Employees");
        $employees = $employeesModel->getEmployeesByCrew($crew_shift);

        $reportsModel = $this->loadModel("Reports");
        $reports = $reportsModel->getReportsOnboard($crew_shift_2); 

        $this->renderView('Reports/offboard',
            [
                "menu" => $menu,
                "locations" => $locations 
            ]
        ); 
    }

    public function add_daily_onboard()
    {
        if (!is_logged_in()) {
            Flash::set('error', 'The Daily Report page cannot be accessed. You must log in first.');
            redirect(BASE_URL."reports");
        }
        $menu = "Add Daily Onboard Reports";

        $check_shift = date("H:i");
        if ($check_shift >= "06:00" && $check_shift <= "18:00") {
            $date_shift = date("Y-m-d"); // today
            $shift = "DS";
        } else {
            $date_shift = date("Y-m-d", strtotime("-1 day")); // yesterday
            $shift = "NS";
        }
        $crew_shift = $_SESSION["crew"];
        $crew_shift_2 = "%".$_SESSION["crew"]."%";

        $machinesModel = $this->loadModel("Machines");
        $machines = $machinesModel->getAllMachines();

        $locationsModel = $this->loadModel("Locations");
        $locations = $locationsModel->getAllLocations();

        $employeesModel = $this->loadModel("Employees");
        $employees = $employeesModel->getEmployeesByCrew($crew_shift);

        $reportsModel = $this->loadModel("Reports");
        $reports = $reportsModel->getReportsOnboard($crew_shift_2);
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $date = sanitize_input($_POST["report_date"]);
            $id_machine = sanitize_input($_POST["report_id_machine"]);
            $smu = sanitize_input($_POST["report_smu"]);
            $id_location = sanitize_input($_POST["report_id_location"]);
            $job_desc = sanitize_input($_POST["report_job_description"]);
            $job_status = sanitize_input($_POST["report_job_status"]);
            $challenge = sanitize_input($_POST["report_challenge"]);
            $start = sanitize_input($_POST["report_start"]);
            $finish = sanitize_input($_POST["report_finish"]);
            $duration = sanitize_input($_POST["report_duration"]);
            $crew = sanitize_input($_POST["report_crew"]);
            $id_technician1 = sanitize_input($_POST["report_id_technician1"]);
            $id_technician2 = sanitize_input($_POST["report_id_technician2"]);
            if ($id_technician2 === "" || $id_technician2 === null) { $id_technician2 = null; }
            $id_technician3 = sanitize_input($_POST["report_id_technician3"]);
            if ($id_technician3 === "" || $id_technician3 === null) { $id_technician3 = null; }
            $id_technician4 = sanitize_input($_POST["report_id_technician4"]);
            if ($id_technician4 === "" || $id_technician4 === null) { $id_technician4 = null; }
            $id_technician5 = sanitize_input($_POST["report_id_technician5"]);
            if ($id_technician5 === "" || $id_technician5 === null) { $id_technician5 = null; }
            $id_technician6 = sanitize_input($_POST["report_id_technician6"]);
            if ($id_technician6 === "" || $id_technician6 === null) { $id_technician6 = null; }
            $id_technician7 = sanitize_input($_POST["report_id_technician7"]);
            if ($id_technician7 === "" || $id_technician7 === null) { $id_technician7 = null; }

            $id_created = $_SESSION["user_id"];
            $id_report = isset($_POST["report_id"]) ? sanitize_input($_POST["report_id"]) : null;
            if ($id_report) {
                try {
                    $reportsModel->updateData($date, $id_machine, $smu, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created, $id_report);
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."reports/add_daily_onboard/");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/add_daily_onboard/");
                }

            } else {
                try {
                    $reportsModel->addData($date, $id_machine, $smu, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created);
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."reports/add_daily_onboard/");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/add_daily_onboard/");
                }
            }
        } 

        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            $id_report = sanitize_input($_GET["id"]);
            try {
                $reportsModel->deleteData($id_report);
                Flash::set('success', 'Report data successfully deleted.');
                redirect(BASE_URL."reports/add_daily_onboard");
            } catch (PDOException $e) {
                Flash::set('error',  $e->getMessage());
                redirect(BASE_URL."reports/add_daily_onboard");
            }
        }

        if(isset($_GET['start_date'])){ 
            try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Filter tambahan
            $start_date = $_GET['start_date'] ?? '';
            
            $date = new DateTime($start_date);
            $yesterday = (clone $date)->modify('-1 day');
            $yesterdayStr = $yesterday->format('Y-m-d');
            $yesterday2 = (clone $date)->modify('-2 day');
            $yesterdayStr2 = $yesterday2->format('Y-m-d');
            $shift   = $_GET['shift'] ?? 'ALL';
            $check_shift = date("H:i"); 

            // Query
            $sql = "FROM daily_report_onboard r
            LEFT JOIN machines m ON r.id_machine = m.id
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew";

            $params = [];
            
            // Filter shift
            if ($shift === 'DS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                $params[':start_date'] = $start_date . " 06:00:00";
                $params[':end_date']   = $start_date . " 18:00:00";
                $params[':crew'] = '%DS%';

            } elseif ($shift === 'NS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                    $params[':start_date'] = $start_date . " 18:00:00";
                    $params[':end_date']   = $start_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                } else { 
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $start_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                }
            } elseif ($shift === 'ALL') {
                $check_shift = date("H:i");
                    $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                
                    if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $start_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                        $params[':start_date'] = $start_date . " 06:00:00";
                        $params[':end_date']   = $start_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    }else{
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $start_date . " 06:00:00";
                        $params[':crew'] = '%S%';
                    }
                
            } else {
                $sql .= " AND r.`start` = :start_date";
                $params[':start_date'] = $start_date . " 06:00:00";
            }

            $sql .= " ORDER BY r.`date` DESC";
            

            $query = "SELECT r.date, m.number, m.model, m.sn, r.smu, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $crewreport = end($data)['crew'];

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/daily.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 7;

            foreach ($data as $item) {
                
                // Jika crew mengandung "NS"
                if (stripos($item['crew'], 'NS') !== false) {
                    $sheet->getStyle('A'.$row.':S'.$row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('C2C2C2'); // Warna abu-abu
                }
                $lineCount = substr_count($item['job_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['job_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);


                $sheet->setCellValue('A'.$row, html_entity_decode(date("j-M-y", strtotime($item['date']))));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['number']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['model']));
                $sheet->setCellValue('D'.$row, html_entity_decode($item['sn']));
                $sheet->setCellValue('E'.$row, html_entity_decode($item['smu']));
                $sheet->setCellValue('F'.$row, html_entity_decode($item['job_description']));
                
                // Aktifkan wrap text
                $sheet->getStyle('F'.$row)->getAlignment()->setWrapText(true);

                $sheet->setCellValue('G'.$row, html_entity_decode($item['location']));
                
                $statusMap = [
                    1 => 'In Progress',
                    2 => 'Complete',
                    3 => 'Continue'
                ];

                $jobStatusText = $statusMap[$item['job_status']] ?? 'Unknown';
                $sheet->setCellValue('H'.$row, $jobStatusText);

                // Warna berdasarkan status
                $colorMap = [
                    'In Progress' => 'FFFF00', // Kuning
                    'Complete'    => '00FF00', // Hijau
                    'Continue'    => 'FF0000'  // Merah
                ];

                if (isset($colorMap[$jobStatusText])) {
                    $sheet->getStyle('H'.$row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB($colorMap[$jobStatusText]);
                }

                $sheet->setCellValue('I'.$row, html_entity_decode($item['start']));
                $sheet->setCellValue('J'.$row, html_entity_decode($item['finish']));
                $durationSec = (int)$item['duration']; // pastikan integer
                $durationFormatted = gmdate("H:i", $durationSec); // konversi ke H:i
                $sheet->setCellValue('K'.$row, $durationFormatted);
                $sheet->setCellValue('L'.$row, html_entity_decode($item['crew']));
                // $sheet->setCellValue('M'.$row, html_entity_decode($item['tech1']));
                $sheet->setCellValue('M' . $row, html_entity_decode($item['tech1'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('N'.$row, html_entity_decode($item['tech2']));
                $sheet->setCellValue('N' . $row, html_entity_decode($item['tech2'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('O'.$row, html_entity_decode($item['tech3']));
                $sheet->setCellValue('O' . $row, html_entity_decode($item['tech3'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('P'.$row, html_entity_decode($item['tech4']));
                $sheet->setCellValue('P' . $row, html_entity_decode($item['tech4'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('Q'.$row, html_entity_decode($item['tech5']));
                $sheet->setCellValue('Q' . $row, html_entity_decode($item['tech5'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('R'.$row, html_entity_decode($item['tech6']));
                $sheet->setCellValue('R' . $row, html_entity_decode($item['tech6'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('S'.$row, html_entity_decode($item['tech7']));
                $sheet->setCellValue('S' . $row, html_entity_decode($item['tech7'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $row++;
            }


            $date_shift = "";
            if($shift == 'DS'){
                $date_shift =  "'" . $start_date . " 06:00:00' AND '" . $start_date . " 18:00:00'";
            }elseif ($shift == 'NS'){
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            }else{
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            } 

            
            
            $status_manpower = $pdo->query("SELECT daily_manpower.*, employees.name FROM daily_manpower LEFT JOIN employees on daily_manpower.id_employee = employees.id WHERE daily_manpower.datetime  BETWEEN ". $date_shift ." AND status != ''")->fetchAll(PDO::FETCH_ASSOC);

            $sheet2 = $spreadsheet->getSheetByName('Manpower Info');
            $check_shift = date("H:i");
            $dateb1 = '';
            if ($check_shift >= "00:01" && $check_shift <= "06:00") {
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d', strtotime("-1 day"))));
            }else{
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d')));
            }

            $sheet2->setCellValue('B1', $dateb1);


            function firstWordFromName(
                string $fullName,
                array $forceSecondWords = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'M.'],
                array $forceThirdIfSecond = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'm.']
            ): string {
                $name = trim(preg_replace('/\s+/', ' ', $fullName));
                if ($name === '') {
                    return '';
                }

                $words = explode(' ', $name);
                $w1 = $words[0] ?? '';
                $w2 = $words[1] ?? '';
                $w3 = $words[2] ?? '';

                $len1 = mb_strlen($w1);
                $len2 = mb_strlen($w2);
                $len3 = mb_strlen($w3);

                $normalize = fn(string $w) => rtrim(mb_strtolower($w), '.');
                $w1IsForceSecond = in_array($normalize($w1), array_map($normalize, $forceSecondWords), true);
                $w2IsForceThird  = in_array($normalize($w2), array_map($normalize, $forceThirdIfSecond), true);

                if ($len1 === 1) {
                    if ($len2 > 0) {
                        if ($len2 === 1 && $len3 > 0) {
                            return $w3;
                        }
                        if ($w2IsForceThird && $len3 > 0) {
                            return $w3;
                        }
                        return $w2;
                    }
                    return $w1;
                }

                if ($len2 === 1 && $len3 > 0) {
                    return $w3;
                }

                if ($len1 > 1 && $len2 > 1 && $w1IsForceSecond) {
                    if ($w2IsForceThird && $len3 > 0) {
                        return $w3;
                    }
                    return $w2;
                }

                return $w1;
            }

            $tech_name = '';
            $tech_name2 = '';
            $tech_name3 = '';
            $onj = 0;
            $offj = 0;
            $il = 'B';
            $im = 'B';
            $is = 'B';
            $ic = 'B';
            $it = 'B';
            $ip = 'B';
            $ia = 'B';
            $in = 'B';
            $io = 'B';

            foreach ($status_manpower as $data) {
                if($data['status'] == '1'){
                    $tech_name = $tech_name . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '2'){
                    $tech_name2 = $tech_name2 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '5'){
                    $tech_name3 = $tech_name3 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '6'){
                    $sheet2->setCellValue('B4', html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }
                if($data['status'] == '7'){
                    $sheet2->setCellValue($il . '9', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $il++;
                }
                if($data['status'] == '8'){
                    $sheet2->setCellValue($im . '11', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $im++;
                }
                if($data['status'] == '9'){
                    $sheet2->setCellValue($is . '12', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $is++;
                }
                if($data['status'] == '10'){
                    $sheet2->setCellValue($ic . '13', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ic++;
                }
                if($data['status'] == '11'){
                    $sheet2->setCellValue($it . '14', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $it++;
                }
                if($data['status'] == '12'){
                    $sheet2->setCellValue($ip . '15', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ip++;
                }
                if($data['status'] == '13'){
                    $sheet2->setCellValue($ia . '16', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ia++;
                }
                if($data['status'] == '14'){
                    $sheet2->setCellValue($in . '17', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $in++;
                }
                if($data['status'] == '4'){
                    $sheet2->setCellValue($io . '18', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . " (Standby OB4)" );
                    $offj++;
                    $io++;
                }
            }
            $name_tech =  substr($tech_name, 0, -2) . " (GBC)\n" . substr($tech_name2, 0, -2) . " (KL)\n";


            if($tech_name3 != ''){
                $name_tech = $name_tech . substr($tech_name3, 0, -2) . " (Tera Shop)";
            }

            $sheet2->setCellValue('B3', $name_tech);
            $sheet2->setCellValue('B5', $onj);
            $sheet2->setCellValue('B19', $offj);
            $sheet2->setCellValue('A21', $crewreport);

            $lastRow = $row - 1; // baris terakhir data
            $range = 'A7:S' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);

            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Daily Activity Report Technology GBC Onboard Crew ' . $_SESSION['crew'] . ' On '.tgl_skrg_dt()->format('M d, Y').'.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;

        }

        $this->renderView('Reports/add_daily_onboard',
            [
                "menu" => $menu,
                "machines" => $machines,
                "locations" => $locations,
                "employees" => $employees,
                "reports" => $reports,
                "shift" => $shift,
                "date_shift" => $date_shift
            ]
        );
    }

    public function add_daily_haulage()
    {
        if (!is_logged_in()) {
            Flash::set('error', 'The Daily Report page cannot be accessed. You must log in first.');
            redirect(BASE_URL."reports");
        }
        $menu = "Add Daily Haulage Reports";

        $check_shift = date("H:i");
        if ($check_shift >= "06:00" && $check_shift <= "18:00") {
            $date_shift = date("Y-m-d"); // today
            $shift = "DS";
        } else {
            $date_shift = date("Y-m-d", strtotime("-1 day")); // yesterday
            $shift = "NS";
        }
        $crew_shift = $_SESSION["crew"];
        $crew_shift_2 = "%".$_SESSION["crew"]."%";

        $machinesModel = $this->loadModel("Machines");
        $machines = $machinesModel->getAllMachinesHaulage(); 

        $locationsModel = $this->loadModel("Locations");
        $locations = $locationsModel->getAllLocations();

        $employeesModel = $this->loadModel("Employees");
        $employees = $employeesModel->getEmployeesByCrew($crew_shift);

        $reportsModel = $this->loadModel("Reports");
        $reports = $reportsModel->getReportsHaulage($crew_shift_2);
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $date = sanitize_input($_POST["report_date"]);
            $id_machine = sanitize_input($_POST["report_id_machine"]);
            $smu = sanitize_input($_POST["report_smu"]);
            $id_location = sanitize_input($_POST["report_id_location"]);
            $job_desc = sanitize_input($_POST["report_job_description"]);
            $job_status = sanitize_input($_POST["report_job_status"]);
            $start = sanitize_input($_POST["report_start"]);
            $finish = sanitize_input($_POST["report_finish"]);
            $duration = sanitize_input($_POST["report_duration"]);
            $crew = sanitize_input($_POST["report_crew"]);
            $id_technician1 = sanitize_input($_POST["report_id_technician1"]);
            $id_technician2 = sanitize_input($_POST["report_id_technician2"]);
            if ($id_technician2 === "" || $id_technician2 === null) { $id_technician2 = null; }
            $id_technician3 = sanitize_input($_POST["report_id_technician3"]);
            if ($id_technician3 === "" || $id_technician3 === null) { $id_technician3 = null; }
            $id_technician4 = sanitize_input($_POST["report_id_technician4"]);
            if ($id_technician4 === "" || $id_technician4 === null) { $id_technician4 = null; }
            $id_technician5 = sanitize_input($_POST["report_id_technician5"]);
            if ($id_technician5 === "" || $id_technician5 === null) { $id_technician5 = null; }
            $id_technician6 = sanitize_input($_POST["report_id_technician6"]);
            if ($id_technician6 === "" || $id_technician6 === null) { $id_technician6 = null; }
            $id_technician7 = sanitize_input($_POST["report_id_technician7"]);
            if ($id_technician7 === "" || $id_technician7 === null) { $id_technician7 = null; }

            $id_created = $_SESSION["user_id"];
            $id_report = isset($_POST["report_id"]) ? sanitize_input($_POST["report_id"]) : null;
            if ($id_report) {
                try {
                    $reportsModel->updateData3($date, $id_machine, $smu, $job_desc, $id_location, $job_status, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created, $id_report);
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."reports/add_daily_haulage/");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/add_daily_haulage/");
                }

            } else {
                try {
                    $reportsModel->addData3($date, $id_machine, $smu, $job_desc, $id_location, $job_status, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created);
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."reports/add_daily_haulage/");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/add_daily_haulage/");
                }
            }
        } 

        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            $id_report = sanitize_input($_GET["id"]);
            try {
                $reportsModel->deleteData3($id_report);
                Flash::set('success', 'Report data successfully deleted.');
                redirect(BASE_URL."reports/add_daily_haulage");
            } catch (PDOException $e) {
                Flash::set('error',  $e->getMessage());
                redirect(BASE_URL."reports/add_daily_haulage");
            }
        }

        if(isset($_GET['start_date'])){ 
            try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Filter tambahan
            $start_date = $_GET['start_date'] ?? '';
            
            $date = new DateTime($start_date);
            $yesterday = (clone $date)->modify('-1 day');
            $yesterdayStr = $yesterday->format('Y-m-d');
            $yesterday2 = (clone $date)->modify('-2 day');
            $yesterdayStr2 = $yesterday2->format('Y-m-d');
            $shift   = $_GET['shift'] ?? 'ALL';
            $check_shift = date("H:i"); 

            // Query
            $sql = "FROM daily_report_haulage r
            LEFT JOIN machines m ON r.id_machine = m.id
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew";

            $params = [];
            
            // Filter shift
            if ($shift === 'DS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                $params[':start_date'] = $start_date . " 06:00:00";
                $params[':end_date']   = $start_date . " 18:00:00";
                $params[':crew'] = '%DS%';

            } elseif ($shift === 'NS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                    $params[':start_date'] = $start_date . " 18:00:00";
                    $params[':end_date']   = $start_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                } else { 
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $start_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                }
            } elseif ($shift === 'ALL') {
                $check_shift = date("H:i");
                    $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                
                    if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $start_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                        $params[':start_date'] = $start_date . " 06:00:00";
                        $params[':end_date']   = $start_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    }else{
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $start_date . " 06:00:00";
                        $params[':crew'] = '%S%';
                    }
                
            } else {
                $sql .= " AND r.`start` = :start_date";
                $params[':start_date'] = $start_date . " 06:00:00";
            }

            $sql .= " ORDER BY r.`date` DESC";
            

            $query = "SELECT r.date, m.number, m.model, m.sn, r.smu, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $crewreport = end($data)['crew'];

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/daily.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 7;

            foreach ($data as $item) {
                
                // Jika crew mengandung "NS"
                if (stripos($item['crew'], 'NS') !== false) {
                    $sheet->getStyle('A'.$row.':S'.$row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('C2C2C2'); // Warna abu-abu
                }
                $lineCount = substr_count($item['job_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['job_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);


                $sheet->setCellValue('A'.$row, html_entity_decode(date("j-M-y", strtotime($item['date']))));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['number']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['model']));
                $sheet->setCellValue('D'.$row, html_entity_decode($item['sn']));
                $sheet->setCellValue('E'.$row, html_entity_decode($item['smu']));
                $sheet->setCellValue('F'.$row, html_entity_decode($item['job_description']));
                
                // Aktifkan wrap text
                $sheet->getStyle('F'.$row)->getAlignment()->setWrapText(true);

                $sheet->setCellValue('G'.$row, html_entity_decode($item['location']));
                
                $statusMap = [
                    1 => 'In Progress',
                    2 => 'Complete',
                    3 => 'Continue'
                ];

                $jobStatusText = $statusMap[$item['job_status']] ?? 'Unknown';
                $sheet->setCellValue('H'.$row, $jobStatusText);

                // Warna berdasarkan status
                $colorMap = [
                    'In Progress' => 'FFFF00', // Kuning
                    'Complete'    => '00FF00', // Hijau
                    'Continue'    => 'FF0000'  // Merah
                ];

                if (isset($colorMap[$jobStatusText])) {
                    $sheet->getStyle('H'.$row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB($colorMap[$jobStatusText]);
                }

                $sheet->setCellValue('I'.$row, html_entity_decode($item['start']));
                $sheet->setCellValue('J'.$row, html_entity_decode($item['finish']));
                $durationSec = (int)$item['duration']; // pastikan integer
                $durationFormatted = gmdate("H:i", $durationSec); // konversi ke H:i
                $sheet->setCellValue('K'.$row, $durationFormatted);
                $sheet->setCellValue('L'.$row, html_entity_decode($item['crew']));
                // $sheet->setCellValue('M'.$row, html_entity_decode($item['tech1']));
                $sheet->setCellValue('M' . $row, html_entity_decode($item['tech1'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('N'.$row, html_entity_decode($item['tech2']));
                $sheet->setCellValue('N' . $row, html_entity_decode($item['tech2'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('O'.$row, html_entity_decode($item['tech3']));
                $sheet->setCellValue('O' . $row, html_entity_decode($item['tech3'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('P'.$row, html_entity_decode($item['tech4']));
                $sheet->setCellValue('P' . $row, html_entity_decode($item['tech4'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('Q'.$row, html_entity_decode($item['tech5']));
                $sheet->setCellValue('Q' . $row, html_entity_decode($item['tech5'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('R'.$row, html_entity_decode($item['tech6']));
                $sheet->setCellValue('R' . $row, html_entity_decode($item['tech6'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('S'.$row, html_entity_decode($item['tech7']));
                $sheet->setCellValue('S' . $row, html_entity_decode($item['tech7'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $row++;
            }


            $date_shift = "";
            if($shift == 'DS'){
                $date_shift =  "'" . $start_date . " 06:00:00' AND '" . $start_date . " 18:00:00'";
            }elseif ($shift == 'NS'){
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            }else{
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            } 

            
            
            $status_manpower = $pdo->query("SELECT daily_manpower.*, employees.name FROM daily_manpower LEFT JOIN employees on daily_manpower.id_employee = employees.id WHERE daily_manpower.datetime  BETWEEN ". $date_shift ." AND status != ''")->fetchAll(PDO::FETCH_ASSOC);

            $sheet2 = $spreadsheet->getSheetByName('Manpower Info');
            $check_shift = date("H:i");
            $dateb1 = '';
            if ($check_shift >= "00:01" && $check_shift <= "06:00") {
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d', strtotime("-1 day"))));
            }else{
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d')));
            }

            $sheet2->setCellValue('B1', $dateb1);


            function firstWordFromName(
                string $fullName,
                array $forceSecondWords = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'M.'],
                array $forceThirdIfSecond = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'm.']
            ): string {
                $name = trim(preg_replace('/\s+/', ' ', $fullName));
                if ($name === '') {
                    return '';
                }

                $words = explode(' ', $name);
                $w1 = $words[0] ?? '';
                $w2 = $words[1] ?? '';
                $w3 = $words[2] ?? '';

                $len1 = mb_strlen($w1);
                $len2 = mb_strlen($w2);
                $len3 = mb_strlen($w3);

                $normalize = fn(string $w) => rtrim(mb_strtolower($w), '.');
                $w1IsForceSecond = in_array($normalize($w1), array_map($normalize, $forceSecondWords), true);
                $w2IsForceThird  = in_array($normalize($w2), array_map($normalize, $forceThirdIfSecond), true);

                if ($len1 === 1) {
                    if ($len2 > 0) {
                        if ($len2 === 1 && $len3 > 0) {
                            return $w3;
                        }
                        if ($w2IsForceThird && $len3 > 0) {
                            return $w3;
                        }
                        return $w2;
                    }
                    return $w1;
                }

                if ($len2 === 1 && $len3 > 0) {
                    return $w3;
                }

                if ($len1 > 1 && $len2 > 1 && $w1IsForceSecond) {
                    if ($w2IsForceThird && $len3 > 0) {
                        return $w3;
                    }
                    return $w2;
                }

                return $w1;
            }

            $tech_name = '';
            $tech_name2 = '';
            $tech_name3 = '';
            $onj = 0;
            $offj = 0;
            $il = 'B';
            $im = 'B';
            $is = 'B';
            $ic = 'B';
            $it = 'B';
            $ip = 'B';
            $ia = 'B';
            $in = 'B';
            $io = 'B';

            foreach ($status_manpower as $data) {
                if($data['status'] == '28'){
                    $tech_name = $tech_name . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '29'){
                    $tech_name2 = $tech_name2 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '32'){
                    $tech_name3 = $tech_name3 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '6'){
                    $sheet2->setCellValue('B4', html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }
                if($data['status'] == '33'){
                    $sheet2->setCellValue($il . '9', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $il++;
                }
                if($data['status'] == '34'){
                    $sheet2->setCellValue($im . '11', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $im++;
                }
                if($data['status'] == '35'){
                    $sheet2->setCellValue($is . '12', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $is++;
                }
                if($data['status'] == '36'){
                    $sheet2->setCellValue($ic . '13', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ic++;
                }
                if($data['status'] == '37'){
                    $sheet2->setCellValue($it . '14', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $it++;
                }
                if($data['status'] == '38'){
                    $sheet2->setCellValue($ip . '15', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ip++;
                }
                if($data['status'] == '39'){
                    $sheet2->setCellValue($ia . '16', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ia++;
                }
                if($data['status'] == '40'){
                    $sheet2->setCellValue($in . '17', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $in++;
                }
                if($data['status'] == '31'){
                    $sheet2->setCellValue($io . '18', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . " (Standby OB4)" );
                    $offj++;
                    $io++;
                }
            }
            $name_tech =  substr($tech_name, 0, -2) . " (GBC)\n";


            if($tech_name2 != ''){
                $name_tech = $name_tech . substr($tech_name2, 0, -2) . " (KL)\n";
            }

            if($tech_name3 != ''){
                $name_tech = $name_tech . substr($tech_name3, 0, -2) . " (Tera Shop)";
            }

            $sheet2->setCellValue('B3', $name_tech);
            $sheet2->setCellValue('B5', $onj);
            $sheet2->setCellValue('B19', $offj);
            $sheet2->setCellValue('A21', $crewreport);

            $lastRow = $row - 1; // baris terakhir data
            $range = 'A7:S' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);

            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Daily Activity Report Technology GBC Haulage Crew ' . $_SESSION['crew'] . ' On '.tgl_skrg_dt()->format('M d, Y').'.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;

        }

        $this->renderView('Reports/add_daily_haulage',
            [
                "menu" => $menu,
                "machines" => $machines,
                "locations" => $locations,
                "employees" => $employees,
                "reports" => $reports,
                "shift" => $shift,
                "date_shift" => $date_shift
            ]
        );
    }

    public function add_daily_offboard()
    {
        if (!is_logged_in()) {
            Flash::set('error', 'The Daily Report page cannot be accessed. You must log in first.');
            redirect(BASE_URL."reports");
        }
        $menu = "Add Daily Offboard Reports";
        $check_shift = date("H:i");
        if ($check_shift >= "06:00" && $check_shift <= "18:00") {
            $date_shift = date("Y-m-d"); // today
            $shift = "DS";
        } else {
            $date_shift = date("Y-m-d", strtotime("-1 day")); // yesterday
            $shift = "NS";
        }
        $crew_shift = $_SESSION["crew"];
        $crew_shift_2 = "%".$_SESSION["crew"]."%";

        $machinesModel = $this->loadModel("Machines");
        $machines = $machinesModel->getAllMachines();

        $locationsModel = $this->loadModel("Locations");
        $locations = $locationsModel->getAllLocations();

        $employeesModel = $this->loadModel("Employees");
        $employees = $employeesModel->getEmployeesByCrew($crew_shift);

        $reportsModel = $this->loadModel("Reports");
        $reports = $reportsModel->getReportsOnboard($crew_shift_2);
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $date = sanitize_input($_POST["report_date"]);
            $id_location = sanitize_input($_POST["report_id_location"]);
            $job_desc = sanitize_input($_POST["report_job_description"]);
            $job_status = sanitize_input($_POST["report_job_status"]);
            $challenge = sanitize_input($_POST["report_challenge"]);
            $start = sanitize_input($_POST["report_start"]);
            $finish = sanitize_input($_POST["report_finish"]);
            $duration = sanitize_input($_POST["report_duration"]);
            $crew = sanitize_input($_POST["report_crew"]);
            $id_technician1 = sanitize_input($_POST["report_id_technician1"]);
            $id_technician2 = sanitize_input($_POST["report_id_technician2"]);
            if ($id_technician2 === "" || $id_technician2 === null) { $id_technician2 = null; }
            $id_technician3 = sanitize_input($_POST["report_id_technician3"]);
            if ($id_technician3 === "" || $id_technician3 === null) { $id_technician3 = null; }
            $id_technician4 = sanitize_input($_POST["report_id_technician4"]);
            if ($id_technician4 === "" || $id_technician4 === null) { $id_technician4 = null; }
            $id_technician5 = sanitize_input($_POST["report_id_technician5"]);
            if ($id_technician5 === "" || $id_technician5 === null) { $id_technician5 = null; }
            $id_technician6 = sanitize_input($_POST["report_id_technician6"]);
            if ($id_technician6 === "" || $id_technician6 === null) { $id_technician6 = null; }
            $id_technician7 = sanitize_input($_POST["report_id_technician7"]);
            if ($id_technician7 === "" || $id_technician7 === null) { $id_technician7 = null; }

            $id_created = $_SESSION["user_id"];
            $id_report = isset($_POST["report_id"]) ? sanitize_input($_POST["report_id"]) : null;
            if ($id_report) {
                try {
                    $reportsModel->updateData2($date, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created, $id_report);
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."reports/add_daily_offboard/");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/add_daily_offboard/");
                }

            } else {
                try {
                    $reportsModel->addData2($date, $job_desc, $id_location, $job_status, $challenge, $start, $finish, $crew, $id_technician1, $id_technician2, $id_technician3, $id_technician4, $id_technician5, $id_technician6, $id_technician7,$id_created);
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."reports/add_daily_offboard/");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."reports/add_daily_offboard/");
                }
            }
        } 

        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            $id_report = sanitize_input($_GET["id"]);
            try {
                $reportsModel->deleteData2($id_report);
                Flash::set('success', 'Report data successfully deleted.');
                redirect(BASE_URL."reports/add_daily_offboard");
            } catch (PDOException $e) {
                Flash::set('error',  $e->getMessage());
                redirect(BASE_URL."reports/add_daily_offboard");
            }
        }

        if(isset($_GET['start_date'])){ 
            try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Filter tambahan
            $start_date = $_GET['start_date'] ?? '';
            
            $date = new DateTime($start_date);
            $yesterday = (clone $date)->modify('-1 day');
            $yesterdayStr = $yesterday->format('Y-m-d');
            $yesterday2 = (clone $date)->modify('-2 day');
            $yesterdayStr2 = $yesterday2->format('Y-m-d');
            $shift   = $_GET['shift'] ?? 'ALL';
            $check_shift = date("H:i"); 

            // Query
            $sql = "FROM daily_report_offboard r
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew";

            $params = [];
            
            // Filter shift
            if ($shift === 'DS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                $params[':start_date'] = $start_date . " 06:00:00";
                $params[':end_date']   = $start_date . " 18:00:00";
                $params[':crew'] = '%DS%';

            } elseif ($shift === 'NS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $params[':start_date'] = $start_date . " 18:00:00";
                    $params[':end_date']   = $start_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                } else { 
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $start_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';
                    
                }
            } elseif ($shift === 'ALL') {
                $check_shift = date("H:i");
                    $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                
                    if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $start_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                        $params[':start_date'] = $start_date . " 06:00:00";
                        $params[':end_date']   = $start_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    }else{
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $start_date . " 06:00:00";
                        $params[':crew'] = '%S%';
                    }
                
            } else {
                $sql .= " AND r.`start` = :start_date";
                $params[':start_date'] = $start_date . " 06:00:00";
            }

            $sql .= " ORDER BY r.`date` DESC";
            

            $query = "SELECT r.date, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $crewreport = end($data)['crew'];

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/daily2.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 7;

            foreach ($data as $item) {
                
                // Jika crew mengandung "NS"
                if (stripos($item['crew'], 'NS') !== false) {
                    $sheet->getStyle('A'.$row.':O'.$row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('C2C2C2'); // Warna abu-abu
                }
                $lineCount = substr_count($item['job_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['job_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);


                $sheet->setCellValue('A'.$row, html_entity_decode(date("j-M-y", strtotime($item['date']))));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['location']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['job_description']));
                
                // Aktifkan wrap text
                $sheet->getStyle('C'.$row)->getAlignment()->setWrapText(true);

                
                $statusMap = [
                    1 => 'In Progress',
                    2 => 'Complete',
                    3 => 'Continue'
                ];

                $jobStatusText = $statusMap[$item['job_status']] ?? 'Unknown';
                $sheet->setCellValue('D'.$row, $jobStatusText);

                // Warna berdasarkan status
                $colorMap = [
                    'In Progress' => 'FFFF00', // Kuning
                    'Complete'    => '00FF00', // Hijau
                    'Continue'    => 'FF0000'  // Merah
                ];

                if (isset($colorMap[$jobStatusText])) {
                    $sheet->getStyle('D'.$row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB($colorMap[$jobStatusText]);
                }

                $sheet->setCellValue('E'.$row, html_entity_decode($item['start']));
                $sheet->setCellValue('F'.$row, html_entity_decode($item['finish']));
                $durationSec = (int)$item['duration']; // pastikan integer
                $durationFormatted = gmdate("H:i", $durationSec); // konversi ke H:i
                $sheet->setCellValue('G'.$row, $durationFormatted);
                $sheet->setCellValue('H'.$row, html_entity_decode($item['crew']));
                // $sheet->setCellValue('M'.$row, html_entity_decode($item['tech1']));
                $sheet->setCellValue('I' . $row, html_entity_decode($item['tech1'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('N'.$row, html_entity_decode($item['tech2']));
                $sheet->setCellValue('J' . $row, html_entity_decode($item['tech2'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('O'.$row, html_entity_decode($item['tech3']));
                $sheet->setCellValue('K' . $row, html_entity_decode($item['tech3'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('P'.$row, html_entity_decode($item['tech4']));
                $sheet->setCellValue('L' . $row, html_entity_decode($item['tech4'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('Q'.$row, html_entity_decode($item['tech5']));
                $sheet->setCellValue('M' . $row, html_entity_decode($item['tech5'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('R'.$row, html_entity_decode($item['tech6']));
                $sheet->setCellValue('N' . $row, html_entity_decode($item['tech6'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('S'.$row, html_entity_decode($item['tech7']));
                $sheet->setCellValue('O' . $row, html_entity_decode($item['tech7'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $row++;
            }


            $date_shift = "";
            if($shift == 'DS'){
                $date_shift =  "'" . $start_date . " 06:00:00' AND '" . $start_date . " 18:00:00'";
            }elseif ($shift == 'NS'){
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            }else{
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            } 

            
            
            $status_manpower = $pdo->query("SELECT daily_manpower.*, employees.name FROM daily_manpower LEFT JOIN employees on daily_manpower.id_employee = employees.id WHERE daily_manpower.datetime  BETWEEN ". $date_shift ." AND status != ''")->fetchAll(PDO::FETCH_ASSOC);

            $sheet2 = $spreadsheet->getSheetByName('Manpower Info');
            $check_shift = date("H:i");
            $dateb1 = '';
            if ($check_shift >= "00:01" && $check_shift <= "06:00") {
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d', strtotime("-1 day"))));
            }else{
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d')));
            }

            $sheet2->setCellValue('B1', $dateb1);


            function firstWordFromName(
                string $fullName,
                array $forceSecondWords = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'M.'],
                array $forceThirdIfSecond = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'm.']
            ): string {
                $name = trim(preg_replace('/\s+/', ' ', $fullName));
                if ($name === '') {
                    return '';
                }

                $words = explode(' ', $name);
                $w1 = $words[0] ?? '';
                $w2 = $words[1] ?? '';
                $w3 = $words[2] ?? '';

                $len1 = mb_strlen($w1);
                $len2 = mb_strlen($w2);
                $len3 = mb_strlen($w3);

                $normalize = fn(string $w) => rtrim(mb_strtolower($w), '.');
                $w1IsForceSecond = in_array($normalize($w1), array_map($normalize, $forceSecondWords), true);
                $w2IsForceThird  = in_array($normalize($w2), array_map($normalize, $forceThirdIfSecond), true);

                if ($len1 === 1) {
                    if ($len2 > 0) {
                        if ($len2 === 1 && $len3 > 0) {
                            return $w3;
                        }
                        if ($w2IsForceThird && $len3 > 0) {
                            return $w3;
                        }
                        return $w2;
                    }
                    return $w1;
                }

                if ($len2 === 1 && $len3 > 0) {
                    return $w3;
                }

                if ($len1 > 1 && $len2 > 1 && $w1IsForceSecond) {
                    if ($w2IsForceThird && $len3 > 0) {
                        return $w3;
                    }
                    return $w2;
                }

                return $w1;
            }

            $tech_name = '';
            $tech_name2 = '';
            $tech_name3 = '';
            $onj = 0;
            $offj = 0;
            $il = 'B';
            $im = 'B';
            $is = 'B';
            $ic = 'B';
            $it = 'B';
            $ip = 'B';
            $ia = 'B';
            $in = 'B';
            $io = 'B';

            foreach ($status_manpower as $data) {
                if($data['status'] == '15'){
                    $tech_name = $tech_name . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '16'){
                    $tech_name2 = $tech_name2 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '519'){
                    $tech_name3 = $tech_name3 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '6'){
                    $sheet2->setCellValue('B4', html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }
                if($data['status'] == '20'){
                    $sheet2->setCellValue($il . '9', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $il++;
                }
                if($data['status'] == '21'){
                    $sheet2->setCellValue($im . '11', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $im++;
                }
                if($data['status'] == '22'){
                    $sheet2->setCellValue($is . '12', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $is++;
                }
                if($data['status'] == '23'){
                    $sheet2->setCellValue($ic . '13', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ic++;
                }
                if($data['status'] == '24'){
                    $sheet2->setCellValue($it . '14', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $it++;
                }
                if($data['status'] == '25'){
                    $sheet2->setCellValue($ip . '15', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ip++;
                }
                if($data['status'] == '26'){
                    $sheet2->setCellValue($ia . '16', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ia++;
                }
                if($data['status'] == '27'){
                    $sheet2->setCellValue($in . '17', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $in++;
                }
                if($data['status'] == '18'){
                    $sheet2->setCellValue($io . '18', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . " (Standby OB4)" );
                    $offj++;
                    $io++;
                }
            }
            $name_tech =  substr($tech_name, 0, -2) . " (GBC)\n";


            if($tech_name2 != ''){
                $name_tech = $name_tech . substr($tech_name2, 0, -2) . " (KL)\n";
            }
            if($tech_name3 != ''){
                $name_tech = $name_tech . substr($tech_name3, 0, -2) . " (Tera Shop)";
            }

            $sheet2->setCellValue('B3', $name_tech);
            $sheet2->setCellValue('B5', $onj);
            $sheet2->setCellValue('B19', $offj);
            $sheet2->setCellValue('A21', $crewreport);

            $lastRow = $row - 1; // baris terakhir data
            $range = 'A7:O' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);

            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Daily Activity Report Technology GBC Offboard Crew ' . $_SESSION['crew'] . ' On '.tgl_skrg_dt()->format('M d, Y').'.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;

        }

        $this->renderView('Reports/add_daily_offboard',
            [
                "menu" => $menu,
                "machines" => $machines,
                "locations" => $locations,
                "employees" => $employees,
                "reports" => $reports,
                "shift" => $shift,
                "date_shift" => $date_shift
            ]
        );
    }

    public function change_status() {
        $id_employee = $_POST['id_employee'] ?? null;
        $date        = $_POST['date'] ?? null;
        $date_man    = $_POST['date_man'] ?? null;
        $status      = $_POST['status'] ?? null;

        $reportsModel = $this->loadModel("Reports");


        if (!$id_employee || !$date || !$date_man || !$status) {
            exit("Data tidak lengkap");
        }else{
            $reports = $reportsModel->changeStatus($id_employee, $date, $date_man, $status); 
        }
    }

    public function server()
    {
        if (!is_logged_in()) {
            Flash::set('error', 'The Server page cannot be accessed. You must log in first.');
            redirect(BASE_URL."reports");
        }

        
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Jika ingin bind LIMIT, aktifkan emulate prepares
            // $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        // Ambil parameter dari DataTables
        $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
        $start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

        $start_date = $_POST['start_date'] ?? date('Y-m-d');
        $date = new DateTime($start_date);
        $yesterday = (clone $date)->modify('-1 day');
        $yesterdayStr = $yesterday->format('Y-m-d');
        $yesterday2 = (clone $date)->modify('-2 day');
        $yesterdayStr2 = $yesterday2->format('Y-m-d');
        $shift   = $_POST['shift'] ?? 'ALL';
        $check_shift = date("H:i"); 

        if ($length < 1 || $length > 100) $length = 10;

        // ORDER BY mapping
        $orderColumnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
        $orderDirRaw = strtolower($_POST['order'][0]['dir'] ?? 'asc');
        $orderDir = ($orderDirRaw === 'desc') ? 'DESC' : 'ASC';

        $orderableColumns = [
            0 => 'r.`start`',
            1 => 'm.number',
            2 => 'r.smu',
            3 => 'r.job_description',
            4 => 'l.location',
            5 => 'r.duration',
            6 => 'r.crew'
        ];
        $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'r.id_machine';

        // Base FROM
        $baseFrom = "FROM daily_report_onboard r 
            LEFT JOIN machines m ON r.id_machine = m.id 
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id 
            LEFT JOIN employees e2 ON r.technician2 = e2.id 
            LEFT JOIN employees e3 ON r.technician3 = e3.id 
            LEFT JOIN employees e4 ON r.technician4 = e4.id 
            LEFT JOIN employees e5 ON r.technician5 = e5.id 
            LEFT JOIN employees e6 ON r.technician6 = e6.id 
            LEFT JOIN employees e7 ON r.technician7 = e7.id 
            WHERE 1=1 AND r.crew LIKE :crew";
        $where = '';
        // Filter shift
        if ($shift === 'DS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $start_date . " 06:00:00";
            $params[':end_date']   = $start_date . " 18:00:00";
            $params[':crew'] = '%DS%';

        } elseif ($shift === 'NS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                $params[':start_date'] = $start_date . " 18:00:00";
                $params[':end_date']   = $start_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            } else { 
                $params[':start_date'] = $yesterdayStr . " 18:00:00";
                $params[':end_date']   = $start_date . " 06:00:00"; 
                $params[':crew'] = '%NS%';

            }
        } elseif ($shift === 'ALL') {
            $check_shift = date("H:i");
                $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            
                if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $start_date . " 18:00:00";
                    $params[':crew'] = '%S%';
                } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                    $params[':start_date'] = $start_date . " 06:00:00";
                    $params[':end_date']   = $start_date . " 23:59:00";
                    $params[':crew'] = '%S%';
                }else{
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $start_date . " 06:00:00";
                    $params[':crew'] = '%S%';
                }
            
        } else {
            $where .= " AND r.`start` = :start_date";
            $params[':start_date'] = $start_date . " 06:00:00";
        }



        // Hitung total tanpa filter
        $totalSql = "SELECT COUNT(*) FROM daily_report_onboard";
        $recordsTotal = (int)$pdo->query($totalSql)->fetchColumn();

        // Hitung total setelah filter
        $countSql = "SELECT COUNT(*) {$baseFrom} " . ($where ? $where : '');
        $stmtCount = $pdo->prepare($countSql);
        foreach ($params as $k => $v) {
            $stmtCount->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtCount->execute();
        $recordsFiltered = (int)$stmtCount->fetchColumn();

        // Ambil data page
        $selectSql = "SELECT
                r.id AS id_report,
                r.`date`,
                r.`start`,
                r.`finish`,
                m.number,
                m.model,
                m.sn,
                r.smu,
                r.job_description,
                l.location,
                r.job_status,
                r.duration,
                r.crew,
                e1.name AS tech1_name,
                e2.name AS tech2_name,
                e3.name AS tech3_name,
                e4.name AS tech4_name,
                e5.name AS tech5_name,
                e6.name AS tech6_name,
                e7.name AS tech7_name
                {$baseFrom} "
                . ($where ? $where . ' ' : '')
                . "ORDER BY {$orderColumn} {$orderDir} "
                . "LIMIT {$start}, {$length}";

        $stmtData = $pdo->prepare($selectSql);
        foreach ($params as $k => $v) {
            $stmtData->bindValue($k, $v, PDO::PARAM_STR);
        }

        $stmtData->execute();
        $rows = $stmtData->fetchAll(PDO::FETCH_ASSOC);
        $response = [
            "draw"            => $draw,
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $rows
        ];

        echo json_encode($response);

    } 
    
    public function server3()
    {
        if (!is_logged_in()) {
            Flash::set('error', 'The Server page cannot be accessed. You must log in first.');
            redirect(BASE_URL."reports");
        }

        
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Jika ingin bind LIMIT, aktifkan emulate prepares
            // $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        // Ambil parameter dari DataTables
        $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
        $start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

        $start_date = $_POST['start_date'] ?? date('Y-m-d');
        $date = new DateTime($start_date);
        $yesterday = (clone $date)->modify('-1 day');
        $yesterdayStr = $yesterday->format('Y-m-d');
        $yesterday2 = (clone $date)->modify('-2 day');
        $yesterdayStr2 = $yesterday2->format('Y-m-d');
        $shift   = $_POST['shift'] ?? 'ALL';
        $check_shift = date("H:i"); 

        if ($length < 1 || $length > 100) $length = 10;

        // ORDER BY mapping
        $orderColumnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
        $orderDirRaw = strtolower($_POST['order'][0]['dir'] ?? 'asc');
        $orderDir = ($orderDirRaw === 'desc') ? 'DESC' : 'ASC';

        $orderableColumns = [
            0 => 'r.`start`',
            1 => 'm.number',
            2 => 'r.smu',
            3 => 'r.job_description',
            4 => 'l.location',
            5 => 'r.duration',
            6 => 'r.crew'
        ];
        $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'r.id_machine';

        // Base FROM
        $baseFrom = "FROM daily_report_haulage r 
            LEFT JOIN machines m ON r.id_machine = m.id 
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id 
            LEFT JOIN employees e2 ON r.technician2 = e2.id 
            LEFT JOIN employees e3 ON r.technician3 = e3.id 
            LEFT JOIN employees e4 ON r.technician4 = e4.id 
            LEFT JOIN employees e5 ON r.technician5 = e5.id 
            LEFT JOIN employees e6 ON r.technician6 = e6.id 
            LEFT JOIN employees e7 ON r.technician7 = e7.id 
            WHERE 1=1 AND r.crew LIKE :crew";
        $where = '';
        // Filter shift
        if ($shift === 'DS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $start_date . " 06:00:00";
            $params[':end_date']   = $start_date . " 18:00:00";
            $params[':crew'] = '%DS%';

        } elseif ($shift === 'NS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                $params[':start_date'] = $start_date . " 18:00:00";
                $params[':end_date']   = $start_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            } else { 
                $params[':start_date'] = $yesterdayStr . " 18:00:00";
                $params[':end_date']   = $start_date . " 06:00:00"; 
                $params[':crew'] = '%NS%';

            }
        } elseif ($shift === 'ALL') {
            $check_shift = date("H:i");
                $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            
                if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $start_date . " 18:00:00";
                    $params[':crew'] = '%S%';
                } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                    $params[':start_date'] = $start_date . " 06:00:00";
                    $params[':end_date']   = $start_date . " 23:59:00";
                    $params[':crew'] = '%S%';
                }else{
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $start_date . " 06:00:00";
                    $params[':crew'] = '%S%';
                }
            
        } else {
            $where .= " AND r.`start` = :start_date";
            $params[':start_date'] = $start_date . " 06:00:00";
        }

        // Hitung total tanpa filter
        $totalSql = "SELECT COUNT(*) FROM daily_report_onboard";
        $recordsTotal = (int)$pdo->query($totalSql)->fetchColumn();

        // Hitung total setelah filter
        $countSql = "SELECT COUNT(*) {$baseFrom} " . ($where ? $where : '');
        $stmtCount = $pdo->prepare($countSql);
        foreach ($params as $k => $v) {
            $stmtCount->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtCount->execute();
        $recordsFiltered = (int)$stmtCount->fetchColumn();

        // Ambil data page
        $selectSql = "SELECT
                r.id AS id_report,
                r.`date`,
                r.`start`,
                r.`finish`,
                m.number,
                m.model,
                m.sn,
                r.smu,
                r.job_description,
                l.location,
                r.job_status,
                r.duration,
                r.crew,
                e1.name AS tech1_name,
                e2.name AS tech2_name,
                e3.name AS tech3_name,
                e4.name AS tech4_name,
                e5.name AS tech5_name,
                e6.name AS tech6_name,
                e7.name AS tech7_name
                {$baseFrom} "
                . ($where ? $where . ' ' : '')
                . "ORDER BY {$orderColumn} {$orderDir} "
                . "LIMIT {$start}, {$length}";

        $stmtData = $pdo->prepare($selectSql);
        foreach ($params as $k => $v) {
            $stmtData->bindValue($k, $v, PDO::PARAM_STR);
        }

        $stmtData->execute();
        $rows = $stmtData->fetchAll(PDO::FETCH_ASSOC);
        $response = [
            "draw"            => $draw,
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $rows
        ];

        echo json_encode($response);

    }

    public function server2()
    {
        if (!is_logged_in()) {
            Flash::set('error', 'The Server page cannot be accessed. You must log in first.');
            redirect(BASE_URL."reports");
        }

        
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Jika ingin bind LIMIT, aktifkan emulate prepares
            // $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        // Ambil parameter dari DataTables
        $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
        $start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

        $start_date = $_POST['start_date'] ?? date('Y-m-d');
        $date = new DateTime($start_date);
        $yesterday = (clone $date)->modify('-1 day');
        $yesterdayStr = $yesterday->format('Y-m-d');
        $yesterday2 = (clone $date)->modify('-2 day');
        $yesterdayStr2 = $yesterday2->format('Y-m-d');
        $shift   = $_POST['shift'] ?? 'ALL';
        $check_shift = date("H:i"); 

        if ($length < 1 || $length > 100) $length = 10;

        // ORDER BY mapping
        $orderColumnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
        $orderDirRaw = strtolower($_POST['order'][0]['dir'] ?? 'asc');
        $orderDir = ($orderDirRaw === 'desc') ? 'DESC' : 'ASC';

        $orderableColumns = [
            0 => 'r.`start`',
            1 => 'r.job_description',
            2 => 'l.location',
            3 => 'r.duration',
            4 => 'r.crew'
        ];
        $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'r.start';

        // Base FROM
        $baseFrom = "FROM daily_report_offboard r 
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id 
            LEFT JOIN employees e2 ON r.technician2 = e2.id 
            LEFT JOIN employees e3 ON r.technician3 = e3.id 
            LEFT JOIN employees e4 ON r.technician4 = e4.id 
            LEFT JOIN employees e5 ON r.technician5 = e5.id 
            LEFT JOIN employees e6 ON r.technician6 = e6.id 
            LEFT JOIN employees e7 ON r.technician7 = e7.id 
            WHERE 1=1 AND r.crew LIKE :crew";
        $where = '';
        $params = [];

        // Filter shift
        if ($shift === 'DS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $start_date . " 06:00:00";
            $params[':end_date']   = $start_date . " 18:00:00";
            $params[':crew'] = '%DS%';

        } elseif ($shift === 'NS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                $params[':start_date'] = $start_date . " 18:00:00";
                $params[':end_date']   = $start_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            } else { 
                $params[':start_date'] = $yesterdayStr . " 18:00:00";
                $params[':end_date']   = $start_date . " 06:00:00"; 
                $params[':crew'] = '%NS%';

            }
        } elseif ($shift === 'ALL') {
            $check_shift = date("H:i");
                $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            
                if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $start_date . " 18:00:00";
                    $params[':crew'] = '%S%';
                } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                    $params[':start_date'] = $start_date . " 06:00:00";
                    $params[':end_date']   = $start_date . " 23:59:00";
                    $params[':crew'] = '%S%';
                }else{
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $start_date . " 06:00:00";
                    $params[':crew'] = '%S%';
                }
            
        } else {
            $where .= " AND r.`start` = :start_date";
            $params[':start_date'] = $start_date . " 06:00:00";
        }

        // Hitung total tanpa filter
        $totalSql = "SELECT COUNT(*) FROM daily_report_offboard";
        $recordsTotal = (int)$pdo->query($totalSql)->fetchColumn();

        // Hitung total setelah filter
        $countSql = "SELECT COUNT(*) {$baseFrom} " . ($where ? $where : '');
        $stmtCount = $pdo->prepare($countSql);
        foreach ($params as $k => $v) {
            $stmtCount->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtCount->execute();
        $recordsFiltered = (int)$stmtCount->fetchColumn();

        // Ambil data page
        $selectSql = "SELECT
                r.id AS id_report,
                r.`date`,
                r.`start`,
                r.`finish`,
                r.job_description,
                l.location,
                r.job_status,
                r.duration,
                r.crew,
                e1.name AS tech1_name,
                e2.name AS tech2_name,
                e3.name AS tech3_name,
                e4.name AS tech4_name,
                e5.name AS tech5_name,
                e6.name AS tech6_name,
                e7.name AS tech7_name
                {$baseFrom} "
                . ($where ? $where . ' ' : '')
                . "ORDER BY {$orderColumn} {$orderDir} "
                . "LIMIT {$start}, {$length}";

        $stmtData = $pdo->prepare($selectSql);
        foreach ($params as $k => $v) {
            $stmtData->bindValue($k, $v, PDO::PARAM_STR);
        }

        $stmtData->execute();
        $rows = $stmtData->fetchAll(PDO::FETCH_ASSOC);
        $response = [
            "draw"            => $draw,
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $rows
        ];

        echo json_encode($response);

    } 
    
    public function server_onboard()
    {
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Jika ingin bind LIMIT, aktifkan emulate prepares
            // $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        // Ambil parameter dari DataTables
        $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
        $start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

        if ($length < 1 || $length > 100) $length = 10;

        // ORDER BY mapping
        $orderColumnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
        $orderDirRaw = strtolower($_POST['order'][0]['dir'] ?? 'asc');
        $orderDir = ($orderDirRaw === 'desc') ? 'DESC' : 'ASC';

        $orderableColumns = [
            0 => 'r.`start`',
            1 => 'm.number',
            2 => 'r.smu',
            3 => 'r.job_description',
            4 => 'l.location',
            5 => 'r.duration',
            6 => 'r.crew'
        ]; 
        $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'r.id_machine';

        // Filter tambahan
        $start_date = $_POST['start_date'] ?? '';
        
        $date = new DateTime($start_date);
        $yesterday = (clone $date)->modify('-1 day');
        $yesterdayStr = $yesterday->format('Y-m-d');
        $yesterday2 = (clone $date)->modify('-2 day');
        $yesterdayStr2 = $yesterday2->format('Y-m-d');
        $shift   = $_POST['shift'] ?? 'ALL';
        $check_shift = date("H:i"); 

        $end_date   = $_POST['end_date'] ?? '';
        $shift       = $_POST['crew'] ?? '';
        $machine       = $_POST['machine'] ?? '';
        $location       = $_POST['location'] ?? '';

        // Base FROM
        $baseFrom = "FROM daily_report_onboard r 
            LEFT JOIN machines m ON r.id_machine = m.id 
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id 
            LEFT JOIN employees e2 ON r.technician2 = e2.id 
            LEFT JOIN employees e3 ON r.technician3 = e3.id 
            LEFT JOIN employees e4 ON r.technician4 = e4.id 
            LEFT JOIN employees e5 ON r.technician5 = e5.id 
            LEFT JOIN employees e6 ON r.technician6 = e6.id 
            LEFT JOIN employees e7 ON r.technician7 = e7.id 
            WHERE 1=1 AND r.crew LIKE :crew";
        $where = '';
        $params = [];

        // Filter shift
        if ($shift === 'DS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $start_date . " 06:00:00";
            $params[':end_date']   = $end_date . " 18:00:00";
            $params[':crew'] = '%DS%';

        } elseif ($shift === 'NS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                $params[':start_date'] = $start_date . " 18:00:00";
                $params[':end_date']   = $end_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            } else { 
                $params[':start_date'] = $yesterdayStr . " 18:00:00";
                $params[':end_date']   = $end_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            }
        } elseif ($shift === 'ALL') {
            $check_shift = date("H:i");
                $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            
                if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59";
                    $params[':crew'] = '%S%';
                } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                    $params[':start_date'] = $start_date . " 06:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59";
                    $params[':crew'] = '%S%';
                }else{
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $end_date . " 06:00:00";
                    $params[':crew'] = '%S%';
                }
            
        } else {
            $where .= " AND r.`start` = :start_date";
            $params[':start_date'] = $start_date . " 06:00:00";
        }

        // Filter machine
        if ($machine != '') {
            $where .= " AND r.id_machine = :machine";
            $params[':machine'] = $machine;
        }
        // Filter machine
        if ($location != '') {
            $where .= " AND r.id_location = :location";
            $params[':location'] = $location;
        }

$search = $_POST['search']['value'] ?? '';

if ($search !== '') {
    $where .= " AND (
        m.number LIKE :search
        OR r.smu LIKE :search
        OR r.job_description LIKE :search
        OR l.location LIKE :search
        OR r.crew LIKE :search
    )";
    $params[':search'] = "%$search%";
}

        // Hitung total tanpa filter
        $totalSql = "SELECT COUNT(*) FROM daily_report_onboard";
        $recordsTotal = (int)$pdo->query($totalSql)->fetchColumn();

        // Hitung total setelah filter
        $countSql = "SELECT COUNT(*) {$baseFrom} " . ($where ? $where : '');
        $stmtCount = $pdo->prepare($countSql);
        foreach ($params as $k => $v) {
            $stmtCount->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtCount->execute();
        $recordsFiltered = (int)$stmtCount->fetchColumn();

        // Ambil data page
        $selectSql = "SELECT
                r.id AS id_report,
                r.`date`,
                r.`start`,
                r.`finish`,
                m.number,
                m.model,
                m.sn,
                r.smu,
                r.job_description,
                l.location,
                r.job_status,
                r.challenge,
                r.duration,
                r.crew,
                e1.name AS tech1_name,
                e2.name AS tech2_name,
                e3.name AS tech3_name,
                e4.name AS tech4_name,
                e5.name AS tech5_name,
                e6.name AS tech6_name,
                e7.name AS tech7_name
                {$baseFrom} "
                . ($where ? $where . ' ' : '')
                . "ORDER BY {$orderColumn} {$orderDir} "
                . "LIMIT {$start}, {$length}";

        $stmtData = $pdo->prepare($selectSql);
        foreach ($params as $k => $v) {
            $stmtData->bindValue($k, $v, PDO::PARAM_STR);
        }

        $stmtData->execute();
        $rows = $stmtData->fetchAll(PDO::FETCH_ASSOC);
        $response = [
            "draw"            => $draw,
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $rows
        ];

        echo json_encode($response);

    }

    public function server_haulage()
    {
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Jika ingin bind LIMIT, aktifkan emulate prepares
            // $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        // Ambil parameter dari DataTables
        $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
        $start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

        if ($length < 1 || $length > 100) $length = 10;

        // ORDER BY mapping
        $orderColumnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
        $orderDirRaw = strtolower($_POST['order'][0]['dir'] ?? 'asc');
        $orderDir = ($orderDirRaw === 'desc') ? 'DESC' : 'ASC';

        $orderableColumns = [
            0 => 'r.`start`',
            1 => 'm.number',
            2 => 'r.smu',
            3 => 'r.job_description',
            4 => 'l.location',
            5 => 'r.duration',
            6 => 'r.crew'
        ]; 
        $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'r.id_machine';

        // Filter tambahan
        $start_date = $_POST['start_date'] ?? '';
        
        $date = new DateTime($start_date);
        $yesterday = (clone $date)->modify('-1 day');
        $yesterdayStr = $yesterday->format('Y-m-d');
        $yesterday2 = (clone $date)->modify('-2 day');
        $yesterdayStr2 = $yesterday2->format('Y-m-d');
        $shift   = $_POST['shift'] ?? 'ALL';
        $check_shift = date("H:i"); 

        $end_date   = $_POST['end_date'] ?? '';
        $shift       = $_POST['crew'] ?? '';
        $machine       = $_POST['machine'] ?? '';
        $location       = $_POST['location'] ?? '';

        // Base FROM
        $baseFrom = "FROM daily_report_haulage r 
            LEFT JOIN machines m ON r.id_machine = m.id 
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id 
            LEFT JOIN employees e2 ON r.technician2 = e2.id 
            LEFT JOIN employees e3 ON r.technician3 = e3.id 
            LEFT JOIN employees e4 ON r.technician4 = e4.id 
            LEFT JOIN employees e5 ON r.technician5 = e5.id 
            LEFT JOIN employees e6 ON r.technician6 = e6.id 
            LEFT JOIN employees e7 ON r.technician7 = e7.id 
            WHERE 1=1 AND r.crew LIKE :crew";
        $where = '';
        $params = [];

        // Filter shift
        if ($shift === 'DS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $start_date . " 06:00:00";
            $params[':end_date']   = $end_date . " 18:00:00";
            $params[':crew'] = '%DS%';

        } elseif ($shift === 'NS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                $params[':start_date'] = $start_date . " 18:00:00";
                $params[':end_date']   = $end_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            } else { 
                $params[':start_date'] = $yesterdayStr . " 18:00:00";
                $params[':end_date']   = $end_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            }
        } elseif ($shift === 'ALL') {
            $check_shift = date("H:i");
                $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            
                if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59";
                    $params[':crew'] = '%S%';
                } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                    $params[':start_date'] = $start_date . " 06:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59";
                    $params[':crew'] = '%S%';
                }else{
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $end_date . " 06:00:00";
                    $params[':crew'] = '%S%';
                }
            
        } else {
            $where .= " AND r.`start` = :start_date";
            $params[':start_date'] = $start_date . " 06:00:00";
        }

        // Filter machine
        if ($machine != '') {
            $where .= " AND r.id_machine = :machine";
            $params[':machine'] = $machine;
        }
        // Filter machine
        if ($location != '') {
            $where .= " AND r.id_location = :location";
            $params[':location'] = $location;
        }
$search = $_POST['search']['value'] ?? '';

if ($search !== '') {
    $where .= " AND (
        m.number LIKE :search
        OR r.smu LIKE :search
        OR r.job_description LIKE :search
        OR l.location LIKE :search
        OR r.crew LIKE :search
    )";
    $params[':search'] = "%$search%";
}

        // Hitung total tanpa filter
        $totalSql = "SELECT COUNT(*) FROM daily_report_onboard";
        $recordsTotal = (int)$pdo->query($totalSql)->fetchColumn();

        // Hitung total setelah filter
        $countSql = "SELECT COUNT(*) {$baseFrom} " . ($where ? $where : '');
        $stmtCount = $pdo->prepare($countSql);
        foreach ($params as $k => $v) {
            $stmtCount->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtCount->execute();
        $recordsFiltered = (int)$stmtCount->fetchColumn();

        // Ambil data page
        $selectSql = "SELECT
                r.id AS id_report,
                r.`date`,
                r.`start`,
                r.`finish`,
                m.number,
                m.model,
                m.sn,
                r.smu,
                r.job_description,
                l.location,
                r.job_status,
                r.duration,
                r.crew,
                e1.name AS tech1_name,
                e2.name AS tech2_name,
                e3.name AS tech3_name,
                e4.name AS tech4_name,
                e5.name AS tech5_name,
                e6.name AS tech6_name,
                e7.name AS tech7_name
                {$baseFrom} "
                . ($where ? $where . ' ' : '')
                . "ORDER BY {$orderColumn} {$orderDir} "
                . "LIMIT {$start}, {$length}";

        $stmtData = $pdo->prepare($selectSql);
        foreach ($params as $k => $v) {
            $stmtData->bindValue($k, $v, PDO::PARAM_STR);
        }

        $stmtData->execute();
        $rows = $stmtData->fetchAll(PDO::FETCH_ASSOC);
        $response = [
            "draw"            => $draw,
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $rows
        ];

        echo json_encode($response);

    }

    public function server_offboard()
    {
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Jika ingin bind LIMIT, aktifkan emulate prepares
            // $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        // Ambil parameter dari DataTables
        $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
        $start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

        if ($length < 1 || $length > 100) $length = 10;

        // ORDER BY mapping
        $orderColumnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
        $orderDirRaw = strtolower($_POST['order'][0]['dir'] ?? 'asc');
        $orderDir = ($orderDirRaw === 'desc') ? 'DESC' : 'ASC';

        $orderableColumns = [
            0 => 'r.`date`',
            1 => 'r.id_location',
            2 => 'l.location',
            3 => 'r.job_description',
        ];  
        $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'r.date';

        // Filter tambahan
        $start_date = $_POST['start_date'] ?? '';
        
        $date = new DateTime($start_date);
        $yesterday = (clone $date)->modify('-1 day');
        $yesterdayStr = $yesterday->format('Y-m-d');
        $yesterday2 = (clone $date)->modify('-2 day');
        $yesterdayStr2 = $yesterday2->format('Y-m-d');
        $shift   = $_POST['crew'] ?? 'ALL';
        $check_shift = date("H:i"); 

        $end_date   = $_POST['end_date'] ?? '';
        $location       = $_POST['location'] ?? '';

        // Base FROM
        $baseFrom = "FROM daily_report_offboard r 
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id 
            LEFT JOIN employees e2 ON r.technician2 = e2.id 
            LEFT JOIN employees e3 ON r.technician3 = e3.id 
            LEFT JOIN employees e4 ON r.technician4 = e4.id 
            LEFT JOIN employees e5 ON r.technician5 = e5.id 
            LEFT JOIN employees e6 ON r.technician6 = e6.id 
            LEFT JOIN employees e7 ON r.technician7 = e7.id 
            WHERE 1=1 AND r.crew LIKE :crew";
        $where = '';
        $params = [];

        // Filter shift
        if ($shift === 'DS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $start_date . " 06:00:00";
            $params[':end_date']   = $end_date . " 18:00:00";
            $params[':crew'] = '%DS%';

        } elseif ($shift === 'NS') {
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                $params[':start_date'] = $start_date . " 18:00:00";
                $params[':end_date']   = $end_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            } else { 
                $params[':start_date'] = $yesterdayStr . " 18:00:00";
                $params[':end_date']   = $end_date . " 23:59:59"; 
                $params[':crew'] = '%NS%';

            }
        } elseif ($shift === 'ALL') {
            $check_shift = date("H:i");
            $where .= " AND r.`start` BETWEEN :start_date AND :end_date";
            
                if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59";
                    $params[':crew'] = '%S%';
                } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                    $params[':start_date'] = $start_date . " 06:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59";
                    $params[':crew'] = '%S%';
                }else{
                    $params[':start_date'] = $yesterdayStr . " 06:00:00";
                    $params[':end_date']   = $end_date . " 06:00:00";
                    $params[':crew'] = '%S%';
                }
            
        } else {
            $where .= " AND r.`start` = :start_date";
            $params[':start_date'] = $start_date . " 06:00:00";
        }
        
        // Filter location
        if ($location != '') {
            $where .= " AND r.id_location = :location";
            $params[':location'] = $location;
        }

$search = $_POST['search']['value'] ?? '';

if ($search !== '') {
    $where .= " AND (
        r.job_description LIKE :search
        OR l.location LIKE :search
        OR r.crew LIKE :search
    )";
    $params[':search'] = "%$search%";
}


        // Hitung total tanpa filter
        $totalSql = "SELECT COUNT(*) FROM daily_report_offboard";
        $recordsTotal = (int)$pdo->query($totalSql)->fetchColumn();

        // Hitung total setelah filter
        $countSql = "SELECT COUNT(*) {$baseFrom} " . ($where ? $where : '');
        $stmtCount = $pdo->prepare($countSql);
        foreach ($params as $k => $v) {
            $stmtCount->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtCount->execute();
        $recordsFiltered = (int)$stmtCount->fetchColumn();

        // Ambil data page
        $selectSql = "SELECT
                r.id AS id_report,
                r.`date`,
                r.`start`,
                r.`finish`,
                r.job_description,
                l.location,
                r.job_status,
                r.challenge,
                r.duration,
                r.crew,
                e1.name AS tech1_name,
                e2.name AS tech2_name,
                e3.name AS tech3_name,
                e4.name AS tech4_name,
                e5.name AS tech5_name,
                e6.name AS tech6_name,
                e7.name AS tech7_name
                {$baseFrom} "
                . ($where ? $where . ' ' : '')
                . "ORDER BY {$orderColumn} {$orderDir} "
                . "LIMIT {$start}, {$length}";

        $stmtData = $pdo->prepare($selectSql);
        foreach ($params as $k => $v) {
            $stmtData->bindValue($k, $v, PDO::PARAM_STR);
        }

        $stmtData->execute();
        $rows = $stmtData->fetchAll(PDO::FETCH_ASSOC);
        $response = [
            "draw"            => $draw,
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $rows
        ];

        echo json_encode($response);

    }

    public function export_onboard()
    {
        // Mulai output buffering supaya warning/notice tidak mengganggu pengiriman header download
        if (!ob_start()) {
            ob_clean();
            ob_start();
        }

        try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Ambil filter
            $start_date = $_GET['start_date'] ?? '';
        
            $date = new DateTime($start_date);
            $yesterday = (clone $date)->modify('-1 day');
            $yesterdayStr = $yesterday->format('Y-m-d');
            $yesterday2 = (clone $date)->modify('-2 day');
            $yesterdayStr2 = $yesterday2->format('Y-m-d');
            $shift   = $_GET['shift'] ?? 'ALL';
            $check_shift = date("H:i"); 

            $end_date   = $_GET['end_date'] ?? '';
            $shift       = $_GET['crew'] ?? '';
            $machine       = $_GET['machine'] ?? '';
            $location       = $_GET['location'] ?? '';

            // Query
            $sql = "FROM daily_report_onboard r
            LEFT JOIN machines m ON r.id_machine = m.id
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew";

            $params = [];
            
            // Filter shift
            if ($shift === 'DS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                $params[':start_date'] = $start_date . " 06:00:00";
                $params[':end_date']   = $end_date . " 18:00:00";
                $params[':crew'] = '%DS%';

            } elseif ($shift === 'NS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                    $params[':start_date'] = $start_date . " 18:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                } else { 
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                }
            } elseif ($shift === 'ALL') {
                $check_shift = date("H:i");
                    $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                    if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $end_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                        $params[':start_date'] = $start_date . " 06:00:00";
                        $params[':end_date']   = $end_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    }else{
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $end_date . " 06:00:00";
                        $params[':crew'] = '%S%';
                    }
                
            } else {
                $sql .= " AND r.`start` = :start_date";
                $params[':start_date'] = $start_date . " 06:00:00";
            }

             // Filter machine
            if ($machine != '') {
                $sql .= " AND r.id_machine = :machine";
                $params[':machine'] = $machine;
            }
            // Filter machine
            if ($location != '') {
                $sql .= " AND r.id_location = :location";
                $params[':location'] = $location;
            }

            
            $sql .= " ORDER BY r.date ASC, r.start ASC";


            $query = "SELECT r.date, m.number, m.model, m.sn, r.smu, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Hindari warning ketika hasil query kosong (warning bisa membuat header download gagal terkirim)
            $lastRowData = !empty($data) ? end($data) : null;
            $crewreport = is_array($lastRowData) ? ($lastRowData['crew'] ?? '') : '';
            reset($data);

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/daily.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 7;

            foreach ($data as $item) {
                
                // Jika crew mengandung "NS"
                if (stripos($item['crew'], 'NS') !== false) {
                    $sheet->getStyle('A'.$row.':S'.$row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('C2C2C2'); // Warna abu-abu
                }
                $lineCount = substr_count($item['job_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['job_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);


                $sheet->setCellValue('A'.$row, html_entity_decode(date("j-M-y", strtotime($item['date']))));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['number']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['model']));
                $sheet->setCellValue('D'.$row, html_entity_decode($item['sn']));
                $sheet->setCellValue('E'.$row, html_entity_decode($item['smu']));
                $sheet->setCellValue('F'.$row, html_entity_decode($item['job_description']));
                
                // Aktifkan wrap text
                $sheet->getStyle('F'.$row)->getAlignment()->setWrapText(true);

                $sheet->setCellValue('G'.$row, html_entity_decode($item['location']));
                
                $statusMap = [
                    1 => 'In Progress',
                    2 => 'Complete',
                    3 => 'Continue'
                ];

                $jobStatusText = $statusMap[$item['job_status']] ?? 'Unknown';
                $sheet->setCellValue('H'.$row, $jobStatusText);

                // Warna berdasarkan status
                $colorMap = [
                    'In Progress' => 'FFFF00', // Kuning
                    'Complete'    => '00FF00', // Hijau
                    'Continue'    => 'FF0000'  // Merah
                ];

                if (isset($colorMap[$jobStatusText])) {
                    $sheet->getStyle('H'.$row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB($colorMap[$jobStatusText]);
                }

                $sheet->setCellValue('I'.$row, html_entity_decode($item['start']));
                $sheet->setCellValue('J'.$row, html_entity_decode($item['finish']));
                $durationSec = (int)$item['duration']; // pastikan integer
                $durationFormatted = gmdate("H:i", $durationSec); // konversi ke H:i
                $sheet->setCellValue('K'.$row, $durationFormatted);
                $sheet->setCellValue('L'.$row, html_entity_decode($item['crew']));
                // $sheet->setCellValue('M'.$row, html_entity_decode($item['tech1']));
                $sheet->setCellValue('M' . $row, html_entity_decode($item['tech1'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('N'.$row, html_entity_decode($item['tech2']));
                $sheet->setCellValue('N' . $row, html_entity_decode($item['tech2'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('O'.$row, html_entity_decode($item['tech3']));
                $sheet->setCellValue('O' . $row, html_entity_decode($item['tech3'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('P'.$row, html_entity_decode($item['tech4']));
                $sheet->setCellValue('P' . $row, html_entity_decode($item['tech4'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('Q'.$row, html_entity_decode($item['tech5']));
                $sheet->setCellValue('Q' . $row, html_entity_decode($item['tech5'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('R'.$row, html_entity_decode($item['tech6']));
                $sheet->setCellValue('R' . $row, html_entity_decode($item['tech6'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('S'.$row, html_entity_decode($item['tech7']));
                $sheet->setCellValue('S' . $row, html_entity_decode($item['tech7'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $row++;

            }


            $date_shift = "";
            if($shift == 'DS'){
                $date_shift =  "'" . $start_date . " 06:00:00' AND '" . $start_date . " 18:00:00'";
            }elseif ($shift == 'NS'){
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            }else{
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            } 

            
            
            $status_manpower = $pdo->query("SELECT daily_manpower.*, employees.name FROM daily_manpower LEFT JOIN employees on daily_manpower.id_employee = employees.id WHERE daily_manpower.datetime  BETWEEN ". $date_shift ." AND status != ''")->fetchAll(PDO::FETCH_ASSOC);


            $sheet2 = $spreadsheet->getSheetByName('Manpower Info');

            $check_shift = date("H:i");
            $dateb1 = '';
            if ($check_shift >= "00:01" && $check_shift <= "06:00") {
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d', strtotime("-1 day"))));
            }else{
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d')));
            }
            $sheet2->setCellValue('B1', $dateb1);


            function firstWordFromName(
                string $fullName,
                array $forceSecondWords = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'M.'],
                array $forceThirdIfSecond = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'm.']
            ): string {
                $name = trim(preg_replace('/\s+/', ' ', $fullName));
                if ($name === '') {
                    return '';
                }

                $words = explode(' ', $name);
                $w1 = $words[0] ?? '';
                $w2 = $words[1] ?? '';
                $w3 = $words[2] ?? '';

                $len1 = mb_strlen($w1);
                $len2 = mb_strlen($w2);
                $len3 = mb_strlen($w3);

                $normalize = fn(string $w) => rtrim(mb_strtolower($w), '.');
                $w1IsForceSecond = in_array($normalize($w1), array_map($normalize, $forceSecondWords), true);
                $w2IsForceThird  = in_array($normalize($w2), array_map($normalize, $forceThirdIfSecond), true);

                if ($len1 === 1) {
                    if ($len2 > 0) {
                        if ($len2 === 1 && $len3 > 0) {
                            return $w3;
                        }
                        if ($w2IsForceThird && $len3 > 0) {
                            return $w3;
                        }
                        return $w2;
                    }
                    return $w1;
                }

                if ($len2 === 1 && $len3 > 0) {
                    return $w3;
                }

                if ($len1 > 1 && $len2 > 1 && $w1IsForceSecond) {
                    if ($w2IsForceThird && $len3 > 0) {
                        return $w3;
                    }
                    return $w2;
                }

                return $w1;
            }

            $tech_name = '';
            $tech_name2 = '';
            $tech_name3 = '';
            $onj = 0;
            $offj = 0;
            $il = 'B';
            $im = 'B';
            $is = 'B';
            $ic = 'B';
            $it = 'B';
            $ip = 'B';
            $ia = 'B';
            $in = 'B';
            $io = 'B';

            foreach ($status_manpower as $data) {
                if($data['status'] == '1'){
                    $tech_name = $tech_name . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '2'){
                    $tech_name2 = $tech_name2 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '5'){
                    $tech_name3 = $tech_name3 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '6'){
                    $sheet2->setCellValue('B4', html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }
                if($data['status'] == '7'){
                    $sheet2->setCellValue($il . '9', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $il++;
                }
                if($data['status'] == '8'){
                    $sheet2->setCellValue($im . '11', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $im++;
                }
                if($data['status'] == '9'){
                    $sheet2->setCellValue($is . '12', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $is++;
                }
                if($data['status'] == '10'){
                    $sheet2->setCellValue($ic . '13', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ic++;
                }
                if($data['status'] == '11'){
                    $sheet2->setCellValue($it . '14', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $it++;
                }
                if($data['status'] == '12'){
                    $sheet2->setCellValue($ip . '15', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ip++;
                }
                if($data['status'] == '13'){
                    $sheet2->setCellValue($ia . '16', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ia++;
                }
                if($data['status'] == '14'){
                    $sheet2->setCellValue($in . '17', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $in++;
                }
                if($data['status'] == '4'){
                    $sheet2->setCellValue($io . '18', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . " (Standby OB4)" );
                    $offj++;
                    $io++;
                }
            }
            $name_tech =  substr($tech_name, 0, -2) . "GBC)\n" . substr($tech_name2, 0, -2) . " (KL)\n";


            if($tech_name3 != ''){
                $name_tech = $name_tech . substr($tech_name3, 0, -2) . " (Tera Shop)";
            }

            $sheet2->setCellValue('B3', $name_tech);
            $sheet2->setCellValue('B5', $onj);
            $sheet2->setCellValue('B19', $offj);
            $sheet2->setCellValue('A21', $crewreport);

            $lastRow = $row - 1; // baris terakhir data
            $range = 'A7:S' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);

            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Daily Activity Report Technology GBC Onboard Crew ' . $_SESSION['crew'] . ' On '.tgl_skrg_dt()->format('M d, Y').'.xlsx"');

            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
    }

    public function export_om()
    {
        try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Default: date1 = hari ini, date2 = hari ini
            $date1 = date('Y-m-d'). " 06:00:00";;
            $date2 = date('Y-m-d'). " 18:00:00";;

            // Jika jam sekarang antara 00:01 - 06:00 → date1 = kemarin, date2 = hari ini
            if (date('H') >= 0 && date('H') < 6) {
                $date1 = date('Y-m-d', strtotime('-1 day')). " 18:00:00"; ;
                $date2 = date('Y-m-d'). " 06:00:00";;
		
            }

            $dt = tgl_skrg_dt();
					 

            // Query
            $sql = "FROM daily_report_onboard r
            LEFT JOIN machines m ON r.id_machine = m.id
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew AND r.start BETWEEN :date1 AND :date2";

            $params = [];
            $params[':crew'] = '%' . $_SESSION['crew'] . '%';
            $params[':date1'] = $date1;
            $params[':date2'] = $date2;

            
            $query = "SELECT r.date, m.number, m.model, m.sn, r.smu, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            

            // Query
            $sql2 = "FROM daily_report_haulage r
            LEFT JOIN machines m ON r.id_machine = m.id
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew AND r.start BETWEEN :date1 AND :date2";

            $params2 = [];
            $params2[':crew'] = '%' . $_SESSION['crew'] . '%';
            $params2[':date1'] = $date1;
            $params2[':date2'] = $date2;
            
            $query2 = "SELECT r.date, m.number, m.model, m.sn, r.smu, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql2;
            $stmt2 = $pdo->prepare($query2);
            $stmt2->execute($params2);
            $data2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

             // Query
            $sql3 = "FROM daily_report_offboard r
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew AND r.start BETWEEN :date1 AND :date2";

            $params3 = [];
            $params3[':crew'] = '%' . $_SESSION['crew'] . '%';
            $params3[':date1'] = $date1;
            $params3[':date2'] = $date2;
            
            $query3 = "SELECT r.date, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql3;
            $stmt3 = $pdo->prepare($query3);
            $stmt3->execute($params3);
            $data3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);

             
            $query4 = " SELECT r.* 
                        FROM handover r 
                        WHERE type = 1 
                            AND no_panel <> 'All Unit'";

            $stmt4 = $pdo->prepare($query4);
            $stmt4->execute(); // <-- run the query
            $data4 = $stmt4->fetchAll(PDO::FETCH_ASSOC);

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/om.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            function firstWordFromName(
                string $fullName,
                array $forceSecondWords = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'M.'],
                array $forceThirdIfSecond = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'm.']
                ): string {
                    $name = trim(preg_replace('/\s+/', ' ', $fullName));
                    if ($name === '') {
                        return '';
                }

                $words = explode(' ', $name);
                $w1 = $words[0] ?? '';
                $w2 = $words[1] ?? '';
                $w3 = $words[2] ?? '';

                $len1 = mb_strlen($w1);
                $len2 = mb_strlen($w2);
                $len3 = mb_strlen($w3);

                $normalize = fn(string $w) => rtrim(mb_strtolower($w), '.');
                $w1IsForceSecond = in_array($normalize($w1), array_map($normalize, $forceSecondWords), true);
                $w2IsForceThird  = in_array($normalize($w2), array_map($normalize, $forceThirdIfSecond), true);

                if ($len1 === 1) {
                    if ($len2 > 0) {
                        if ($len2 === 1 && $len3 > 0) {
                            return $w3;
                        }
                        if ($w2IsForceThird && $len3 > 0) {
                            return $w3;
                        }
                        return $w2;
                    }
                    return $w1;
                }

                if ($len2 === 1 && $len3 > 0) {
                    return $w3;
                }

                if ($len1 > 1 && $len2 > 1 && $w1IsForceSecond) {
                    if ($w2IsForceThird && $len3 > 0) {
                        return $w3;
                    }
                    return $w2;
                }

                return $w1;
            }


            // Isi data
            $row = 8;
            $search = "Daily check command";
            $crew = '';

            if (date('H') >= 6 && date('H') < 18) {
                $crew = 'Day';
            } else{
                $crew = 'Night';
            }

            $d6 = '';
            $f6 = '';
            $i6 = '';
            $l6 = '';
            $j6 = "Daily check Command system & onboard function test. Test operating at RTA ok";

            $search2 = "Daily check Fleet";
            $d7 = '';
            $f7 = '';
            $i7 = '';
            $l7 = '';
            $j7 = "Daily check Fleet system & onboard function test. Test communication & ranging by controller Ok";
            $normalize = function ($w) {
                $w = preg_replace('/^\p{P}+|\p{P}+$/u', '', $w);
                return function_exists('mb_strtolower') ? mb_strtolower($w, 'UTF-8') : strtolower($w);
            };

            foreach ($data as $item) {

                $job_desc   = $item['job_description']; // assume this contains a string

                // Split into words
                $searchWords = explode(" ", $search);
                $dataWords   = explode(" ", $job_desc);

                // Take first 3 words
                $searchFirst3 = implode(" ", array_slice($searchWords, 0, 3));
                $dataFirst3   = implode(" ", array_slice($dataWords, 0, 3));


                $job_desc2   = $item['job_description']; // assume this contains a string
                // Split into words
                $searchWords2 = explode(" ", $search2);
                $dataWords2   = explode(" ", $job_desc2);

                // Take first 3 words
                $searchFirst32 = implode(" ", array_slice($searchWords2, 0, 3));
                $dataFirst32   = implode(" ", array_slice($dataWords2, 0, 3));

                // Compare
                if (strcasecmp($searchFirst3, $dataFirst3) === 0) {
                    $d6 .= $item['number'] . ', ';
                    $f6 = $item['model'];
                    $i6 = $item['location'];

                    $techs = [
                        $item['tech1'] ?? null,
                        $item['tech2'] ?? null,
                        $item['tech3'] ?? null,
                        $item['tech4'] ?? null,
                        $item['tech5'] ?? null,
                        $item['tech6'] ?? null,
                        $item['tech7'] ?? null,
                    ];

                    // filter hanya yang ada isinya
                    $filledTechs = array_filter($techs, function($val) {
                        return !empty($val);
                    });

                    // ambil kata pertama dari setiap nama dengan fungsi buatanmu
                    $firstWords = array_map(function($val) {
                        return firstWordFromName($val);
                    }, $filledTechs);

                    // gabungkan dengan koma
                    $techNames = implode(', ', $firstWords);

                    // hitung jumlah teknisi
                    $count_tech = count($filledTechs);
                   
                    $k6 = $count_tech;
                    $l6 = $techNames;

                } elseif(strcasecmp($searchFirst32, $dataFirst32) === 0){
                    $d7 .= $item['number'] . ', ';
                    $f7 = $item['model'];
                    $i7 = $item['location'];

                    $techs2 = [
                        $item['tech1'] ?? null,
                        $item['tech2'] ?? null,
                        $item['tech3'] ?? null,
                        $item['tech4'] ?? null,
                        $item['tech5'] ?? null,
                        $item['tech6'] ?? null,
                        $item['tech7'] ?? null,
                    ];
                    // filter hanya yang ada isinya
                    $filledTechs2 = array_filter($techs2, function($val) {
                        return !empty($val);
                    });
                    // ambil kata pertama dari setiap nama dengan fungsi buatanmu
                    $firstWords2 = array_map(function($val) {
                        return firstWordFromName($val);
                    }, $filledTechs2);
                    // gabungkan dengan koma
                    $techNames2 = implode(', ', $firstWords2);
                    // hitung jumlah teknisi
                    $count_tech2 = count($filledTechs2);
                    $k7 = $count_tech2;
                    $l7 = $techNames2;

                } else {
                    $lineCount = substr_count($item['job_description'], "\n") + 1;
                    if ($lineCount == 1) {
                       //$lineCount = ceil(strlen($item['job_description']) / 25);
			$lineCount = substr_count($item['job_description'], "\n") + 1;
                    }
                    // Set tinggi baris
                    $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);
                    
                    $sheet->setCellValue('B'.$row, $dt->format('Y-m-d'));
                    $sheet->setCellValue('C'.$row, html_entity_decode($crew));
                    $sheet->setCellValue('D'.$row, html_entity_decode($item['number']));
                    if (stripos($item['job_description'], 'PM') !== false) {
                        $sheet->setCellValue('E'.$row, 'PM'); 
                    } else {
                        $sheet->setCellValue('E'.$row, 'BD'); 
                    }
                    $sheet->setCellValue('F'.$row, html_entity_decode($item['model']));
                    $sheet->setCellValue('G'.$row, html_entity_decode($firstLine = strtok($item['job_description'], "\n")));
                    switch ($item['job_status']) {
                        case 2:
                            $sheet->setCellValue('H'.$row, 'OK');
                            break;
                        case 3:
                            $sheet->setCellValue('H'.$row, 'CONT');
                            break;
                        default:
                            $sheet->setCellValue('H'.$row, 'OK');
                            break;
                    }
                    $sheet->setCellValue('I'.$row, html_entity_decode($item['location']));

                    $techs3 = [
                        $item['tech1'] ?? null,
                        $item['tech2'] ?? null,
                        $item['tech3'] ?? null,
                        $item['tech4'] ?? null,
                        $item['tech5'] ?? null,
                        $item['tech6'] ?? null,
                        $item['tech7'] ?? null,
                    ];

                    // filter hanya yang ada isinya
                    $filledTechs3 = array_filter($techs3, function($val) {
                        return !empty($val);
                    });

                    // ambil kata pertama dari setiap nama dengan fungsi buatanmu
                    $firstWords3 = array_map(function($val) {
                        return firstWordFromName($val);
                    }, $filledTechs3);

                    // gabungkan dengan koma
                    $techNames3 = implode(', ', $firstWords3);

                    // hitung jumlah teknisi
                    $count_tech3 = count($filledTechs3);
                   
                    $sheet->setCellValue('J'.$row, html_entity_decode($item['job_description']));
                    $sheet->setCellValue('K'.$row, $count_tech3);
                    $sheet->setCellValue('L'.$row, $techNames3);
                    $row++;
                }
            }

            if($d6 != ''){
                $sheet->setCellValue('B6', $dt->format('Y-m-d'));
                $sheet->setCellValue('C6', html_entity_decode($crew));
                $sheet->setCellValue('D6', html_entity_decode($d6));
                $sheet->setCellValue('E6', 'BD');
                $sheet->setCellValue('F6', html_entity_decode($f6));
                $sheet->setCellValue('G6', $search);
                $sheet->setCellValue('H6', 'OK');
                $sheet->setCellValue('I6', html_entity_decode($i6));
                $sheet->setCellValue('J6', html_entity_decode($j6));
                $sheet->setCellValue('K6', html_entity_decode($k6));
                $sheet->setCellValue('L6', html_entity_decode($l6));

		$lineCount2 = substr_count($d6, ",") + 1;
                $sheet->getRowDimension(6)->setRowHeight($lineCount2 * 20);
            }

            if($d7 != ''){
                // Fleet
                $sheet->setCellValue('B7', $dt->format('Y-m-d'));
                $sheet->setCellValue('C7', html_entity_decode($crew));
                $sheet->setCellValue('D7', html_entity_decode($d7));
                $sheet->setCellValue('E7', 'BD');
                $sheet->setCellValue('F7', html_entity_decode($f7));
                $sheet->setCellValue('G7', $search2);
                $sheet->setCellValue('H7', 'OK');
                $sheet->setCellValue('I7', html_entity_decode($i7));
                $sheet->setCellValue('J7', html_entity_decode($j7));
                $sheet->setCellValue('K7', html_entity_decode($k7));
                $sheet->setCellValue('L7', html_entity_decode($l7));
		$lineCount3 = substr_count($d7, ",") + 1;
                $sheet->getRowDimension(7)->setRowHeight($lineCount3 * 20);
            }

            // Isi data

            $row2 = $row;
            $row3 = $row+1;

            $search3 = "Daily check MINETEC";
            $dhaul = '';
            $fhaul = '';
            $ihaul = '';
            $jhaul = "Daily check MINETEC component ( MN,VPC,PDPU, PLE, WAP )";
            $khaul = '';
            $lhaul = '';

            foreach ($data2 as $item) {

                $job_desc3   = $item['job_description']; // assume this contains a string

                // Split into words
                $searchWords3 = explode(" ", $search3);
                $dataWords3   = explode(" ", $job_desc3);

                // Take first 3 words
                $searchFirst33 = implode(" ", array_slice($searchWords3, 0, 3));
                $dataFirst33   = implode(" ", array_slice($dataWords3, 0, 3));

                // Compare
                if (strcasecmp($searchFirst33, $dataFirst33) === 0) {
                $dhaul .= $item['number'] . ', ';
                $fhaul = $item['model'];
                $ihaul = $item['location'];

                    $techs4 = [
                        $item['tech1'] ?? null,
                        $item['tech2'] ?? null,
                        $item['tech3'] ?? null,
                        $item['tech4'] ?? null,
                        $item['tech5'] ?? null,
                        $item['tech6'] ?? null,
                        $item['tech7'] ?? null,
                    ];

                    // filter hanya yang ada isinya
                    $filledTechs4 = array_filter($techs4, function($val) {
                        return !empty($val);
                    });

                    // ambil kata pertama dari setiap nama dengan fungsi buatanmu
                    $firstWords4 = array_map(function($val) {
                        return firstWordFromName($val);
                    }, $filledTechs4);

                    // gabungkan dengan koma
                    $techNames4 = implode(', ', $firstWords4);

                    // hitung jumlah teknisi
                    $count_tech4 = count($filledTechs4);
                   
                    $khaul = $count_tech4;
                    $lhaul = $techNames4;

                } else {
                    $lineCount = substr_count($item['job_description'], "\n") + 1;
                    if ($lineCount == 1) {
                        $lineCount = ceil(strlen($item['job_description']) / 30);
                    }
                    // Set tinggi baris
                    $sheet->getRowDimension($row3)->setRowHeight($lineCount * 25);

                    $sheet->setCellValue('B'.$row3, date('Y-m-D'));
                    $sheet->setCellValue('C'.$row3, html_entity_decode($crew));
                    $sheet->setCellValue('D'.$row3, html_entity_decode($item['number']));
                    $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);
                    if (stripos($item['job_description'], 'PM') !== false) {
                        $sheet->setCellValue('E'.$row3, 'PM'); 
                    } else {
                        $sheet->setCellValue('E'.$row3, 'BD'); 
                    }
                    $sheet->setCellValue('F'.$row3, html_entity_decode($item['model']));
                    $sheet->setCellValue('G'.$row3, html_entity_decode($firstLine = strtok($item['job_description'], "\n")));
                    switch ($item['job_status']) {
                        case 2:
                            $sheet->setCellValue('H'.$row3, 'OK');
                            break;
                        case 3:
                            $sheet->setCellValue('H'.$row3, 'CONT');
                            break;
                        default:
                            $sheet->setCellValue('H'.$row3, 'OK');
                            break;
                    }

                    $sheet->setCellValue('I'.$row3, html_entity_decode($item['location']));
                    $sheet->setCellValue('J'.$row3, html_entity_decode($item['job_description']));

                    $techs5 = [
                        $item['tech1'] ?? null,
                        $item['tech2'] ?? null,
                        $item['tech3'] ?? null,
                        $item['tech4'] ?? null,
                        $item['tech5'] ?? null,
                        $item['tech6'] ?? null,
                        $item['tech7'] ?? null,
                    ];

                    // filter hanya yang ada isinya
                    $filledTechs5 = array_filter($techs5, function($val) {
                        return !empty($val);
                    });

                    // ambil kata pertama dari setiap nama dengan fungsi buatanmu
                    $firstWords5 = array_map(function($val) {
                        return firstWordFromName($val);
                    }, $filledTechs5);

                    // gabungkan dengan koma
                    $techNames5 = implode(', ', $firstWords5);

                    // hitung jumlah teknisi
                    $count_tech5 = count($filledTechs5);
                   
                    $sheet->setCellValue('K'.$row3, $count_tech5);
                    $sheet->setCellValue('L'.$row3, $techNames5);

                    $row3++;
                }
            }

            if($dhaul != ''){
                $sheet->setCellValue('B'.$row2, $dt->format('Y-m-d'));
                $sheet->setCellValue('C'.$row2, html_entity_decode($crew));
                $sheet->setCellValue('D'.$row2, html_entity_decode($dhaul));
                $sheet->setCellValue('E'.$row2, 'BD');
                $sheet->setCellValue('F'.$row2, html_entity_decode($fhaul));
                $sheet->setCellValue('G'.$row2, $search3);
                $sheet->setCellValue('H'.$row2, 'OK');
                $sheet->setCellValue('I'.$row2, html_entity_decode($ihaul));
                $sheet->setCellValue('J'.$row2, html_entity_decode($jhaul));
                $sheet->setCellValue('K'.$row2, html_entity_decode($khaul));
                $sheet->setCellValue('L'.$row2, html_entity_decode($lhaul));
		
		$lineCount4 = substr_count($dhaul, ",") + 1;
                $sheet->getRowDimension($row2)->setRowHeight($lineCount4 * 20);
            }
            // Isi data

            $row4 = $row3;

            foreach ($data3 as $item) {
                $lineCount = substr_count($item['job_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['job_description']) / 30);
                }
                $sheet->getRowDimension($row4)->setRowHeight($lineCount * 25);


                $sheet->setCellValue('B'.$row4, $dt->format('Y-m-d'));
                $sheet->setCellValue('C'.$row4, html_entity_decode($crew));
                $sheet->setCellValue('D'.$row4, html_entity_decode($item['location']));
                $sheet->getRowDimension($row4)->setRowHeight($lineCount * 25);
                if (stripos($item['job_description'], 'PM') !== false) {
                    $sheet->setCellValue('E'.$row4, 'PM');
                } else {
                    $sheet->setCellValue('E'.$row4, 'BD');
                }
                
                $sheet->setCellValue('F'.$row4, '-');
                $sheet->setCellValue('G'.$row4, html_entity_decode($firstLine = strtok($item['job_description'], "\n")));
                switch ($item['job_status']) {
                        case 2:
                            $sheet->setCellValue('H'.$row4, 'OK');
                            break;
                        case 3:
                            $sheet->setCellValue('H'.$row4, 'CONT');
                            break;
                        default:
                            $sheet->setCellValue('H'.$row4, 'OK');
                            break;
                    }

                $location = trim(html_entity_decode($item['location']));
                $parts = explode(" ", $location);
                $firstWord = $parts[0] ?? ''; // kata depan

                $sheet->setCellValue('I'.$row4, $firstWord);
                $sheet->setCellValue('J'.$row4, html_entity_decode($item['job_description']));


                $techs6 = [
                        $item['tech1'] ?? null,
                        $item['tech2'] ?? null,
                        $item['tech3'] ?? null,
                        $item['tech4'] ?? null,
                        $item['tech5'] ?? null,
                        $item['tech6'] ?? null,
                        $item['tech7'] ?? null,
                    ];

                    // filter hanya yang ada isinya
                    $filledTechs6 = array_filter($techs6, function($val) {
                        return !empty($val);
                    });

                    // ambil kata pertama dari setiap nama dengan fungsi buatanmu
                    $firstWords6 = array_map(function($val) {
                        return firstWordFromName($val);
                    }, $filledTechs6);

                    // gabungkan dengan koma
                    $techNames6 = implode(', ', $firstWords6);

                    // hitung jumlah teknisi
                    $count_tech6 = count($filledTechs6);
                   
                    $sheet->setCellValue('K'.$row4, $count_tech6);
                    $sheet->setCellValue('L'.$row4, $techNames6);
                    
                $row4++;
            }

            $row5 = 23;
            $no = 1;

            foreach ($data4 as $item) {
                $lineCount = substr_count($item['task_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['task_description']) / 30);
                }
                $sheet->getRowDimension($row5)->setRowHeight($lineCount * 25);

                $sheet->setCellValue('B'.$row5, $dt->format('Y-m-d'));

                $sheet->setCellValue('C'.$row5, html_entity_decode($no));
                $sheet->setCellValue('D'.$row5, html_entity_decode($item['location']));

                $sheet->setCellValue('E'.$row5, '-');
                $sheet->setCellValue('F'.$row5, html_entity_decode($item['no_panel']));
                
                $sheet->setCellValue('G'.$row5, html_entity_decode($item['task_description']));

                $sheet->setCellValue('H'.$row5, 'CONT');
                
                $location = trim(html_entity_decode($item['location']));
                $parts = explode(" ", $location);
                $firstWord = $parts[0] ?? ''; // kata depan
                $sheet->setCellValue('I'.$row5, $firstWord);
                $sheet->setCellValue('J'.$row5, html_entity_decode($item['task_description']));
                $no++;
                $row5++;
            }


            // Jumlah Manpower
            $statusList = "1,2,3,4,5,15,16,17,18,19,28,29,30,31,32";

            $now = new DateTime();
            $currentTime = $now->format('H:i:s');

            if ($currentTime >= '06:00:00' && $currentTime <= '18:00:00') {
                // shift pagi: hari ini jam 06:00 - 18:00
                $queryManpower = "SELECT COUNT(*) AS cnt
                                FROM daily_manpower
                                WHERE DATE(`datetime`) = CURDATE()
                                    AND TIME(`datetime`) BETWEEN '06:00:00' AND '18:00:00'
                                    AND `status` IN ($statusList)";
            } elseif ($currentTime >= '18:01:00' && $currentTime <= '23:59:59') {
                // shift sore: hari ini jam 18:01 - 23:59
                $queryManpower = "SELECT COUNT(*) AS cnt
                                FROM daily_manpower
                                WHERE DATE(`datetime`) = CURDATE()
                                    AND TIME(`datetime`) BETWEEN '18:01:00' AND '23:59:59'
                                    AND `status` IN ($statusList)";
            } else {
                // shift malam: kemarin jam 18:01 - hari ini jam 06:00
                $queryManpower = "SELECT COUNT(*) AS cnt
                                FROM daily_manpower
                                WHERE `datetime` BETWEEN 
                                        CONCAT(DATE_SUB(CURDATE(), INTERVAL 1 DAY), ' 18:01:00')
                                    AND CONCAT(CURDATE(), ' 06:00:00')
                                    AND `status` IN ($statusList)";
            }

            // eksekusi query
            $stmt = $pdo->prepare($queryManpower);
            $stmt->execute();
            $countManpower = (int)$stmt->fetchColumn();

            $sheet->setCellValue('E33', $countManpower . " Orang");

            
            // Jumlah Manpower
            $statusList = "1,2,3,4,5,15,16,17,18,19,28,29,30,31,32";

            $now = new DateTime();
            $currentTime = $now->format('H:i:s');

            if ($currentTime >= '06:00:00' && $currentTime <= '18:00:00') {
                // shift pagi: hari ini jam 06:00 - 18:00
                $queryManpower = "SELECT COUNT(*) AS cnt
                                FROM daily_manpower
                                WHERE DATE(`datetime`) = CURDATE()
                                    AND TIME(`datetime`) BETWEEN '06:00:00' AND '18:00:00'
                                    AND `status` IN ($statusList)";
            } elseif ($currentTime >= '18:01:00' && $currentTime <= '23:59:59') {
                // shift sore: hari ini jam 18:01 - 23:59
                $queryManpower = "SELECT COUNT(*) AS cnt
                                FROM daily_manpower
                                WHERE DATE(`datetime`) = CURDATE()
                                    AND TIME(`datetime`) BETWEEN '18:01:00' AND '23:59:59'
                                    AND `status` IN ($statusList)";
            } else {
                // shift malam: kemarin jam 18:01 - hari ini jam 06:00
                $queryManpower = "SELECT COUNT(*) AS cnt
                                FROM daily_manpower
                                WHERE `datetime` BETWEEN 
                                        CONCAT(DATE_SUB(CURDATE(), INTERVAL 1 DAY), ' 18:01:00')
                                    AND CONCAT(CURDATE(), ' 06:00:00')
                                    AND `status` IN ($statusList)";
            }

            // eksekusi query
            $stmt = $pdo->prepare($queryManpower);
            $stmt->execute();
            $countManpower = (int)$stmt->fetchColumn();

            $sheet->setCellValue('E32', "1 Orang");
            $sheet->setCellValue('E33', $countManpower . " Orang");
            $sheet->setCellValue('E39', $countManpower+1 . " Orang");


            // tentukan waktu shift
            $now = new DateTime();
            $currentTime = $now->format('H:i:s');

            if ($currentTime >= '06:00:00' && $currentTime <= '18:00:00') {
                $start = date('Y-m-d') . ' 06:00:00';
                $end   = date('Y-m-d') . ' 18:00:00';
            } elseif ($currentTime >= '18:01:00' && $currentTime <= '23:59:59') {
                $start = date('Y-m-d') . ' 18:01:00';
                $end   = date('Y-m-d') . ' 23:59:59';
            } else {
                $yesterday = date('Y-m-d', strtotime('-1 day'));
                $start = $yesterday . ' 18:01:00';
                $end   = date('Y-m-d') . ' 06:00:00';
            }

            // MCU
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM daily_manpower
                                WHERE `datetime` BETWEEN :start AND :end
                                    AND `status` IN (8,21,34)");
            $stmt->execute([':start'=>$start, ':end'=>$end]);
            $mcu = $stmt->fetchColumn();

            // TRAINING
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM daily_manpower
                                WHERE `datetime` BETWEEN :start AND :end
                                    AND `status` IN (11,24,37)");
            $stmt->execute([':start'=>$start, ':end'=>$end]);
            $training = $stmt->fetchColumn();

            // VACATION
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM daily_manpower
                                WHERE `datetime` BETWEEN :start AND :end
                                    AND `status` IN (7,20,33)");
            $stmt->execute([':start'=>$start, ':end'=>$end]);
            $vacation = $stmt->fetchColumn();

            // PERMISSION
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM daily_manpower
                                WHERE `datetime` BETWEEN :start AND :end
                                    AND `status` IN (12,25,38)");
            $stmt->execute([':start'=>$start, ':end'=>$end]);
            $permission = $stmt->fetchColumn();

            // WITHOUT EXPLANATION
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM daily_manpower
                                WHERE `datetime` BETWEEN :start AND :end
                                    AND `status` IN (14,27,40)");
            $stmt->execute([':start'=>$start, ':end'=>$end]);
            $without = $stmt->fetchColumn();

            // SICK / QRT
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM daily_manpower
                                WHERE `datetime` BETWEEN :start AND :end
                                    AND `status` IN (9,22,35)");
            $stmt->execute([':start'=>$start, ':end'=>$end]);
            $sick = $stmt->fetchColumn();

            // ---- echo semua di bawah sekali ----
            if($mcu != 0){
                $sheet->setCellValue('H32', $mcu . " Orang");
            }
            if($training != 0){
                $sheet->setCellValue('H33', $training . " Orang");
            }
            if($vacation != 0){
                $sheet->setCellValue('H35', $vacation . " Orang");
            }
            if($permission != 0){
                $sheet->setCellValue('H36', $permission . " Orang");
            }
            if($without != 0){
                $sheet->setCellValue('H37', $without . " Orang");
            }
            if($sick != 0){
                $sheet->setCellValue('H38', $sick . " Orang");
            }
            $sheet->setCellValue('H39', $mcu+$training+$vacation+$permission+$without+$sick . " Orang");

            $sheet->getStyle('B6:M50')->getAlignment()->setWrapText(true);
            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

	
            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="GBC Maintenance - Daily Activities Crew ' . $_SESSION['crew'] . ' On '.tgl_skrg_dt()->format('M d, Y').'.xlsx"');

            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
    }
    
    public function export_haulage()
    {
        try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Ambil filter
            $start_date = $_GET['start_date'] ?? '';
        
            $date = new DateTime($start_date);
            $yesterday = (clone $date)->modify('-1 day');
            $yesterdayStr = $yesterday->format('Y-m-d');
            $yesterday2 = (clone $date)->modify('-2 day');
            $yesterdayStr2 = $yesterday2->format('Y-m-d');
            $shift   = $_GET['shift'] ?? 'ALL';
            $check_shift = date("H:i"); 

            $end_date   = $_GET['end_date'] ?? '';
            $shift       = $_GET['crew'] ?? '';
            $machine       = $_GET['machine'] ?? '';
            $location       = $_GET['location'] ?? '';

            // Query
            $sql = "FROM daily_report_haulage r
            LEFT JOIN machines m ON r.id_machine = m.id
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew";

            $params = [];
            
            // Filter shift
            if ($shift === 'DS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                $params[':start_date'] = $start_date . " 06:00:00";
                $params[':end_date']   = $end_date . " 18:00:00";
                $params[':crew'] = '%DS%';

            } elseif ($shift === 'NS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                    $params[':start_date'] = $start_date . " 18:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                } else { 
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                }
            } elseif ($shift === 'ALL') {
                $check_shift = date("H:i");
                    $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                    if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $end_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                        $params[':start_date'] = $start_date . " 06:00:00";
                        $params[':end_date']   = $end_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    }else{
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $end_date . " 06:00:00";
                        $params[':crew'] = '%S%';
                    }
                
            } else {
                $sql .= " AND r.`start` = :start_date";
                $params[':start_date'] = $start_date . " 06:00:00";
            }

             // Filter machine
            if ($machine != '') {
                $sql .= " AND r.id_machine = :machine";
                $params[':machine'] = $machine;
            }
            // Filter machine
            if ($location != '') {
                $sql .= " AND r.id_location = :location";
                $params[':location'] = $location;
            }

            
            $sql .= " ORDER BY r.date ASC, r.start ASC";

            $query = "SELECT r.date, m.number, m.model, m.sn, r.smu, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Hindari warning ketika hasil query kosong (warning bisa membuat header download gagal terkirim)
            $lastRowData = !empty($data) ? end($data) : null;
            $crewreport = is_array($lastRowData) ? ($lastRowData['crew'] ?? '') : '';
            reset($data);

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/daily.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 7;

            foreach ($data as $item) {
                
                // Jika crew mengandung "NS"
                if (stripos($item['crew'], 'NS') !== false) {
                    $sheet->getStyle('A'.$row.':S'.$row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('C2C2C2'); // Warna abu-abu
                }
                $lineCount = substr_count($item['job_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['job_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);


                $sheet->setCellValue('A'.$row, html_entity_decode(date("j-M-y", strtotime($item['date']))));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['number']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['model']));
                $sheet->setCellValue('D'.$row, html_entity_decode($item['sn']));
                $sheet->setCellValue('E'.$row, html_entity_decode($item['smu']));
                $sheet->setCellValue('F'.$row, html_entity_decode($item['job_description']));
                
                // Aktifkan wrap text
                $sheet->getStyle('F'.$row)->getAlignment()->setWrapText(true);

                $sheet->setCellValue('G'.$row, html_entity_decode($item['location']));
                
                $statusMap = [
                    1 => 'In Progress',
                    2 => 'Complete',
                    3 => 'Continue'
                ];

                $jobStatusText = $statusMap[$item['job_status']] ?? 'Unknown';
                $sheet->setCellValue('H'.$row, $jobStatusText);

                // Warna berdasarkan status
                $colorMap = [
                    'In Progress' => 'FFFF00', // Kuning
                    'Complete'    => '00FF00', // Hijau
                    'Continue'    => 'FF0000'  // Merah
                ];

                if (isset($colorMap[$jobStatusText])) {
                    $sheet->getStyle('H'.$row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB($colorMap[$jobStatusText]);
                }

                $sheet->setCellValue('I'.$row, html_entity_decode($item['start']));
                $sheet->setCellValue('J'.$row, html_entity_decode($item['finish']));
                $durationSec = (int)$item['duration']; // pastikan integer
                $durationFormatted = gmdate("H:i", $durationSec); // konversi ke H:i
                $sheet->setCellValue('K'.$row, $durationFormatted);
                $sheet->setCellValue('L'.$row, html_entity_decode($item['crew']));
                $sheet->setCellValue('M' . $row, html_entity_decode($item['tech1'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $sheet->setCellValue('N' . $row, html_entity_decode($item['tech2'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $sheet->setCellValue('O' . $row, html_entity_decode($item['tech3'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $sheet->setCellValue('P' . $row, html_entity_decode($item['tech4'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $sheet->setCellValue('Q' . $row, html_entity_decode($item['tech5'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $sheet->setCellValue('R' . $row, html_entity_decode($item['tech6'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $sheet->setCellValue('S' . $row, html_entity_decode($item['tech7'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $row++;
            }


            $date_shift = "";
            if($shift == 'DS'){
                $date_shift =  "'" . $start_date . " 06:00:00' AND '" . $start_date . " 18:00:00'";
            }elseif ($shift == 'NS'){
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            }else{
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            } 

            
            
            $status_manpower = $pdo->query("SELECT daily_manpower.*, employees.name FROM daily_manpower LEFT JOIN employees on daily_manpower.id_employee = employees.id WHERE daily_manpower.datetime  BETWEEN ". $date_shift ." AND status != ''")->fetchAll(PDO::FETCH_ASSOC);

            $sheet2 = $spreadsheet->getSheetByName('Manpower Info');
            $check_shift = date("H:i");
            $dateb1 = '';
            if ($check_shift >= "00:01" && $check_shift <= "06:00") {
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d', strtotime("-1 day"))));
            }else{
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d')));
            }

            $sheet2->setCellValue('B1', $dateb1);


            function firstWordFromName(
                string $fullName,
                array $forceSecondWords = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'M.'],
                array $forceThirdIfSecond = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'm.']
            ): string {
                $name = trim(preg_replace('/\s+/', ' ', $fullName));
                if ($name === '') {
                    return '';
                }

                $words = explode(' ', $name);
                $w1 = $words[0] ?? '';
                $w2 = $words[1] ?? '';
                $w3 = $words[2] ?? '';

                $len1 = mb_strlen($w1);
                $len2 = mb_strlen($w2);
                $len3 = mb_strlen($w3);

                $normalize = fn(string $w) => rtrim(mb_strtolower($w), '.');
                $w1IsForceSecond = in_array($normalize($w1), array_map($normalize, $forceSecondWords), true);
                $w2IsForceThird  = in_array($normalize($w2), array_map($normalize, $forceThirdIfSecond), true);

                if ($len1 === 1) {
                    if ($len2 > 0) {
                        if ($len2 === 1 && $len3 > 0) {
                            return $w3;
                        }
                        if ($w2IsForceThird && $len3 > 0) {
                            return $w3;
                        }
                        return $w2;
                    }
                    return $w1;
                }

                if ($len2 === 1 && $len3 > 0) {
                    return $w3;
                }

                if ($len1 > 1 && $len2 > 1 && $w1IsForceSecond) {
                    if ($w2IsForceThird && $len3 > 0) {
                        return $w3;
                    }
                    return $w2;
                }

                return $w1;
            }

            $tech_name = '';
            $tech_name2 = '';
            $tech_name3 = '';
            $onj = 0;
            $offj = 0;
            $il = 'B';
            $im = 'B';
            $is = 'B';
            $ic = 'B';
            $it = 'B';
            $ip = 'B';
            $ia = 'B';
            $in = 'B';
            $io = 'B';

            foreach ($status_manpower as $data) {
                if($data['status'] == '28'){
                    $tech_name = $tech_name . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '29'){
                    $tech_name2 = $tech_name2 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '32'){
                    $tech_name3 = $tech_name3 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '6'){
                    $sheet2->setCellValue('B4', html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }
                if($data['status'] == '33'){
                    $sheet2->setCellValue($il . '9', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $il++;
                }
                if($data['status'] == '34'){
                    $sheet2->setCellValue($im . '11', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $im++;
                }
                if($data['status'] == '35'){
                    $sheet2->setCellValue($is . '12', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $is++;
                }
                if($data['status'] == '36'){
                    $sheet2->setCellValue($ic . '13', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ic++;
                }
                if($data['status'] == '37'){
                    $sheet2->setCellValue($it . '14', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $it++;
                }
                if($data['status'] == '38'){
                    $sheet2->setCellValue($ip . '15', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ip++;
                }
                if($data['status'] == '39'){
                    $sheet2->setCellValue($ia . '16', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ia++;
                }
                if($data['status'] == '40'){
                    $sheet2->setCellValue($in . '17', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $in++;
                }
                if($data['status'] == '18'){
                    $sheet2->setCellValue($io . '18', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . " (Standby OB4)" );
                    $offj++;
                    $io++;
                }
            }
            $name_tech =  substr($tech_name, 0, -2) . " (GBC)\n";


            if($tech_name2 != ''){
                $name_tech = $name_tech . substr($tech_name2, 0, -2) . " (KL)\n";
            }
            if($tech_name3 != ''){
                $name_tech = $name_tech . substr($tech_name3, 0, -2) . " (Tera Shop)";
            }

            $sheet2->setCellValue('B3', $name_tech);
            $sheet2->setCellValue('B5', $onj);
            $sheet2->setCellValue('B19', $offj);
            $sheet2->setCellValue('A21', $crewreport);

            $lastRow = $row - 1; // baris terakhir data
            $range = 'A7:S' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);

            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Daily Activity Report Technology GBC Haulage On '.date('m, Y').'.xlsx"');

            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
    }

    public function export_offboard()
    {
        try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            

            // Ambil filter
            $start_date = $_GET['start_date'] ?? '';
        
            $date = new DateTime($start_date);
            $yesterday = (clone $date)->modify('-1 day');
            $yesterdayStr = $yesterday->format('Y-m-d');
            $yesterday2 = (clone $date)->modify('-2 day');
            $yesterdayStr2 = $yesterday2->format('Y-m-d');
            $shift   = $_GET['shift'] ?? 'ALL';
            $check_shift = date("H:i"); 

            $end_date   = $_GET['end_date'] ?? '';
            $shift       = $_GET['crew'] ?? '';
            $location       = $_GET['location'] ?? '';

            // Query
            $sql = "FROM daily_report_offboard r
            LEFT JOIN locations l ON r.id_location = l.id
            LEFT JOIN employees e1 ON r.technician1 = e1.id
            LEFT JOIN employees e2 ON r.technician2 = e2.id
            LEFT JOIN employees e3 ON r.technician3 = e3.id
            LEFT JOIN employees e4 ON r.technician4 = e4.id
            LEFT JOIN employees e5 ON r.technician5 = e5.id
            LEFT JOIN employees e6 ON r.technician6 = e6.id
            LEFT JOIN employees e7 ON r.technician7 = e7.id
            WHERE 1=1 AND r.crew LIKE :crew";

            $params = [];
            
            if ($shift === 'DS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                $params[':start_date'] = $start_date . " 06:00:00";
                $params[':end_date']   = $end_date . " 18:00:00";
                $params[':crew'] = '%DS%';

            } elseif ($shift === 'NS') {
                $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                if ($check_shift >= "18:00" && $check_shift <= "24:00") {
                    $params[':start_date'] = $start_date . " 18:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                } else { 
                    $params[':start_date'] = $yesterdayStr . " 18:00:00";
                    $params[':end_date']   = $end_date . " 23:59:59"; 
                    $params[':crew'] = '%NS%';

                }
            } elseif ($shift === 'ALL') {
                $check_shift = date("H:i");
                    $sql .= " AND r.`start` BETWEEN :start_date AND :end_date";
                    if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $end_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    } elseif($check_shift >= "18:01" && $check_shift <= "23:59") {
                        $params[':start_date'] = $start_date . " 06:00:00";
                        $params[':end_date']   = $end_date . " 23:59:59";
                        $params[':crew'] = '%S%';
                    }else{
                        $params[':start_date'] = $yesterdayStr . " 06:00:00";
                        $params[':end_date']   = $end_date . " 06:00:00";
                        $params[':crew'] = '%S%';
                    }
                
            } else {
                $sql .= " AND r.`start` = :start_date";
                $params[':start_date'] = $start_date . " 06:00:00";
            }

            if ($location != '') {
                $sql .= " AND r.id_location = :location";
                $params[':location'] = $location;
            }

            $sql .= " ORDER BY r.date ASC, r.start ASC";


            $query = "SELECT r.date, r.job_description,
                    l.location, r.job_status, r.start, r.finish, r.duration, r.crew,
                    e1.name AS tech1, e2.name AS tech2, e3.name AS tech3, e4.name AS tech4,
                    e5.name AS tech5, e6.name AS tech6, e7.name AS tech7 " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $crewreport = end($data)['crew']; 

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/daily2.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 7;

            foreach ($data as $item) {
                
                // Jika crew mengandung "NS"
                if (stripos($item['crew'], 'NS') !== false) {
                    $sheet->getStyle('A'.$row.':O'.$row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('C2C2C2'); // Warna abu-abu
                }
                $lineCount = substr_count($item['job_description'], "\n") + 1;
                if ($lineCount == 1) {
                    $lineCount = ceil(strlen($item['job_description']) / 30);
                }
                // Set tinggi baris
                $sheet->getRowDimension($row)->setRowHeight($lineCount * 25);


                $sheet->setCellValue('A'.$row, html_entity_decode(date("j-M-y", strtotime($item['date']))));
                $sheet->setCellValue('B'.$row, html_entity_decode($item['location']));
                $sheet->setCellValue('C'.$row, html_entity_decode($item['job_description']));
                
                // Aktifkan wrap text
                $sheet->getStyle('C'.$row)->getAlignment()->setWrapText(true);

                
                $statusMap = [
                    1 => 'In Progress',
                    2 => 'Complete',
                    3 => 'Continue'
                ];

                $jobStatusText = $statusMap[$item['job_status']] ?? 'Unknown';
                $sheet->setCellValue('D'.$row, $jobStatusText);

                // Warna berdasarkan status
                $colorMap = [
                    'In Progress' => 'FFFF00', // Kuning
                    'Complete'    => '00FF00', // Hijau
                    'Continue'    => 'FF0000'  // Merah
                ];

                if (isset($colorMap[$jobStatusText])) {
                    $sheet->getStyle('D'.$row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB($colorMap[$jobStatusText]);
                }

                $sheet->setCellValue('E'.$row, html_entity_decode($item['start']));
                $sheet->setCellValue('F'.$row, html_entity_decode($item['finish']));
                $durationSec = (int)$item['duration']; // pastikan integer
                $durationFormatted = gmdate("H:i", $durationSec); // konversi ke H:i
                $sheet->setCellValue('G'.$row, $durationFormatted);
                $sheet->setCellValue('H'.$row, html_entity_decode($item['crew']));
                // $sheet->setCellValue('M'.$row, html_entity_decode($item['tech1']));
                $sheet->setCellValue('I' . $row, html_entity_decode($item['tech1'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('N'.$row, html_entity_decode($item['tech2']));
                $sheet->setCellValue('J' . $row, html_entity_decode($item['tech2'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('O'.$row, html_entity_decode($item['tech3']));
                $sheet->setCellValue('K' . $row, html_entity_decode($item['tech3'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('P'.$row, html_entity_decode($item['tech4']));
                $sheet->setCellValue('L' . $row, html_entity_decode($item['tech4'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('Q'.$row, html_entity_decode($item['tech5']));
                $sheet->setCellValue('M' . $row, html_entity_decode($item['tech5'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('R'.$row, html_entity_decode($item['tech6']));
                $sheet->setCellValue('N' . $row, html_entity_decode($item['tech6'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                // $sheet->setCellValue('S'.$row, html_entity_decode($item['tech7']));
                $sheet->setCellValue('O' . $row, html_entity_decode($item['tech7'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $row++;
            }


            $date_shift = "";
            if($shift == 'DS'){
                $date_shift =  "'" . $start_date . " 06:00:00' AND '" . $start_date . " 18:00:00'";
            }elseif ($shift == 'NS'){
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            }else{
                $check_shift = date("H:i");
                if ($check_shift >= "18:00" && $check_shift <= "23:59") {
                    $date_shift =  "'" . $start_date .  " 18:00:00' AND '" . $start_date . " 23:59:00'";
                } else {
                    $date_shift =  "'" . $yesterdayStr .  " 18:00:00' AND '" . $start_date . " 06:00:00'";
                }
            } 

            
            
            $status_manpower = $pdo->query("SELECT daily_manpower.*, employees.name FROM daily_manpower LEFT JOIN employees on daily_manpower.id_employee = employees.id WHERE daily_manpower.datetime  BETWEEN ". $date_shift ." AND status != ''")->fetchAll(PDO::FETCH_ASSOC);

            $sheet2 = $spreadsheet->getSheetByName('Manpower Info');
            $check_shift = date("H:i");
            $dateb1 = '';
            if ($check_shift >= "00:01" && $check_shift <= "06:00") {
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d', strtotime("-1 day"))));
            }else{
                $dateb1 = date('l, d F Y', strtotime(date('Y-m-d')));
            }

            $sheet2->setCellValue('B1', $dateb1);


            function firstWordFromName(
                string $fullName,
                array $forceSecondWords = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'M.'],
                array $forceThirdIfSecond = ['muh','muhamad','muhammad', 'muh.', 'ahmad', 'ahmad.', 'nur', 'nur.', 'moch', 'moch.', 'm.']
            ): string {
                $name = trim(preg_replace('/\s+/', ' ', $fullName));
                if ($name === '') {
                    return '';
                }

                $words = explode(' ', $name);
                $w1 = $words[0] ?? '';
                $w2 = $words[1] ?? '';
                $w3 = $words[2] ?? '';

                $len1 = mb_strlen($w1);
                $len2 = mb_strlen($w2);
                $len3 = mb_strlen($w3);

                $normalize = fn(string $w) => rtrim(mb_strtolower($w), '.');
                $w1IsForceSecond = in_array($normalize($w1), array_map($normalize, $forceSecondWords), true);
                $w2IsForceThird  = in_array($normalize($w2), array_map($normalize, $forceThirdIfSecond), true);

                if ($len1 === 1) {
                    if ($len2 > 0) {
                        if ($len2 === 1 && $len3 > 0) {
                            return $w3;
                        }
                        if ($w2IsForceThird && $len3 > 0) {
                            return $w3;
                        }
                        return $w2;
                    }
                    return $w1;
                }

                if ($len2 === 1 && $len3 > 0) {
                    return $w3;
                }

                if ($len1 > 1 && $len2 > 1 && $w1IsForceSecond) {
                    if ($w2IsForceThird && $len3 > 0) {
                        return $w3;
                    }
                    return $w2;
                }

                return $w1;
            }

            $tech_name = '';
            $tech_name2 = '';
            $tech_name3 = '';
            $onj = 0;
            $offj = 0;
            $il = 'B';
            $im = 'B';
            $is = 'B';
            $ic = 'B';
            $it = 'B';
            $ip = 'B';
            $ia = 'B';
            $in = 'B';
            $io = 'B';

            
            foreach ($status_manpower as $data) {
                if($data['status'] == '15'){
                    $tech_name = $tech_name . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '16'){
                    $tech_name2 = $tech_name2 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '519'){
                    $tech_name3 = $tech_name3 . firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ", ";
                    $onj++;
                }
                if($data['status'] == '6'){
                    $sheet2->setCellValue('B4', html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }
                if($data['status'] == '20'){
                    $sheet2->setCellValue($il . '9', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $il++;
                }
                if($data['status'] == '21'){
                    $sheet2->setCellValue($im . '11', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $im++;
                }
                if($data['status'] == '22'){
                    $sheet2->setCellValue($is . '12', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $is++;
                }
                if($data['status'] == '23'){
                    $sheet2->setCellValue($ic . '13', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ic++;
                }
                if($data['status'] == '24'){
                    $sheet2->setCellValue($it . '14', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $it++;
                }
                if($data['status'] == '25'){
                    $sheet2->setCellValue($ip . '15', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ip++;
                }
                if($data['status'] == '26'){
                    $sheet2->setCellValue($ia . '16', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $ia++;
                }
                if($data['status'] == '27'){
                    $sheet2->setCellValue($in . '17', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    $offj++;
                    $in++;
                }
                if($data['status'] == '18'){
                    $sheet2->setCellValue($io . '18', firstWordFromName(html_entity_decode($data['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . " (Standby OB4)" );
                    $offj++;
                    $io++;
                }
            }
            $name_tech =  substr($tech_name, 0, -2) . " (GBC)\n";


            if($tech_name2 != ''){
                $name_tech = $name_tech . substr($tech_name2, 0, -2) . " (KL)\n";
            }
            if($tech_name3 != ''){
                $name_tech = $name_tech . substr($tech_name3, 0, -2) . " (Tera Shop)";
            }

            $sheet2->setCellValue('B3', $name_tech);
            $sheet2->setCellValue('B5', $onj);
            $sheet2->setCellValue('B19', $offj);
            $sheet2->setCellValue('A21', $crewreport);

            $lastRow = $row - 1; // baris terakhir data
            $range = 'A7:O' . $lastRow;

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM, // lebih tebal
                        'color' => ['argb' => '000000'], // hitam
                    ],
                ],
            ]);

            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Daily Activity Report Technology GBC Offboard On '.date('m, Y').'.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
    }

    public function get_data_by($id)
    {
        $reportsModel = $this->loadModel("Reports");

        header('Content-Type: application/json');
        try {
            // Validasi dasar
            if ($id === null || !ctype_digit((string)$id)) {
                echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
                return;
            }
            $intId = (int)$id;
            // Ambil dari Model
            $row = $reportsModel->getReportById($intId);
            if (!$row) {
                echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
                return;
            }

            // Normalisasi field sesuai modal kamu
            $data = [
                'id'            => (int)$row['id'],
                'date'          => $row['date'] ?? '',
                'id_machine'       => $row['id_machine'] ?? '',
                'smu'       => isset($row['smu']) ? $row['smu'] : null,
                'job_description'   => isset($row['job_description']) ? html_entity_decode($row['job_description']) : null,
                'id_location'         => $row['id_location'] ?? '',
                'job_status'         => isset($row['job_status']) ? (int)$row['job_status'] : null,
                'challenge'         => isset($row['challenge']) ? $row['challenge'] : null,
                'start' => isset($row['start']) ? $row['start'] : null,
                'finish' => isset($row['finish']) ? $row['finish'] : null,
                'duration'       => $row['duration'] ?? '',
                'crew' => isset($row['crew']) ? $row['crew'] : null,
                'technician1' => isset($row['technician1']) ? (int)$row['technician1'] : null,
                'technician2' => isset($row['technician2']) ? (int)$row['technician2'] : null,
                'technician3' => isset($row['technician3']) ? (int)$row['technician3'] : null,
                'technician4' => isset($row['technician4']) ? (int)$row['technician4'] : null,
                'technician5' => isset($row['technician5']) ? (int)$row['technician5'] : null,
                'technician6' => isset($row['technician6']) ? (int)$row['technician6'] : null,
                'technician7' => isset($row['technician7']) ? (int)$row['technician7'] : null,
                'id_createrd' => isset($row['id_createrd']) ? (int)$row['id_createrd'] : null,
            ];
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (PDOException $e) {
            // Production: sebaiknya log error daripada tampilkan detail
            echo json_encode(['success' => false, 'message' => 'DB error: '.$e->getMessage()]);
        }

    }
   
    public function get_data_by2($id)
    {
        $reportsModel = $this->loadModel("Reports");

        header('Content-Type: application/json');
        try {
            // Validasi dasar
            if ($id === null || !ctype_digit((string)$id)) {
                echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
                return;
            }
            $intId = (int)$id;
            // Ambil dari Model
            $row = $reportsModel->getReportById2($intId); 
            if (!$row) {
                echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
                return;
            }

            // Normalisasi field sesuai modal kamu
            $data = [
                'id'            => (int)$row['id'],
                'date'          => $row['date'] ?? '',
                'id_machine'       => $row['id_machine'] ?? '',
                'smu'       => isset($row['smu']) ? $row['smu'] : null,
                'job_description'   => isset($row['job_description']) ? html_entity_decode($row['job_description']) : null,
                'id_location'         => $row['id_location'] ?? '',
                'job_status'         => isset($row['job_status']) ? (int)$row['job_status'] : null,
                'challenge'         => isset($row['challenge']) ? $row['challenge'] : null,
                'start' => isset($row['start']) ? $row['start'] : null,
                'finish' => isset($row['finish']) ? $row['finish'] : null,
                'duration'       => $row['duration'] ?? '',
                'crew' => isset($row['crew']) ? $row['crew'] : null,
                'technician1' => isset($row['technician1']) ? (int)$row['technician1'] : null,
                'technician2' => isset($row['technician2']) ? (int)$row['technician2'] : null,
                'technician3' => isset($row['technician3']) ? (int)$row['technician3'] : null,
                'technician4' => isset($row['technician4']) ? (int)$row['technician4'] : null,
                'technician5' => isset($row['technician5']) ? (int)$row['technician5'] : null,
                'technician6' => isset($row['technician6']) ? (int)$row['technician6'] : null,
                'technician7' => isset($row['technician7']) ? (int)$row['technician7'] : null,
                'id_createrd' => isset($row['id_createrd']) ? (int)$row['id_createrd'] : null,
            ];
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (PDOException $e) {
            // Production: sebaiknya log error daripada tampilkan detail
            echo json_encode(['success' => false, 'message' => 'DB error: '.$e->getMessage()]);
        }

    }

    public function get_data_by3($id)
    {
        $reportsModel = $this->loadModel("Reports");

        header('Content-Type: application/json');
        try {
            // Validasi dasar
            if ($id === null || !ctype_digit((string)$id)) {
                echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
                return;
            }
            $intId = (int)$id;
            // Ambil dari Model
            $row = $reportsModel->getReportById3($intId); 
            if (!$row) {
                echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
                return;
            }

            // Normalisasi field sesuai modal kamu
            $data = [
                'id'            => (int)$row['id'],
                'date'          => $row['date'] ?? '',
                'id_machine'       => $row['id_machine'] ?? '',
                'smu'       => isset($row['smu']) ? $row['smu'] : null,
                'job_description'   => isset($row['job_description']) ? html_entity_decode($row['job_description']) : null,
                'id_location'         => $row['id_location'] ?? '',
                'job_status'         => isset($row['job_status']) ? (int)$row['job_status'] : null,
                'start' => isset($row['start']) ? $row['start'] : null,
                'finish' => isset($row['finish']) ? $row['finish'] : null,
                'duration'       => $row['duration'] ?? '',
                'crew' => isset($row['crew']) ? $row['crew'] : null,
                'technician1' => isset($row['technician1']) ? (int)$row['technician1'] : null,
                'technician2' => isset($row['technician2']) ? (int)$row['technician2'] : null,
                'technician3' => isset($row['technician3']) ? (int)$row['technician3'] : null,
                'technician4' => isset($row['technician4']) ? (int)$row['technician4'] : null,
                'technician5' => isset($row['technician5']) ? (int)$row['technician5'] : null,
                'technician6' => isset($row['technician6']) ? (int)$row['technician6'] : null,
                'technician7' => isset($row['technician7']) ? (int)$row['technician7'] : null,
                'id_createrd' => isset($row['id_createrd']) ? (int)$row['id_createrd'] : null,
            ];
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (PDOException $e) {
            // Production: sebaiknya log error daripada tampilkan detail
            echo json_encode(['success' => false, 'message' => 'DB error: '.$e->getMessage()]);
        }

    }
    
}