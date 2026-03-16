<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-truck me-1"></i>
            <?= $menu . " Management" ?>
        </div>
        <div class="card-body">
            <?php if (is_logged_in()):?>
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addEditMachinesModal"><i class="fas fa-plus me-1"></i> Add New Machines</button>
            <?php endif; ?>
            <?= Flash::renderFromSession()?>
            <table id="machinesTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>SN</th>
                        <th>Model</th>
                        <th>Number</th>
                        <?php if (is_logged_in()):?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach ($machines as $data): ?>
                    <tr>
                        <td><?= $i; ?></td>
                        <td><?= $data["type"] == 1 ? 'Command' : ($data["type"] == 2 ? 'Fleet' : 'Not Yet Set'); ?></td>
                        <td><?= $data["sn"]; ?></td>
                        <td><?= $data["model"]; ?></td>
                        <td><?= $data["number"]; ?></td>
                        <?php if (is_logged_in()):?>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?= $data["id"]; ?>" data-type="<?= $data["type"] == 0 ? '' : htmlspecialchars($data["type"]);  ?>" data-sn="<?= htmlspecialchars($data["sn"]);  ?>" data-model="<?= htmlspecialchars($data["model"]);  ?>" data-number="<?= htmlspecialchars($data["number"]);  ?>" data-bs-toggle="modal" data-bs-target="#addEditMachinesModal">Edit/View</button>
                            <a href="<?= BASE_URL . "machines?action=delete&id=" . $data["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? Want to delete <?= $data["number"]; ?>')">Delete</a>
                        </td>
                        <?php endif; ?>

                    </tr>
                    <?php $i++; endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="addEditMachinesModal" tabindex="-1" aria-labelledby="addEditMachinesModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL . "machines"?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditMachinesModalLabel">Add/Edit Machines</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="machine_id" id="machine_id">
                    <div class="mb-3">
                        <label for="machine_type" class="form-label">Type</label>
                        <select class="form-control" id="machine_type" name="machine_type" required>
                            <option value="">Select Type</option>
                                <option value="1">Command</option>
                                <option value="2">Fleet</option>
                        </select>
                        <div class="mb-3">
                            <label for="machine_sn" class="form-label">SN</label>
                            <input type="text" class="form-control" id="machine_sn" name="machine_sn" required>
                        </div>
                        <div class="mb-3">
                            <label for="machine_model" class="form-label">Model</label>
                            <input type="text" class="form-control" id="machine_model" name="machine_model" required>
                        </div>
                        <div class="mb-3">
                            <label for="machine_number" class="form-label">Number</label>
                            <input type="text" class="form-control" id="machine_number" name="machine_number" required>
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