<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSscattendanceTables extends Migration
{
    public function up()
    {
        // users table
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'position'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'user'],
            'created_at' => ['type' => 'TIMESTAMP', 'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users', true);

        // officers table
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'name'                 => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'position'             => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'program_year_section' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'address'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'contact_number'       => ['type' => 'VARCHAR', 'constraint' => 15, 'null' => true],
            'birthdate'            => ['type' => 'DATE', 'null' => true],
            'email'                => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'photo'                => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('officers', true);

        // attendance table
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'officer_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'event_name' => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('officer_id');
        $this->forge->addForeignKey('officer_id', 'officers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('attendance', true);

        // print_history table
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'event_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'print_date' => ['type' => 'TIMESTAMP', 'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('print_history', true);

        // print_history_details table
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'print_history_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'student_name'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'status'           => ['type' => 'VARCHAR', 'constraint' => 20],
            'time_in'          => ['type' => 'TIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('print_history_id');
        $this->forge->addForeignKey('print_history_id', 'print_history', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('print_history_details', true);

        // settings table
        $this->forge->addField([
            'id'    => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'key'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'value' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('key');
        $this->forge->createTable('settings', true);
    }

    public function down()
    {
        $this->forge->dropTable('print_history_details', true);
        $this->forge->dropTable('print_history', true);
        $this->forge->dropTable('attendance', true);
        $this->forge->dropTable('officers', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('settings', true);
    }
}