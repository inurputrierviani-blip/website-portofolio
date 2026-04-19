<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title><?= isset($skill) ? $skill->nama_skill . ' - ' : '' ?><?= isset($profile) ? $profile->nama_lengkap : 'Intan Portfolio' ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    
    <style>
        :root {
            --primary-blue: #4A90E2;
            --dark-blue: #1B3B6F;
            --light-blue: #B8D4E3;
            --soft-blue: #E8F0FE;
            --white: #FFFFFF;
            --gray-light: #F8F9FA;
            --gray-dark: #2C3E50;
            --pastel-blue: #B8D4E3;
            --accent-blue: #4A90E2;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', 'Poppins', sans-serif;
            background: var(--white);
            color: var(--gray-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Modern Navigation */
        .navbar {
            background: var(--white);
            box-shadow: 0 2px 20px rgba(27, 59, 111, 0.08);
            padding: 15px 0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            padding: 10px 0;
            box-shadow: 0 5px 30px rgba(27, 59, 111, 0.12);
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-blue) !important;
        }
        
        .navbar-brand i {
            color: var(--primary-blue);
        }
        
        .nav-link {
            color: var(--gray-dark) !important;
            font-weight: 500;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin: 0 3px;
        }
        
        .nav-link:hover {
            background: var(--soft-blue);
            color: var(--dark-blue) !important;
            transform: translateY(-2px);
        }
        
        /* Dropdown Menu */
        .dropdown-menu {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(27, 59, 111, 0.15);
            padding: 10px;
        }
        
        .dropdown-item {
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background: var(--soft-blue);
            color: var(--dark-blue);
        }
        
        /* Modern Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--white) 0%, var(--soft-blue) 100%);
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, var(--light-blue) 0%, transparent 70%);
            opacity: 0.4;
            border-radius: 50%;
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, var(--primary-blue) 0%, transparent 70%);
            opacity: 0.1;
            border-radius: 50%;
        }
        
        .hero-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            color: var(--dark-blue);
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: clamp(1.1rem, 3vw, 1.3rem);
            color: var(--gray-dark);
            margin-bottom: 25px;
            opacity: 0.9;
        }
        
        .hero-image {
            width: 100%;
            max-width: 400px;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            border: 4px solid var(--white);
            box-shadow: 0 25px 50px -12px rgba(27, 59, 111, 0.25);
            animation: morphing 15s infinite;
        }
        
        @keyframes morphing {
            0% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            25% { border-radius: 58% 42% 75% 25% / 76% 46% 54% 24%; }
            50% { border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%; }
            75% { border-radius: 33% 67% 58% 42% / 63% 68% 32% 37%; }
            100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
        }
        
        /* Skill Badges */
        .skill-badge {
            display: inline-block;
            padding: 8px 18px;
            background: var(--white);
            color: var(--dark-blue);
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 500;
            margin: 0 8px 10px 0;
            box-shadow: 0 2px 10px rgba(74, 144, 226, 0.1);
            border: 1px solid rgba(74, 144, 226, 0.2);
            transition: all 0.3s ease;
        }
        
        .skill-badge:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(74, 144, 226, 0.2);
            border-color: var(--primary-blue);
        }
        
        /* Modern Buttons */
        .btn-modern {
            background: var(--primary-blue);
            color: var(--white);
            border: none;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(74, 144, 226, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-modern::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-modern:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(74, 144, 226, 0.4);
            color: var(--white);
        }
        
        .btn-outline-modern {
            background: transparent;
            color: var(--dark-blue);
            border: 2px solid var(--primary-blue);
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-modern:hover {
            background: var(--primary-blue);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(74, 144, 226, 0.3);
        }
        
        /* Modern Cards */
        .skill-card-modern {
            background: var(--white);
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 40px rgba(27, 59, 111, 0.08);
            height: 100%;
            border: 1px solid rgba(184, 212, 227, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .skill-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--light-blue));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .skill-card-modern:hover::before {
            transform: scaleX(1);
        }
        
        .skill-card-modern:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(27, 59, 111, 0.15);
        }
        
        .skill-icon-modern {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, var(--soft-blue), var(--white));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--primary-blue);
            transition: all 0.3s ease;
        }
        
        .skill-card-modern:hover .skill-icon-modern {
            transform: rotateY(360deg);
            background: var(--primary-blue);
            color: var(--white);
        }
        
        /* Section Titles */
        .section-title {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 50px;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--light-blue));
            border-radius: 2px;
        }
        
        /* ==================== PROJECT CARD STYLES ==================== */
        .project-card-modern {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(27, 59, 111, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .project-card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(27, 59, 111, 0.15);
        }
        
        .project-image-wrapper {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
            cursor: pointer;
            background: linear-gradient(135deg, var(--soft-blue), var(--light-blue));
        }
        
        .project-cover-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .project-image-wrapper:hover .project-cover-image {
            transform: scale(1.05);
        }
        
        .project-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(27, 59, 111, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            color: white;
            font-size: 2rem;
        }
        
        .project-image-wrapper:hover .image-overlay {
            opacity: 1;
        }
        
        /* ==================== LIGHTBOX STYLES ==================== */
        .lightbox-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.95);
            padding: 20px;
            text-align: center;
            cursor: pointer;
        }
        
        .lightbox-content {
            max-width: 90%;
            max-height: 80vh;
            margin: auto;
            display: block;
            border-radius: 10px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.5);
            animation: zoomIn 0.3s ease;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        @keyframes zoomIn {
            from {
                transform: translate(-50%, -50%) scale(0.5);
                opacity: 0;
            }
            to {
                transform: translate(-50%, -50%) scale(1);
                opacity: 1;
            }
        }
        
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 40px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
            z-index: 10000;
        }
        
        .lightbox-close:hover {
            color: var(--primary-blue);
        }
        
        #lightboxCaption {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            text-align: center;
            font-size: 1.1rem;
            background: rgba(0,0,0,0.5);
            padding: 10px 20px;
            border-radius: 30px;
        }
        
        /* ==================== BUTTON STYLES ==================== */
        .btn-outline-success {
            border-color: #28a745;
            color: #28a745;
            transition: all 0.3s ease;
        }
        
        .btn-outline-success:hover {
            background: #28a745;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-outline-success i {
            animation: pulse 1.5s infinite;
        }
        
        .btn-outline-info {
            border-color: #17a2b8;
            color: #17a2b8;
            transition: all 0.3s ease;
        }
        
        .btn-outline-info:hover {
            background: #17a2b8;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);
        }
        
        .btn-outline-primary {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-2px);
            }
        }
        
        /* Experience Timeline */
        .experience-card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(27, 59, 111, 0.08);
            margin-bottom: 25px;
            border-left: 4px solid var(--primary-blue);
            transition: all 0.3s ease;
        }
        
        .experience-card:hover {
            transform: translateX(10px);
            box-shadow: 0 15px 50px rgba(27, 59, 111, 0.12);
        }
        
        /* Contact Section */
        .contact-section {
            background: linear-gradient(135deg, var(--soft-blue), var(--white));
            border-radius: 40px;
            padding: 50px;
            margin: 60px 0;
        }
        
        .contact-info-item {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .contact-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-blue);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.3rem;
            margin-right: 20px;
        }
        
        /* Form Modern */
        .form-control-modern {
            border: 2px solid rgba(184, 212, 227, 0.5);
            border-radius: 15px;
            padding: 12px 20px;
            transition: all 0.3s ease;
            background: var(--white);
        }
        
        .form-control-modern:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.1);
            outline: none;
        }
        
        /* Footer */
        .footer-modern {
            background: var(--dark-blue);
            color: var(--white);
            padding: 50px 0 20px;
            margin-top: 80px;
        }
        
        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: var(--white);
            margin: 0 8px;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }
        
        .social-link:hover {
            background: var(--primary-blue);
            transform: translateY(-5px);
            color: var(--white);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0 50px;
                text-align: center;
            }
            
            .hero-image {
                margin-top: 40px;
            }
            
            .contact-section {
                padding: 30px 20px;
            }
            
            .navbar-collapse {
                background: var(--white);
                padding: 20px;
                border-radius: 20px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.1);
                margin-top: 15px;
            }
            
            .lightbox-content {
                max-width: 95%;
            }
            
            .lightbox-close {
                top: 10px;
                right: 20px;
                font-size: 30px;
            }
        }
        
        @media (max-width: 576px) {
            .skill-card-modern {
                padding: 25px 15px;
            }
            
            .btn-modern {
                padding: 10px 25px;
                font-size: 0.9rem;
            }
        }
        
        /* Loading Animation */
        .loading-spinner {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
        }
        
        /* Toast Notification */
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }
        
        /* Border Top Utility */
        .border-top {
            border-top: 1px solid rgba(184, 212, 227, 0.5) !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-sparkle me-2"></i>Intan<span style="color: var(--primary-blue);">.</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() ?>#home">
                            <i class="fas fa-home me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() ?>#skills">
                            <i class="fas fa-code me-1"></i> Skills
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() ?>#experience">
                            <i class="fas fa-briefcase me-1"></i> Experience
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() ?>#contact">
                            <i class="fas fa-envelope me-1"></i> Contact
                        </a>
                    </li>
                    <?php if(isset($skills)): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-folder me-1"></i> Portfolio
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php foreach($skills as $s): ?>
                            <li>
                                <a class="dropdown-item" href="<?= base_url('skill/'.$s->slug) ?>">
                                    <i class="<?= $s->icon_class ?: 'fas fa-code' ?> me-2"></i>
                                    <?= $s->nama_skill ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>