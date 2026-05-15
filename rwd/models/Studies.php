<?php
class Studies
{
    private $koneksi;
    public function __construct()
    {
        global $dbh;
        $this->koneksi = $dbh;
    }
    
    public function index()
    {
        $sql = "SELECT studies.*, level.nama AS tingkat
                FROM studies INNER JOIN level
                ON level.id = studies.idlevel
                ORDER BY studies.id DESC";
        $rs = $this->koneksi->query($sql);
        return $rs;
    }

    public function simpan($data)
    {
        $sql = "INSERT INTO studies (nama,idlevel,keterangan,tahun_lulus,foto_sekolah)
                VALUES (?,?,?,?,?)";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute($data);
    }

    public function getStudies($id)
    {
        $sql = "SELECT studies.*, level.nama AS tingkat
                FROM studies INNER JOIN level
                ON level.id = studies.idlevel WHERE studies.id = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
        $rs = $ps->fetch();
        return $rs;
    }

    public function ubah($data)
    {
        $sql = "UPDATE studies SET nama=?,idlevel=?,keterangan=?,tahun_lulus=?,foto_sekolah=? 
                WHERE id = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute($data);
    }

    public function hapus($id) {
        $sql = "DELETE FROM studies WHERE id=?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
    }

    public function cari($keyword)
    {
        $sql = "SELECT studies.*, level.nama AS tingkat
                FROM studies INNER JOIN level
                ON level.id = studies.idlevel
                WHERE studies.nama LIKE '%$keyword%' 
                OR level.nama LIKE '%$keyword%' 
                OR studies.keterangan LIKE '%$keyword%'";
        $rs = $this->koneksi->query($sql);
        return $rs;
    }
}