<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->removeDuplicateCounters();

        Schema::table('auto_numbers', function (Blueprint $table) {
            $table->unique('name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('auto_numbers', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });
    }

    /**
     * Keep only the highest counter for each name.
     *
     * @return void
     */
    private function removeDuplicateCounters()
    {
        $names = DB::table('auto_numbers')
            ->select('name')
            ->groupBy('name')
            ->havingRaw('count(*) > 1')
            ->pluck('name');

        foreach ($names as $name) {
            $keep = DB::table('auto_numbers')
                ->where('name', $name)
                ->orderByDesc('number')
                ->orderByDesc('id')
                ->value('id');

            DB::table('auto_numbers')
                ->where('name', $name)
                ->where('id', '!=', $keep)
                ->delete();
        }
    }
};
