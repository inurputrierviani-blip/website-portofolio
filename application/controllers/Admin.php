<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['M_profile', 'M_skill', 'M_experience', 'M_auth', 'M_message']);
        $this->load->library(['upload', 'form_validation', 'session']);
        
        // Skip auth check for login page
        if (!$this->session->userdata('logged_in') && $this->uri->segment(2) != 'login') {
            redirect('admin/login');
        }
    }
    
    // ============================================
    // DASHBOARD
    // ============================================
    public function index() {
        $data['profile'] = $this->M_profile->get_profile();
        $data['skills'] = $this->M_skill->get_all_skills();
        $data['experiences'] = $this->M_experience->get_all_experiences();
        $data['messages'] = $this->M_message->get_all_messages();
        $data['unread_count'] = $this->M_message->get_unread_count();
        
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/admin_footer');
    }
    
    // ============================================
    // AUTHENTICATION
    // ============================================
    public function login() {
        if ($this->session->userdata('logged_in')) {
            redirect('admin');
        }
        
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            
            $user = $this->M_auth->login($username, $password);
            
            if ($user) {
                $this->session->set_userdata([
                    'logged_in' => TRUE,
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role
                ]);
                redirect('admin');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah');
                redirect('admin/login');
            }
        }
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect('admin/login');
    }
    
    // ============================================
    // PROFILE
    // ============================================
    public function update_profile() {
        $data = [
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'gelar' => $this->input->post('gelar'),
            'deskripsi' => $this->input->post('deskripsi'),
            'email' => $this->input->post('email'),
            'telepon' => $this->input->post('telepon'),
            'alamat' => $this->input->post('alamat'),
            'linkedin' => $this->input->post('linkedin'),
            'github' => $this->input->post('github'),
            'instagram' => $this->input->post('instagram')
        ];
        
        // Handle foto upload
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path'] = './uploads/profile/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = 'profile_' . time();
            
            if (!is_dir('./uploads/profile/')) {
                mkdir('./uploads/profile/', 0777, true);
            }
            
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('foto')) {
                // Hapus foto lama
                $old_profile = $this->M_profile->get_profile();
                if ($old_profile && $old_profile->foto) {
                    @unlink('./uploads/profile/' . $old_profile->foto);
                }
                $data['foto'] = $this->upload->data('file_name');
            }
        }
        
        $this->M_profile->update_profile($data);
        $this->session->set_flashdata('success', 'Profile berhasil diupdate');
        redirect('admin#profile');
    }
    
    // ============================================
    // SKILLS CRUD
    // ============================================
    public function add_skill() {
        $data = [
            'slug' => url_title($this->input->post('nama_skill'), '-', TRUE),
            'nama_skill' => $this->input->post('nama_skill'),
            'deskripsi' => $this->input->post('deskripsi'),
            'short_desc' => $this->input->post('short_desc'),
            'icon' => $this->input->post('icon'),
            'icon_class' => $this->input->post('icon_class'),
            'warna_bg' => $this->input->post('warna_bg'),
            'hero_title' => $this->input->post('hero_title'),
            'hero_subtitle' => $this->input->post('hero_subtitle')
        ];
        
        // Upload hero image
        if (!empty($_FILES['hero_image']['name'])) {
            $config['upload_path'] = './uploads/skills/hero/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = 'hero_' . time() . '_' . rand(1000, 9999);
            
            if (!is_dir('./uploads/skills/hero/')) {
                mkdir('./uploads/skills/hero/', 0777, true);
            }
            
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('hero_image')) {
                $data['hero_image'] = $this->upload->data('file_name');
            }
        }
        
        $this->M_skill->insert_skill($data);
        $this->session->set_flashdata('success', 'Skill berhasil ditambahkan');
        redirect('admin#skills');
    }
    
    public function get_skill($id) {
        $skill = $this->M_skill->get_skill_by_id($id);
        echo json_encode($skill);
    }
    
    public function update_skill() {
        $id = $this->input->post('id');
        
        $data = [
            'slug' => url_title($this->input->post('nama_skill'), '-', TRUE),
            'nama_skill' => $this->input->post('nama_skill'),
            'deskripsi' => $this->input->post('deskripsi'),
            'short_desc' => $this->input->post('short_desc'),
            'icon' => $this->input->post('icon'),
            'icon_class' => $this->input->post('icon_class'),
            'warna_bg' => $this->input->post('warna_bg'),
            'hero_title' => $this->input->post('hero_title'),
            'hero_subtitle' => $this->input->post('hero_subtitle')
        ];
        
        // Upload hero image baru
        if (!empty($_FILES['hero_image']['name'])) {
            $config['upload_path'] = './uploads/skills/hero/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['max_size'] = 5120;
            $config['file_name'] = 'hero_' . time() . '_' . rand(1000, 9999);
            
            if (!is_dir('./uploads/skills/hero/')) {
                mkdir('./uploads/skills/hero/', 0777, true);
            }
            
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('hero_image')) {
                // Hapus gambar lama
                $old_skill = $this->M_skill->get_skill_by_id($id);
                if ($old_skill && $old_skill->hero_image) {
                    @unlink('./uploads/skills/hero/' . $old_skill->hero_image);
                }
                $data['hero_image'] = $this->upload->data('file_name');
            }
        }
        
        $this->M_skill->update_skill($id, $data);
        $this->session->set_flashdata('success', 'Skill berhasil diupdate');
        redirect('admin#skills');
    }
    
    public function delete_skill($id) {
        $this->M_skill->delete_skill($id);
        $this->session->set_flashdata('success', 'Skill berhasil dihapus');
        redirect('admin#skills');
    }
    
    // ============================================
    // PROJECTS CRUD
    // ============================================
    public function add_project() {
        $data = [
            'skill_id' => $this->input->post('skill_id'),
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'link_project' => $this->input->post('link_project'),
            'tahun' => $this->input->post('tahun'),
            'tipe_file' => 'image'
        ];
        
        // Upload gambar project
        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = './uploads/projects/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = 'project_img_' . time() . '_' . rand(1000, 9999);
            
            if (!is_dir('./uploads/projects/')) {
                mkdir('./uploads/projects/', 0777, true);
            }
            
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $data['gambar'] = $upload_data['file_name'];
            }
        }
        
        // Upload file dokumen project
        if (!empty($_FILES['file_project']['name'])) {
            $config_doc['upload_path'] = './uploads/projects/files/';
            $config_doc['allowed_types'] = 'pdf|doc|docx|ppt|pptx|xls|xlsx|zip|rar';
            $config_doc['max_size'] = 10240; // 10MB
            $config_doc['file_name'] = 'project_file_' . time() . '_' . rand(1000, 9999);
            
            if (!is_dir('./uploads/projects/files/')) {
                mkdir('./uploads/projects/files/', 0777, true);
            }
            
            $this->upload->initialize($config_doc);
            
            if ($this->upload->do_upload('file_project')) {
                $upload_data = $this->upload->data();
                $data['nama_file'] = $upload_data['file_name'];
                $data['ukuran_file'] = $this->formatBytes($upload_data['file_size']);
                
                $ext = strtolower($upload_data['file_ext']);
                if (in_array($ext, ['.pdf', '.doc', '.docx', '.ppt', '.pptx', '.xls', '.xlsx'])) {
                    $data['tipe_file'] = 'document';
                } elseif (in_array($ext, ['.zip', '.rar'])) {
                    $data['tipe_file'] = 'other';
                }
            }
        }
        
        $this->M_skill->insert_project($data);
        $this->session->set_flashdata('success', 'Project berhasil ditambahkan');
        redirect('admin#projects');
    }
    
    public function get_project($id) {
        $project = $this->M_skill->get_project_by_id($id);
        echo json_encode($project);
    }
    
    public function update_project() {
        $id = $this->input->post('id');
        
        $data = [
            'skill_id' => $this->input->post('skill_id'),
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'link_project' => $this->input->post('link_project'),
            'tahun' => $this->input->post('tahun')
        ];
        
        $old_project = $this->M_skill->get_project_by_id($id);
        
        // Upload gambar project baru
        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = './uploads/projects/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['max_size'] = 5120;
            $config['file_name'] = 'project_img_' . time() . '_' . rand(1000, 9999);
            
            if (!is_dir('./uploads/projects/')) {
                mkdir('./uploads/projects/', 0777, true);
            }
            
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('gambar')) {
                // Hapus gambar lama
                if ($old_project && $old_project->gambar) {
                    @unlink('./uploads/projects/' . $old_project->gambar);
                }
                $upload_data = $this->upload->data();
                $data['gambar'] = $upload_data['file_name'];
                $data['tipe_file'] = 'image';
            }
        }
        
        // Upload file dokumen baru
        if (!empty($_FILES['file_project']['name'])) {
            $config_doc['upload_path'] = './uploads/projects/files/';
            $config_doc['allowed_types'] = 'pdf|doc|docx|ppt|pptx|xls|xlsx|zip|rar';
            $config_doc['max_size'] = 10240;
            $config_doc['file_name'] = 'project_file_' . time() . '_' . rand(1000, 9999);
            
            if (!is_dir('./uploads/projects/files/')) {
                mkdir('./uploads/projects/files/', 0777, true);
            }
            
            $this->upload->initialize($config_doc);
            
            if ($this->upload->do_upload('file_project')) {
                // Hapus file lama
                if ($old_project && $old_project->nama_file) {
                    @unlink('./uploads/projects/files/' . $old_project->nama_file);
                }
                $upload_data = $this->upload->data();
                $data['nama_file'] = $upload_data['file_name'];
                $data['ukuran_file'] = $this->formatBytes($upload_data['file_size']);
                
                $ext = strtolower($upload_data['file_ext']);
                if (in_array($ext, ['.pdf', '.doc', '.docx', '.ppt', '.pptx', '.xls', '.xlsx'])) {
                    $data['tipe_file'] = 'document';
                }
            }
        }
        
        $this->M_skill->update_project($id, $data);
        $this->session->set_flashdata('success', 'Project berhasil diupdate');
        redirect('admin#projects');
    }
    
    public function delete_project($id) {
        $this->M_skill->delete_project($id);
        $this->session->set_flashdata('success', 'Project berhasil dihapus');
        redirect('admin#projects');
    }
    
    // ============================================
    // EXPERIENCE CRUD
    // ============================================
    public function add_experience() {
        $data = [
            'posisi' => $this->input->post('posisi'),
            'perusahaan' => $this->input->post('perusahaan'),
            'deskripsi' => $this->input->post('deskripsi'),
            'tahun_mulai' => $this->input->post('tahun_mulai'),
            'tahun_selesai' => $this->input->post('tahun_selesai'),
            'is_current' => $this->input->post('is_current') ? 1 : 0
        ];
        
        $this->M_experience->insert_experience($data);
        $this->session->set_flashdata('success', 'Experience berhasil ditambahkan');
        redirect('admin#experience');
    }
    
    public function get_experience($id) {
        $exp = $this->M_experience->get_experience_by_id($id);
        echo json_encode($exp);
    }
    
    public function update_experience() {
        $id = $this->input->post('id');
        
        $data = [
            'posisi' => $this->input->post('posisi'),
            'perusahaan' => $this->input->post('perusahaan'),
            'deskripsi' => $this->input->post('deskripsi'),
            'tahun_mulai' => $this->input->post('tahun_mulai'),
            'tahun_selesai' => $this->input->post('tahun_selesai'),
            'is_current' => $this->input->post('is_current') ? 1 : 0
        ];
        
        $this->M_experience->update_experience($id, $data);
        $this->session->set_flashdata('success', 'Experience berhasil diupdate');
        redirect('admin#experience');
    }
    
    public function delete_experience($id) {
        $this->M_experience->delete_experience($id);
        $this->session->set_flashdata('success', 'Experience berhasil dihapus');
        redirect('admin#experience');
    }
    
    // ============================================
    // MESSAGES
    // ============================================
    public function view_message($id) {
        $this->M_message->mark_as_read($id);
        $message = $this->db->get_where('messages', ['id' => $id])->row();
        echo json_encode($message);
    }
    
    public function delete_message($id) {
        $this->M_message->delete_message($id);
        $this->session->set_flashdata('success', 'Pesan berhasil dihapus');
        redirect('admin#messages');
    }
    
    public function mark_all_read() {
        $messages = $this->M_message->get_all_messages();
        foreach ($messages as $msg) {
            if (!$msg->is_read) {
                $this->M_message->mark_as_read($msg->id);
            }
        }
        echo json_encode(['status' => 'success']);
    }
    
    // ============================================
    // HELPER FUNCTIONS
    // ============================================
    private function formatBytes($bytes, $precision = 2) {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
?>