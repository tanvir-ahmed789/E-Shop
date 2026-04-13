<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 text-danger"><i class="bi bi-shield-lock"></i> Admin Login</h2>
                    <form method="POST" action="<?= base_path('admin/login') ?>">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div class="mb-3">
                            <label class="form-label">Admin Email</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Admin Login</button>
                    </form>
                    <p class="text-center mt-3">
                        <a href="<?= base_path('login') ?>">Regular User Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
