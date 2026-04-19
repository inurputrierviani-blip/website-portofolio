<?php
class M_message extends CI_Model {
    
    public function get_all_messages() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('messages')->result();
    }
    
    public function get_unread_count() {
        $this->db->where('is_read', 0);
        return $this->db->count_all_results('messages');
    }
    
    public function insert_message($data) {
        $this->db->insert('messages', $data);
        return $this->db->insert_id();
    }
    
    public function mark_as_read($id) {
        $this->db->where('id', $id);
        $this->db->update('messages', ['is_read' => 1]);
        return $this->db->affected_rows();
    }
    
    public function delete_message($id) {
        $this->db->where('id', $id);
        $this->db->delete('messages');
        return $this->db->affected_rows();
    }
}
?>