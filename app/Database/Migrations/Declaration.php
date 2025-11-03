<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;


class Declaration extends Migration {

    public function up(){
        $this->forge->addField([
            'iddeclaration'   => ['type' => 'SERIAL', 'unsigned' => true],
            'numero'          => ['type' => 'VARCHAR', 'constraint' => 50],
            'fullnamechild'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'datechild'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'lieuchild'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'hourchild'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'sexechild'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'namefather'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'locationfather'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'workfather'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'countryfather'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'coutumefather'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'namemother'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'locationmother'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'workmother'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'countrymother'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'coutumemother'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'lieufait'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'datefait'        => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('iddeclaration', true);
        $this->forge->createTable('declaration');
    }

    public function down(){
        $this->forge->dropTable('declaration');
    }
}