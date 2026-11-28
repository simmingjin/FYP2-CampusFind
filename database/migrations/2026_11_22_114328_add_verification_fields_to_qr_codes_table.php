
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->foreignId('claim_id')
                ->unique()
                ->constrained('claims')
                ->cascadeOnDelete();

            $table->string('token', 64)->unique();

            $table->string('collection_status')
                ->default('pending');

            $table->timestamp('collected_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->dropForeign(['claim_id']);
            $table->dropUnique(['claim_id']);
            $table->dropUnique(['token']);

            $table->dropColumn([
                'claim_id',
                'token',
                'collection_status',
                'collected_at',
            ]);
        });
    }
};
