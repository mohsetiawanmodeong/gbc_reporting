<?php

class DepartmentsController extends Controller
{ 
    public function index()
    {
        if (!is_logged_in()) {
            Flash::set('error', 'The department page cannot be accessed. You must log in first.');
            redirect(BASE_URL);
        }

        $menu = "Departments"; 
        
        $departmentsModel = $this->loadModel("Departments");
        $departments = $departmentsModel->getAllDepartments();

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = sanitize_input($_POST["name"]);
            $description = sanitize_input($_POST["description"]);
            $department_id = isset($_POST["department_id"]) ? sanitize_input($_POST["department_id"]) : null;

            if (empty($name)) {
                Flash::set('info', 'Name input is required');

            } else {
                if ($department_id) {
                    try {
                        $departmentsModel->updateData($name, $description, $department_id); 
                        Flash::set('success', 'Data successfully updated.');
                        redirect(BASE_URL."departments");
                    } catch (PDOException $e) {
                        Flash::set('error', $e->getMessage());
                        redirect(BASE_URL."departments");
                    }
                    
                } else {
                    try {
                        $departmentsModel->addData($name, $description); 
                        Flash::set('success', 'Data added successfully.');
                        redirect(BASE_URL."departments");
                    } catch (PDOException $e) {
                        Flash::set('error', $e->getMessage());
                        redirect(BASE_URL."departments");
                    }
                }
            }
        }

        // Handle Delete
        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            $department_id = sanitize_input($_GET["id"]);
            try {
                $departmentsModel->deleteData($department_id); 
                Flash::set('success', 'Department data successfully deleted.');
                redirect(BASE_URL."departments");
            } catch (PDOException $e) {
                Flash::set('error', $e->getMessage());
                redirect(BASE_URL."departments");
            }
        }

        $this->renderView('Departments/departments', 
            [ 
                "menu" => $menu,
                "departments" => $departments
            ]
        );
    }
}