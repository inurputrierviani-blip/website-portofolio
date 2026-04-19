<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Intan Portfolio</title>
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- JQUERY - HARUS PERTAMA (sebelum Bootstrap JS) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        :root {
            --pastel-blue: #B8D4E3;
            --dark-blue: #1B3B6F;
            --accent-blue: #4A90E2;
            --soft-blue: #E8F0FE;
            --white: #FFFFFF;
            --gray-light: #F8F9FA;
            --primary-blue: #4A90E2;
            --light-blue: #A8D0E6;
            --success-green: #50C878;
            --warning-orange: #F39C12;
            --danger-red: #FF6B6B;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8f0fe 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--dark-blue) 0%, #2C5F8A 100%);
            min-height: 100vh;
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            width: 25px;
        }
        
        .navbar-top {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 20px;
        }
        
        .content-wrapper {
            padding: 20px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--dark-blue), var(--accent-blue));
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(27, 59, 111, 0.3);
        }
        
        .btn-outline-primary {
            color: var(--primary-blue);
            border-color: var(--primary-blue);
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
        }
        
        .btn-outline-danger {
            color: var(--danger-red);
            border-color: var(--danger-red);
            transition: all 0.3s ease;
        }
        
        .btn-outline-danger:hover {
            background: var(--danger-red);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-outline-info {
            color: var(--accent-blue);
            border-color: var(--accent-blue);
            transition: all 0.3s ease;
        }
        
        .btn-outline-info:hover {
            background: var(--accent-blue);
            color: white;
            transform: translateY(-2px);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--pastel-blue), white);
            border-radius: 15px 15px 0 0 !important;
            border-bottom: 2px solid var(--accent-blue);
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--dark-blue);
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(74, 144, 226, 0.05);
        }
        
        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .badge.bg-success {
            background: var(--success-green) !important;
        }
        
        .badge.bg-danger {
            background: var(--danger-red) !important;
        }
        
        .badge.bg-warning {
            background: var(--warning-orange) !important;
        }
        
        .badge.bg-primary {
            background: var(--primary-blue) !important;
        }
        
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--pastel-blue), white);
            border-radius: 20px 20px 0 0;
            border-bottom: 2px solid var(--accent-blue);
        }
        
        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
        }
        
        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #dee2e6;
            padding: 10px 15px;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--dark-blue);
            margin-bottom: 5px;
        }
        
        .nav-tabs {
            border-bottom: 2px solid var(--pastel-blue);
        }
        
        .nav-tabs .nav-link {
            color: var(--dark-blue);
            border: none;
            padding: 12px 20px;
            border-radius: 10px 10px 0 0;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-tabs .nav-link:hover {
            background: var(--soft-blue);
            color: var(--primary-blue);
        }
        
        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            border: none;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
        }
        
        .list-group-item {
            border: none;
            border-bottom: 1px solid var(--pastel-blue);
            padding: 15px 20px;
            transition: all 0.3s ease;
        }
        
        .list-group-item:hover {
            background: var(--soft-blue);
        }
        
        .list-group-item.bg-light {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb) !important;
        }
        
        .rounded-4 {
            border-radius: 20px !important;
        }
        
        .rounded-3 {
            border-radius: 12px !important;
        }
        
        .transition-all {
            transition: all 0.3s ease;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--soft-blue);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--accent-blue);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--dark-blue);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            
            .content-wrapper {
                padding: 15px;
            }
            
            .navbar-top {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="text-center py-4">
                        <h4><i class="fas fa-star me-2"></i>Intan Admin</h4>
                        <small class="text-white-50">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= $this->session->userdata('username') ?>
                        </small>
                    </div>
                    <hr class="bg-white opacity-25">
                    <nav class="nav flex-column px-3">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == '') ? 'active' : '' ?>" 
                           href="<?= base_url('admin') ?>">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        
                        <!-- Quick Jump Links -->
                        <a class="nav-link" href="<?= base_url('admin#profile') ?>">
                            <i class="fas fa-user"></i> Profile
                        </a>
                        <a class="nav-link" href="<?= base_url('admin#skills') ?>">
                            <i class="fas fa-code"></i> Skills
                        </a>
                        <a class="nav-link" href="<?= base_url('admin#projects') ?>">
                            <i class="fas fa-diagram-project"></i> Projects
                        </a>
                        <a class="nav-link" href="<?= base_url('admin#experience') ?>">
                            <i class="fas fa-briefcase"></i> Experience
                        </a>
                        <a class="nav-link" href="<?= base_url('admin#messages') ?>">
                            <i class="fas fa-envelope"></i> Messages
                            <?php if(isset($unread_count) && $unread_count > 0): ?>
                            <span class="badge bg-danger float-end"><?= $unread_count ?></span>
                            <?php endif; ?>
                        </a>
                        
                        <hr class="bg-white opacity-25 my-3">
                        
                        <a class="nav-link" href="<?= base_url() ?>" target="_blank">
                            <i class="fas fa-eye"></i> View Portfolio
                        </a>
                        <a class="nav-link text-danger" href="<?= base_url('admin/logout') ?>">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-0">
                <!-- Top Navigation -->
                <nav class="navbar-top d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-<?= $this->uri->segment(2) ? 'edit' : 'tachometer-alt' ?> me-2" style="color: var(--accent-blue);"></i>
                        <?= $this->uri->segment(2) ? ucfirst(str_replace('_', ' ', $this->uri->segment(2))) : 'Dashboard' ?>
                    </h5>
                    <div class="d-flex align-items-center">
                        <span class="me-3 d-none d-md-inline">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= $this->session->userdata('username') ?>
                        </span>
                        <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-sign-out-alt"></i> <span class="d-none d-md-inline">Logout</span>
                        </a>
                    </div>
                </nav>
                
                <!-- Content -->
                <div class="content-wrapper">