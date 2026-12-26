
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    // READ: Mengambil semua data mahasiswa
    public function get_all() {
        return $this->db->get('mahasiswa')->result();
    }

    // Mengambil data berdasarkan ID
    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('mahasiswa')->row();
    }

    // CREATE: Menambahkan data mahasiswa
    public function insert_data($data) {
        return $this->db->insert('mahasiswa', $data);
    }

    // UPDATE: Memperbarui data mahasiswa
    public function update_data($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('mahasiswa', $data);
    }

    // DELETE: Menghapus data mahasiswa
    public function delete_data($id) {
        $this->db->where('id', $id);
        return $this->db->delete('mahasiswa');
    }
}
