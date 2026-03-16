<?php

class EmployeesController extends Controller
{ 
    public function __construct() {
        if (!is_logged_in()) {
            Flash::set('error', 'The employees page cannot be accessed. You must log in first.');
            redirect(BASE_URL);
        }
    }

    public function index()
    {
        $menu = "Employees"; 
        
        $employeesModel = $this->loadModel("Employees");
        $employees = $employeesModel->getAllemployees();
        $departmentsModel = $this->loadModel("Departments");
        $departments = $departmentsModel->getAllDepartments();


        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = sanitize_input($_POST["name"]);
            $id_ptfi = sanitize_input($_POST["id_ptfi"]);
            $position = sanitize_input($_POST["position_id"]);
            $crew = sanitize_input($_POST["crew_id"]);
            $email = sanitize_input($_POST["email"]);
            $phone = sanitize_input($_POST["phone"]);
            $department_id = sanitize_input($_POST["department_id"]);
            $address = sanitize_input($_POST["address"]);
            $password = sanitize_input($_POST["password"]);
            $employee_id = isset($_POST["employee_id"]) ? sanitize_input($_POST["employee_id"]) : null;
            
            if ($employee_id) {
                try {
                    $employeesModel->updateData($name, $id_ptfi, $position, $crew, $email, $phone, $department_id, $address, $password, $employee_id); 
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."employees");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."employees");
                }
                
            } else {
                try {
                    $employeesModel->addData($name, $id_ptfi, $position, $crew, $email, $phone, $department_id, $address, $password); 
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."employees");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."employees");
                }
            }
        }

        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            $id_employee = sanitize_input($_GET["id"]);
            try {
                $employeesModel->deleteData($id_employee); 
                Flash::set('success', 'Employees data successfully deleted.');
                redirect(BASE_URL."employees");
            } catch (PDOException $e) {
                Flash::set('error',  $e->getMessage());
                redirect(BASE_URL."employees");
            }
        }

        $this->renderView('Employees/employees', 
            [ 
                "menu" => $menu,
                "employees" => $employees,
                "departments" => $departments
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

        // Ambil parameter dari DataTables
        $draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
        $start  = isset($_POST['start']) ? max(0, (int)$_POST['start']) : 0;
        $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;
        if ($length < 1 || $length > 100) $length = 10;

        $search = trim($_POST['search']['value'] ?? '');
        $orderColumnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
        $orderDirRaw = strtolower($_POST['order'][0]['dir'] ?? 'asc');
        $orderDir = ($orderDirRaw === 'desc') ? 'DESC' : 'ASC'; // whitelist ASC/DESC only

        // Mapping kolom untuk ORDER BY (pakai alias yang benar)
        $orderableColumns = [
            1 => 'e.name',
            2 => 'e.id_ptfi',        // jika ingin urut berdasarkan ID PTFI
            3 => 'e.email',
            4 => 'e.position',
            5 => 'd.name',           // department_name (alias di SELECT)
            6 => 'e.crew'
        ];
        // Fallback kolom bila index di luar range
        $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'e.name';

        // Base FROM
        $baseFrom = "FROM employees e LEFT JOIN departments d ON e.department_id = d.id";

        // WHERE (global search)
        $where = '';
        $params = [];
        if ($search !== '') {
            $like = "%{$search}%";
            $where = "WHERE (e.name LIKE :s_name OR e.id_ptfi LIKE :s_idptfi OR e.email LIKE :s_email)";
            $params[':s_name']   = $like;
            $params[':s_idptfi'] = $like;
            $params[':s_email']  = $like;
        }

        // Hitung total tanpa filter
        $totalSql = "SELECT COUNT(*) FROM employees";
        $recordsTotal = (int)$pdo->query($totalSql)->fetchColumn();

        // Hitung total setelah filter (menggunakan JOIN + WHERE yang sama)
        $countSql = "SELECT COUNT(*) {$baseFrom} " . ($where ? $where : '');
        $stmtCount = $pdo->prepare($countSql);
        foreach ($params as $k => $v) {
            $stmtCount->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtCount->execute();
        $recordsFiltered = (int)$stmtCount->fetchColumn();

        // Ambil data page
        $selectSql = "SELECT 
            e.id AS id_employee,
            e.name,
            e.id_ptfi,
            e.email,
            e.position,
            e.crew,
            d.name AS department_name
            {$baseFrom} "
            . ($where ? $where . ' ' : '')
            . "ORDER BY {$orderColumn} {$orderDir} "
            . "LIMIT {$start}, {$length}"; // injeksi integer aman (sudah divalidasi)

        // Debug opsional (cek string SQL di log)
        // error_log("[DT COUNT] $countSql");
        // error_log("[DT DATA ] $selectSql");

        $stmtData = $pdo->prepare($selectSql);
        foreach ($params as $k => $v) {
            $stmtData->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmtData->execute();
        $rows = $stmtData->fetchAll(PDO::FETCH_ASSOC);

        // Jika view kamu pakai columns.data (keyed object), kembalikan $rows langsung.
        // Jika view kamu pakai array-of-arrays, ubah shape di sini.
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
        $employeesModel = $this->loadModel("Employees");

        header('Content-Type: application/json');
        try {
            // Validasi dasar
            if ($id === null || !ctype_digit((string)$id)) {
                echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
                return;
            }
            $intId = (int)$id;
            // Ambil dari Model
            $row = $employeesModel->getEmployeeById($intId);

            if (!$row) {
                echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
                return;
            }

            // Normalisasi field sesuai modal kamu
            $data = [
                'id'            => (int)$row['id'],
                'name'          => $row['name'] ?? '',
                'id_ptfi'       => $row['id_ptfi'] ?? '',
                'crew'       => isset($row['crew']) ? (int)$row['crew'] : null,
                'position'   => isset($row['position']) ? (int)$row['position'] : null,
                'email'         => $row['email'] ?? '',
                'phone'         => $row['phone'] ?? '',
                'department_id' => isset($row['department_id']) ? (int)$row['department_id'] : null,
                'address'       => $row['address'] ?? '',
            ];
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (PDOException $e) {
            // Production: sebaiknya log error daripada tampilkan detail
            echo json_encode(['success' => false, 'message' => 'DB error: '.$e->getMessage()]);
        }

    }

    public function profile()
    {
        $menu = "Profiles"; 
        
        
        $employeesModel = $this->loadModel("Employees");
        $employee = $employeesModel->getEmployeeById($_SESSION["user_id"]);

        
        $departmentsModel = $this->loadModel("Departments");
        $departments = $departmentsModel->getAllDepartments();

        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = sanitize_input($_POST["name"]);
            $id_ptfi = sanitize_input($_POST["id_ptfi"]);
            $position = sanitize_input($_POST["position_id"]);
            $crew = sanitize_input($_POST["crew_id"]);
            $email = sanitize_input($_POST["email"]);
            $phone = sanitize_input($_POST["phone"]);
            $department_id = sanitize_input($_POST["department_id"]);
            $address = sanitize_input($_POST["address"]);
            $password = sanitize_input($_POST["password"]);
            $employee_id = isset($_POST["employee_id"]) ? sanitize_input($_POST["employee_id"]) : null;
            
            if ($employee_id) {
                try {
                    $employeesModel->updateData($name, $id_ptfi, $position, $crew, $email, $phone, $department_id, $address, $password, $employee_id); 
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."profile");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."profile");
                }
                
            }
        }

        $this->renderView('Employees/profile', 
            [ 
                "menu" => $menu,
                "employee" => $employee,
                "departments" => $departments
            ]
        );
    }

}