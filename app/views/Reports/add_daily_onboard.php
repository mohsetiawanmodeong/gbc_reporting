<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-desktop me-1"></i>
            <?= $menu  ?> 
        </div>
        <div class="card-body h-40">
            <a href="<?= BASE_URL?>reports/onboard/" class="btn btn-warning"><i class="fas fa-arrow-left me-1"></i> Back</a>
            <button type="button" class="btn btn-primary btn-add" data-bs-toggle="modal" data-bs-target="#addEditReportModal"><i class="fas fa-plus me-1"></i> Add New Report</button>
            <?= Flash::renderFromSession()?>
            <div class="row my-2  align-items-end">
                <div class="col-md-3">
                    <label for="start_date"  class="form-label">Date: </label>
                    <input type="date" id="start_date" name="start_date" class="form-control" value="<?= date('Y-m-d');?>">
                </div> 
                <div class="col-md-3"> 
                    <label for="shift"  class="form-label">Shift: </label>
                    <select class="form-control" name="shift" id="shift">
                        <option value="DS" <?= $shift == "DS" ? 'selected': '';?>>Day Shift (06.00 - 18.00)</option>
                        <option value="NS" <?= $shift == "NS" ? 'selected': '';?>>Night Shift (18.00 - 06.00)</option>
                        <option value="ALL">All Shift</option>
                    </select>
                </div>
                <div class="col-md-4"> 
                    <button id="exportBtn" class="btn btn-success"><i class="fas fa-table"></i> Export Excel</button>
                </div>
            </div>
            <div class="table-responsive">
            <table id="reportTable" class="table table-sm table-striped table-bordered table-hover nowrap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Date Time</th>
                        <th>Machine</th> 
                        <th>Job Description</th> 
                        <th>Location</th>
                        <th>Duration</th>
                        <th>Crew</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            </div>   
        </div>  
    </div>
</div>


    <div class="modal fade modal-xl" id="addEditReportModal" tabindex="-1" aria-labelledby="addEditReportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= BASE_URL?>reports/add_daily_onboard" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditReportModalLabel">Add/Edit Report</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="report_id" id="report_id">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="report_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="report_date" name="report_date" required >
                            </div>
                            <div class="col-md-3">
                                <label for="report_id_machine" class="form-label">Machine</label>
                                <select class="form-control" id="report_id_machine" name="report_id_machine" required>
                                    <option value="">Select Machine</option>
                                    <?php foreach ($machines as $d): ?>
                                        <option value="<?= $d["id"]; ?>"><?= $d["number"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="report_smu" class="form-label">SMU</label>
                                <input type="text" class="form-control" id="report_smu" name="report_smu" required>
                            </div>
                            <div class="col-md-3">
                                <label for="report_id_location" class="form-label">Locations</label>
                                <select class="form-control" id="report_id_location" name="report_id_location" required>
                                    <option value="">Select Location</option>
                                    <?php foreach ($locations as $d): ?>
                                        <option value="<?= $d["id"]; ?>" <?= $d["id"] == "175" ? "selected":""; ?>><?= $d["location"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <label for="report_job_description" class="form-label">Job Description</label>
                                <a class="btn btn-sm  btn-outline-success" id="copy_dcc">DC Command</a>
                                <a class="btn btn-sm  btn-outline-success" id="copy_dcf">DC Fleet</a>
                                <textarea class="form-control" id="report_job_description" name="report_job_description" rows="5" required></textarea>
                            </div>
                            <div class="col-md-3">
                                <label for="report_job_status" class="form-label">Status</label>
                                <select class="form-control" id="report_job_status" name="report_job_status" required>
                                    <option value="1">Inprogress</option>
                                    <option value="2" selected>Complete</option>
                                    <option value="3">Continue</option>
                                </select>
                                    <label for="report_challenge" class="form-label">Challenge</label>
                                    <input type="text" class="form-control" id="report_challenge" name="report_challenge" >
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <label for="report_start" class="form-label">Start</label>
                                <input type="datetime-local" class="form-control" id="report_start" name="report_start" required>
                            </div>
                            <div class="col-md-3">
                                <label for="report_finish" class="form-label">Finish</label>
                                <input type="datetime-local" class="form-control" id="report_finish" name="report_finish" required>
                            </div>
                            <div class="col-md-3">
                                <label for="report_duration" class="form-label">Duration (Minutes)</label>
                                <input type="number" class="form-control" id="report_duration" name="report_duration" required>
                            </div>
                            <div class="col-md-3">
                                <label for="report_crew" class="form-label">Crew</label>
                                <input type="text" class="form-control" id="report_crew" name="report_crew" value="<?php
                                    $now2 = date("H:i");
                                    if ($now2 >= "06:01" && $now2 <= "18.00") {
                                        $date_shift = "D"; 
                                    } else {
                                        $date_shift = "N"; 
                                    }
                                    echo "Crew " . $_SESSION["crew"]. " - " .$date_shift. "S";
                                ?>
                                " >
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-md-3">
                                <label for="report_id_technician1" class="form-label">Technician1</label>
                                <select class="form-control" id="report_id_technician1" name="report_id_technician1" required>
                                    <option value="">Select Technician</option>
                                    <?php foreach ($employees as $d): ?>
                                        <option value="<?= $d["id"]; ?>"><?= $d["name"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="report_id_technician2" class="form-label">Technician2</label>
                                <select class="form-control" id="report_id_technician2" name="report_id_technician2">
                                    <option value="">Select Technician</option>
                                    <?php foreach ($employees as $d): ?>
                                        <option value="<?= $d["id"]; ?>"><?= $d["name"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="report_id_technician3" class="form-label">Technician3</label>
                                <select class="form-control" id="report_id_technician3" name="report_id_technician3" >
                                    <option value="">Select Technician</option>
                                    <?php foreach ($employees as $d): ?>
                                        <option value="<?= $d["id"]; ?>"><?= $d["name"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="report_id_technician4" class="form-label">Technician4</label>
                                <select class="form-control" id="report_id_technician4" name="report_id_technician4" >
                                    <option value="">Select Technician</option>
                                    <?php foreach ($employees as $d): ?>
                                        <option value="<?= $d["id"]; ?>"><?= $d["name"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="report_id_technician5" class="form-label">Technician5</label>
                                <select class="form-control" id="report_id_technician5" name="report_id_technician5" >
                                    <option value="">Select Technician</option>
                                    <?php foreach ($employees as $d): ?>
                                        <option value="<?= $d["id"]; ?>"><?= $d["name"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="report_id_technician6" class="form-label">Technician6</label>
                                <select class="form-control" id="report_id_technician6" name="report_id_technician6" >
                                    <option value="">Select Technician</option>
                                    <?php foreach ($employees as $d): ?>
                                        <option value="<?= $d["id"]; ?>"><?= $d["name"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="report_id_technician7" class="form-label">Technician7</label>
                                <select class="form-control" id="report_id_technician7" name="report_id_technician7" >
                                    <option value="">Select Technician</option>
                                    <?php foreach ($employees as $d): ?>
                                        <option value="<?= $d["id"]; ?>"><?= $d["name"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-warning">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    const BASE_URL = "<?= BASE_URL ?>";  
    const formatted = "<?= tgl_skrg_dt()->format('Y-m-d') ?>";  
    </script>