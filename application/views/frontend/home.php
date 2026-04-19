<!-- Hero Section -->
<section id="home" class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
                <div class="mb-3">
                    <span class="badge" style="background: var(--primary-blue); color: white; padding: 8px 20px; border-radius: 30px;">
                        <i class="fas fa-star me-2"></i>Available for Work
                    </span>
                </div>
                <h1 class="hero-title">
                    <?= isset($profile) ? $profile->nama_lengkap : 'Intan Nur Putri Erviani, S.Pd.' ?>
                </h1>
                <p class="hero-subtitle">
                    <?= isset($profile) ? $profile->deskripsi : 'Professional dengan multi-talenta di bidang design, content creation, marketing, programming, copywriting, dan voice over.' ?>
                </p>
                
                <div class="mb-4">
                    <?php if(isset($skills)): ?>
                        <?php foreach($skills as $skill): ?>
                        <span class="skill-badge">
                            <i class="<?= $skill->icon_class ?: 'fas fa-code' ?> me-2"></i>
                            <?= $skill->nama_skill ?>
                        </span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#contact" class="btn-modern" id="contactMeBtn">
                        <i class="fas fa-paper-plane me-2"></i>Contact Me
                    </a>
                    <a href="#skills" class="btn-outline-modern">
                        <i class="fas fa-arrow-down me-2"></i>Explore Work
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center" data-aos="fade-left" data-aos-duration="1000">
                <?php if(isset($profile) && $profile->foto): ?>
                <img src="<?= base_url('uploads/profile/'.$profile->foto) ?>" 
                     alt="<?= $profile->nama_lengkap ?>" 
                     class="hero-image img-fluid">
                <?php else: ?>
                <div class="hero-image d-flex align-items-center justify-content-center" 
                     style="background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));">
                    <i class="fas fa-user-circle" style="font-size: 150px; color: white;"></i>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="py-5">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">My Expertise</h2>
        <div class="row g-4">
            <?php if(isset($skills)): ?>
                <?php foreach($skills as $skill): ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $skill->id * 100 ?>">
                    <a href="<?= base_url('skill/'.$skill->slug) ?>" class="text-decoration-none">
                        <div class="skill-card-modern">
                            <div class="skill-icon-modern">
                                <i class="<?= $skill->icon_class ?: 'fas fa-code' ?>"></i>
                            </div>
                            <h4 style="color: var(--dark-blue); margin-bottom: 15px;">
                                <?= $skill->nama_skill ?>
                            </h4>
                            <p class="text-muted" style="font-size: 0.95rem;">
                                <?= $skill->short_desc ?: substr($skill->deskripsi, 0, 60) . '...' ?>
                            </p>
                            <div class="mt-3">
                                <span style="color: var(--primary-blue);">
                                    View Projects <i class="fas fa-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Experience Section -->
<section id="experience" class="py-5" style="background: var(--gray-light);">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Professional Journey</h2>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php if(isset($experiences) && !empty($experiences)): ?>
                    <?php foreach($experiences as $exp): ?>
                    <div class="experience-card" data-aos="fade-up">
                        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap">
                            <div>
                                <h4 style="color: var(--dark-blue); margin-bottom: 5px;">
                                    <?= $exp->posisi ?>
                                </h4>
                                <h6 style="color: var(--primary-blue);">
                                    <i class="fas fa-building me-2"></i><?= $exp->perusahaan ?>
                                </h6>
                            </div>
                            <span class="badge" style="background: var(--soft-blue); color: var(--dark-blue); padding: 8px 16px; border-radius: 20px;">
                                <i class="far fa-calendar-alt me-2"></i>
                                <?= $exp->tahun_mulai ?> - <?= $exp->is_current ? 'Present' : $exp->tahun_selesai ?>
                            </span>
                        </div>
                        <p class="text-muted"><?= $exp->deskripsi ?></p>
                        <?php if($exp->is_current): ?>
                        <span class="badge" style="background: #10b981; color: white; padding: 5px 12px; border-radius: 20px;">
                            <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>Current Position
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-briefcase" style="font-size: 4rem; color: var(--light-blue);"></i>
                        <p class="mt-3 text-muted">Experience will be added soon!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5">
    <div class="container">
        <div class="contact-section" data-aos="zoom-in">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 style="color: var(--dark-blue); font-weight: 700; margin-bottom: 20px;">
                        Let's Work <span style="color: var(--primary-blue);">Together!</span>
                    </h2>
                    <p class="text-muted mb-4">
                        Tertarik untuk berkolaborasi atau memiliki project? 
                        Jangan ragu untuk menghubungi saya!
                    </p>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted">Email</small>
                            <h6 class="mb-0"><?= isset($profile) ? $profile->email : 'intan@example.com' ?></h6>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <small class="text-muted">Phone</small>
                            <h6 class="mb-0"><?= isset($profile) ? $profile->telepon : '+62 xxx xxxx xxxx' ?></h6>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <small class="text-muted">Location</small>
                            <h6 class="mb-0"><?= isset($profile) ? $profile->alamat : 'Available for remote work' ?></h6>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <form id="contactFormModern">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control form-control-modern" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control form-control-modern" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subjek</label>
                            <input type="text" name="subjek" class="form-control form-control-modern">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Pesan</label>
                            <textarea name="pesan" class="form-control form-control-modern" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn-modern w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="messageToast" class="toast" role="alert">
        <div class="toast-header">
            <i class="fas fa-check-circle me-2" style="color: #10b981;"></i>
            <strong class="me-auto">Success!</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">
            Your message has been sent successfully!
        </div>
    </div>
</div>