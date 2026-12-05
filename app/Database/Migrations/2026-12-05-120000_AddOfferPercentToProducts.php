<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOfferPercentToProducts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'offer_percent' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
                'after'      => 'compare_price',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'offer_percent');
    }
}
