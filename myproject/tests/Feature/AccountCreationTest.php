<?php

namespace Tests\Feature;

use App\Models\LGU;
use App\Models\LGUType;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_a_system_admin_account_with_a_hashed_temporary_password(): void
    {
        UserRole::create([
            'User_Role_ID' => 'super_admin',
            'Role_Name' => 'Super Admin',
        ]);
        UserRole::create([
            'User_Role_ID' => 'system_admin',
            'Role_Name' => 'System Admin',
        ]);

        $admin = User::factory()->create(['User_Role_ID' => 'super_admin']);

        $this->actingAs($admin)
            ->post(route('superadmin.accounts.store'), $this->validAccount([
                'User_Role_ID' => 'system_admin',
                'First_Name' => 'anne',
                'Middle_Name' => 'marie',
                'Surname' => 'employee',
                'Suffix_Name' => 'jr',
            ]))
            ->assertRedirect(route('superadmin.accounts.index'))
            ->assertSessionHas('status', 'Account created successfully.');

        $account = User::where('Email', 'new.employee@example.com')->firstOrFail();

        $this->assertGreaterThan(0, $account->User_ID);
        $this->assertIsInt($account->User_ID);
        $this->assertSame('system_admin', $account->User_Role_ID);
        $this->assertSame('Anne', $account->First_Name);
        $this->assertSame('Marie', $account->Middle_Name);
        $this->assertSame('Employee', $account->Surname);
        $this->assertSame('Jr', $account->Suffix_Name);
        $this->assertSame('Active', $account->Account_Status);
        $this->assertTrue(Hash::check('Abcd123!', $account->Password));

        $this->actingAs($admin)
            ->get(route('superadmin.accounts.index'))
            ->assertOk()
            ->assertSee('User_ID')
            ->assertSee((string) $account->User_ID);
    }

    public function test_super_admin_cannot_create_another_super_admin(): void
    {
        UserRole::create([
            'User_Role_ID' => 'super_admin',
            'Role_Name' => 'Super Admin',
        ]);
        UserRole::create([
            'User_Role_ID' => 'system_admin',
            'Role_Name' => 'System Admin',
        ]);
        $admin = User::factory()->create(['User_Role_ID' => 'super_admin']);

        $this->actingAs($admin)
            ->get(route('superadmin.accounts.index'))
            ->assertOk()
            ->assertSee('Account Status')
            ->assertSee('id="create-account-dialog"', false)
            ->assertDontSee('<option value="super_admin">', false);

        $this->post(route('superadmin.accounts.store'), $this->validAccount([
            'User_Role_ID' => 'super_admin',
        ]))->assertSessionHasErrors('User_Role_ID');

        $this->assertDatabaseMissing('users', ['Email' => 'new.employee@example.com']);
    }

    public function test_name_fields_reject_characters_other_than_letters(): void
    {
        UserRole::create([
            'User_Role_ID' => 'system_admin',
            'Role_Name' => 'System Admin',
        ]);
        UserRole::create([
            'User_Role_ID' => 'ldmed_employee',
            'Role_Name' => 'LDMED Employee',
        ]);
        $admin = User::factory()->create(['User_Role_ID' => 'system_admin']);

        $this->actingAs($admin)
            ->post(route('systemadmin.accounts.store'), $this->validAccount([
                'First_Name' => 'Anne2',
                'Middle_Name' => 'Mary Jane',
                'Surname' => "O'Neil",
                'Suffix_Name' => 'Jr.',
            ]))
            ->assertSessionHasErrors([
                'First_Name',
                'Middle_Name',
                'Surname',
                'Suffix_Name',
            ]);

        $this->assertDatabaseMissing('users', ['Email' => 'new.employee@example.com']);
    }

    public function test_temporary_password_requires_all_requested_character_types(): void
    {
        UserRole::create([
            'User_Role_ID' => 'system_admin',
            'Role_Name' => 'System Admin',
        ]);
        UserRole::create([
            'User_Role_ID' => 'ldmed_employee',
            'Role_Name' => 'LDMED Employee',
        ]);
        $admin = User::factory()->create(['User_Role_ID' => 'system_admin']);

        $invalidPasswords = [
            'Abc12!' => 'too.short',
            'Abcdefg!' => 'no.number',
            'ABCDEFG1!' => 'no.lowercase',
            'abcdefg1!' => 'no.uppercase',
            'Abcdefg1' => 'no.special',
        ];

        foreach ($invalidPasswords as $password => $emailSuffix) {
            $email = "{$emailSuffix}@example.com";

            $this->actingAs($admin)
                ->post(route('systemadmin.accounts.store'), $this->validAccount([
                    'Email' => $email,
                    'Password' => $password,
                ]))
                ->assertSessionHasErrors('Password');

            $this->assertDatabaseMissing('users', ['Email' => $email]);
        }
    }

    public function test_system_admin_cannot_create_super_admin_or_system_admin_accounts(): void
    {
        UserRole::create([
            'User_Role_ID' => 'system_admin',
            'Role_Name' => 'System Admin',
        ]);
        UserRole::create([
            'User_Role_ID' => 'super_admin',
            'Role_Name' => 'Super Admin',
        ]);

        $admin = User::factory()->create(['User_Role_ID' => 'system_admin']);

        foreach (['super_admin', 'system_admin'] as $roleId) {
            $this->actingAs($admin)
                ->post(route('systemadmin.accounts.store'), $this->validAccount([
                    'Email' => "{$roleId}.new@example.com",
                    'User_Role_ID' => $roleId,
                ]))
                ->assertSessionHasErrors('User_Role_ID');

            $this->assertDatabaseMissing('users', ['Email' => "{$roleId}.new@example.com"]);
        }
    }

    public function test_lgu_account_requires_and_stores_an_existing_lgu(): void
    {
        UserRole::create([
            'User_Role_ID' => 'system_admin',
            'Role_Name' => 'System Admin',
        ]);
        UserRole::create([
            'User_Role_ID' => 'lgu',
            'Role_Name' => 'LGU',
        ]);
        $type = LGUType::create(['Type_Name' => 'City']);
        $lgu = LGU::create([
            'LGU_ID' => 'test-city',
            'LGU_Name' => 'Test City',
            'LGU_Telephone_Number' => '0000000000',
            'Income_Class' => 'First',
            'LGU_Type_ID' => $type->LGU_Type_ID,
        ]);
        $admin = User::factory()->create(['User_Role_ID' => 'system_admin']);

        $this->actingAs($admin)
            ->post(route('systemadmin.accounts.store'), $this->validAccount([
                'User_Role_ID' => 'lgu',
            ]))
            ->assertSessionHasErrors('LGU_ID');

        $this->actingAs($admin)
            ->post(route('systemadmin.accounts.store'), $this->validAccount([
                'User_Role_ID' => 'lgu',
                'LGU_ID' => $lgu->LGU_ID,
            ]))
            ->assertRedirect(route('systemadmin.accounts.index'));

        $this->assertDatabaseHas('users', [
            'Email' => 'new.employee@example.com',
            'LGU_ID' => $lgu->LGU_ID,
        ]);
    }

    public function test_non_admin_users_cannot_open_account_management(): void
    {
        UserRole::create([
            'User_Role_ID' => 'ldmed_employee',
            'Role_Name' => 'LDMED Employee',
        ]);
        $employee = User::factory()->create(['User_Role_ID' => 'ldmed_employee']);

        $this->actingAs($employee)
            ->get(route('systemadmin.accounts.index'))
            ->assertForbidden();
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function validAccount(array $overrides = []): array
    {
        return array_merge([
            'First_Name' => 'New',
            'Surname' => 'Employee',
            'Email' => 'new.employee@example.com',
            'User_Address' => '1 Example Street',
            'Phone_Number' => '555-0100',
            'User_Role_ID' => 'ldmed_employee',
            'Password' => 'Abcd123!',
        ], $overrides);
    }
}
