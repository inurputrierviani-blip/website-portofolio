<!-- Skill Hero Section with Background Image -->
<section class="skill-hero-section" style="
    background: linear-gradient(135deg, <?= $skill->warna_bg ?>15 0%, var(--soft-blue) 100%);
    <?php if($skill->hero_image): ?>
    background-image: url('<?= base_url('uploads/skills/hero/'.$skill->hero_image) ?>');
    background-size: cover;
    background-position: center;
    background-blend-mode: overlay;
    <?php endif; ?>
    padding: 120px 0 80px;
    position: relative;
">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <div class="skill-icon-large mb-4">
                    <i class="<?= $skill->icon_class ?: 'fas fa-code' ?>" 
                       style="font-size: 4rem; color: <?= $skill->warna_bg ?>;"></i>
                </div>
                <h1 class="display-4 fw-bold mb-3" style="color: var(--dark-blue);">
                    <?= $skill->hero_title ?: $skill->nama_skill ?>
                </h1>
                <p class="lead mb-4" style="font-size: 1.3rem; opacity: 0.9;">
                    <?= $skill->hero_subtitle ?: $skill->deskripsi ?>
                </p>
                <div class="d-flex gap-3">
                    <a href="#projects" class="btn-modern">
                        <i class="fas fa-arrow-down me-2"></i>View Projects
                    </a>
                    <a href="<?= base_url() ?>#contact" class="btn-outline-modern">
                        <i class="fas fa-paper-plane me-2"></i>Contact Me
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Decorative Elements -->
    <div class="position-absolute bottom-0 start-0 w-100">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
            <path fill="var(--white)" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
        </svg>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-5">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">
            <i class="<?= $skill->icon_class ?> me-2" style="color: <?= $skill->warna_bg ?>;"></i>
            <?= $skill->nama_skill ?> Projects
        </h2>
        
        <?php if(empty($projects)): ?>
        <div class="text-center py-5" data-aos="fade-up">
            <div class="rounded-circle p-4 d-inline-block mb-4" style="background: <?= $skill->warna_bg ?>20;">
                <i class="<?= $skill->icon_class ?> fa-4x" style="color: <?= $skill->warna_bg ?>;"></i>
            </div>
            <h4>No projects yet</h4>
            <p class="text-muted">Projects for this skill will be added soon!</p>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach($projects as $index => $project): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="project-card-modern h-100">
                    <!-- Project Image -->
                    <div class="project-image-wrapper">
                        <?php if($project->gambar): ?>
                        <img src="<?= base_url('uploads/projects/'.$project->gambar) ?>" 
                             alt="<?= $project->judul ?>" 
                             class="project-cover-image"
                             onclick="openLightbox(this.src)">
                        <?php else: ?>
                        <div class="project-placeholder" style="background: <?= $skill->warna_bg ?>20;">
                            <i class="<?= $skill->icon_class ?> fa-3x" style="color: <?= $skill->warna_bg ?>;"></i>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Zoom icon overlay -->
                        <?php if($project->gambar): ?>
                        <div class="image-overlay" onclick="openLightbox('<?= base_url('uploads/projects/'.$project->gambar) ?>')">
                            <i class="fas fa-search-plus"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 style="color: var(--dark-blue);"><?= $project->judul ?></h5>
                            <span class="badge" style="background: <?= $skill->warna_bg ?>20; color: <?= $skill->warna_bg ?>;">
                                <?= $project->tahun ?>
                            </span>
                        </div>
                        
                        <p class="text-muted mb-3"><?= $project->deskripsi ?></p>
                        
                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 flex-wrap">
                            <?php if($project->link_project): ?>
                            <a href="<?= $project->link_project ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-external-link-alt me-1"></i>View Project
                            </a>
                            <?php endif; ?>
                            
                            <?php if($project->nama_file): ?>
                            <a href="<?= base_url('welcome/download/'.$project->nama_file) ?>" 
                               class="btn btn-sm btn-outline-success">
                                <i class="fas fa-download me-1"></i>Download
                                <?php if($project->ukuran_file): ?>
                                <small>(<?= $project->ukuran_file ?>)</small>
                                <?php endif; ?>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($project->gambar): ?>
                            <button class="btn btn-sm btn-outline-info" onclick="openLightbox('<?= base_url('uploads/projects/'.$project->gambar) ?>')">
                                <i class="fas fa-eye me-1"></i>Preview
                            </button>
                            <?php endif; ?>
                        </div>
                        
                        <!-- File info -->
                        <?php if($project->nama_file): ?>
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-muted">
                                <i class="fas fa-paperclip me-1"></i>
                                Attached file: 
                                <?php 
                                $ext = pathinfo($project->nama_file, PATHINFO_EXTENSION);
                                $icon = 'fa-file';
                                if ($ext == 'pdf') $icon = 'fa-file-pdf';
                                elseif (in_array($ext, ['doc', 'docx'])) $icon = 'fa-file-word';
                                elseif (in_array($ext, ['ppt', 'pptx'])) $icon = 'fa-file-powerpoint';
                                elseif (in_array($ext, ['xls', 'xlsx'])) $icon = 'fa-file-excel';
                                elseif (in_array($ext, ['zip', 'rar'])) $icon = 'fa-file-archive';
                                ?>
                                <i class="fas <?= $icon ?> me-1"></i>
                                <?= substr($project->nama_file, strpos($project->nama_file, '_') + 1) ?>
                            </small>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Other Skills Section -->
