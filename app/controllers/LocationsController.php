<?php

class LocationsController extends Controller
{ 
    public function index()
    {
        $menu = "Locations"; 
        
        $locationsModel = $this->loadModel("Locations");
        $locations = $locationsModel->getAllLocations();

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (!is_logged_in()) {
                Flash::set('error', 'The location add/edit page cannot be accessed. You must log in first.');
                redirect(BASE_URL."locations");
            }
            $location = sanitize_input($_POST["location_name"]);
            $location_id = isset($_POST["location_id"]) ? sanitize_input($_POST["location_id"]) : null;
            if ($location_id) {
                try {
                    $locationsModel->updateData($location, $location_id); 
                    Flash::set('success', 'Data successfully updated.');
                    redirect(BASE_URL."locations");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."locations");
                }
                
            } else {
                try {
                    $locationsModel->addData($location); 
                    Flash::set('success', 'Data added successfully.');
                    redirect(BASE_URL."locations");
                } catch (PDOException $e) {
                    Flash::set('error', $e->getMessage());
                    redirect(BASE_URL."locations");
                }
            }
            
        }

        // Handle Delete
        if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
            if (!is_logged_in()) {
                Flash::set('error', 'The location delete page cannot be accessed. You must log in first.');
                redirect(BASE_URL."locations");
            }
            $location_id = sanitize_input($_GET["id"]);
            try {
                $locationsModel->deleteData($location_id); 
                Flash::set('success', 'Location data successfully deleted.');
                redirect(BASE_URL."locations");
            } catch (PDOException $e) {
                Flash::set('error', $e->getMessage());
                redirect(BASE_URL."locations");
            }
        }

        $this->renderView('Locations/locations', 
            [ 
                "menu" => $menu,
                "locations" => $locations
            ]
        );
    }
}