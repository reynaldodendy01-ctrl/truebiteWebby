<?php

use App\Models\LocationType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->foreignIdFor(LocationType::class)->nullable()->after('name');
        });

        // Migrate existing string types into location_types rows if locations already has data.
        $existingTypes = DB::table('locations')
            ->select('type')
            ->whereNotNull('type')
            ->distinct()
            ->pluck('type');

        foreach ($existingTypes as $typeName) {
            $now = now();
            $typeId = DB::table('location_types')->where('name', $typeName)->value('id');
            if (!$typeId) {
                $typeId = DB::table('location_types')->insertGetId([
                    'name' => $typeName,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('locations')
                ->where('type', $typeName)
                ->update(['location_type_id' => $typeId]);
        }

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }

    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->string('type')->nullable()->after('name');
        });

        $locations = DB::table('locations')->get();
        foreach ($locations as $location) {
            if ($location->location_type_id) {
                $typeName = DB::table('location_types')
                    ->where('id', $location->location_type_id)
                    ->value('name');

                DB::table('locations')
                    ->where('id', $location->id)
                    ->update(['type' => $typeName]);
            }
        }

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn('location_type_id');
        });
    }
};
