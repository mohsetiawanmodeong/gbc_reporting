<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-users me-1"></i>
            <?= $menu . " Management" ?>
        </div>
        <div class="card-body">
            <button type="button" class="btn btn-primary btn-add mb-3" data-bs-toggle="modal" data-bs-target="#addEditEmployeesModal"><i class="fas fa-plus me-1"></i> Add New Employees</button>
             <?= Flash::renderFromSession()?>
            <div class="table-responsive">
            <table id="employeesTable" class="display table table-striped table-bordered table-hover" style="width:100%">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>ID PTFI</th>
                    <th>Email/SN/ID_PTFI</th>
                    <th>Position</th>
                    <th>Department</th>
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

<!-- Add/Edit Modal -->
<div class="modal modal-xl fade" id="addEditEmployeesModal" tabindex="-1" aria-labelledby="addEditEmployeesModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL?>employees" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditEmployeeModalLabel">Add/Edit Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="employee_id" id="employee_id">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label for="employee_name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="employee_name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="mb-3">
                                <label for="employee_idptfi" class="form-label">ID PTFI</label>
                                <input type="text" class="form-control" id="employee_idptfi" name="id_ptfi" required>
                            </div>
                        </div>
                    </div><div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="employee_crew" class="form-label">Crew</label>
                                <select class="form-control" id="employee_crew" name="crew_id" required>
                                    <option value=""></option>
                                        <option value="1">Crew 1</option>
                                        <option value="2">Crew 2</option>
                                        <option value="3">Crew 3</option>
                                        <option value="4">Steady Day</option>
                                        <option value="5">Steady Day Crew 1</option>
                                        <option value="6">Steady Day Crew 2</option>
                                        <option value="7">Steady Day Crew 3</option>
                                </select>
                            </div>
                        </div><div class="col-md-3">
                            <div class="mb-3">
                                <label for="employee_position" class="form-label">Position</label>
                                <select class="form-control" id="employee_position" name="position_id" required>
                                    <option value="">Select Position</option>
                                        <option value="1">Technician</option>
                                        <option value="2">Senior Technician</option>
                                        <option value="3">Foreman</option>
                                        <option value="4">Supervisor</option>
                                        <option value="5">Superintendent</option>
                                        <option value="6">Manager</option>
                                        <option value="7">PTFI</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employee_email" class="form-label">Email/SN/ID</label>
                                <input type="text" class="form-control" id="employee_email" placeholder="This data is used to log in, you can use Email/SN/ID" name="email" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employee_phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="employee_phone" name="phone">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employee_department" class="form-label">Department</label>
                                <select class="form-control" id="employee_department" name="department_id" required>
                                    <option value="">Select Department</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?php echo $dept["id"]; ?>"><?php echo $dept["name"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="employee_address" class="form-label">Address</label>
                        <textarea class="form-control" id="employee_address" name="address" rows="1"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="employee_password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="employee_password" name="password">
                        <div class="form-text">Leave blank to keep current password (for edit).</div>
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
</script>