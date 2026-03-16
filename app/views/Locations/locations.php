<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-map me-1"></i>
            <?= $menu . " Management" ?>
        </div>
        <div class="card-body">
            <?php if (is_logged_in()):?>
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addEditLocationsModal"><i class="fas fa-plus me-1"></i> Add New Location</button>
            <?php endif; ?>
             <?= Flash::renderFromSession()?>
            <table id="locationsTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <?php if (is_logged_in()):?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach ($locations as $data): ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data["location"]; ?></td>
                        <?php if (is_logged_in()):?>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?php echo $data["id"]; ?>" data-location="<?php echo htmlspecialchars($data["location"]); ?>" data-bs-toggle="modal" data-bs-target="#addEditLocationsModal">Edit/View</button>
                            <a href="<?= BASE_URL . "locations?action=delete&id=" . $data["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? Want to delete <?php echo $data["location"]; ?>')">Delete</a>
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
<div class="modal fade" id="addEditLocationsModal" tabindex="-1" aria-labelledby="addEditLocationsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL . "locations"?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditLocationsModalLabel">Add/Edit Locations</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="location_id" id="location_id">
                    <div class="mb-3">
                        <small class="text-primary d-block">
                            Note : Please, Enter the area name first, then the location  
                            <br>ex: <span class="fw-bold primary-danger">"BG 2640"</span> 
                            <br>ex: <span class="fw-bold primary-danger">"DMLZ P#32 Middle South"</span> 
                            <br>ex: <span class="fw-bold primary-danger">"PB4 P#55"</span> 
                            <br>ex: <span class="fw-bold primary-danger">"GBC P#19 EAST"</span> 
                        </small>
                        <label for="location_name" class="form-label">Locations Name</label>
                        <input type="text" class="form-control" id="location_name" name="location_name" required>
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