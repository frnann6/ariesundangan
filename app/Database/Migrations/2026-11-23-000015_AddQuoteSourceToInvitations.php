<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQuoteSourceToInvitations extends Migration
{
    public function up()
    {
        $this->forge->addColumn('invitations', [
            'quote_source' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'quote',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('invitations', 'quote_source');
    }
}
