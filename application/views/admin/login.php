<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Intan Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #B8D4E3 0%, #1B3B6F 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            padding: 40px;
        }
        .btn-login {
            background: linear-gradient(135deg, #1B3B6F 0%, #4A90E2 100%);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 25px;
            font-weight: 600;
        }
        .btn-login:hover {
            transform: scale(1.02);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card">
                    <h2 class="text-center mb-4" style="color: #1B3B6F;">
                        <i class="fas fa-lock me-2"></i>Admin Login
                    </h2>
                    
                    <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= $this->session->flashdata('error') ?>
                    </div>
                    <?php endif; ?>
                    
                    <?= form_open('admin/login') ?>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                            <?= form_error('username', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                            <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                        </div>
                        <button type="submit" class="btn btn-login w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    <?= form_close() ?>
                    
                    <div class="text-center mt-4">
                        <a href="<?= base_url() ?>" class="text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i>Back to Portfolio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>