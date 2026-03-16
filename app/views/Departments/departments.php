<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-sitemap me-1"></i>
            <?= $menu . " Management" ?>
        </div>
        <div class="card-body">
            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addEditDepartmentModal"><i class="fas fa-plus me-1"></i> Add New Department</button>
             <?= Flash::renderFromSession()?>
            <table id="departmentsTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach ($departments as $data): ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data["name"]; ?></td>
                        <td><?php echo $data["description"]; ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?php echo $data["id"]; ?>" data-name="<?php echo htmlspecialchars($data["name"]); ?>" data-description="<?php echo htmlspecialchars($data["description"]); ?>" data-bs-toggle="modal" data-bs-target="#addEditDepartmentModal">Edit/View</button>
                            <a href="<?= BASE_URL . "departments?action=delete&id=" . $data["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? Want to delete <?php echo $data["name"]; ?>')">Delete</a>
                        </td>
                    </tr>
                    <?php $i++; endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="addEditDepartmentModal" tabindex="-1" aria-labelledby="addEditDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL . "departments"?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditDepartmentModalLabel">Add/Edit Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="department_id" id="department_id">
                    <div class="mb-3">
                        <label for="department_name" class="form-label">Department Name</label>
                        <input type="text" class="form-control" id="department_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="department_description" class="form-label">Description</label>
                        <textarea class="form-control" id="department_description" name="description" rows="3"></textarea>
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