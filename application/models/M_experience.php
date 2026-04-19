<?php
class M_experience extends CI_Model {
    
    public function get_all_experiences() {
        $this->db->order_by('tahun_mulai', 'DESC');
        return $this->db->get('experiences')->result();
    }
    
    public function insert_experience($data) {
        $this->db->insert('experiences', $data);
        return $this->db->insert_id();
    }
    
    public function update_experience($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('experiences', $data);
        return $this->db->affected_rows();
    }
    
    public function delete_experience($id) {
        $this->db->where('id', $id);
        $this->db->delete('experiences');
        return $this->db->affected_rows();
    }
}
?>