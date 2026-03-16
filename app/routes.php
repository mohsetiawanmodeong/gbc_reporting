<?php

// Define an array of routes for the application
$routes = [
    
    '' => ['controller' => 'HomeController', 'method' => 'index'],

    'home' => ['controller' => 'HomeController', 'method' => 'index'],
    'home/getData' => ['controller' => 'HomeController', 'method' => 'getData'],
    'home/getData2' => ['controller' => 'HomeController', 'method' => 'get7Days'],
    
    'auth' => ['controller' => 'AuthController', 'method' => 'index'],
    'auth/logout' => ['controller' => 'AuthController', 'method' => 'logout'],

    'departments' => ['controller' => 'DepartmentsController', 'method' => 'index'],

    'locations' => ['controller' => 'LocationsController', 'method' => 'index'],

    'machines' => ['controller' => 'MachinesController', 'method' => 'index'],
    'machines/equipment_status' => ['controller' => 'MachinesController', 'method' => 'equipment_status'],

    'profile' => ['controller' => 'EmployeesController', 'method' => 'profile'],

    'admin' => ['controller' => 'AdminController', 'method' => 'index'],
    'admin/export_sql' => ['controller' => 'AdminController', 'method' => 'export_sql'],

    'reports' => ['controller' => 'ReportsController', 'method' => 'index'],

    'reports/onboard' => ['controller' => 'ReportsController', 'method' => 'onboard'],
    'reports/add_daily_onboard' => ['controller' => 'ReportsController', 'method' => 'add_daily_onboard'],
    'reports/handover_onboard' => ['controller' => 'ReportsController', 'method' => 'handover_onboard'],
    'reports/handover_haulage' => ['controller' => 'ReportsController', 'method' => 'handover_haulage'],
    'reports/handover_offboard' => ['controller' => 'ReportsController', 'method' => 'handover_offboard'],

    'reports/id' => ['controller' => 'ReportsController', 'method' => 'get_data_by'],
    'reports/id2' => ['controller' => 'ReportsController', 'method' => 'get_data_by2'],
    'reports/id3' => ['controller' => 'ReportsController', 'method' => 'get_data_by3'],
    
    'reports/server' => ['controller' => 'ReportsController', 'method' => 'server'],
    'reports/server2' => ['controller' => 'ReportsController', 'method' => 'server2'],
    'reports/server3' => ['controller' => 'ReportsController', 'method' => 'server3'],
    'reports/server_onboard' => ['controller' => 'ReportsController', 'method' => 'server_onboard'],
    'reports/server_haulage' => ['controller' => 'ReportsController', 'method' => 'server_haulage'],
    'reports/server_offboard' => ['controller' => 'ReportsController', 'method' => 'server_offboard'],
    
    'reports/export_onboard' => ['controller' => 'ReportsController', 'method' => 'export_onboard'],
    'reports/export_haulage' => ['controller' => 'ReportsController', 'method' => 'export_haulage'],
    'reports/export_offboard' => ['controller' => 'ReportsController', 'method' => 'export_offboard'],
    'reports/export_om' => ['controller' => 'ReportsController', 'method' => 'export_om'],

    'reports/set_up_manpower' => ['controller' => 'ReportsController', 'method' => 'set_up_manpower'],
    'reports/change_status' => ['controller' => 'ReportsController', 'method' => 'change_status'],

    'reports/offboard' => ['controller' => 'ReportsController', 'method' => 'offboard'],
    'reports/add_daily_offboard' => ['controller' => 'ReportsController', 'method' => 'add_daily_offboard'],
    'reports/haulage' => ['controller' => 'ReportsController', 'method' => 'haulage'],
    'reports/add_daily_haulage' => ['controller' => 'ReportsController', 'method' => 'add_daily_haulage'],
    
    'employees' => ['controller' => 'EmployeesController', 'method' => 'index'],
    'employees/server' => ['controller' => 'EmployeesController', 'method' => 'server'],
    'employees/id' => ['controller' => 'EmployeesController', 'method' => 'get_data_by'],


    'machines/server' => ['controller' => 'MachinesController', 'method' => 'server'],
    'machines/id' => ['controller' => 'MachinesController', 'method' => 'get_data_by'] 
];

?>