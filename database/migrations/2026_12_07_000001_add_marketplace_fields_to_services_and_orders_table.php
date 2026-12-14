<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (! Schema::hasColumn('services', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('name');
            }
            if (! Schema::hasColumn('services', 'includes')) {
                $table->json('includes')->nullable()->after('description');
            }
            if (! Schema::hasColumn('services', 'category')) {
                $table->string('category')->default('Cleaning Kamar')->after('duration');
            }
            if (! Schema::hasColumn('services', 'image')) {
                $table->string('image')->nullable()->after('category');
            }
        });

        // Backfill slugs & categories for any pre-existing services without breaking existing data.
        $existingServices = DB::table('services')->select('id', 'name', 'slug', 'category')->get();
        foreach ($existingServices as $service) {
            $updates = [];
            if (empty($service->slug)) {
                $baseSlug = Str::slug($service->name) ?: 'layanan';
                $slug = $baseSlug;
                $counter = 2;
                while (DB::table('services')->where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
                    $slug = $baseSlug.'-'.$counter++;
                }
                $updates['slug'] = $slug;
            }
            if (empty($service->category)) {
                $updates['category'] = 'Cleaning Kamar';
            }
            if (! empty($updates)) {
                DB::table('services')->where('id', $service->id)->update($updates);
            }
        }

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'total_price')) {
                $table->decimal('total_price', 12, 2)->nullable()->after('service_id');
            }
        });

        // Backfill total_price on existing orders from their linked service price.
        $existingOrders = DB::table('orders')
            ->join('services', 'orders.service_id', '=', 'services.id')
            ->whereNull('orders.total_price')
            ->select('orders.id', 'services.price')
            ->get();

        foreach ($existingOrders as $order) {
            DB::table('orders')->where('id', $order->id)->update(['total_price' => $order->price]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'total_price')) {
                $table->dropColumn('total_price');
            }
        });

        Schema::table('services', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['slug', 'includes', 'category', 'image'],
                fn (string $column) => Schema::hasColumn('services', $column)
            ));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
