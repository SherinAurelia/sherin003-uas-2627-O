
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">DATA PENYEWA</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Data Penyewa</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <a href="<?= base_url('Penyewa_C003/create_penyewa') ?>" class="btn btn-primary">
                    <i class="fas fa-user-plus mr-2"></i>
                    Tambah Data Penyewa
                </a>
                <table class="table table-bordered table-striped">
                 <thead>
                    <tr>
                        <th>Username</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>No. HP</th>
                        <th>Alamat Lengkap</th>
                        <th>Foto Identitas<br>(KTP & SIM A)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dtpenyewa as $m) : ?>
                        <tr>
                            <td><?= $m['user_plg003'] ?></td>
                            <td><?= $m['Nik003'] ?></td>
                            <td><?= $m['nm_lngkp003'] ?></td>
                            <td><?= $m['no_hp003'] ?></td>
                            <td><?= $m['almt_lngkp003'] ?></td>
                            <td>
                                <strong>KTP:</strong><br>
                                <img src="<?= base_url('img/' . $m['ft_ktp']) ?>" style="width: 50px; height: auto;"><br>
                                <strong>SIM A:</strong><br>
                                <img src="<?= base_url('img/' . $m['ft_sim_a']) ?>" style="width: 50px; height: auto;"><br>
                            </td>
                            <td>
                                <a href="<?= base_url('Penyewa_C003/edit/' . $m['user_plg003']) ?>"
                                    class="btn btn-warning btn-sm">Edit</a>
                                <a href="<?= base_url('Penyewa_C003/hapus/' . $m['user_plg003']) ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    Hapus
                                  </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <!-- Data penyewa -->
                </tbody>
            </table>
              </div>
            </div>

            
            </div><!-- /.card -->
          </div>
          <!-- /.col-md-6 -->
          
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Title</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->

 
