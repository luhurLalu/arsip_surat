<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPengirimToSuratKeluar extends Migration
{
    public function up()
    {
        // Tambah kolom pengirim
        $fields = [
            'pengirim' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'default'    => null,
            ],
        ];
        $this->forge->addColumn('surat_keluar', $fields);

        // Isi pengirim dari tujuan_surat atau tujuan jika kosong
        $this->db->query("UPDATE surat_keluar SET pengirim = COALESCE(NULLIF(tujuan_surat, ''), NULLIF(tujuan, '')) WHERE pengirim IS NULL OR pengirim = ''");
    }

    public function down()
    {
        // Hapus kolom pengirim
        $this->forge->dropColumn('surat_keluar', 'pengirim');
    }
}
