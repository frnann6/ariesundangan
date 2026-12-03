<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UnifyShieldUsers extends Migration
{
    public function up(): void
    {
        $this->db->disableForeignKeyChecks();

        if ($this->db->tableExists('users')) {
            $legacyUsers = $this->db->table('users')->get()->getResultArray();

            foreach ($legacyUsers as $legacyUser) {
                $identity = $this->db->table('auth_identities')
                    ->where('type', 'email_password')
                    ->where('secret', $legacyUser['email'])
                    ->get()
                    ->getRowArray();

                if ($identity !== null) {
                    $shieldUserId = (int) $identity['user_id'];
                } else {
                    $username = trim((string) ($legacyUser['name'] ?? ''));
                    if ($username === '') {
                        $username = explode('@', $legacyUser['email'])[0];
                    }
                    $username = mb_substr($username, 0, 30);

                    $this->db->table('auth_users')->insert([
                        'username'   => $username,
                        'active'     => (int) ($legacyUser['is_active'] ?? 1),
                        'created_at' => $legacyUser['created_at'] ?? date('Y-m-d H:i:s'),
                        'updated_at' => $legacyUser['updated_at'] ?? date('Y-m-d H:i:s'),
                    ]);
                    $shieldUserId = (int) $this->db->insertID();

                    $secret2 = (string) ($legacyUser['password'] ?? '');
                    if (! str_starts_with($secret2, '$2y$') && ! str_starts_with($secret2, '$argon')) {
                        $secret2 = password_hash($secret2, PASSWORD_DEFAULT);
                    }

                    $this->db->table('auth_identities')->insert([
                        'user_id'     => $shieldUserId,
                        'type'        => 'email_password',
                        'name'        => null,
                        'secret'      => $legacyUser['email'],
                        'secret2'     => $secret2,
                        'force_reset' => 0,
                        'created_at'  => $legacyUser['created_at'] ?? date('Y-m-d H:i:s'),
                        'updated_at'  => $legacyUser['updated_at'] ?? date('Y-m-d H:i:s'),
                    ]);
                }

                $legacyRole = strtolower((string) ($legacyUser['role'] ?? 'customer'));
                $group = match ($legacyRole) {
                    'superadmin' => 'superadmin',
                    'admin'      => 'admin',
                    'developer'  => 'developer',
                    default      => 'customer',
                };

                $existingGroup = $this->db->table('auth_groups_users')
                    ->where('user_id', $shieldUserId)
                    ->where('group', $group)
                    ->get()
                    ->getRowArray();

                if ($existingGroup === null) {
                    $this->db->table('auth_groups_users')->insert([
                        'user_id'    => $shieldUserId,
                        'group'      => $group,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                $legacyUserId = (int) $legacyUser['id'];
                if ($legacyUserId !== $shieldUserId) {
                    $this->db->table('invitations')
                        ->where('user_id', $legacyUserId)
                        ->update(['user_id' => $shieldUserId]);
                }
            }
        }

        $this->db->query('ALTER TABLE invitations DROP FOREIGN KEY IF EXISTS invitations_user_id_foreign');
        $this->db->query('ALTER TABLE invitations MODIFY user_id INT UNSIGNED NOT NULL');
        $this->db->query('ALTER TABLE invitations ADD CONSTRAINT invitations_user_id_foreign FOREIGN KEY (user_id) REFERENCES auth_users(id) ON DELETE CASCADE ON UPDATE CASCADE');

        if ($this->db->tableExists('users')) {
            $this->db->query('DROP TABLE users');
        }

        $this->db->query("UPDATE auth_groups_users SET `group` = 'customer' WHERE `group` = 'user'");

        $this->db->enableForeignKeyChecks();
    }

    public function down(): void
    {
        $this->db->disableForeignKeyChecks();

        $this->db->query('ALTER TABLE invitations DROP FOREIGN KEY IF EXISTS invitations_user_id_foreign');
        $this->db->query('ALTER TABLE invitations MODIFY user_id BIGINT UNSIGNED NOT NULL');

        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'role' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'customer'],
            'is_active' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME'],
            'updated_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users', true);

        $shieldUsers = $this->db->table('auth_users')->get()->getResultArray();
        foreach ($shieldUsers as $shieldUser) {
            $identity = $this->db->table('auth_identities')
                ->where('user_id', $shieldUser['id'])
                ->where('type', 'email_password')
                ->get()
                ->getRowArray();
            if ($identity === null) {
                continue;
            }

            $group = $this->db->table('auth_groups_users')
                ->where('user_id', $shieldUser['id'])
                ->get()
                ->getRowArray();

            $role = 'customer';
            if ($group !== null && in_array($group['group'], ['admin', 'superadmin', 'developer'], true)) {
                $role = $group['group'];
            }

            $this->db->table('users')->insert([
                'id' => $shieldUser['id'],
                'name' => $shieldUser['username'] ?? explode('@', $identity['secret'])[0],
                'email' => $identity['secret'],
                'password' => $identity['secret2'] ?? '',
                'role' => $role,
                'is_active' => (int) ($shieldUser['active'] ?? 1),
                'created_at' => $shieldUser['created_at'] ?? date('Y-m-d H:i:s'),
                'updated_at' => $shieldUser['updated_at'] ?? date('Y-m-d H:i:s'),
            ]);
        }

        $this->db->query('ALTER TABLE invitations ADD CONSTRAINT invitations_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE');

        $this->db->enableForeignKeyChecks();
    }
}
