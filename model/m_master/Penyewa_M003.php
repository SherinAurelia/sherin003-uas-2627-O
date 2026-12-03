<?php
class Penyewa_M003 extends Model
{
    function datapenyewa()
    {
        $dtpenyewa = $this->db->prepare("SELECT user_plg003, Sandi003, Nik003, nm_lngkp003, no_hp003, almt_lngkp003, 
        ft_ktp, ft_sim_a FROM penyewa");
        $dtpenyewa->execute();
        return $dtpenyewa->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekuser($user_plg003)
    {
        $sql = $this->db->prepare("SELECT user_plg003 FROM penyewa WHERE user_plg003 = ? ");
        $sql->bind_param("s", $user_plg003);
        $sql->execute();
        $hasil = $sql->get_result();
        return $hasil->num_rows > 0;
    }

    public function simpan($data)
    {
    $sql = $this->db->prepare("INSERT INTO penyewa (user_plg003, Sandi003, Nik003, nm_lngkp003, no_hp003, almt_lngkp003, 
        ft_ktp, ft_sim_a) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $sql->bind_param("ssssssss",$data['user_plg003'],$data['Sandi003'],$data['Nik003'],
    $data['nm_lngkp003'],$data['no_hp003'],$data['almt_lngkp003'],$data['ft_ktp'],
    $data['ft_sim_a']);
    return $sql->execute();
    }

    public function detailpenyewa($user_plg003)
    {
        $sql = $this->db->prepare(
            "SELECT user_plg003, Sandi003, Nik003, nm_lngkp003, 
            no_hp003, almt_lngkp003, ft_ktp, ft_sim_a
        FROM penyewa
        WHERE user_plg003 = ?"
        );

    $sql->bind_param("s", $user_plg003);
    $sql->execute();

    return $sql->get_result()->fetch_assoc();
    
}
    public function UbahDtPenyewa($data)
    {
    $stmt = $this->db->prepare("UPDATE penyewa SET Nik003 = ?, nm_lngkp003 = ?, 
        no_hp003 = ?, almt_lngkp003 = ?, ft_ktp = ?, ft_sim_a = ? WHERE user_plg003 = ?");

    $stmt->bind_param(
        "sssssss",
        $data['Nik003'],
        $data['nm_lngkp003'],
        $data['no_hp003'],
        $data['almt_lngkp003'],
        $data['ft_ktp'],
        $data['ft_sim_a'],
        $data['user_plg003'],
    );

    $hasil = $stmt->execute();
    $stmt->close();

    return $hasil;
}

public function HapusDtPenyewa($user_plg003)
{
    $dtpenyewa = $this->db->prepare("DELETE FROM penyewa WHERE user_plg003 = ?");
    $dtpenyewa->bind_param("s", $user_plg003);
    $hasil = $dtpenyewa->execute();
    $dtpenyewa->close();
    return $hasil;
}
}