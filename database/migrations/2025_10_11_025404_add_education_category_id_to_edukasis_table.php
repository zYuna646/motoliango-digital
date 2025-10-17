<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('edukasis', function (Blueprint $table) {
            $table->foreignId('education_category_id')->nullable()->constrained('education_categories')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('edukasis', function (Blueprint $table) {
            $table->dropForeign(['education_category_id']);
            $table->dropColumn('education_category_id');
        });
    }
};
