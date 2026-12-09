
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add a role column to the users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user');
        });
    }

    public function down(): void
    {
        // Remove the role column if the migration is rolled back
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
