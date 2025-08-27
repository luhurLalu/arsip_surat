<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CopyTujuanToTujuanSurat extends Migration
{
    public function up()
    {
        // Salin nilai 'tujuan' ke 'tujuan_surat' hanya untuk baris yang belum memiliki tujuan_surat
        $this->db->query("UPDATE surat_keluar SET tujuan_surat = tujuan WHERE (tujuan_surat IS NULL OR tujuan_surat = '') AND (tujuan IS NOT NULL AND tujuan != '')");
    }

    public function down()
    {
        // Kembalikan (hapus) nilai tujuan_surat yang sama persis dengan tujuan
        $this->db->query("UPDATE surat_keluar SET tujuan_surat = NULL WHERE tujuan_surat = tujuan AND (tujuan IS NOT NULL AND tujuan != '')");
    }
}
