<?php
class M_skill extends CI_Model {
    
    // ==================== SKILLS ====================
    
    public function get_all_skills() {
        return $this->db->order_by('id', 'ASC')->get('skills')->result();
    }
    
    public function get_skill_by_slug($slug) {
        return $this->db->get_where('skills', ['slug' => $slug])->row();
    }
    
    public function get_skill_by_id($id) {
        return $this->db->get_where('skills', ['id' => $id])->row();
    }
    
    public function insert_skill($data) {
        $this->db->insert('skills', $data);
        return $this->db->insert_id();
    }
    
    public function update_skill($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('skills', $data);
        return $this->db->affected_rows();
    }
    
    public function delete_skill($id) {
        // Hapus file gambar hero jika ada
        $skill = $this->get_skill_by_id($id);
        if ($skill && $skill->hero_image) {
            @unlink('./uploads/skills/hero/' . $skill->hero_image);
        }
        
        // Hapus projects terkait beserta file-file nya
        $projects = $this->get_projects_by_skill($id);
        foreach ($projects as $project) {
            if ($project->gambar) {
                @unlink('./uploads/projects/' . $project->gambar);
            }
            if ($project->nama_file) {
                @unlink('./uploads/projects/files/' . $project->nama_file);
            }
        }
        
        // Hapus semua projects terkait skill ini
        $this->db->where('skill_id', $id);
        $this->db->delete('projects');
        
        // Hapus skill
        $this->db->where('id', $id);
        $this->db->delete('skills');
        return $this->db->affected_rows();
    }
    
    // ==================== PROJECTS ====================
    
    public function get_projects_by_skill($skill_id) {
        $this->db->order_by('tahun', 'DESC');
        return $this->db->get_where('projects', ['skill_id' => $skill_id])->result();
    }
    
    public function get_all_projects() {
        $this->db->order_by('tahun', 'DESC');
        return $this->db->get('projects')->result();
    }
    
    public function get_project_by_id($id) {
        return $this->db->get_where('projects', ['id' => $id])->row();
    }
    
    public function get_project_count($skill_id) {
        $this->db->where('skill_id', $skill_id);
        return $this->db->count_all_results('projects');
    }
    
    public function insert_project($data) {
        $this->db->insert('projects', $data);
        return $this->db->insert_id();
    }
    
    public function update_project($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('projects', $data);
        return $this->db->affected_rows();
    }
    
    public function delete_project($id) {
        // Ambil data project sebelum dihapus
        $project = $this->get_project_by_id($id);
        if ($project) {
            // Hapus file gambar
            if ($project->gambar) {
                @unlink('./uploads/projects/' . $project->gambar);
            }
            // Hapus file dokumen jika ada
            if ($project->nama_file) {
                @unlink('./uploads/projects/files/' . $project->nama_file);
            }
        }
        
        // Hapus project dari database
        $this->db->where('id', $id);
        $this->db->delete('projects');
        return $this->db->affected_rows();
    }
    
    // ==================== ADDITIONAL METHODS ====================
    
    /**
     * Get total count of all projects
     */
    public function get_total_project_count() {
        return $this->db->count_all_results('projects');
    }
    
    /**
     * Get projects with skill details (join)
     */
    public function get_projects_with_skills() {
        $this->db->select('projects.*, skills.nama_skill, skills.warna_bg, skills.icon_class');
        $this->db->from('projects');
        $this->db->join('skills', 'skills.id = projects.skill_id', 'left');
        $this->db->order_by('projects.tahun', 'DESC');
        return $this->db->get()->result();
    }
    
    /**
     * Get recent projects (limit)
     */
    public function get_recent_projects($limit = 6) {
        $this->db->select('projects.*, skills.nama_skill, skills.warna_bg, skills.icon_class');
        $this->db->from('projects');
        $this->db->join('skills', 'skills.id = projects.skill_id', 'left');
        $this->db->order_by('projects.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
    
    /**
     * Search skills by name
     */
    public function search_skills($keyword) {
        $this->db->like('nama_skill', $keyword);
        $this->db->or_like('deskripsi', $keyword);
        return $this->db->get('skills')->result();
    }
    
    /**
     * Check if skill slug exists
     */
    public function slug_exists($slug, $exclude_id = null) {
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $this->db->where('slug', $slug);
        return $this->db->count_all_results('skills') > 0;
    }
    
    /**
     * Generate unique slug for skill
     */
    public function generate_unique_slug($name, $exclude_id = null) {
        $slug = url_title($name, '-', TRUE);
        $original_slug = $slug;
        $counter = 1;
        
        while ($this->slug_exists($slug, $exclude_id)) {
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
}
?>