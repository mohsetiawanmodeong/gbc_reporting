<?php

class AuthController extends Controller
{ 
    
    public function index()
    {
        if (is_logged_in()) {
            Flash::set('info', 'You are already logged in '. $_SESSION["user_name"]);
            redirect(BASE_URL);
        }
        $menu = "Login";
        $message = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = sanitize_input($_POST["email"]);
            $password = sanitize_input($_POST["password"]);

            if (authenticate_admin($email, $password)) {
                Flash::set('success', 'Welcome to Reporting App, '. $_SESSION["user_name"]);
                redirect(BASE_URL);
            } else if (authenticate_employee($email, $password)) {
                Flash::set('success', 'Welcome to Reporting App, '. $_SESSION["user_name"]);
                redirect(BASE_URL);
            } else { 
                Flash::set('error', 'Invalid email or password.');
            }
        }

        $this->renderView('Auth/login', 
            [
                "menu" => $menu
            ]
        ); 
        
    }

    public function logout()
    {
        logout();
        Flash::set('success', 'Logout Successfully.');
        redirect(BASE_URL."auth");
    }

}