<section class="py-5" style="background: var(--gray-light);">
    <div class="container">
        <h3 class="text-center mb-4" style="color: var(--dark-blue);">Explore Other Skills</h3>
        <div class="row g-3 justify-content-center">
            <?php foreach($skills as $s): ?>
                <?php if($s->id != $skill->id): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= base_url('skill/'.$s->slug) ?>" class="text-decoration-none">
                        <div class="text-center p-3 rounded-4 transition-all hover-lift" 
                             style="background: var(--white);">
                            <i class="<?= $s->icon_class ?> fa-2x mb-2" style="color: <?= $s->warna_bg ?>;"></i>
                            <h6 class="mb-0" style="color: var(--dark-blue);"><?= $s->nama_skill ?></h6>
                        </div>
                    </a>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="lightbox-modal" id="lightboxModal" onclick="closeLightbox()">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <img id="lightboxImage" class="lightbox-content">
    <div id="lightboxCaption"></div>
</div>

<style>
/* ==================== HERO SECTION ==================== */
.skill-hero-section {
    position: relative;
    overflow: hidden;
}

.skill-hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(232,240,254,0.85) 100%);
    z-index: 1;
}

.skill-hero-section .container {
    position: relative;
    z-index: 2;
}

/* ==================== PROJECT CARD ==================== */
.project-card-modern {
    background: var(--white);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.project-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

/* Project Image Wrapper */
.project-image-wrapper {
    position: relative;
    height: 200px;
    overflow: hidden;
    cursor: pointer;
    background: linear-gradient(135deg, var(--pastel-blue) 0%, var(--soft-blue) 100%);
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

/* Image Overlay */
.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.image-overlay i {
    color: white;
    font-size: 2rem;
}

.project-image-wrapper:hover .image-overlay {
    opacity: 1;
}

/* ==================== LIGHTBOX ==================== */
.lightbox-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.9);
    cursor: pointer;
}

.lightbox-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 90%;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border-radius: 8px;
    box-shadow: 0 0 30px rgba(0,0,0,0.5);
    animation: zoomIn 0.3s ease;
}

@keyframes zoomIn {
    from {
        opacity: 0;
        transform: translate(-50%, -50%) scale(0.8);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }
}

.lightbox-close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
    z-index: 10000;
}

.lightbox-close:hover,
.lightbox-close:focus {
    color: #bbb;
    text-decoration: none;
}

#lightboxCaption {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    color: white;
    text-align: center;
    padding: 10px 20px;
    background: rgba(0,0,0,0.5);
    border-radius: 20px;
    font-size: 14px;
}

/* ==================== HOVER EFFECTS ==================== */
.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.transition-all {
    transition: all 0.3s ease;
}

/* ==================== BUTTONS ==================== */
.btn-modern {
    display: inline-block;
    padding: 12px 28px;
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
    color: white;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
}

.btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 117, 252, 0.3);
    color: white;
}

.btn-outline-modern {
    display: inline-block;
    padding: 12px 28px;
    background: transparent;
    color: var(--dark-blue);
    border: 2px solid var(--primary-blue);
    border-radius: 50px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-modern:hover {
    background: var(--primary-blue);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 117, 252, 0.2);
}

.btn-outline-success {
    color: #28a745;
    border-color: #28a745;
}

.btn-outline-success:hover {
    background: #28a745;
    color: white;
}

.btn-outline-info {
    color: #17a2b8;
    border-color: #17a2b8;
}

.btn-outline-info:hover {
    background: #17a2b8;
    color: white;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .lightbox-content {
        max-width: 95%;
    }
    
    .lightbox-close {
        top: 10px;
        right: 20px;
        font-size: 30px;
    }
    
    .skill-hero-section {
        padding: 80px 0 60px;
    }
    
    .skill-hero-section h1 {
        font-size: 2rem;
    }
}
</style>

<script>
// Lightbox functions
function openLightbox(src) {
    const modal = document.getElementById('lightboxModal');
    const modalImg = document.getElementById('lightboxImage');
    const caption = document.getElementById('lightboxCaption');
    
    modal.style.display = 'block';
    modalImg.src = src;
    
    // Extract filename from src for caption
    const filename = src.split('/').pop().split('?')[0];
    caption.innerHTML = filename;
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const modal = document.getElementById('lightboxModal');
    modal.style.display = 'none';
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

// Close lightbox with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Prevent lightbox close when clicking on image
document.getElementById('lightboxImage')?.addEventListener('click', function(e) {
    e.stopPropagation();
});
</script>