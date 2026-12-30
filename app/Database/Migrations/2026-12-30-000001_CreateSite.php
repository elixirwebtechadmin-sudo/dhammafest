<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSite extends Migration
{
    public function up(): void
    {
        $id   = ['id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true]];
        $str  = static fn (int $n = 190, $default = '') => ['type' => 'VARCHAR', 'constraint' => $n, 'default' => $default];
        $int  = ['type' => 'INT', 'default' => 0];
        $long = ['type' => 'MEDIUMTEXT', 'null' => true];
        $when = ['type' => 'DATETIME', 'null' => true];

        $this->table('users', $id + [
            'name' => $str(), 'email' => $str(), 'password_hash' => $str(255), 'role' => $str(20, 'editor'),
            'last_login' => $when, 'created_at' => $when, 'updated_at' => $when,
        ], [], ['email']);

        $this->table('pages', $id + [
            'slug' => $str(), 'title' => $str(), 'description' => $str(300), 'draft' => $long, 'live' => $long,
            'version' => $int, 'published_at' => $when, 'created_at' => $when, 'updated_at' => $when,
        ], [], ['slug']);

        $this->table('page_revisions', $id + [
            'page_id' => $int, 'blocks' => $long, 'user_name' => $str(), 'created_at' => $when,
        ], ['page_id']);

        $this->table('entries', $id + [
            'type' => $str(30), 'slug' => $str(150), 'title' => $str(), 'status' => $str(20, 'draft'), 'sort' => $int,
            'entry_date' => ['type' => 'DATE', 'null' => true], 'data' => $long, 'created_at' => $when, 'updated_at' => $when,
        ], [], [['type', 'slug']]);

        $this->table('media', $id + [
            'path' => $str(), 'name' => $str(), 'mime' => $str(60), 'size' => $int, 'width' => $int, 'height' => $int,
            'alt' => $str(255), 'created_at' => $when,
        ]);

        $this->table('messages', $id + [
            'kind' => $str(20), 'name' => $str(), 'email' => $str(), 'phone' => $str(30), 'details' => $long,
            'message' => $long, 'is_read' => $int, 'created_at' => $when,
        ], ['kind']);

        $this->table('settings', $id + ['name' => $str(80), 'value' => $long], [], ['name']);
    }

    public function down(): void
    {
        foreach (['settings', 'messages', 'media', 'entries', 'page_revisions', 'pages', 'users'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }

    private function table(string $name, array $fields, array $keys = [], array $unique = []): void
    {
        $this->forge->addField($fields)->addPrimaryKey('id');

        foreach ($keys as $key) {
            $this->forge->addKey($key);
        }

        foreach ($unique as $key) {
            $this->forge->addUniqueKey($key);
        }
        $this->forge->createTable($name, true);
    }
}
