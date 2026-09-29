<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ResetUsersAndRolesIds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Nonaktifkan pemeriksaan kunci asing
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Mengosongkan tabel users dan roles
        DB::table('users')->truncate();
        DB::table('roles')->truncate();

        // Aktifkan kembali pemeriksaan kunci asing
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Tidak perlu implementasi khusus untuk rollback
    }
}
