<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['M_profile', 'M_skill', 'M_experience', 'M_message']);
    }
    
    public function index() {
        $data['profile'] = $this->M_profile->get_profile();
        $data['skills'] = $this->M_skill->get_all_skills();
        $data['experiences'] = $this->M_experience->get_all_experiences();
        
        $this->load->view('templates/frontend_header', $data);
        $this->load->view('frontend/home', $data);
        $this->load->view('templates/frontend_footer');
    }
    
    public function skill($slug) {
        $data['profile'] = $this->M_profile->get_profile();
        $data['skill'] = $this->M_skill->get_skill_by_slug($slug);
        
        if (!$data['skill']) {
            show_404();
        }
        
        $data['projects'] = $this->M_skill->get_projects_by_skill($data['skill']->id);
        $data['skills'] = $this->M_skill->get_all_skills();
        
        $this->load->view('templates/frontend_header', $data);
        $this->load->view('frontend/skill_detail', $data);
        $this->load->view('templates/frontend_footer');
    }
    
    public function send_message() {
        $data = [
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'subjek' => $this->input->post('subjek'),
            'pesan' => $this->input->post('pesan')
        ];
        
        $this->M_message->insert_message($data);
        
        echo json_encode(['status' => 'success', 'message' => 'Pesan berhasil dikirim!']);
    }

    /**
     * Download project file
     * Menghapus timestamp prefix dari nama file saat didownload
     */
    public function download($filename) {
        $file_path = './uploads/projects/files/' . $filename;
        
        if (file_exists($file_path)) {
            // Get original filename (remove timestamp prefix)
            // Format file: project_file_TIMESTAMP_RANDOM.ext
            // Mencari posisi underscore pertama setelah "project_file_"
            $prefix = 'project_file_';
            if (strpos($filename, $prefix) === 0) {
                // Hapus prefix dan timestamp
                $without_prefix = substr($filename, strlen($prefix));
                // Cari underscore kedua (setelah timestamp)
                $second_underscore = strpos($without_prefix, '_');
                if ($second_underscore !== false) {
                    // Ambil nama file setelah timestamp_random_
                    $original_name = substr($without_prefix, $second_underscore + 1);
                } else {
                    // Fallback: hapus timestamp saja
                    $first_underscore = strpos($without_prefix, '_');
                    if ($first_underscore !== false) {
                        $original_name = substr($without_prefix, $first_underscore + 1);
                    } else {
                        $original_name = $without_prefix;
                    }
                }
            } else {
                // Fallback: coba hapus angka dan underscore di awal
                $original_name = preg_replace('/^\d+_/', '', $filename);
            }
            
            // Force download dengan nama file original
            $this->load->helper('download');
            force_download($original_name, file_get_contents($file_path));
        } else {
            show_404();
        }
    }
}
?>