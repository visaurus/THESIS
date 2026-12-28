<?php

namespace Database\Seeders;

use App\Models\LGU;
use App\Models\LGUType;
use Illuminate\Database\Seeder;
use RuntimeException;

class NcrLguSeeder extends Seeder
{
    private const SOURCE_URL = 'https://www.philatlas.com/lists/barangays-ncr.html';

    public function run(): void
    {
        $typeIds = [];
        foreach (['City', 'Municipality', 'Barangay'] as $typeName) {
            $typeIds[$typeName] = LGUType::query()->firstOrCreate([
                'Type_Name' => $typeName,
            ])->LGU_Type_ID;
        }

        $path = database_path('seeders/data/ncr_lgus.csv');
        $file = fopen($path, 'r');
        if ($file === false) {
            throw new RuntimeException("Unable to open NCR LGU seed data at {$path}.");
        }

        $headers = fgetcsv($file, escape: '');
        if ($headers !== ['LGU_ID', 'LGU_Name', 'Type_Name', 'LGU_Parent_ID', 'LGU_Telephone_Number', 'Income_Class']) {
            fclose($file);
            throw new RuntimeException('NCR LGU seed data has an unexpected header. Source: '.self::SOURCE_URL);
        }

        while (($values = fgetcsv($file, escape: '')) !== false) {
            if (count($values) !== count($headers)) {
                fclose($file);
                throw new RuntimeException('NCR LGU seed data contains a malformed row. Source: '.self::SOURCE_URL);
            }

            $record = array_combine($headers, $values);
            if (! isset($typeIds[$record['Type_Name']])) {
                fclose($file);
                throw new RuntimeException("Unsupported NCR LGU type '{$record['Type_Name']}'.");
            }

            $values = [
                'LGU_Name' => $record['LGU_Name'],
                'LGU_Type_ID' => $typeIds[$record['Type_Name']],
                'LGU_Parent_ID' => $record['LGU_Parent_ID'] !== '' ? $record['LGU_Parent_ID'] : null,
            ];
            foreach (['LGU_Telephone_Number', 'Income_Class'] as $optionalField) {
                if ($record[$optionalField] !== '') {
                    $values[$optionalField] = $record[$optionalField];
                }
            }

            LGU::query()->updateOrCreate(['LGU_ID' => $record['LGU_ID']], $values);
        }

        fclose($file);
    }
}
