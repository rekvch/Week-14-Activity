<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * posts — backing store for the database-test demonstration.
 *
 * Small on purpose: every column the PostModelTest exercises.
 */
class CreatePostsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'body'       => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('posts', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('posts', true);
    }
}
