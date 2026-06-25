<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Tambahkan kolom user_id kalau belum ada
            if (!Schema::hasColumn('payments', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }
        });

        // Isi nilai user_id dari biil_id (asalkan masih ada kolom biil_id)
        if (Schema::hasColumn('payments', 'biil_id')) {
            DB::statement('
                UPDATE payments
                JOIN biils ON biils.id = payments.biil_id
                SET payments.user_id = biils.user_id
            ');
        }

        // Hapus foreign key dan kolom biil_id kalau masih ada
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'biil_id')) {
                try {
                    $table->dropForeign(['biil_id']);
                } catch (\Exception $e) {
                    // abaikan jika foreign key tidak ada
                }
                $table->dropColumn('biil_id');
            }

            // Tambahkan foreign key untuk user_id
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            if (!Schema::hasColumn('payments', 'biil_id')) {
                $table->foreignId('biil_id')->after('id')->constrained()->onDelete('cascade');
            }
        });
    }
};
