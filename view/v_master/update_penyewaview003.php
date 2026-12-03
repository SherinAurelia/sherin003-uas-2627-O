<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Entri Data penyewa</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('Penyewa_C003/index') ?>">Master Penyewa</a>
                        </li>
                        <li class="breadcrumb-item active">Ubah Penyewa</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-plus mr-2"></i>
                        Form Ubah Data Penyewa
                    </h3>
                </div>
                <form action="<?= base_url('Penyewa_C003/UpdatePenyewa') ?>" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Username (User Pelanggan)</label>
                                    <input type="text" name="Username003" class="form-control" placeholder="Contoh: Sherin003"
                                    value="<?= $penyewa['user_plg003']?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kata Sandi (Password)</label>
                                    <input type="password" name="Sandi003" class="form-control" placeholder="Masukan kata sandi"
                                    value="<?= $penyewa['Sandi003']?>"required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>NIK</label>
                                    <input type="number" name="Nik003" class="form-control" placeholder="Nomor Induk Kependudukan"
                                    value="<?= $penyewa['Nik003']?>"required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="Namalngkp003" class="form-control" placeholder="Contoh: Sherin Aurelia"
                                    value="<?= $penyewa['nm_lngkp003']?>"required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>No. Handphone</label>
                                    <input type="number" name="Nohp003" class="form-control" placeholder="Contoh: 080123456789"
                                    value="<?= $penyewa['no_hp003']?>"required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                            <div class="form-group">
                                <label>Alamat Lengkap</label>
                                <textarea name="Almtlngkp003" class="form-control" rows="3" placeholder="Masukkan alamat lengkap penyewa" required><?= $penyewa['almt_lngkp003'] ?></textarea>
                            </div>
                            </div>
                        </div>
                        <hr>
                        <h5><i class="fas fa-id-card mr-2"></i> Dokumen Identitas</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Foto KTP</label>
                                    <input type="file" name="ft_ktp003" class="form-control" accept=".jpg,.jpeg,.png">
                                    <small class="text-muted">Format JPG, JPEG atau PNG</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Foto SIM A</label>
                                    <input type="file" name="ft_sim_a003" class="form-control" accept=".jpg,.jpeg,.png">
                                    <small class="text-muted">Format JPG, JPEG atau PNG</small>
                                    <input type="text" name="ft_ktp_asli" value="<?= $penyewa['ft_ktp'] ?>" hidden>
                                    <input type="text" name="ft_sim_a_asli" value="<?= $penyewa['ft_sim_a'] ?>" hidden>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                        <a href="<?= base_url('Penyewa_C003/index') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>