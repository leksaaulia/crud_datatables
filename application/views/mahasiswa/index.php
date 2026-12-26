
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

    
<style>
    body {
        background: #18251F;
        color: #F0E8D9;
        font-family: Arial, sans-serif;
        padding: 35px;
    }

    .container-box {
        background: #21352B;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    h3 {
        color: #F0E8D9;
        font-weight: bold;
    }

    .subtitle {
        color: #C4C9BD;
        margin-bottom: 25px;
    }

    .btn-primary {
        background: #28513C;
        border-color: #28513C;
        color: #F0E8D9;
    }

    .btn-primary:hover {
        background: #35694D;
        border-color: #35694D;
    }

    .btn-warning {
        background: #E2C9A0;
        border-color: #E2C9A0;
        color: #18251F;
    }

    .btn-danger {
        background: #A83242;
        border-color: #A83242;
    }

    table {
        color: #F0E8D9 !important;
    }

    table thead {
        background: #28513C;
        color: #E2C9A0;
    }

    .table td, .table th {
        border-color: #46594D !important;
        vertical-align: middle;
    }

    .modal-content {
        background: #21352B;
        color: #F0E8D9;
        border: 1px solid #526657;
    }

    .modal-header, .modal-footer {
        border-color: #526657;
    }

    .form-control {
        background: #18251F;
        color: #F0E8D9;
        border: 1px solid #526657;
    }

    .form-control:focus {
        background: #18251F;
        color: #F0E8D9;
        border-color: #E2C9A0;
        box-shadow: none;
    }

    label {
        color: #E2C9A0;
    }

    .close {
        color: #F0E8D9;
    }

    .dataTables_wrapper {
        color: #F0E8D9;
    }

    .dataTables_wrapper input,
    .dataTables_wrapper select {
        background: #18251F;
        color: #F0E8D9;
        border: 1px solid #526657;
        border-radius: 5px;
        padding: 5px;
    }

    .page-link {
        background: #28513C;
        border-color: #46594D;
        color: #F0E8D9;
    }

    .page-item.active .page-link {
        background: #A83242;
        border-color: #A83242;
        color: white;
    }

    .page-link:hover {
        background: #35694D;
        color: white;
    }
</style>

</head>

<body>

<div class="container">
    <div class="container-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>Student Management</h3>
                <p class="subtitle mb-0">Kelola data mahasiswa dengan mudah.</p>
            </div>

            <button class="btn btn-primary" onclick="tambahData()">
                + Tambah Mahasiswa
            </button>
        </div>

        <div class="table-responsive">
            <table id="tabelMahasiswa" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>
</div>

<!-- Modal Tambah dan Edit -->
<div class="modal fade" id="modalMahasiswa" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah Mahasiswa</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="formMahasiswa">
                    <input type="hidden" name="id" id="id">

                    <div class="form-group">
                        <label>NIM</label>
                        <input type="text" name="nim" id="nim"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" id="nama"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" id="email"
                               class="form-control" required>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">
                    Batal
                </button>
                <button class="btn btn-primary" id="btnSimpan">
                    Simpan
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Hapus Data</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                Apakah kamu yakin ingin menghapus data mahasiswa ini?
                <input type="hidden" id="idHapus">
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">
                    Batal
                </button>
                <button class="btn btn-danger" id="btnHapus">
                    Ya, Hapus
                </button>
            </div>

        </div>
    </div>
</div>

<!-- jQuery dan Bootstrap -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {

    // READ: Menampilkan data menggunakan DataTables
    let tabel = $('#tabelMahasiswa').DataTable({
        ajax: {
            url: '<?= site_url("mahasiswa/get_data") ?>',
            type: 'GET',
            dataSrc: 'data'
        },
        columns: [
            {
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'nim' },
            { data: 'nama' },
            { data: 'email' },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function(data) {
                    return `
                        <button class="btn btn-sm btn-warning"
                            onclick="editData(${data})">Edit</button>

                        <button class="btn btn-sm btn-danger"
                            onclick="hapusData(${data})">Hapus</button>
                    `;
                }
            }
        ]
    });

    // CREATE: Menambahkan data
    window.tambahData = function() {
        $('#formMahasiswa')[0].reset();
        $('#id').val('');
        $('#judulModal').text('Tambah Mahasiswa');
        $('#modalMahasiswa').modal('show');
    };

    // UPDATE: Mengambil data berdasarkan ID
    window.editData = function(id) {
        $.ajax({
            url: '<?= site_url("mahasiswa/get_mahasiswa/") ?>' + id,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (!data) {
                    alert('Data tidak ditemukan!');
                    return;
                }

                $('#id').val(data.id);
                $('#nim').val(data.nim);
                $('#nama').val(data.nama);
                $('#email').val(data.email);

                $('#judulModal').text('Edit Mahasiswa');
                $('#modalMahasiswa').modal('show');
            },
            error: function() {
                alert('Gagal mengambil data mahasiswa.');
            }
        });
    };

    // Simpan data baru atau perubahan
    $('#btnSimpan').click(function() {
        let id = $('#id').val();
        let url = id
            ? '<?= site_url("mahasiswa/update") ?>'
            : '<?= site_url("mahasiswa/create") ?>';

        $.ajax({
            url: url,
            type: 'POST',
            data: $('#formMahasiswa').serialize(),
            dataType: 'json',
            success: function(response) {
                alert(response.pesan);

                if (response.status) {
                    $('#modalMahasiswa').modal('hide');
                    tabel.ajax.reload(null, false);
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menyimpan data.');
            }
        });
    });

    // DELETE: Menampilkan konfirmasi hapus
    window.hapusData = function(id) {
        $('#idHapus').val(id);
        $('#modalHapus').modal('show');
    };

    // Menghapus data
    $('#btnHapus').click(function() {
        $.ajax({
            url: '<?= site_url("mahasiswa/delete") ?>',
            type: 'POST',
            data: {
                id: $('#idHapus').val()
            },
            dataType: 'json',
            success: function(response) {
                alert(response.pesan);

                if (response.status) {
                    $('#modalHapus').modal('hide');
                    tabel.ajax.reload(null, false);
                }
            },
            error: function() {
                alert('Gagal menghapus data.');
            }
        });
    });

});
</script>

</body>
</html>
