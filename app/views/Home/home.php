<div class="row">
    <div class="col-md-12">
        <?= Flash::renderFromSession()?>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="row">
            <div class="col-md-4">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">Total Machines: <?=  $countMachines; ?></div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="<?= BASE_URL ?>machines">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white mb-4">
                    <div class="card-body">Total Locations: <?= $countLocations; ?></div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="<?= BASE_URL ?>locations">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">Total Reports: <?= $countReports; ?></div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="<?= BASE_URL ?>reports">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div>
                    <canvas id="lineChart" height="120"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div>
                    <canvas id="barChart" width="400" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Current Status Equipment</h4>
                <table class="table table-sm table-table table-striped table-bordered table-hover" >
                    <thead>
                            <tr>
				<th>
                                    Date.
                                </th>  
                                <th>
                                    Equipment No.
                                </th>                        
                                <th>
                                    HMU.
                                </th>                        
                                <th>
                                    Condition
                                </th>                        
                                <th>
                                    Location
                                </th> 
                            </tr>                       
                    </thead>
                    <tbody>
                        <?php foreach($machinesData as $data):?>
                            <tr>
				<td>
                                    <?= $data['date']?>
                                </td>
                                <td>
                                    <?= $data['equipment_no']?>
                                </td>
                                <td>
                                    <?= $data['hmu']?>
                                </td>
                                <td>
                                   <?php
$condition = isset($data['condition']) ? trim((string)$data['condition']) : '';

if (strcasecmp($condition, 'good') === 0): ?>
    <span class="badge bg-success">Good</span>
<?php else: ?>
    <span class="badge bg-danger"><?= htmlspecialchars($condition, ENT_QUOTES, 'UTF-8') ?></span>
<?php endif; ?>
                                </td>
                                <td>
                                    <?= $data['location']?>
                                </td>
                            </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div id="carouselExampleAutoplaying" class="carousel slide carousel-dark" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                <img src="assets/img/1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                <img src="assets/img/srld 1.png" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                <img src="assets/img/srld 2.png" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                <img src="assets/img/srld 3.png" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div> 

<script>
const BASE_URL = "<?= BASE_URL ?>"; 
</script>