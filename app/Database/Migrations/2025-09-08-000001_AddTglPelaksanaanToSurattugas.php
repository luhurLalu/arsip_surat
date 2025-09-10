<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTglPelaksanaanToSurattugas extends Migration
{
    public function up()
    {
        $fields = [
            'tgl_pelaksanaan' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null,
            ],
        ];

        $this->forge->addColumn('surat_tugas', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('surat_tugas', 'tgl_pelaksanaan');
    }
}
