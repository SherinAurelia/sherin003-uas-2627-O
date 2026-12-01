<?php
class Mobil_C extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] = $cekdata->datamobil();

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function create_mobil()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_mobilview');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        if ($mobil->cekplat($this->load->post('no_plat'))) {
            echo "<script>
                alert('Nomor plat sudah terdaftar!');
                window.history.back();
                </script>";
            exit;
        }

        $ft_depan    = 'Depan' . $this->load->post('no_plat');
        $ft_blkg     = 'Belakang' . $this->load->post('no_plat');
        $ft_interior = 'Interior' . $this->load->post('no_plat');

        $nmgambar = $_FILES['ft_depan']['tmp_name'];
        $ekstensi = explode(".", $_FILES["ft_depan"]["name"]);
        $ekstensi = end($ekstensi);
        $ft_depan = $ft_depan . '.' . $ekstensi;
        $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_depan;
        if ($ekstensi != "jpg" && $ekstensi != "png" && $ekstensi != "jpeg") {
            echo "<script>alert('Gagal simpan gambar depan, format jpg, png, dan jpeg..!');</script>";
        } else {

            move_uploaded_file($nmgambar, $target_dir);
        }
        // Upload Foto Belakang 
        $nmgambar_blkg = $_FILES['ft_blkg']['tmp_name'];
        $ekstensi_blkg = explode(".", $_FILES["ft_blkg"]["name"]);
        $ekstensi_blkg = end($ekstensi_blkg);
        $ft_blkg = $ft_blkg . '.' . $ekstensi_blkg;
        $target_dir_blkg = dirname(__DIR__, 2) . '/img/' . $ft_blkg;
        if ($ekstensi_blkg != "jpg" && $ekstensi_blkg != "png" && $ekstensi_blkg != "jpeg") {
            echo "<script>alert('Gagal simpan gambar belakang, format jpg, png, dan jpeg..!');</script>";
        } else {
            move_uploaded_file($nmgambar_blkg, $target_dir_blkg);
        }

        // Upload Foto Interior 
        $nmgambar_int = $_FILES['ft_interior']['tmp_name'];
        $ekstensi_int = explode(".", $_FILES["ft_interior"]["name"]);
        $ekstensi_int = end($ekstensi_int);
        $ft_interior = $ft_interior . '.' . $ekstensi_int;
        $target_dir_int = dirname(__DIR__, 2) . '/img/' . $ft_interior;
        if ($ekstensi_int != "jpg" && $ekstensi_int != "png" && $ekstensi_int != "jpeg") {
            echo "<script>alert('Gagal simpan gambar interior, format jpg, png, dan jpeg..!');</script>";
        } else {
            move_uploaded_file($nmgambar_int, $target_dir_int);
        }

        $data = [
            'no_plat'     => $this->load->post('no_plat'),
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $this->load->post('nkursi'),
            'nbagasi'     => $this->load->post('nbagasi'),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $this->load->post('thn_buat'),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => $this->load->post('hrg_hari'),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];

        $simpan = $mobil->simpan($data);

        if ($simpan) {
            echo "<script>
                alert('Data mobil berhasil disimpan!');
                window.location.href = '" . base_url('Mobil_C/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data mobil gagal disimpan!');
                window.history.back();
            </script>";
        }
    }

    public function edit($no_plat)
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['mobil'] = $mobil->detailmobil($no_plat);
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdateMobil()
    {
        $mobil = $this->load->model('m_master/Mobil_M');

        $ft_depan       = 'Depan' . $this->load->post('no_plat');
        $ft_depan_asli  = $this->load->post('ft_depan_asli');
        //upload gambar baru----------------------------------------------
        if (isset($_FILES['ft_depan']) && $_FILES['ft_depan']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar = $_FILES['ft_depan']['tmp_name'];
            $ekstensi = explode(".", $_FILES["ft_depan"]["name"]);
            $ekstensi = end($ekstensi);
            $ft_depan = $ft_depan . '.' . $ekstensi;
            $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_depan;
            if ($ekstensi != "jpg" && $ekstensi != "png" && $ekstensi != "jpeg") {
                echo "<script>alert('Gagal simpan gambar depan, format jpg, png, dan jpeg..!');</script>";
            } else {
                move_uploaded_file($nmgambar, $target_dir);
            }
        } else {
            $ft_depan   = $ft_depan_asli;
            echo "<script>alert('Tidak ada gambar depan yang dipilih');</script>";
        }
        //end upload gambar baru------------------------------------------

        $data = [
            'no_plat'     => $this->load->post('no_plat'),
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $this->load->post('nkursi'),
            'nbagasi'     => $this->load->post('nbagasi'),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $this->load->post('thn_buat'),
            'ft_depan'    => $ft_depan,
            'hrg_hari'    => $this->load->post('hrg_hari'),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];
    $simpan = $mobil->UbahDtMobil($data);
    if ($simpan) {
        echo "<script>alert('Data mobil berhasil diubah!');
        window.location.href = '" . base_url('Mobil_C/index') . "';
        </script>";
    } else {
        echo "<script>
            alert('Data mobil gagal diubah!');
            window.history.back();
        </script>";
    }

}

public function hapus($no_plat)
{
    $mobil = $this->load->model('m_master/Mobil_M');
    $dt['Gambar_Mobil'] = $mobil->detailmobil($no_plat);
    $ft_depan    = $dt['Gambar_Mobil']['ft_depan'];
    $ft_blkg     = $dt['Gambar_Mobil']['ft_blkg'];
    $ft_interior = $dt['Gambar_Mobil']['ft_interior'];
    $hapus = $mobil->HapusDtMobil($no_plat);
    if ($hapus) {
        $folder = dirname(__DIR__, 2) . '/img/';
        $gambar = [$ft_depan, $ft_blkg, $ft_interior];
        foreach ($gambar as $file) {
            if (!empty($file) && file_exists($folder . $file)) {
                unlink($folder . $file);
            }
        }
        echo "<script>alert('Data mobil berhasil dihapus!');
        window.location.href = '" . base_url('Mobil_C/index') . "';
        </script>";
    } else {
        echo "<script>alert('Data mobil gagal dihapus!');window.history.back();</script>";
    }
}
}