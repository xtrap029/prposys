<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDefaultPurposeSettings extends Migration
{
    // default purpose option for the auto-generated transaction, per category
    private $types = ['DEFAULT_PURPOSE_TB', 'DEFAULT_PURPOSE_AB', 'DEFAULT_PURPOSE_AA'];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        foreach ($this->types as $type) {
            if (!DB::table('settings')->where('type', $type)->exists()) {
                DB::table('settings')->insert([
                    'type' => $type,
                    'value' => '',
                    'updated_id' => DB::table('users')->orderBy('id')->value('id'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('settings')->whereIn('type', $this->types)->delete();
    }
}
