
  <div class="container" style="max-width: 400px; margin-top:10%;">
    <div class="card shadow-lg">
        <div class="card-header">
            <h4 class="text-center text-secondary">Login Page</h4>
             <?= Flash::renderFromSession()?>
        </div>
        <div class="card-body">
            <form action="<?= BASE_URL;?>auth" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email/SN/ID</label>
                    <input type="text" class="form-control" name="email" id="email" placeholder="Email/SN/ID" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
        </div>
        <div class="card-footer">
            <a href="<?= BASE_URL ?>" class="text-center d-block btn-sm btn btn-secondary">Back to Home</a>
        </div>
    </div>
  </div>