use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            // kalau status enum, ubah jadi string biar fleksibel
            $table->string('status', 20)->default('available')->change();

            // buat reserve
            if (!Schema::hasColumn('tugas', 'reserved_until')) {
                $table->timestamp('reserved_until')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            // balikinnya optional
            $table->dropColumn('reserved_until');
        });
    }
};
