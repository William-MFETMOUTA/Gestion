<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;


class Auth extends Migration {

    public function up(){
        $this->forge->addField([
            'iduser'    => ['type' => 'SERIAL', 'unsigned' => true],
            'statut'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'fullname'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'password'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at'=> ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('iduser', true);
        $this->forge->createTable('users');
    }

    public function down(){
        $this->forge->dropTable('users');
    }
}
