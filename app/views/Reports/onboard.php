<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-desktop me-1"></i>
            <?= $menu ?>
        </div>
        <div class="card-body h-40">
            <a href="<?= BASE_URL?>reports/" class="btn btn-warning"><i class="fas fa-arrow-left me-1"></i> Back</a>
            <a href="<?= BASE_URL?>reports/handover_onboard/" class="btn btn-primary"><i class="fas fa-eye me-1"></i>Handover</a>
            <?php if (is_logged_in()):?>
            <a href="<?= BASE_URL?>reports/add_daily_onboard/" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Daily Report</a>
            <?php endif; ?> 

            <div class="row d-flex align-items-end mb-2">
                <div class="col-md-2">
                    <!-- Filter Range Tanggal -->
                    <label for="start_date"  class="form-label">Start: </label>
                    <input type="date" id="start_date" class="form-control" value="<?= date('Y-m-d');?>">
                </div>
                <div class="col-md-2">
                    <label for="end_date"  class="form-label">End: </label>
                    <input type="date" id="end_date" class="form-control" value="<?= date('Y-m-d');?>">
                </div>
                <div class="col-md-2">
                    <label for="crew"  class="form-label">Shift: </label> 
                    <select id="crew" class="form-control">
                        <option value="ALL">All</option>
                        <option value="DS">Day Shift</option>
                        <option value="NS">Night Shift</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="machine"  class="form-label">Machine: </label>
                    <select id="machine" class="form-control">
                        <option value="">All</option>
                        <?php $i=1; foreach ($machines as $data): ?>
                            <option value="<?= $data["id"]; ?>"><?= $data["number"]; ?></option>
                        <?php $i++; endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="location"  class="form-label">Location: </label>
                    <select id="location" class="form-control">
                        <option value="">All</option>
                        <?php $i=1; foreach ($locations as $data): ?>
                            <option value="<?= $data["id"]; ?>"><?= $data["location"]; ?></option>
                        <?php $i++; endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button id="resetBtn" class="btn btn-secondary w-100">🔄️ Reset Filter</button>
                    <button id="exportBtn" class="btn btn-warning  w-100"  >🗃️ Export Excel</button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="reportOnboardTable" class="table table-sm table-striped table-bordered table-hover nowrap">
                    <thead> 
                        <tr  class="no-wrap">
                            <th class="text-nowrap">Date</th>
                            <th class="text-nowrap">Eqp. No</th>
                            <th class="text-nowrap">Model</th> 
                            <th class="text-nowrap">SN</th> 
                            <th class="text-nowrap">SMU</th>
                            <th class="text-nowrap">Job Description</th>
                            <th class="text-nowrap">Location</th>
                            <th class="text-nowrap">Job Status</th>
                            <th class="text-nowrap">Challenge</th>
                            <th class="text-nowrap">Start</th>
                            <th class="text-nowrap">Finish</th>
                            <th class="text-nowrap">Duration</th>
                            <th class="text-nowrap">Crew</th>
                            <th class="text-nowrap">Technician 1</th>
                            <th class="text-nowrap">Technician 2</th>
                            <th class="text-nowrap">Technician 3</th>
                            <th class="text-nowrap">Technician 4</th>
                            <th class="text-nowrap">Technician 5</th>
                            <th class="text-nowrap">Technician 6</th>
                            <th class="text-nowrap">Technician 7</th> 
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>  
        </div>  
    </div>
</div>

<script>
const BASE_URL = "<?= BASE_URL ?>";  
const BASE_URL_EXPORT = "<?= BASE_URL ?>reports/export_onboard";  
const formatted = "<?= date('Y-m-d') ?>";  
</script>
