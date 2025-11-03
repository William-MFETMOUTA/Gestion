<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;


class Naissance extends Migration {

    public function up(){
        $this->forge->addField([
            'idnaissance'    => ['type' => 'SERIAL', 'unsigned' => true],
            'namechild'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'surnamechild'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'datechild'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'lieuchild'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'genderchild'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'namefather'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'lieufather'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'locationfather' => ['type' => 'VARCHAR', 'constraint' => 100],
            'workfather'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'namemother'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'lieumother'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'locationmother' => ['type' => 'VARCHAR', 'constraint' => 100],
            'workmother'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'dresser'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'declaration'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'parnous'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'datefait'       => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('idnaissance', true);
        $this->forge->createTable('naissance');
    }

    public function down(){
        $this->forge->dropTable('naissance');
    }
}