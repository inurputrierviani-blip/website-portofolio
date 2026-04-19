    <!-- Footer -->
    <footer class="footer-modern">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <h3 style="color: white; margin-bottom: 20px;">
                        <i class="fas fa-sparkle me-2"></i>Intan<span style="color: var(--primary-blue);">.</span>
                    </h3>
                    <p style="opacity: 0.9;">
                        Bringing creativity and technical expertise together 
                        to deliver exceptional digital solutions.
                    </p>
                    <div class="mt-4">
                        <?php if(isset($profile) && $profile->linkedin): ?>
                        <a href="<?= $profile->linkedin ?>" class="social-link" target="_blank">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <?php endif; ?>
                        <?php if(isset($profile) && $profile->github): ?>
                        <a href="<?= $profile->github ?>" class="social-link" target="_blank">
                            <i class="fab fa-github"></i>
                        </a>
                        <?php endif; ?>
                        <?php if(isset($profile) && $profile->instagram): ?>
                        <a href="<?= $profile->instagram ?>" class="social-link" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 style="color: white;">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?= base_url() ?>#home" style="color: rgba(255,255,255,0.8); text-decoration: none;">Home</a></li>
                        <li class="mb-2"><a href="<?= base_url() ?>#skills" style="color: rgba(255,255,255,0.8); text-decoration: none;">Skills</a></li>
                        <li class="mb-2"><a href="<?= base_url() ?>#experience" style="color: rgba(255,255,255,0.8); text-decoration: none;">Experience</a></li>
                        <li class="mb-2"><a href="<?= base_url() ?>#contact" style="color: rgba(255,255,255,0.8); text-decoration: none;">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 style="color: white;">Contact Info</h5>
                    <ul class="list-unstyled">
                        <?php if(isset($profile) && $profile->email): ?>
                        <li class="mb-3" style="color: rgba(255,255,255,0.8);">
                            <i class="fas fa-envelope me-2"></i><?= $profile->email ?>
                        </li>
                        <?php endif; ?>
                        <?php if(isset($profile) && $profile->telepon): ?>
                        <li style="color: rgba(255,255,255,0.8);">
                            <i class="fas fa-phone me-2"></i><?= $profile->telepon ?>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 30px 0 20px;">
            <div class="text-center" style="opacity: 0.8;">
                <small>&copy; <?= date('Y') ?> <?= isset($profile) ? $profile->nama_lengkap : 'Intan Portfolio' ?>. All rights reserved.</small>
            </div>
        </div>
    </footer>
    
    <!-- Toast Notification -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="messageToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                Your message has been sent successfully! I'll get back to you soon.
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Lightbox Functions -->
    <script>
    function openLightbox(src) {
        const modal = document.getElementById('lightboxModal');
        const img = document.getElementById('lightboxImage');
        const caption = document.getElementById('lightboxCaption');
        
        if (modal && img) {
            modal.style.display = 'block';
            img.src = src;
            
            // Extract filename for caption
            if (caption) {
                const filename = src.split('/').pop().split('?')[0];
                caption.innerHTML = filename;
            }
            
            // Disable body scroll
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeLightbox() {
        const modal = document.getElementById('lightboxModal');
        if (modal) {
            modal.style.display = 'none';
        }
        
        // Enable body scroll
        document.body.style.overflow = 'auto';
    }
    
    // Close with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLightbox();
        }
    });
    
    // Prevent modal close when clicking on image
    document.addEventListener('DOMContentLoaded', function() {
        const lightboxImage = document.getElementById('lightboxImage');
        if (lightboxImage) {
            lightboxImage.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
        
        // Close lightbox when clicking on modal background
        const lightboxModal = document.getElementById('lightboxModal');
        if (lightboxModal) {
            lightboxModal.addEventListener('click', function(e) {
                if (e.target === lightboxModal) {
                    closeLightbox();
                }
            });
        }
    });
    </script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });
        
        // Navbar scroll effect
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('.navbar').addClass('scrolled');
            } else {
                $('.navbar').removeClass('scrolled');
            }
        });
        
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Contact form submission
        $('#contactFormModern').on('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                nama: $('input[name="nama"]').val(),
                email: $('input[name="email"]').val(),
                subjek: $('input[name="subjek"]').val(),
                pesan: $('textarea[name="pesan"]').val()
            };
            
            // Show loading state
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();
            submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...').prop('disabled', true);
            
            $.ajax({
                url: '<?= base_url("welcome/send_message") ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success') {
                        // Show toast
                        const toastEl = document.getElementById('messageToast');
                        if (toastEl) {
                            const toast = new bootstrap.Toast(toastEl);
                            toast.show();
                        }
                        
                        // Reset form
                        $('#contactFormModern')[0].reset();
                    }
                    
                    // Reset button
                    submitBtn.html(originalText).prop('disabled', false);
                },
                error: function() {
                    alert('Error sending message. Please try again.');
                    submitBtn.html(originalText).prop('disabled', false);
                }
            });
        });
        
        // Contact Me button
        $('#contactMeBtn').on('click', function(e) {
            e.preventDefault();
            const contactSection = document.querySelector('#contact');
            if (contactSection) {
                contactSection.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
        
        // Debug: Check if jQuery loaded
        console.log('Frontend footer loaded - jQuery version:', $.fn.jquery);
    </script>
</body>
</html>