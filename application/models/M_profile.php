<?php
class M_profile extends CI_Model {
    
    public function get_profile() {
        return $this->db->get('profile')->row();
    }
    
    public function update_profile($data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->update('profile', $data);
        return $this->db->affected_rows();
    }
    
    public function update_foto($foto) {
        $this->db->update('profile', ['foto' => $foto]);
        return $this->db->affected_rows();
    }
}
?>