<!-- Page content wrapper-->
<div id="page-content-wrapper">
<!-- Top navigation-->
<nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom mb-3">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mt-2 mt-lg-0">
                <li class="nav-item"><a class="nav-link <?= $menu == "Dashboard" ? "active" : ""; ?>" href="<?= BASE_URL ?>">Dashboard</a></li>
                <?php if(is_logged_in()): ?>
                    <li class="nav-item"><a class="nav-link <?= $menu == "Departments" ? "active" : ""; ?>" href="<?= BASE_URL ?>departments">Departments</a></li>
                    <li class="nav-item"><a class="nav-link <?= $menu == "Employees" ? "active" : ""; ?>" href="<?= BASE_URL ?>employees">Employees</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link <?= $menu == "Machines" ? "active" : ""; ?>" href="<?= BASE_URL ?>machines">Machines</a></li>
                <li class="nav-item"><a class="nav-link <?= $menu == "Locations" ? "active" : ""; ?>" href="<?= BASE_URL ?>locations">Locations</a></li>
                <li class="nav-item"><a class="nav-link <?= (strpos($menu, "Reports") !== false)  ? "active" : ""; ?>" href="<?= BASE_URL ?>reports">Reports</a></li>
                <li class="nav-item"><a class="nav-link " href="http://ttd-app/jadwal-sholat/" target="_blank">Jadwal Sholat & Imsakiyah</a></li>

		<!-- 
		<?php if( isset($_SESSION["user_id"]) && $_SESSION["user_id"] == 7): ?>
                	<li class="nav-item"><a class="nav-link <?= $menu == "Admin" ? "active" : ""; ?>" href="<?= BASE_URL ?>admin">Admin</a></li>
		<?php endif; ?>
		-->
            </ul>


	    <?php

	    $crewLabel = 'Unknown';

	    if (!isset($_SESSION['crew'])) {
	        $crewLabel = 'Unknown';
	    } elseif ($_SESSION['crew'] == 1) {
	        $crewLabel = 'Crew 1';
	    } elseif ($_SESSION['crew'] == 2) {
	        $crewLabel = 'Crew 2';
	    } elseif ($_SESSION['crew'] == 3) {
	        $crewLabel = 'Crew 3';
	    } elseif ($_SESSION['crew'] == 4) {
	        $crewLabel = 'Steady Day';	   
	    } elseif ($_SESSION['crew'] == 5) {
	        $crewLabel = 'Steady Day Crew 1';
	    } elseif ($_SESSION['crew'] == 6) {
	        $crewLabel = 'Steady Day Crew 2';
	    } elseif ($_SESSION['crew'] == 7) {
	        $crewLabel = 'Steady Day Crew 3';
	    } else {
	        $crewLabel = 'Unknown';
	    }
	    ?>


            <ul class="navbar-nav mt-2 ms-auto mt-lg-0">
		<li class="nav-item"><a class="nav-link active text-warning">GBC REPORT</a></li>
                <li class="nav-item dropdown ">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?= is_logged_in() ? $_SESSION["user_name"] . " | " . $crewLabel : 'Guest';?></a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <?php  if(is_logged_in()) :?>
                        <a class="dropdown-item <?= $menu == "Profiles" ? "active" : ""; ?>" href="<?= BASE_URL?>profile">Profile</a>
                        <a class="dropdown-item" onclick="return confirm('Are you sure you want to log out?');" href="<?= BASE_URL ?>auth/logout" >Logout</a>  
                    <?php else: ?>
                        <a class="dropdown-item"  href="<?= BASE_URL ?>auth" >Login</a>  
                    <?php endif; ?>

                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>