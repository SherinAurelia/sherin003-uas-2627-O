<?php
class Penyewa_C003 extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $cekdata = $this->load->model('m_master/Penyewa_M003');
        $dt['dtpenyewa'] = $cekdata->datapenyewa();

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/penyewaview003', $dt);
        $this->load->view('layout/footer');
    }

    public function create_penyewa()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_penyewaview003');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M003');
        if ($penyewa->cekuser($this->load->post('Username003'))) {
            echo "<script>
                alert('User sudah terdaftar!');
                window.history.back();
                </script>";
            exit;
        }

        $ft_ktp       = 'KTP' . $this->load->post('Username003');
        $ft_sim_a     = 'SIM A' . $this->load->post('Username003');
       
        $nmgambar_ktp = $_FILES['ft_ktp003']['tmp_name'];
        $ekstensi = explode(".", $_FILES["ft_ktp003"]["name"]);
        $ekstensi = end($ekstensi);
        $ft_ktp = $ft_ktp . '.' . $ekstensi;
        $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_ktp;
        if ($ekstensi != "jpg" && $ekstensi != "png" && $ekstensi != "jpeg") {
            echo "<script>alert('Gagal simpan KTP, format jpg, png, dan jpeg..!');</script>";
        } else {

            move_uploaded_file($nmgambar_ktp, $target_dir);
        }
        // Upload Foto SIM A 
        $nmgambar_sim = $_FILES['ft_sim_a003']['tmp_name'];
        $ekstensi_sim = explode(".", $_FILES["ft_sim_a003"]["name"]);
        $ekstensi_sim = end($ekstensi_sim);
        $ft_sim_a = $ft_sim_a . '.' . $ekstensi_sim;
        $target_dir_sim = dirname(__DIR__, 2) . '/img/' . $ft_sim_a;
        if ($ekstensi_sim != "jpg" && $ekstensi_sim != "png" && $ekstensi_sim != "jpeg") {
            echo "<script>alert('Gagal simpan SIM A, format jpg, png, dan jpeg..!');</script>";
        } else {
            move_uploaded_file($nmgambar_sim, $target_dir_sim);
        }

        $data = [
            'user_plg003'     => $this->load->post('Username003'),
            'Sandi003'        => password_hash(
                $this->load->post('Sandi003'),
                PASSWORD_DEFAULT
            ),
            'Nik003'          => $this->load->post('Nik003'),
            'nm_lngkp003'     => $this->load->post('Namalngkp003'),
            'no_hp003'        => $this->load->post('Nohp003'),
            'almt_lngkp003'   => $this->load->post('Almtlngkp003'),
            'ft_ktp'          => $ft_ktp,
            'ft_sim_a'        => $ft_sim_a,
        ];

        $simpan = $penyewa->simpan($data);

        if ($simpan) {
            echo "<script>
                alert('Data penyewa berhasil disimpan!');
                window.location.href = '" . base_url('Penyewa_C003/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal disimpan!');
                window.history.back();
            </script>";
        }
    }

    public function edit($user_plg003)
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $penyewa = $this->load->model('m_master/Penyewa_M003');
        $dt['penyewa'] = $penyewa->detailpenyewa($user_plg003);
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_penyewaview003', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdatePenyewa()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M003');

        $ft_ktp       = 'KTP' . $this->load->post('Username003');
        $ft_sim_a     = 'SIM A' . $this->load->post('Username003');
        $ft_ktp_asli  = $this->load->post('ft_ktp_asli');
        $ft_sim_a_asli  = $this->load->post('ft_sim_a_asli');
        //upload KTP & SIM baru----------------------------------------------
        if (isset($_FILES['ft_ktp003']) && $_FILES['ft_ktp003']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar_ktp = $_FILES['ft_ktp003']['tmp_name'];
            $ekstensi = explode(".", $_FILES["ft_ktp003"]["name"]);
            $ekstensi = end($ekstensi);
            $ft_ktp = $ft_ktp . '.' . $ekstensi;
            $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_ktp;
            if ($ekstensi != "jpg" && $ekstensi != "png" && $ekstensi != "jpeg") {
                echo "<script>alert('Gagal simpan KTP, format jpg, png, dan jpeg..!');</script>";
            } else {
                move_uploaded_file($nmgambar_ktp, $target_dir);
            }
        } else {
            $ft_ktp   = $ft_ktp_asli;
            echo "<script>alert('Tidak ada KTP yang dipilih');</script>";
        }
         if (isset($_FILES['ft_sim_a003']) && $_FILES['ft_sim_a003']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar_sim = $_FILES['ft_sim_a003']['tmp_name'];
            $ekstensi = explode(".", $_FILES["ft_sim_a003"]["name"]);
            $ekstensi = end($ekstensi);
            $ft_sim_a = $ft_sim_a . '.' . $ekstensi;
            $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_sim_a;
            if ($ekstensi != "jpg" && $ekstensi != "png" && $ekstensi != "jpeg") {
                echo "<script>alert('Gagal simpan SIM A, format jpg, png, dan jpeg..!');</script>";
            } else {
                move_uploaded_file($nmgambar_sim, $target_dir);
            }
        } else {
            $ft_sim_a = $ft_sim_a_asli;
            echo "<script>alert('Tidak ada SIM A yang dipilih');</script>";
        }
        //end upload gambar baru------------------------------------------

        $data = [
            'user_plg003'     => $this->load->post('Username003'),
            'Nik003'          => $this->load->post('Nik003'),
            'nm_lngkp003'     => $this->load->post('Namalngkp003'),
            'no_hp003'        => $this->load->post('Nohp003'),
            'almt_lngkp003'   => $this->load->post('Almtlngkp003'),
            'ft_ktp'          => $ft_ktp,
            'ft_sim_a'        => $ft_sim_a,
        ];

    $password = $this->load->post('Sandi003');
    if (!empty($password)) {
        $data['Sandi003'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $simpan = $penyewa->UbahDtPenyewa($data);
    if ($simpan) {
        echo "<script>alert('Data penyewa berhasil diubah!');
        window.location.href = '" . base_url('Penyewa_C003/index') . "';
        </script>";
    } else {
        echo "<script>
            alert('Data penyewa gagal diubah!');
            window.history.back();
        </script>";
    }

}

public function hapus($user_plg003)
{
    $penyewa = $this->load->model('m_master/Penyewa_M003');
    $dt['Gambar_Penyewa'] = $penyewa->detailpenyewa($user_plg003);
    $ft_ktp    = $dt['Gambar_Penyewa']['ft_ktp'];
    $ft_sim_a   = $dt['Gambar_Penyewa']['ft_sim_a'];
    $hapus = $penyewa->HapusDtPenyewa($user_plg003);
    if ($hapus) {
        $folder = dirname(__DIR__, 2) . '/img/';
        $gambar = [$ft_ktp, $ft_sim_a];
        foreach ($gambar as $file) {
            if (!empty($file) && file_exists($folder . $file)) {
                unlink($folder . $file);
            }
        }
        echo "<script>alert('Data penyewa berhasil dihapus!');
        window.location.href = '" . base_url('Penyewa_C003/index') . "';
        </script>";
    } else {
        echo "<script>alert('Data penyewa gagal dihapus!');window.history.back();</script>";
    }
}
}