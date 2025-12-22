<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, alter the ENUM type to include both old and new values
        DB::statement("ALTER TABLE products MODIFY ProductStatus ENUM('Active', 'Inactive', 'Available', 'Phase Out') NOT NULL DEFAULT 'Available'");
        
        // Then update existing values
        DB::statement("UPDATE products SET ProductStatus = 'Available' WHERE ProductStatus = 'Active'");
        DB::statement("UPDATE products SET ProductStatus = 'Phase Out' WHERE ProductStatus = 'Inactive'");
        
        // Finally, limit ENUM to only new values
        DB::statement("ALTER TABLE products MODIFY ProductStatus ENUM('Available', 'Phase Out') NOT NULL DEFAULT 'Available'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original ENUM values
        DB::statement("UPDATE products SET ProductStatus = 'Active' WHERE ProductStatus = 'Available'");
        DB::statement("UPDATE products SET ProductStatus = 'Inactive' WHERE ProductStatus = 'Phase Out'");
        
        DB::statement("ALTER TABLE products MODIFY ProductStatus ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active'");
    }
};
