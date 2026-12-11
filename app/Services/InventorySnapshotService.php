<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class InventorySnapshotService
{
    public function generateDailySnapshot(): void
    {
        // Generate the snapshot for yesterday.
        $snapshotDate = CarbonImmutable::yesterday()->toDateString();

        DB::transaction(function () use ($snapshotDate) {

            // Remove an existing snapshot for this date.
            // This allows the function to be safely rerun.
            DB::table('inventory_snapshots')
                ->whereDate('snapshot_date', $snapshotDate)
                ->delete();

            DB::statement("
                WITH latest_snapshot AS (
                    SELECT MAX(snapshot_date) AS snapshot_date
                    FROM inventory_snapshots
                    WHERE snapshot_date < ?
                ),

                -- Get all balances from the latest snapshot.
                snapshot_balances AS (
                    SELECT
                        s.warehouse_id,
                        s.location_id,
                        s.product_id,
                        s.quantity_on_hand
                    FROM inventory_snapshots s
                    WHERE s.snapshot_date = (
                        SELECT snapshot_date
                        FROM latest_snapshot
                    )
                ),

                -- Aggregate movements after the latest snapshot
                -- and up to the target snapshot date.
                movement_totals AS (
                    SELECT
                        m.warehouse_id,
                        m.location_id,
                        m.product_id,
                        SUM(m.quantity) AS movement_quantity
                    FROM stock_movements m
                    CROSS JOIN latest_snapshot ls
                    WHERE
                        m.movement_date < (?::date + 1)

                        AND (
                            ls.snapshot_date IS NULL
                            OR m.movement_date >= (ls.snapshot_date + 1)
                        )

                    GROUP BY
                        m.warehouse_id,
                        m.location_id,
                        m.product_id
                ),

                -- Combine previous balances and new movements.
                combined_balances AS (
                    SELECT
                        COALESCE(
                            s.warehouse_id,
                            m.warehouse_id
                        ) AS warehouse_id,

                        COALESCE(
                            s.location_id,
                            m.location_id
                        ) AS location_id,

                        COALESCE(
                            s.product_id,
                            m.product_id
                        ) AS product_id,

                        COALESCE(s.quantity_on_hand, 0)
                        + COALESCE(m.movement_quantity, 0)
                        AS quantity_on_hand

                    FROM snapshot_balances s

                    FULL OUTER JOIN movement_totals m
                        ON s.warehouse_id = m.warehouse_id
                        AND s.product_id = m.product_id
                        AND s.location_id IS NOT DISTINCT FROM m.location_id
                )

                -- Insert the calculated balances.
                INSERT INTO inventory_snapshots (
                    snapshot_date,
                    warehouse_id,
                    location_id,
                    product_id,
                    quantity_on_hand,
                    quantity_reserved,
                    created_at,
                    updated_at
                )

                SELECT
                    ?::date,
                    warehouse_id,
                    location_id,
                    product_id,
                    quantity_on_hand,
                    0,
                    NOW(),
                    NOW()

                FROM combined_balances

                WHERE quantity_on_hand > 0
            ", [
                $snapshotDate,
                $snapshotDate,
                $snapshotDate,
            ]);
        });
    }
}
