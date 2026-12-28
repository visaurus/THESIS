<?php

namespace Tests\Feature;

use App\Models\LGU;
use App\Models\LGUType;
use Database\Seeders\NcrLguSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NcrLguSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_ncr_lgus_with_their_barangay_parents_and_is_repeatable(): void
    {
        $this->seed(NcrLguSeeder::class);

        $this->assertSame(16, LGU::query()->whereHas('type', fn ($query) => $query->where('Type_Name', 'City'))->count());
        $this->assertSame(1, LGU::query()->whereHas('type', fn ($query) => $query->where('Type_Name', 'Municipality'))->count());
        $this->assertSame(1710, LGU::query()->whereHas('type', fn ($query) => $query->where('Type_Name', 'Barangay'))->count());
        $this->assertSame(3, LGUType::query()->count());

        $this->assertDatabaseHas('lgu', [
            'LGU_ID' => 'ncr-pateros',
            'LGU_Name' => 'Pateros',
            'LGU_Parent_ID' => null,
        ]);
        $this->assertDatabaseHas('lgu', [
            'LGU_ID' => 'ncr-caloocan-barangay-1',
            'LGU_Name' => 'Barangay 1',
            'LGU_Parent_ID' => 'ncr-caloocan',
        ]);
        $this->assertDatabaseHas('lgu', [
            'LGU_ID' => 'ncr-muntinlupa',
            'Income_Class' => '2nd',
        ]);

        LGU::query()->whereKey('ncr-caloocan-barangay-1')->update([
            'LGU_Telephone_Number' => '1234567890',
            'Income_Class' => 'First',
        ]);
        $this->seed(NcrLguSeeder::class);
        $this->assertSame(1727, LGU::query()->count());
        $this->assertDatabaseHas('lgu', [
            'LGU_ID' => 'ncr-caloocan-barangay-1',
            'LGU_Telephone_Number' => '1234567890',
            'Income_Class' => 'First',
        ]);
    }
}
