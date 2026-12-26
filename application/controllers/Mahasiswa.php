
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
    }

    // Menampilkan halaman mahasiswa
    public function index() {
        $this->load->view('mahasiswa/index');
    }

    // READ: Mengambil semua data untuk DataTables
    public function get_data() {
        $data = $this->Mahasiswa_model->get_all();

        $this->json_response([
            'data' => $data
        ]);
    }

    // Mengambil satu data berdasarkan ID
    public function get_mahasiswa($id) {
        if (!ctype_digit((string) $id)) {
            show_404();
        }

        $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

        $this->json_response($mahasiswa);
    }

    // CREATE: Menambahkan mahasiswa
    public function create() {
        $nim = trim((string) $this->input->post('nim', TRUE));
        $nama = trim((string) $this->input->post('nama', TRUE));
        $email = trim((string) $this->input->post('email', TRUE));

        if ($nim === '' || $nama === '' || $email === '') {
            $this->json_response([
                'status' => false,
                'pesan' => 'Semua data wajib diisi!'
            ]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json_response([
                'status' => false,
                'pesan' => 'Format email tidak valid!'
            ]);
            return;
        }

        $data = [
            'nim' => $nim,
            'nama' => $nama,
            'email' => $email
        ];

        $hasil = $this->Mahasiswa_model->insert_data($data);

        $this->json_response([
            'status' => $hasil,
            'pesan' => $hasil
                ? 'Data berhasil ditambahkan!'
                : 'Gagal menambahkan data.'
        ]);
    }

    // UPDATE: Memperbarui mahasiswa
    public function update() {
        $id = $this->input->post('id');
        $nim = trim((string) $this->input->post('nim', TRUE));
        $nama = trim((string) $this->input->post('nama', TRUE));
        $email = trim((string) $this->input->post('email', TRUE));

        if (!ctype_digit((string) $id) ||
            $nim === '' || $nama === '' || $email === '') {

            $this->json_response([
                'status' => false,
                'pesan' => 'Data tidak lengkap atau ID tidak valid!'
            ]);
            return;
        }

        if (!$this->Mahasiswa_model->get_by_id($id)) {
            $this->json_response([
                'status' => false,
                'pesan' => 'Data mahasiswa tidak ditemukan!'
            ]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json_response([
                'status' => false,
                'pesan' => 'Format email tidak valid!'
            ]);
            return;
        }

        $data = [
            'nim' => $nim,
            'nama' => $nama,
            'email' => $email
        ];

        $hasil = $this->Mahasiswa_model->update_data($id, $data);

        $this->json_response([
            'status' => $hasil,
            'pesan' => $hasil
                ? 'Data berhasil diperbarui!'
                : 'Gagal memperbarui data.'
        ]);
    }

    // DELETE: Menghapus mahasiswa
    public function delete() {
        $id = $this->input->post('id');

        if (!ctype_digit((string) $id)) {
            $this->json_response([
                'status' => false,
                'pesan' => 'ID tidak valid!'
            ]);
            return;
        }

        if (!$this->Mahasiswa_model->get_by_id($id)) {
            $this->json_response([
                'status' => false,
                'pesan' => 'Data mahasiswa tidak ditemukan!'
            ]);
            return;
        }

        $hasil = $this->Mahasiswa_model->delete_data($id);

        $this->json_response([
            'status' => $hasil,
            'pesan' => $hasil
                ? 'Data berhasil dihapus!'
                : 'Gagal menghapus data.'
        ]);
    }

    // Mengirim respons JSON
    private function json_response($data) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
