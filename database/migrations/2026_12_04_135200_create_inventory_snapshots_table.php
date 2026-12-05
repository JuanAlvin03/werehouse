
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_snapshots', function (Blueprint $table) {
            $table->id();

            $table->date('snapshot_date');

            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('warehouse_locations')
                ->restrictOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->decimal('quantity_on_hand', 18, 3)
                ->default(0);

            $table->decimal('quantity_reserved', 18, 3)
                ->default(0);

            $table->timestamps();

            // Useful for retrieving snapshots by warehouse and product.
            $table->index(
                ['warehouse_id', 'product_id', 'snapshot_date'],
                'inventory_snapshots_lookup_index'
            );
        });

        /*
         * PostgreSQL treats NULL values as distinct in ordinary
         * unique constraints. Therefore, use two partial unique
         * indexes to handle nullable location_id correctly.
         */

        // Snapshots with a specific warehouse location.
        DB::statement("
            CREATE UNIQUE INDEX inventory_snapshots_unique_location
            ON inventory_snapshots (
                snapshot_date,
                warehouse_id,
                location_id,
                product_id
            )
            WHERE location_id IS NOT NULL
        ");

        // Warehouse-level snapshots without a specific location.
        DB::statement("
            CREATE UNIQUE INDEX inventory_snapshots_unique_no_location
            ON inventory_snapshots (
                snapshot_date,
                warehouse_id,
                product_id
            )
            WHERE location_id IS NULL
        ");

        // Prevent invalid negative quantities.
        DB::statement("
            ALTER TABLE inventory_snapshots
            ADD CONSTRAINT inventory_snapshots_quantity_check
            CHECK (
                quantity_on_hand >= 0
                AND quantity_reserved >= 0
                AND quantity_reserved <= quantity_on_hand
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_snapshots');
    }
};
