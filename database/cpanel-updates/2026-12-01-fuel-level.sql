-- BengkelSync database update for servers without a terminal (cPanel + phpMyAdmin).
-- Same change as migration 2026_12_01_000001_add_fuel_level_to_work_orders_table.
-- Run once: phpMyAdmin > select the BengkelSync database > SQL tab > paste > Go.

-- Fuel at check-in in eighths of the tank (0 = E ... 8 = F); empty when not recorded.
ALTER TABLE `work_orders`
    ADD COLUMN `fuel_level` TINYINT UNSIGNED NULL DEFAULT NULL AFTER `odometer_in`;

-- Mark the migration as done, so a later `php artisan migrate` does not run it again.
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_01_000001_add_fuel_level_to_work_orders_table', COALESCE(MAX(`batch`), 0) + 1
FROM `migrations`;
