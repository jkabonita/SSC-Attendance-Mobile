<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMobileSessionsAndAttendanceDates extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists('recorded_on', 'attendance')) {
            $this->forge->addColumn('attendance', [
                'recorded_on' => ['type' => 'DATE', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            // Legacy rows have no known event date and are preserved with NULL dates.
            $this->forge->addUniqueKey(['officer_id', 'recorded_on'], 'attendance_officer_day');
            $this->forge->processIndexes('attendance');
        }
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'user_id' => ['type' => 'INT'],
            'token_hash' => ['type' => 'VARCHAR', 'constraint' => 64],
            'expires_at' => ['type' => 'DATETIME'],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('token_hash');
        $this->forge->addKey('expires_at');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('api_tokens', true);
    }

    public function down()
    {
        $this->forge->dropTable('api_tokens', true);
        $this->forge->dropKey('attendance', 'attendance_officer_day', false);
        $this->forge->dropColumn('attendance', ['recorded_on', 'created_at']);
    }
}
