<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropUndangan2CoverPhotoFromInvitations extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('invitations', 'undangan_2_cover_photo');
    }

    public function down()
    {
        $this->forge->addColumn('invitations', [
            'undangan_2_cover_photo' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'cover_photo',
            ],
        ]);
    }
}
