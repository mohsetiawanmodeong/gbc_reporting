<?php

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
class MachinesController extends Controller
{ 
    public function index()
    {
        $menu = "Machines"; 
        
        $machinesModel = $this->loadModel("Machines");
        $machines = $machinesModel->getAllMachines();

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (!is_logged_in()) {
                Flash::set('error', 'The machines add/edit page cannot be accessed. You must log in first.');
                redirect(BASE_URL."machines");
            }
            $type = sanitize_input($_POST["machine_type"]);
            $sn = sanitize_input($_POST["machine_sn"]);
            $model = sanitize_input($_POST["machine_model"]);
            $number = sanitize_input($_POST["machine_number"]);
            $machine_id = isset($_POST["machine_id"]) ? sanitize_input($_POST["machine_id"]) : null;
            if ($machine_id) {
                try {
                    $machinesModel->updateData($type, $sn, $model, $number, $machine_id); 
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."machines");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."machines");
                }
                
            } else {
                try {
                    $machinesModel->addData($type, $sn, $model, $number); 
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."machines");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."machines");
                }
            }
            
        }

        // Handle Delete
        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            if (!is_logged_in()) {
                Flash::set('error', 'The machines delete page cannot be accessed. You must log in first.');
                redirect(BASE_URL."machines");
            }
            $machine_id = sanitize_input($_GET["id"]);
            try {
                $machinesModel->deleteData($machine_id); 
                Flash::set('success', 'Machines data successfully deleted.');
                redirect(BASE_URL."machines");
            } catch (PDOException $e) {
                Flash::set('error', $e->getMessage());
                redirect(BASE_URL."machines");
            }
        }

        $this->renderView('Machines/machines', 
            [ 
                "menu" => $menu,
                "machines" => $machines
            ]
        );
    }

    public function equipment_status()
    {
        $menu = "Equipment Status Reports"; 
        
        $machinesModel = $this->loadModel("Machines");
        $machines = $machinesModel->getAllEquipmentStatus();
        $machinesData = $machinesModel->getAllEquipStatus();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (!is_logged_in()) {
                Flash::set('error', 'The machines add/edit page cannot be accessed. You must log in first.');
                redirect(BASE_URL."machines");
            }
            $id = isset($_POST["data_id"]) ? sanitize_input($_POST["data_id"]) : null;

            
            if ($id) {
                $date = sanitize_input($_POST["data_edit_date"]);
                $equipment_no = sanitize_input($_POST["data_edit_equipment"]);
                $hmu = sanitize_input($_POST["data_edit_hmu"]);
                $condition = sanitize_input($_POST["data_edit_condition"]);
                $location = sanitize_input($_POST["data_edit_location"]);
                $shift = sanitize_input($_POST["data_edit_shift"]);
                try {
                    $machinesModel->updateDataEquipment($date, $equipment_no, $hmu, $condition, $location, $shift, $id); 
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."machines/equipment_status");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."machines/equipment_status");
                }
                
            } else {
                $dates = $_POST['data_date']; 
                $equipments = $_POST['data_equipment']; 
                $hmus = $_POST['data_hmu']; 
                $conditions = $_POST['data_condition']; 
                $locations = $_POST['data_location']; 
                $shifts = $_POST['data_crew'];

                try {
                    for ($i = 0; $i < count($dates); $i++) {
                        $machinesModel->addDataEquipment(
                            $dates[$i],
                            $equipments[$i],
                            $hmus[$i],
                            $conditions[$i],
                            $locations[$i],
                            $shifts[$i]
                        );
                    }
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."machines/equipment_status");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."machines/equipment_status");
                }
            }
            
        }

        // Handle Delete
        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            if (!is_logged_in()) {
                Flash::set('error', 'The machines delete page cannot be accessed. You must log in first.');
                redirect(BASE_URL."machines/equipment_status");
            }
            $id = sanitize_input($_GET["id"]);
            try {
                $machinesModel->deleteDataEquipment($id); 
                Flash::set('success', 'Machines data successfully deleted.');
                redirect(BASE_URL."machines/equipment_status");
            } catch (PDOException $e) {
                Flash::set('error', $e->getMessage());
                redirect(BASE_URL."machines/equipment_status");
            }
        }

        if (isset($_GET["action"]) && $_GET["action"] == "export" ) {
            
            try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

            // Ambil filter
            $check_shift = date("H:i"); 
            $continue = "";
            // Query
            $sql = "FROM equipment_status
            WHERE 1=1 ORDER BY `date` ASC";

            $params = [];

            $query = "SELECT * " . $sql;
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Load template
            $templatePath = __DIR__ . '/../storage/excel/equipment.xlsx'; 
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();

            // Isi data
            $row = 5;
            foreach ($data as $item) {
            $sheet->setCellValue('A'.$row, html_entity_decode($item['date']));
            $sheet->setCellValue('B'.$row, html_entity_decode($item['equipment_no']));
            $sheet->setCellValue('C'.$row, html_entity_decode($item['hmu']));

            $condition = (string)$item['condition'];
            $cellD     = 'D' . $row;
            switch ($condition) {
                case "Good":
                    $sheet->setCellValue($cellD, 'Good');
                    $sheet->getStyle($cellD)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('00FF00');
                    break;
                case "Not Good":
                    $sheet->setCellValue($cellD, 'Not Good');
                    $sheet->getStyle($cellD)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FF0000');
                    break;
                default:
                    $sheet->setCellValue($cellD, html_entity_decode($item['condition']));
                    break;
            }

            $sheet->setCellValue('E'.$row, html_entity_decode($item['location']));
            $shiftVal = html_entity_decode($item['shift']);
            $sheet->setCellValue('F'.$row, $shiftVal);

            // Jika shift mengandung huruf N → fill abu-abu dari kolom A sampai F
            if (stripos($shiftVal, 'N') !== false) {
                $sheet->getStyle('A'.$row.':F'.$row)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('C0C0C0'); // abu-abu
            }
            
            $row++;
        }


            foreach ($sheet->getRowDimensions() as $rowDimension) { $rowDimension->setRowHeight(-1); }
            $check_shift = date("H:i");
            $date_shift = "";
            if ($check_shift >= "06:00" && $check_shift <= "18:00") {
                $date_shift = "DS";
                $date_shift2 = "NS";
            } else {
                $date_shift = "NS";
                $date_shift2 = "DS";

            }

            $check_shift = date("H:i");
            $datee3 =date('F d, Y', strtotime(date('Y-m-d')));

            $lastRow = $row - 1; // baris terakhir data
            $range = 'A4:F' . $lastRow;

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
            $text_ttd  =  $datee3;
            $text_ttd2 = "GBC Trakindo Technology";

            // merge A–E untuk baris pertama
            $sheet->mergeCells("A{$rowttd}:F{$rowttd}");
            $sheet->setCellValue($ttd, $text_ttd);

            // merge A–E untuk baris kedua
            $ttd2 = 'A' . ($rowttd + 1);
            $sheet->mergeCells("A" . ($rowttd+1) . ":F" . ($rowttd+1));
            $sheet->setCellValue($ttd2, $text_ttd2);

            // contoh styling (opsional, bisa dipakai di kedua baris)
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle("A{$rowttd}:E" . ($rowttd+1))->getFont()->setSize(11);

                
            // Bersihkan buffer sebelum output
            if (ob_get_length()) ob_end_clean();

            // Header untuk download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="Equpment Status Trakindo Technology GBC '.date('M d, Y').'.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        }


        $this->renderView('Machines/equipment_status', 
            [ 
                "menu" => $menu,
                "machines" => $machines,
                "machinesData" => $machinesData
            ]
        );
    }

    
    public function server() 
    {
        
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Opsi 1: aktifkan emulate prepares jika ingin bind LIMIT
            // $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
        } catch (PDOException $e) {
            // Hindari echo HTML mentah agar tidak merusak JSON
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
        $start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;
        if ($length < 1 || $length > 100) $length = 10;

        $search = trim($_POST['search']['value'] ?? '');
        $orderColumnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
        $orderDirRaw = strtolower($_POST['order'][0]['dir'] ?? 'asc');
        $orderDir = ($orderDirRaw === 'asc') ? 'ASC' : 'DESC';

        $orderableColumns = [
            0 => 'e.created_at',
            1 => 'e.equipment_no',
            2 => 'e.hmu',
            3 => 'e.condition',
            4 => 'e.location',
            5 => 'e.shift',
        ];
        $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'e.created_at';

        $baseFrom = "FROM equipment_status e";

        $where = '';
        $params = [];
        if ($search !== '') {
            $like = "%{$search}%";
            $where = "WHERE (e.equipment_no LIKE :equipment_no OR e.shift LIKE :shift)";
            $params[':equipment_no'] = $like;
            $params[':shift']        = $like;
        }

        $totalSql = "SELECT COUNT(*) FROM equipment_status";
        $recordsTotal = (int)$pdo->query($totalSql)->fetchColumn();

        $countSql = "SELECT COUNT(*) {$baseFrom} " . ($where ? $where : '');
        $stmtCount = $pdo->prepare($countSql);
        foreach ($params as $k => $v) {
            $stmtCount->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtCount->execute();
        $recordsFiltered = (int)$stmtCount->fetchColumn();

        $selectSql = "SELECT 
            e.id AS id_equipment,
            e.date,
            e.equipment_no,
            e.hmu,
            e.condition,
            e.location,
            e.shift,
            e.created_at
            {$baseFrom} "
            . ($where ? $where . ' ' : '')
            . "ORDER BY {$orderColumn} {$orderDir} "
            . "LIMIT :start, :length";

        $stmtData = $pdo->prepare($selectSql);
        foreach ($params as $k => $v) {
            $stmtData->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtData->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmtData->bindValue(':length', (int)$length, PDO::PARAM_INT);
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

    public function get_data_by($id)
    {
        $machinesModel = $this->loadModel("Machines");

        header('Content-Type: application/json');
        try {
            // Validasi dasar
            if ($id === null || !ctype_digit((string)$id)) {
                echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
                return;
            }
            $intId = (int)$id;
            // Ambil dari Model
            $row = $machinesModel->getEquipmentById($intId);

            if (!$row) {
                echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
                return;
            }

            // Normalisasi field sesuai modal kamu
            $data = [
                'id'            => (int)$row['id'],
                'date'          => $row['date'] ?? '',
                'equipment_no'       => $row['equipment_no'] ?? '',
                'hmu'       => isset($row['hmu']) ? (float)$row['hmu'] : null,
                'condition'   => isset($row['condition']) ? (string)$row['condition'] : null,
                'location'   => isset($row['location']) ? (string)$row['location'] : null,
                'shift'   => isset($row['shift']) ? (string)$row['shift'] : null,
            ];
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (PDOException $e) {
            // Production: sebaiknya log error daripada tampilkan detail
            echo json_encode(['success' => false, 'message' => 'DB error: '.$e->getMessage()]);
        }

    }

    
}
