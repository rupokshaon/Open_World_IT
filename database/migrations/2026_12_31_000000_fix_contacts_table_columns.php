<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fixes databases created with the old contacts migration:
 *   - column "found_us" is renamed to "find_us" (the name the form and model use)
 *   - "phone" becomes optional (the form allows it to be empty)
 * Safe to run on any database: it only changes what still needs changing.
 */
return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('contacts')) {
            return;
        }

        if (Schema::hasColumn('contacts', 'found_us') && !Schema::hasColumn('contacts', 'find_us')) {
            DB::statement('ALTER TABLE `contacts` CHANGE `found_us` `find_us` VARCHAR(255) NULL');
        }

        if (Schema::hasColumn('contacts', 'phone')) {
            DB::statement('ALTER TABLE `contacts` MODIFY `phone` VARCHAR(255) NULL');
        }
    }

    public function down()
    {
        // Nothing to undo: the original migration now creates these columns the same way.
    }
};
