<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $products = DB::table('products')
            ->where('image_path', 'like', 'images/products/%')
            ->get();

        foreach ($products as $product) {
            $newPath = str_replace('images/products/', 'products/', $product->image_path);

            if (!app()->runningUnitTests()) {
                $sourcePath = public_path($product->image_path);
                if (File::exists($sourcePath) && !Storage::disk('public')->exists($newPath)) {
                    Storage::disk('public')->put($newPath, File::get($sourcePath));
                }
            }

            DB::table('products')
                ->where('id', $product->id)
                ->update(['image_path' => $newPath]);
        }
    }

    public function down(): void
    {
        $products = DB::table('products')
            ->where('image_path', 'like', 'products/%')
            ->get();

        foreach ($products as $product) {
            $oldPath = 'images/' . $product->image_path;
            if (File::exists(public_path($oldPath))) {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['image_path' => $oldPath]);
            }
        }
    }
};
