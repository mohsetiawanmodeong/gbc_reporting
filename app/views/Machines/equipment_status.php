<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-truck me-1"></i>
            <?= $menu . " Management" ?>
        </div>
        <div class="card-body">
            <a href="<?= BASE_URL?>reports/" class="btn btn-warning"><i class="fas fa-arrow-left me-1"></i> Back</a>
            <?php if (is_logged_in()):?>
                <button type="button" class="btn btn-primary btn-add" data-bs-toggle="modal" data-bs-target="#addEditESModal"><i class="fas fa-plus me-1"></i> Add Data</button>
            <?php endif; ?>
                <button id="exportBtn" class="btn btn-success"><i class="fas fa-table"></i> Export Excel</button>
            <?= Flash::renderFromSession()?> 
            <table id="equipmentStatusTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Equipment No</th>
                        <th>HMU</th>
                        <th>Condition</th>
                        <th>Location</th>
                        <th>Shift</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal modal-xl fade" id="addEditESModal" tabindex="-1" aria-labelledby="addEditESModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL . "machines/equipment_status"?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditESModalLabel">Add Machines</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php foreach ($machinesData as $i => $data): ?>
                    <div class="row">
                        <div class="col-md-2">
                            <label for="data_date<?= $i?>" class="form-label">Date</label>
                            <input type="date" value="<?= date('Y-m-d')?>" class="form-control" id="data_date<?= $i?>" name="data_date[]" required>
                        </div>
                        <div class="col-md-2">
                            <label for="data_equipment<?= $i;?>" class="form-label">No Equipment</label>
                            <input type="text" value="<?= $data['equipment_no']?>" class="form-control" id="data_equipment<?= $i;?>" name="data_equipment[]" required>
                        </div>
                        <div class="col-md-2">
                            <label for="data_hmu<?= $i;?>" class="form-label">HMU</label>
                            <input type="text" value="<?= $data['hmu']?>" class="form-control" id="data_hmu<?= $i;?>" name="data_hmu[]" required>
                        </div>
                        <div class="col-md-2">
                            <label for="data_condition<?= $i;?>" class="form-label">Condition</label>
                            <input type="text" value="<?= $data['condition']?>" class="form-control" id="data_condition<?= $i;?>" name="data_condition[]" required>
                        </div>
                        <div class="col-md-2">
                            <label for="data_location<?= $i;?>" class="form-label">Location</label>
                            <input type="text" value="<?= $data['location']?>" class="form-control" id="data_location<?= $i;?>" name="data_location[]" required>
                        </div>
                        <div class="col-md-2">
                            <label for="data_crew<?= $i;?>" class="form-label">Crew</label>
                            <input type="text" class="form-control" id="data_crew<?= $i;?>" name="data_crew[]" required 
                                value="<?php 
                                    echo (date('H') >= 6 && date('H') < 18) 
                                            ? 'D/S Crew ' . $_SESSION['crew'] 
                                            : 'N/S Crew ' . $_SESSION['crew']; 
                                ?>">
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="EditESModal" tabindex="-1" aria-labelledby="EditESModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL . "machines/equipment_status"?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="EditESModalLabel">Add/Edit Machines</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="data_id" id="data_id">
                        <div class="mb-3">
                            <label for="data_edit_date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="data_edit_date" name="data_edit_date" required>
                        </div>
                    <div class="mb-3">
                        <label for="data_edit_equipment" class="form-label">Equipment No</label>
                        <select class="form-control" id="data_edit_equipment" name="data_edit_equipment" required>
                            <option value="">Select Equipment</option>
                                <option value="Minecat 730-471">Minecat 730-471</option>
                                <option value="Minecat 730-533">Minecat 730-533</option>
                                <option value="Minecat 730-470">Minecat 730-470</option>
                                <option value="Minecat Reeler 730-606">Minecat Reeler 730-606</option>
                                <option value="Minecat Reeler 730-557">Minecat Reeler 730-557</option>
                                <option value="TL 730-559">TL 730-559</option>
                                <option value="TL 730-583">TL 730-583</option>
                        </select>
                        <div class="mb-3">
                            <label for="data_edit_hmu" class="form-label">HMU</label>
                            <input type="text" class="form-control" id="data_edit_hmu" name="data_edit_hmu" required>
                        </div>
                        <div class="mb-3">
                            <label for="data_edit_condition" class="form-label">Condition</label>
                            <input type="text" class="form-control" id="data_edit_condition" name="data_edit_condition" required>
                        </div>
                        <div class="mb-3">
                            <label for="data_edit_location" class="form-label">Location</label>
                            <input type="text" class="form-control" id="data_edit_location" name="data_edit_location" required>
                        </div>
                        <div class="mb-3">
                            <label for="data_edit_shift" class="form-label">Crew</label>
                        <select class="form-control" id="data_edit_shift" name="data_edit_shift" required>
                            <option value="">Select Equipment</option>
                                <option value="D/S Crew 1">D/S Crew 1</option>
                                <option value="D/S Crew 2">D/S Crew 2</option>
                                <option value="D/S Crew 3">D/S Crew 3</option>
                                <option value="N/S Crew 1">N/S Crew 1</option>
                                <option value="N/S Crew 2">N/S Crew 2</option>
                                <option value="N/S Crew 3">N/S Crew 3</option>
                        </select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
const BASE_URL = "<?= BASE_URL ?>"; 
const formatted = "<?= date('Y-m-d') ?>";  

</script>