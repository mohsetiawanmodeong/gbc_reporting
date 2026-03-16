<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-desktop me-1"></i> 
            <?= $menu ?>
        </div>
        <div class="card-body h-40">
            <a href="<?= BASE_URL?>reports/haulage/" class="btn btn-warning"><i class="fas fa-arrow-left me-1"></i> Back</a>
            <?php if (is_logged_in()):?>
            <button type="button" class="btn btn-primary btn-add" data-bs-toggle="modal" data-bs-target="#addEditReportModal"><i class="fas fa-plus me-1"></i> Add New Handover</button>
             <div class="row my-2  align-items-end">
                <div class="col-md-2"> 
                    <label for="to_crew"  class="form-label">To Crew: </label>
                    <select class="form-control" name="to_crew" id="to_crew">
                        <option value="">Select Crew</option>
                        <option value="1" <?= $_SESSION['crew'] == 1 ? "class='d-none'": ''; ?>>1</option>
                        <option value="2" <?= $_SESSION['crew'] == 2 ? "class='d-none'": ''; ?>>2</option>
                        <option value="3" <?= $_SESSION['crew'] == 3 ? "class='d-none'": ''; ?>>3</option>
                    </select>
                </div>
                <div class="col-md-3"> 
                    <button id="exportBtn" class="btn btn-success"><i class="fas fa-table"></i> Export Excel</button>
                </div>
            </div>
            <?php endif; ?>
             <?= Flash::renderFromSession()?>
            <table id="handoverTable" class="table table-striped table-bordered text-center">
                <thead>
                    <tr>
                        <th>No unit/Panel</th>
                        <th>Task Description</th>
                        <th>Schedule Plan</th>
                        <th>Location</th>
                        <th>Urgently</th>
                        <?php if (is_logged_in()):?>
                        <th>Action</th>
                        <?php  endif;?>

                    </tr>
                </thead>
                <tbody >
                    <?php $i=1; foreach ($handover as $data): ?>
                    <tr>
                        <td><?php echo $data["no_panel"]; ?></td>
                        <td><?php echo nl2br(html_entity_decode($data["task_description"], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo $data["schedule_plan"]; ?></td>
                        <td><?php echo $data["location"]; ?></td>
                        <td>
                            <?php 
                                if($data["urgently"] == 1) {
                                    echo "<span class='badge text-bg-danger'> P1</span>";
                                }elseif($data["urgently"] == 2){
                                    echo "<span class='badge text-bg-warning'> P2</span>";
                                }else{
                                    echo "<span class='badge text-bg-info'> P3</span>";

                                }
                            ?>
                        </td>
                        <?php if (is_logged_in()):?>
                        <td>
                            <!-- <button type="button" class="btn btn-success-sm btn-warning edit-btn" data-id="<?php echo $data["id"]; ?>" data-no_panel="<?php echo htmlspecialchars($data["no_panel"]); ?>" data-task_description="<?php echo htmlspecialchars($data["task_description"]); ?>" data-schedule_plan="<?php echo htmlspecialchars($data["schedule_plan"]); ?>" data-location="<?php echo htmlspecialchars($data["location"]); ?>" data-urgently="<?php echo htmlspecialchars($data["urgently"]); ?>" data-bs-toggle="modal" data-bs-target="#addEditReportModal">Edit/View</button> -->
                            <button type="button" 
                                    class="btn btn-success-sm btn-warning edit-btn" 
                                    data-id="<?php echo $data["id"]; ?>" 
                                    data-no_panel="<?php echo htmlspecialchars($data["no_panel"]); ?>" 
                                    data-task_description="<?php echo htmlspecialchars(html_entity_decode($data["task_description"], ENT_QUOTES, 'UTF-8')); ?>" 
                                    data-schedule_plan="<?php echo htmlspecialchars($data["schedule_plan"]); ?>" 
                                    data-location="<?php echo htmlspecialchars($data["location"]); ?>" 
                                    data-urgently="<?php echo htmlspecialchars($data["urgently"]); ?>" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#addEditReportModal">
                                Edit/View
                            </button>
                            <a href="<?= BASE_URL . "reports/handover_haulage?action=delete&id=" . $data["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? Want to delete <?php echo $data["no_panel"]; ?>')">Delete</a>
                        </td>
                        <?php  endif;?>
                    </tr>
                    <?php $i++; endforeach; ?>
                </tbody>
            </table>
        </div>  
    </div>
</div>

    <div class="modal fade modal-lg" id="addEditReportModal" tabindex="-1" aria-labelledby="addEditReportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= BASE_URL?>reports/handover_haulage" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditReportModalLabel">Add/Edit Report</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="report_id" id="report_id">
                        <input type="hidden" name="type" id="type" value="3">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="no_panel" class="form-label">No Unit/Panel</label>
                                <input type="text" class="form-control" id="no_panel" name="no_panel" placeholder="No Unit/Panel" required>
                            </div>
                            <div class="col-md-9">
                                <label for="task_description" class="form-label">Task Description</label>
                                <textarea class="form-control" id="task_description" name="task_description" rows="5" placeholder="Task Description" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="schedule_plan" class="form-label">Schedule Plan</label>
                                <input type="text" class="form-control" id="schedule_plan" name="schedule_plan" placeholder="Schedule Plan" required >
                            </div>
                            <div class="col-md-4">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" placeholder="Location" required >
                            </div>
                            <div class="col-md-4">
                                <label for="urgently" class="form-label">Urgently</label>
                                <select class="form-control" id="urgently" name="urgently" placeholder="Urgently" required>
                                    <option value="1">P1</option>
                                    <option value="2">P2</option>
                                    <option value="3">P3</option>
                                </select>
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
    </script>