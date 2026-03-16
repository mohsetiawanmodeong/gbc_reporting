<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-user-edit me-1"></i>
        <?= $menu  ?>
    </div>
    <div class="card-body">
        <?= Flash::renderFromSession()?>
        <div class="row">
            <div class="col-md-6">
                <form action="<?= BASE_URL?>profile" method="POST" class="border p-3">
                        <input type="hidden" name="employee_id" id="employee_id" value="<?= $employee['id']?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="employee_name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="employee_name" name="name" required value="<?= $employee['name']?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="employee_idptfi" class="form-label">ID PTFI</label>
                                    <input type="text" class="form-control" id="employee_idptfi" name="id_ptfi" required value="<?= $employee['id_ptfi']?>">
                                </div>
                            </div>
                        </div><div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="employee_crew" class="form-label">Crew</label>
                                    <select class="form-control" id="employee_crew" name="crew_id" required>
                                        <option value="">Select Crew</option>
                                            <option value="1" <?= $employee['crew'] == 1 ? 'selected':'' ;?> >Crew 1</option>
                                            <option value="2" <?= $employee['crew'] == 2 ? 'selected':'' ;?> >Crew 2</option>
                                            <option value="3" <?= $employee['crew'] == 3 ? 'selected':'' ;?> >Crew 3</option>
                                            <option value="4" <?= $employee['crew'] == 4 ? 'selected':'' ;?> >Steady Day</option>
                                            <option value="5" <?= $employee['crew'] == 5 ? 'selected':'' ;?> >Steady Day Crew 1</option>
                                            <option value="6" <?= $employee['crew'] == 6 ? 'selected':'' ;?> >Steady Day Crew 2</option>
                                            <option value="7" <?= $employee['crew'] == 7 ? 'selected':'' ;?> >Steady Day Crew 3</option>
                                    </select>
                                </div>
                            </div><div class="col-md-3">
                                <div class="mb-3">
                                    <label for="employee_position" class="form-label">Position</label>
                                    <select class="form-control" id="employee_position" name="position_id" required>
                                        <option value="">Select Position</option>
                                            <option value="1" <?= $employee['position'] == 1 ? 'selected':'' ;?> >Technician</option>
                                            <option value="2" <?= $employee['position'] == 2 ? 'selected':'' ;?>>Senior Technician</option>
                                            <option value="3" <?= $employee['position'] == 3 ? 'selected':'' ;?>>Foreman</option>
                                            <option value="4" <?= $employee['position'] == 4 ? 'selected':'' ;?>>Supervisor</option>
                                            <option value="5" <?= $employee['position'] == 5 ? 'selected':'' ;?>>Superintendent</option>
                                            <option value="6" <?= $employee['position'] == 6 ? 'selected':'' ;?>>Manager</option>
                                            <option value="7" <?= $employee['position'] == 7 ? 'selected':'' ;?>>PTFI</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="employee_email" class="form-label">Email/SN/ID</label>
                                    <input type="text" class="form-control" id="employee_email" placeholder="This data is used to log in, you can use Email/SN/ID" name="email" required value="<?= $employee['email']?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="employee_phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="employee_phone" name="phone" value="<?= $employee['phone']?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="employee_department" class="form-label">Department</label>
                                    <select class="form-control" id="employee_department" name="department_id" required>
                                        <option value="">Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept["id"]; ?>"  <?= $employee['department_id'] == $dept["id"] ? 'selected':'' ;?>><?= $dept["name"]; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="employee_address" class="form-label">Address</label>
                            <textarea class="form-control" id="employee_address" name="address" rows="2"><?= $employee['address']?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="employee_password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="employee_password" name="password">
                            <div class="form-text">Leave blank to keep current password (for edit).</div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save changes</button>
                </form>
            </div>
        </div>
        
    </div>  
</div>