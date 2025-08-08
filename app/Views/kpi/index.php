<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data KPI Marketing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include(APPPATH . 'Views/layouts/header.php'); ?>
    <style>
        body {
            background-color: #f4f4f4;
            margin-left: 250px;
            margin-top: 50px;
            padding: 20px;
        }
        h2 {
            padding-bottom: 10px;
        }
        .jumbotron {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        th {
            background-color: #007bff;
            color: white;
            text-align: center;
        }
        td {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="jumbotron">
    <h2 class="display-4 my-0">Data KPI Online</h2>
    <div class="alert alert-info shadow-sm">
        <i class="fa-solid fa-circle-info"></i> 
        Berikut adalah data KPI yang telah diinput ke sistem. Data ini digunakan untuk memantau kinerja tim dalam mencapai target KPI.
    </div>
    <!-- Tombol Navigasi -->
    <div class="mb-3">
        <a href="<?= base_url('kpi/hitung') ?>" class="btn btn-success">
            <i class="fas fa-calculator"></i> Hitung KPI
        </a>
        <a href="<?= base_url('kpi/chart') ?>" class="btn btn-info">
            <i class="fas fa-chart-bar"></i> Grafik
        </a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            + Tambah Data
        </button>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tasklist</th>
                <th>KPI</th>
                <th>Karyawan</th>
                <th>Deadline</th>
                <th>Aktual</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($kpi as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['tasklist'] ?></td>
                <td><?= $row['kpi'] ?></td>
                <td><?= $row['karyawan'] ?></td>
                <td><?= $row['deadline'] ?></td>
                <td><?= $row['aktual'] ?></td>
                <td>
                    <button class="btn btn-warning btn-sm editBtn"
                        data-id="<?= $row['id'] ?>"
                        data-tasklist="<?= $row['tasklist'] ?>"
                        data-kpi="<?= $row['kpi'] ?>"
                        data-karyawan="<?= $row['karyawan'] ?>"
                        data-deadline="<?= $row['deadline'] ?>"
                        data-aktual="<?= $row['aktual'] ?>"
                        data-bs-toggle="modal" data-bs-target="#editModal">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <a href="<?= base_url('kpi/delete/'.$row['id']) ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data KPI</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kpi/store') ?>" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Tasklist</label>
                        <input type="text" name="tasklist" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>KPI</label>
                        <select name="kpi" class="form-control" required>
                            <option value="">-- Pilih KPI --</option>
                            <option value="Sales">Sales</option>
                            <option value="Report">Report</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Karyawan</label>
                        <input type="text" name="karyawan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deadline</label>
                        <input type="date" name="deadline" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Aktual</label>
                        <input type="date" name="aktual" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data KPI</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kpi/update') ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-3">
                        <label>Tasklist</label>
                        <input type="text" name="tasklist" id="editTasklist" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>KPI</label>
                        <select name="kpi" id="editKpi" class="form-control" required>
                            <option value="">-- Pilih KPI --</option>
                            <option value="Sales">Sales</option>
                            <option value="Report">Report</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Karyawan</label>
                        <input type="text" name="karyawan" id="editKaryawan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deadline</label>
                        <input type="date" name="deadline" id="editDeadline" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Aktual</label>
                        <input type="date" name="aktual" id="editAktual" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.editBtn');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('editId').value = this.dataset.id;
                document.getElementById('editTasklist').value = this.dataset.tasklist;
                document.getElementById('editKpi').value = this.dataset.kpi;
                document.getElementById('editKaryawan').value = this.dataset.karyawan;
                document.getElementById('editDeadline').value = this.dataset.deadline;
                document.getElementById('editAktual').value = this.dataset.aktual;
            });
        });
    });
</script>
</body>
</html>
