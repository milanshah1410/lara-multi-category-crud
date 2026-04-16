<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Tree structure:
     *  Brand (depth 0)
     *    └── Body Type (depth 1)
     *          └── Fuel Type (depth 2)
     *                └── Colour (depth 3)
     *
     * Examples:
     *   Skoda → SUV → Petrol → Blue
     *   Skoda → SUV → Petrol → White
     *   Skoda → SUV → Diesel → Red
     *   Skoda → Sedan → Petrol → Black
     *   Maruti → Hatchback → Diesel → Red
     *   Maruti → Hatchback → Petrol → Silver
     *   Maruti → SUV → CNG → White
     *   Hyundai → SUV → Electric → Grey
     *   Hyundai → Hatchback → Petrol → Blue
     *   Tata → SUV → Electric → White
     *   Tata → Sedan → Diesel → Black
     */
    public function run(): void
    {
        $this->call([
            SkodaSeeder::class,
            MarutiSeeder::class,
            HyundaiSeeder::class,
            TataSeeder::class,
        ]);
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// Helper: create a category and return its ID
// ─────────────────────────────────────────────────────────────────────────────

function mkCat(string $name, ?int $parentId, int $order = 0): Category
{
    return Category::create([
        'name'       => $name,
        'parent_id'  => $parentId,
    ]);
}

class SkodaSeeder extends Seeder
{
    public function run(): void
    {
        $brand = mkCat('Skoda', null, 1);

        // SUV branch
        $suv    = mkCat('SUV',   $brand->id, 1);
        $petrol = mkCat('Petrol', $suv->id,  1);
        mkCat('Blue',   $petrol->id, 1);
        mkCat('White',  $petrol->id, 2);
        mkCat('Silver', $petrol->id, 3);

        $diesel = mkCat('Diesel', $suv->id, 2);
        mkCat('Red',   $diesel->id, 1);
        mkCat('Black', $diesel->id, 2);

        // Sedan branch
        $sedan    = mkCat('Sedan',  $brand->id, 2);
        $petrol2  = mkCat('Petrol', $sedan->id, 1);
        mkCat('Black',  $petrol2->id, 1);
        mkCat('Silver', $petrol2->id, 2);

        $diesel2 = mkCat('Diesel', $sedan->id, 2);
        mkCat('White', $diesel2->id, 1);
        mkCat('Blue',  $diesel2->id, 2);
    }
}

class MarutiSeeder extends Seeder
{
    public function run(): void
    {
        $brand = mkCat('Maruti Suzuki', null, 2);

        // Hatchback
        $hatch  = mkCat('Hatchback', $brand->id, 1);
        $diesel = mkCat('Diesel',    $hatch->id, 1);
        mkCat('Red',    $diesel->id, 1);
        mkCat('White',  $diesel->id, 2);

        $petrol = mkCat('Petrol', $hatch->id, 2);
        mkCat('Silver', $petrol->id, 1);
        mkCat('Blue',   $petrol->id, 2);

        $cng = mkCat('CNG', $hatch->id, 3);
        mkCat('White', $cng->id, 1);
        mkCat('Grey',  $cng->id, 2);

        // SUV
        $suv  = mkCat('SUV', $brand->id, 2);
        $cng2 = mkCat('CNG', $suv->id, 1);
        mkCat('White', $cng2->id, 1);

        $petrol2 = mkCat('Petrol', $suv->id, 2);
        mkCat('Red',   $petrol2->id, 1);
        mkCat('Black', $petrol2->id, 2);
    }
}

class HyundaiSeeder extends Seeder
{
    public function run(): void
    {
        $brand = mkCat('Hyundai', null, 3);

        // SUV
        $suv = mkCat('SUV', $brand->id, 1);

        $ev = mkCat('Electric', $suv->id, 1);
        mkCat('Grey',  $ev->id, 1);
        mkCat('White', $ev->id, 2);

        $petrol = mkCat('Petrol', $suv->id, 2);
        mkCat('Red',    $petrol->id, 1);
        mkCat('Silver', $petrol->id, 2);

        // Hatchback
        $hatch   = mkCat('Hatchback', $brand->id, 2);
        $petrol2 = mkCat('Petrol',    $hatch->id, 1);
        mkCat('Blue',  $petrol2->id, 1);
        mkCat('White', $petrol2->id, 2);

        $diesel = mkCat('Diesel', $hatch->id, 2);
        mkCat('Red', $diesel->id, 1);
    }
}

class TataSeeder extends Seeder
{
    public function run(): void
    {
        $brand = mkCat('Tata', null, 4);

        // SUV
        $suv = mkCat('SUV', $brand->id, 1);

        $ev = mkCat('Electric', $suv->id, 1);
        mkCat('White', $ev->id, 1);
        mkCat('Blue',  $ev->id, 2);

        $diesel = mkCat('Diesel', $suv->id, 2);
        mkCat('Black',  $diesel->id, 1);
        mkCat('Silver', $diesel->id, 2);

        // Sedan
        $sedan   = mkCat('Sedan',  $brand->id, 2);
        $diesel2 = mkCat('Diesel', $sedan->id, 1);
        mkCat('Black', $diesel2->id, 1);
        mkCat('White', $diesel2->id, 2);
    }
}
