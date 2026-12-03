<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MergeDuplicateShieldUsers extends Migration
{
    public function up(): void
    {
        $this->db->disableForeignKeyChecks();

        $identities = $this->db->table('auth_identities')
            ->select('secret, MIN(user_id) AS keep_user_id')
            ->where('type', 'email_password')
            ->groupBy('secret')
            ->having('COUNT(*) > 1')
            ->get()
            ->getResultArray();

        foreach ($identities as $identity) {
            $keepUserId = (int) $identity['keep_user_id'];
            $duplicateUsers = $this->db->table('auth_identities')
                ->select('user_id')
                ->where('type', 'email_password')
                ->where('secret', $identity['secret'])
                ->where('user_id !=', $keepUserId)
                ->get()
                ->getResultArray();

            foreach ($duplicateUsers as $duplicateUser) {
                $duplicateUserId = (int) $duplicateUser['user_id'];

                $this->db->table('invitations')
                    ->where('user_id', $duplicateUserId)
                    ->update(['user_id' => $keepUserId]);

                $this->db->table('auth_groups_users')
                    ->where('user_id', $duplicateUserId)
                    ->delete();
                $this->db->table('auth_identities')
                    ->where('user_id', $duplicateUserId)
                    ->delete();
                $this->db->table('auth_users')
                    ->where('id', $duplicateUserId)
                    ->delete();
            }

            $hasCustomerGroup = $this->db->table('auth_groups_users')
                ->where('user_id', $keepUserId)
                ->where('group', 'customer')
                ->get()
                ->getRowArray();

            if ($hasCustomerGroup === null) {
                $this->db->table('auth_groups_users')->insert([
                    'user_id'    => $keepUserId,
                    'group'      => 'customer',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $this->db->enableForeignKeyChecks();
    }

    public function down(): void
    {
        // Duplicate records were historical artifacts and are intentionally not restored.
    }
}
