<div class="container-fluid px-4">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, var(--white), var(--soft-blue));">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h3 class="mb-2" style="color: var(--dark-blue);">
                                Welcome back, <span style="color: var(--primary-blue);"><?= $this->session->userdata('username') ?></span>!
                            </h3>
                            <p class="text-muted mb-0">Manage your portfolio content here</p>
                        </div>
                        <div class="mt-3 mt-md-0">
                            <a href="<?= base_url() ?>" target="_blank" class="btn btn-outline-primary me-2">
                                <i class="fas fa-eye me-2"></i>View Portfolio
                            </a>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#quickAddModal">
                                <i class="fas fa-plus me-2"></i>Quick Add
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-3 p-3" style="background: rgba(74, 144, 226, 0.1);">
                                <i class="fas fa-code fa-2x" style="color: var(--primary-blue);"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Skills</h6>
                            <h3 class="mb-0" style="color: var(--dark-blue);"><?= count($skills) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-3 p-3" style="background: rgba(80, 200, 120, 0.1);">
                                <i class="fas fa-project-diagram fa-2x" style="color: #50C878;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Projects</h6>
                            <h3 class="mb-0" style="color: var(--dark-blue);">
                                <?php 
                                $total_projects = 0;
                                foreach($skills as $skill) {
                                    $total_projects += $this->M_skill->get_project_count($skill->id);
                                }
                                echo $total_projects;
                                ?>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-3 p-3" style="background: rgba(255, 107, 107, 0.1);">
                                <i class="fas fa-briefcase fa-2x" style="color: #FF6B6B;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Experiences</h6>
                            <h3 class="mb-0" style="color: var(--dark-blue);"><?= count($experiences) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 position-relative">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-3 p-3" style="background: rgba(243, 156, 18, 0.1);">
                                <i class="fas fa-envelope fa-2x" style="color: #F39C12;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Messages</h6>
                            <h3 class="mb-0" style="color: var(--dark-blue);"><?= count($messages) ?></h3>
                        </div>
                    </div>
                </div>
                <?php if($unread_count > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= $unread_count ?> New
                </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" id="dashboardTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button">
                <i class="fas fa-user me-2"></i>Profile
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="skills-tab" data-bs-toggle="tab" data-bs-target="#skills" type="button">
                <i class="fas fa-code me-2"></i>Skills
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="projects-tab" data-bs-toggle="tab" data-bs-target="#projects" type="button">
                <i class="fas fa-diagram-project me-2"></i>Projects
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="experience-tab" data-bs-toggle="tab" data-bs-target="#experience" type="button">
                <i class="fas fa-briefcase me-2"></i>Experience
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="messages-tab" data-bs-toggle="tab" data-bs-target="#messages" type="button">
                <i class="fas fa-envelope me-2"></i>Messages
                <?php if($unread_count > 0): ?>
                <span class="badge bg-danger ms-1"><?= $unread_count ?></span>
                <?php endif; ?>
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="dashboardTabContent">
        
        <!-- Profile Tab -->
        <div class="tab-pane fade show active" id="profile" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2" style="color: var(--primary-blue);"></i>Edit Profile</h5>
                </div>
                <div class="card-body">
                    <?= form_open_multipart('admin/update_profile') ?>
                        <div class="row">
                            <div class="col-md-4 text-center mb-4">
                                <div class="mb-3">
                                    <?php if($profile->foto): ?>
                                    <img src="<?= base_url('uploads/profile/'.$profile->foto) ?>" 
                                         class="rounded-4 mb-3" 
                                         style="width: 200px; height: 200px; object-fit: cover; border: 3px solid var(--primary-blue);">
                                    <?php else: ?>
                                    <div class="rounded-4 mb-3 d-flex align-items-center justify-content-center" 
                                         style="width: 200px; height: 200px; background: var(--soft-blue); margin: 0 auto; border: 3px solid var(--primary-blue);">
                                        <i class="fas fa-user-circle fa-5x" style="color: var(--primary-blue);"></i>
                                    </div>
                                    <?php endif; ?>
                                    <label class="btn btn-outline-primary btn-sm mt-2">
                                        <i class="fas fa-camera me-2"></i>Change Photo
                                        <input type="file" name="foto" accept="image/*" style="display: none;">
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="nama_lengkap" class="form-control" 
                                               value="<?= $profile->nama_lengkap ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Title/Degree</label>
                                        <input type="text" name="gelar" class="form-control" 
                                               value="<?= $profile->gelar ?>">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Short Bio</label>
                                        <textarea name="deskripsi" class="form-control" rows="3"><?= $profile->deskripsi ?></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" 
                                               value="<?= $profile->email ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="telepon" class="form-control" 
                                               value="<?= $profile->telepon ?>">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea name="alamat" class="form-control" rows="2"><?= $profile->alamat ?></textarea>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">LinkedIn URL</label>
                                        <input type="url" name="linkedin" class="form-control" 
                                               value="<?= $profile->linkedin ?>">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">GitHub URL</label>
                                        <input type="url" name="github" class="form-control" 
                                               value="<?= $profile->github ?>">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Instagram URL</label>
                                        <input type="url" name="instagram" class="form-control" 
                                               value="<?= $profile->instagram ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>

        <!-- Skills Tab -->
        <div class="tab-pane fade" id="skills" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-code me-2" style="color: var(--primary-blue);"></i>Manage Skills</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSkillModal">
                        <i class="fas fa-plus me-2"></i>Add Skill
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th width="60">Icon</th>
                                    <th>Skill Name</th>
                                    <th>Short Description</th>
                                    <th>Hero Image</th>
                                    <th width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($skills as $skill): ?>
                                <tr>
                                    <td>
                                        <div class="rounded-3 p-2 text-center" style="background: <?= $skill->warna_bg ?>20;">
                                            <i class="<?= $skill->icon_class ?: 'fas fa-code' ?>" 
                                               style="color: <?= $skill->warna_bg ?>; font-size: 1.5rem;"></i>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?= $skill->nama_skill ?></strong>
                                        <br>
                                        <small class="text-muted"><?= $skill->slug ?></small>
                                    </td>
                                    <td><?= substr($skill->short_desc ?: $skill->deskripsi, 0, 50) ?>...</td>
                                    <td>
                                        <?php if($skill->hero_image): ?>
                                        <img src="<?= base_url('uploads/skills/hero/'.$skill->hero_image) ?>" 
                                             class="rounded" style="width: 60px; height: 40px; object-fit: cover;">
                                        <?php else: ?>
                                        <span class="badge bg-light text-muted">No image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary me-1" 
                                                onclick="editSkill(<?= $skill->id ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= base_url('admin/delete_skill/'.$skill->id) ?>" 
                                           class="btn btn-sm btn-outline-danger delete-btn"
                                           data-confirm="Delete this skill? All related projects will also be deleted.">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects Tab -->
        <div class="tab-pane fade" id="projects" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-diagram-project me-2" style="color: var(--primary-blue);"></i>Manage Projects</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProjectModal">
                        <i class="fas fa-plus me-2"></i>Add Project
                    </button>
                </div>
                <div class="card-body">
                    <?php foreach($skills as $skill): ?>
                        <?php $projects = $this->M_skill->get_projects_by_skill($skill->id); ?>
                        <?php if(!empty($projects)): ?>
                        <h6 class="mt-4 mb-3" style="color: <?= $skill->warna_bg ?>;">
                            <i class="<?= $skill->icon_class ?> me-2"></i><?= $skill->nama_skill ?>
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th width="80">Image/File</th>
                                        <th>Project Title</th>
                                        <th>Description</th>
                                        <th>Year</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($projects as $project): ?>
                                    <tr>
                                        <td>
                                            <?php if($project->gambar): ?>
                                            <img src="<?= base_url('uploads/projects/'.$project->gambar) ?>" 
                                                 class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                            <?php elseif($project->nama_file): ?>
                                            <div class="rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px; background: <?= $skill->warna_bg ?>20;">
                                                <i class="fas fa-file-alt" style="color: <?= $skill->warna_bg ?>;"></i>
                                            </div>
                                            <?php else: ?>
                                            <div class="rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px; background: <?= $skill->warna_bg ?>20;">
                                                <i class="<?= $skill->icon_class ?>" style="color: <?= $skill->warna_bg ?>;"></i>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= $project->judul ?></strong>
                                            <?php if($project->link_project): ?>
                                            <br>
                                            <a href="<?= $project->link_project ?>" target="_blank" class="small">
                                                <i class="fas fa-external-link-alt me-1"></i>View Link
                                            </a>
                                            <?php endif; ?>
                                            <?php if($project->nama_file): ?>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-paperclip me-1"></i>
                                                <?= substr($project->nama_file, strpos($project->nama_file, '_') + 1) ?>
                                            </small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= substr($project->deskripsi, 0, 80) ?>...</td>
                                        <td><span class="badge bg-light text-dark"><?= $project->tahun ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1" 
                                                    onclick="editProject(<?= $project->id ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="<?= base_url('admin/delete_project/'.$project->id) ?>" 
                                               class="btn btn-sm btn-outline-danger delete-btn"
                                               data-confirm="Delete this project?">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Experience Tab -->
        <div class="tab-pane fade" id="experience" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-briefcase me-2" style="color: var(--primary-blue);"></i>Manage Experience</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addExperienceModal">
                        <i class="fas fa-plus me-2"></i>Add Experience
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Position</th>
                                    <th>Company</th>
                                    <th>Period</th>
                                    <th>Status</th>
                                    <th width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($experiences as $exp): ?>
                                <tr>
                                    <td><strong><?= $exp->posisi ?></strong></td>
                                    <td><?= $exp->perusahaan ?></td>
                                    <td>
                                        <?= $exp->tahun_mulai ?> - 
                                        <?= $exp->is_current ? 'Present' : $exp->tahun_selesai ?>
                                    </td>
                                    <td>
                                        <?php if($exp->is_current): ?>
                                        <span class="badge bg-success">Current</span>
                                        <?php else: ?>
                                        <span class="badge bg-secondary">Completed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary me-1" 
                                                onclick="editExperience(<?= $exp->id ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= base_url('admin/delete_experience/'.$exp->id) ?>" 
                                           class="btn btn-sm btn-outline-danger delete-btn"
                                           data-confirm="Delete this experience?">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Tab -->
        <div class="tab-pane fade" id="messages" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-envelope me-2" style="color: var(--primary-blue);"></i>Messages from Visitors
                        <?php if($unread_count > 0): ?>
                        <span class="badge bg-danger ms-2"><?= $unread_count ?> Unread</span>
                        <?php endif; ?>
                    </h5>
                    <?php if($unread_count > 0): ?>
                    <button class="btn btn-outline-primary btn-sm" onclick="markAllRead()">
                        <i class="fas fa-check-double me-2"></i>Mark All Read
                    </button>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <?php if(empty($messages)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-4x mb-3" style="color: var(--light-blue);"></i>
                        <p class="text-muted">No messages yet</p>
                    </div>
                    <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach($messages as $msg): ?>
                        <div class="list-group-item list-group-item-action <?= !$msg->is_read ? 'bg-light' : '' ?>">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle p-3 me-3" style="background: <?= !$msg->is_read ? 'var(--primary-blue)' : 'var(--soft-blue)' ?>20;">
                                        <i class="fas fa-user" style="color: var(--primary-blue);"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">
                                            <?= $msg->nama ?>
                                            <?php if(!$msg->is_read): ?>
                                            <span class="badge bg-primary ms-2">New</span>
                                            <?php endif; ?>
                                        </h6>
                                        <p class="mb-1 small text-muted">
                                            <i class="fas fa-envelope me-1"></i><?= $msg->email ?>
                                            <?php if($msg->subjek): ?>
                                            <span class="mx-2">•</span>
                                            <i class="fas fa-tag me-1"></i><?= $msg->subjek ?>
                                            <?php endif; ?>
                                        </p>
                                        <p class="mb-1"><?= substr($msg->pesan, 0, 100) ?>...</p>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>
                                            <?= date('d M Y H:i', strtotime($msg->created_at)) ?>
                                        </small>
                                    </div>
                                </div>
                                <div>
                                    <button class="btn btn-sm btn-outline-info me-1" onclick="viewMessage(<?= $msg->id ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="<?= base_url('admin/delete_message/'.$msg->id) ?>" 
                                       class="btn btn-sm btn-outline-danger delete-btn"
                                       data-confirm="Delete this message?">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== ADD MODALS ==================== -->

<!-- Add Skill Modal -->
<div class="modal fade" id="addSkillModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/add_skill') ?>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Skill Name</label>
                        <input type="text" name="nama_skill" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Icon Class (Font Awesome)</label>
                        <input type="text" name="icon_class" class="form-control" 
                               placeholder="e.g., fas fa-paint-brush" required>
                        <small class="text-muted">Find icons at <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Icon Emoji (Fallback)</label>
                        <input type="text" name="icon" class="form-control" placeholder="e.g., 🎨">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Color (Hex)</label>
                        <input type="color" name="warna_bg" class="form-control" value="#4A90E2">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Short Description</label>
                        <input type="text" name="short_desc" class="form-control" 
                               placeholder="Brief description for skill card" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Full Description</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hero Title (Optional)</label>
                        <input type="text" name="hero_title" class="form-control" 
                               placeholder="Custom title for hero section">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hero Subtitle (Optional)</label>
                        <input type="text" name="hero_subtitle" class="form-control" 
                               placeholder="Custom subtitle for hero section">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Hero Background Image</label>
                        <input type="file" name="hero_image" class="form-control" accept="image/*">
                        <small class="text-muted">Recommended size: 1920x600px. Max 5MB.</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Skill</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Add Project Modal (Updated with File Upload) -->
<div class="modal fade" id="addProjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/add_project') ?>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Skill Category</label>
                        <select name="skill_id" class="form-select" required>
                            <option value="">Select Skill</option>
                            <?php foreach($skills as $skill): ?>
                            <option value="<?= $skill->id ?>">
                                <?= $skill->icon ?> <?= $skill->nama_skill ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Year</label>
                        <input type="number" name="tahun" class="form-control" 
                               min="2000" max="<?= date('Y') ?>" value="<?= date('Y') ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Project Title</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Describe your project..."></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Project Image (Optional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Supported: JPG, PNG, GIF, WEBP. Max 5MB</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Project File (Optional)</label>
                        <input type="file" name="file_project" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar">
                        <small class="text-muted">Supported: PDF, DOC, PPT, XLS, ZIP. Max 10MB</small>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Project Link (Optional)</label>
                    <input type="url" name="link_project" class="form-control" placeholder="https://...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Project</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Add Experience Modal -->
<div class="modal fade" id="addExperienceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add Experience</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/add_experience') ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="text" name="posisi" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Company/Organization</label>
                    <input type="text" name="perusahaan" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Year</label>
                        <input type="number" name="tahun_mulai" class="form-control" 
                               min="2000" max="<?= date('Y') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Year</label>
                        <input type="number" name="tahun_selesai" id="tahun_selesai" class="form-control" 
                               min="2000" max="<?= date('Y') ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_current" id="is_current" class="form-check-input" value="1">
                        <label class="form-check-label" for="is_current">Current Position</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Experience</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- ==================== EDIT MODALS ==================== -->

<!-- Edit Skill Modal -->
<div class="modal fade" id="editSkillModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/update_skill') ?>
            <input type="hidden" name="id" id="edit_skill_id">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Skill Name</label>
                        <input type="text" name="nama_skill" id="edit_nama_skill" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Icon Class (Font Awesome)</label>
                        <input type="text" name="icon_class" id="edit_icon_class" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Icon Emoji (Fallback)</label>
                        <input type="text" name="icon" id="edit_icon" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Color (Hex)</label>
                        <input type="color" name="warna_bg" id="edit_warna_bg" class="form-control">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Short Description</label>
                        <input type="text" name="short_desc" id="edit_short_desc" class="form-control" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Full Description</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hero Title (Optional)</label>
                        <input type="text" name="hero_title" id="edit_hero_title" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hero Subtitle (Optional)</label>
                        <input type="text" name="hero_subtitle" id="edit_hero_subtitle" class="form-control">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Hero Background Image</label>
                        <input type="file" name="hero_image" class="form-control" accept="image/*">
                        <div id="current-hero-image"></div>
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Skill</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Edit Project Modal (Updated with File Upload) -->
<div class="modal fade" id="editProjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/update_project') ?>
            <input type="hidden" name="id" id="edit_project_id">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Skill Category</label>
                        <select name="skill_id" id="edit_skill_id_select" class="form-select" required>
                            <option value="">Select Skill</option>
                            <?php foreach($skills as $skill): ?>
                            <option value="<?= $skill->id ?>">
                                <?= $skill->icon ?> <?= $skill->nama_skill ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Year</label>
                        <input type="number" name="tahun" id="edit_tahun" class="form-control" 
                               min="2000" max="<?= date('Y') ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Project Title</label>
                    <input type="text" name="judul" id="edit_judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="deskripsi" id="edit_deskripsi_project" class="form-control" rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Project Image</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <div id="current-project-image"></div>
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Project File</label>
                        <input type="file" name="file_project" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar">
                        <div id="current-project-file"></div>
                        <small class="text-muted">Leave empty to keep current file</small>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Project Link (Optional)</label>
                    <input type="url" name="link_project" id="edit_link_project" class="form-control" placeholder="https://...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Project</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Edit Experience Modal -->
<div class="modal fade" id="editExperienceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Experience</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/update_experience') ?>
            <input type="hidden" name="id" id="edit_exp_id">
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="text" name="posisi" id="edit_posisi" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Company/Organization</label>
                    <input type="text" name="perusahaan" id="edit_perusahaan" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="deskripsi" id="edit_deskripsi_exp" class="form-control" rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Year</label>
                        <input type="number" name="tahun_mulai" id="edit_tahun_mulai" class="form-control" 
                               min="2000" max="<?= date('Y') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Year</label>
                        <input type="number" name="tahun_selesai" id="edit_tahun_selesai" class="form-control" 
                               min="2000" max="<?= date('Y') ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_current" id="edit_is_current" class="form-check-input" value="1">
                        <label class="form-check-label" for="edit_is_current">Current Position</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Experience</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Message Detail Modal -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-envelope-open-text me-2"></i>Message Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="messageContent">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle tahun selesai untuk add experience
$('#is_current').change(function() {
    if($(this).is(':checked')) {
        $('#tahun_selesai').prop('disabled', true).val('');
    } else {
        $('#tahun_selesai').prop('disabled', false);
    }
});

// Fungsi editSkill, editProject, editExperience, viewMessage, markAllRead 
// ADA DI admin_footer.php
// Jangan duplikasi di sini!
</script>