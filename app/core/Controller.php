<?php

class Controller
{
    protected function loadModel($model)
    {
        // Include the model file from the models directory
        require_once '../app/models/' . $model . '.php';
        // Instantiate and return the model object
        return new $model;
    }

    // Method to render a view
    // Takes the view path, data array, and optional title as parameters
    protected function renderView($viewPath, $data = [], $title = "GBC Reporting")
    {
        // Extract the data array into individual variables
        extract($data);
        // Include the layout file from the views directory
        require_once '../app/views/layout.php';
    }
}