                </div><!-- End content-wrapper -->
            </div><!-- End col -->
        </div><!-- End row -->
    </div><!-- End container-fluid -->
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Fungsi untuk edit skill
        function editSkill(id) {
            console.log('Editing skill ID:', id);
            
            $.ajax({
                url: '<?= base_url("admin/get_skill") ?>/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Skill data:', data);
                    
                    // Isi form
                    $('#edit_skill_id').val(data.id);
                    $('#edit_nama_skill').val(data.nama_skill);
                    $('#edit_icon_class').val(data.icon_class);
                    $('#edit_icon').val(data.icon);
                    $('#edit_warna_bg').val(data.warna_bg || '#4A90E2');
                    $('#edit_short_desc').val(data.short_desc);
                    $('#edit_deskripsi').val(data.deskripsi);
                    $('#edit_hero_title').val(data.hero_title || '');
                    $('#edit_hero_subtitle').val(data.hero_subtitle || '');
                    
                    // Tampilkan gambar hero jika ada
                    if(data.hero_image) {
                        $('#current-hero-image').html(
                            '<p class="mt-2"><strong>Current Image:</strong><br>' +
                            '<img src="<?= base_url("uploads/skills/hero/") ?>' + data.hero_image + '" ' +
                            'class="img-thumbnail mt-2" style="max-height: 100px;"></p>'
                        );
                    } else {
                        $('#current-hero-image').html('');
                    }
                    
                    // Tampilkan modal
                    var modal = new bootstrap.Modal(document.getElementById('editSkillModal'));
                    modal.show();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    alert('Gagal memuat data skill. Silakan coba lagi.');
                }
            });
        }
        
        // Fungsi untuk edit project
        function editProject(id) {
            console.log('Editing project ID:', id);
            
            $.ajax({
                url: '<?= base_url("admin/get_project") ?>/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Project data:', data);
                    
                    $('#edit_project_id').val(data.id);
                    $('#edit_skill_id_select').val(data.skill_id);
                    $('#edit_judul').val(data.judul);
                    $('#edit_deskripsi_project').val(data.deskripsi);
                    $('#edit_link_project').val(data.link_project);
                    $('#edit_tahun').val(data.tahun);
                    
                    if(data.gambar) {
                        $('#current-project-image').html(
                            '<p class="mt-2"><strong>Current Image:</strong><br>' +
                            '<img src="<?= base_url("uploads/projects/") ?>' + data.gambar + '" ' +
                            'class="img-thumbnail mt-2" style="max-height: 100px;"></p>'
                        );
                    } else {
                        $('#current-project-image').html('');
                    }
                    
                    var modal = new bootstrap.Modal(document.getElementById('editProjectModal'));
                    modal.show();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    alert('Gagal memuat data project. Silakan coba lagi.');
                }
            });
        }
        
        // Fungsi untuk edit experience
        function editExperience(id) {
            console.log('Editing experience ID:', id);
            
            $.ajax({
                url: '<?= base_url("admin/get_experience") ?>/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Experience data:', data);
                    
                    $('#edit_exp_id').val(data.id);
                    $('#edit_posisi').val(data.posisi);
                    $('#edit_perusahaan').val(data.perusahaan);
                    $('#edit_deskripsi_exp').val(data.deskripsi);
                    $('#edit_tahun_mulai').val(data.tahun_mulai);
                    
                    if(data.is_current == 1) {
                        $('#edit_is_current').prop('checked', true);
                        $('#edit_tahun_selesai').prop('disabled', true).val('');
                    } else {
                        $('#edit_is_current').prop('checked', false);
                        $('#edit_tahun_selesai').prop('disabled', false).val(data.tahun_selesai);
                    }
                    
                    var modal = new bootstrap.Modal(document.getElementById('editExperienceModal'));
                    modal.show();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    alert('Gagal memuat data experience. Silakan coba lagi.');
                }
            });
        }
        
        // Fungsi view message
        function viewMessage(id) {
            $.ajax({
                url: '<?= base_url("admin/view_message") ?>/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    let html = `
                        <div class="mb-3">
                            <strong>From:</strong> ${data.nama} (${data.email})
                        </div>
                        <div class="mb-3">
                            <strong>Subject:</strong> ${data.subjek || '-'}
                        </div>
                        <div class="mb-3">
                            <strong>Date:</strong> ${new Date(data.created_at).toLocaleString('id-ID')}
                        </div>
                        <hr>
                        <div class="mb-3">
                            <strong>Message:</strong>
                            <p class="mt-2 p-3 bg-light rounded">${data.pesan}</p>
                        </div>
                    `;
                    $('#messageContent').html(html);
                    
                    var modal = new bootstrap.Modal(document.getElementById('messageModal'));
                    modal.show();
                    
                    // Reload setelah modal ditutup
                    document.getElementById('messageModal').addEventListener('hidden.bs.modal', function() {
                        location.reload();
                    });
                }
            });
        }
        
        // Fungsi mark all read
        function markAllRead() {
            $.ajax({
                url: '<?= base_url("admin/mark_all_read") ?>',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success') {
                        location.reload();
                    }
                }
            });
        }
        
        $(document).ready(function() {
            // Auto hide alert after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
            
            // Toggle tahun selesai based on current position (add experience)
            $('input[name="is_current"]').change(function() {
                if($(this).is(':checked')) {
                    $('input[name="tahun_selesai"]').prop('disabled', true).val('');
                } else {
                    $('input[name="tahun_selesai"]').prop('disabled', false);
                }
            });
            
            // Toggle tahun selesai untuk edit experience
            $(document).on('change', '#edit_is_current', function() {
                if($(this).is(':checked')) {
                    $('#edit_tahun_selesai').prop('disabled', true).val('');
                } else {
                    $('#edit_tahun_selesai').prop('disabled', false);
                }
            });
            
            // Toggle tahun selesai untuk add experience (alternative selector)
            $(document).on('change', '#is_current', function() {
                if($(this).is(':checked')) {
                    $('#tahun_selesai').prop('disabled', true).val('');
                } else {
                    $('#tahun_selesai').prop('disabled', false);
                }
            });
            
            // Preview image before upload (Projects)
            $('input[name="gambar"]').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (!$('#image-preview').length) {
                            $('input[name="gambar"]').after('<div id="image-preview" class="mt-3"><img src="' + e.target.result + '" class="img-thumbnail" style="max-height: 150px;"></div>');
                        } else {
                            $('#image-preview img').attr('src', e.target.result);
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
            
            // Preview hero image before upload (Skills)
            $('input[name="hero_image"]').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (!$('#hero-image-preview').length) {
                            $('input[name="hero_image"]').after('<div id="hero-image-preview" class="mt-3"><img src="' + e.target.result + '" class="img-thumbnail" style="max-height: 150px;"></div>');
                        } else {
                            $('#hero-image-preview img').attr('src', e.target.result);
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
            
            // Preview edit hero image
            $('input[name="edit_hero_image"]').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (!$('#edit-hero-image-preview').length) {
                            $('input[name="edit_hero_image"]').after('<div id="edit-hero-image-preview" class="mt-3"><img src="' + e.target.result + '" class="img-thumbnail" style="max-height: 150px;"></div>');
                        } else {
                            $('#edit-hero-image-preview img').attr('src', e.target.result);
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
            
            // Konfirmasi delete untuk semua tombol delete
            $(document).on('click', '.btn-danger, .delete-btn', function(e) {
                let confirmMessage = $(this).data('confirm') || 'Apakah Anda yakin ingin menghapus item ini? Tindakan ini tidak dapat dibatalkan.';
                if(!confirm(confirmMessage)) {
                    e.preventDefault();
                    return false;
                }
            });
            
            // Debug: Cek apakah jQuery loaded
            console.log('jQuery version:', $.fn.jquery);
            console.log('Admin footer loaded');
        });
    </script>
</body>
</html>