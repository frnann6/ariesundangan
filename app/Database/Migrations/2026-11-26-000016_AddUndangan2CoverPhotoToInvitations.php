<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUndangan2CoverPhotoToInvitations extends Migration
{
    public function up()
    {
        $this->forge->addColumn('invitations', [
            'undangan_2_cover_photo' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'cover_photo',
            ],
        ]);

        $this->db->query(
            'UPDATE invitations SET undangan_2_cover_photo = cover_photo '
            . 'WHERE undangan_2_cover_photo IS NULL AND cover_photo IS NOT NULL'
        );
    }

    public function down()
    {
        $this->forge->dropColumn('invitations', 'undangan_2_cover_photo');
    }
}
