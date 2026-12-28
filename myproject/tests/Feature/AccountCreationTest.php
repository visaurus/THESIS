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
            ->assertSee((string) $account->User_ID)
            ->assertSee('LGU type')
            ->assertSee('City or municipality');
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
                'LGU_Type_ID' => $type->LGU_Type_ID,
                'LGU_ID' => $lgu->LGU_ID,
            ]))
            ->assertRedirect(route('systemadmin.accounts.index'));

        $this->assertDatabaseHas('users', [
            'Email' => 'new.employee@example.com',
            'LGU_ID' => $lgu->LGU_ID,
        ]);
    }

    public function test_lgu_account_type_and_barangay_parent_must_match_the_selected_lgu(): void
    {
        UserRole::create(['User_Role_ID' => 'system_admin', 'Role_Name' => 'System Admin']);
        UserRole::create(['User_Role_ID' => 'lgu', 'Role_Name' => 'LGU']);
        $cityType = LGUType::create(['Type_Name' => 'City']);
        $municipalityType = LGUType::create(['Type_Name' => 'Municipality']);
        $barangayType = LGUType::create(['Type_Name' => 'Barangay']);
        $city = LGU::create([
            'LGU_ID' => 'city-one',
            'LGU_Name' => 'City One',
            'LGU_Telephone_Number' => '0000000000',
            'Income_Class' => 'First',
            'LGU_Type_ID' => $cityType->LGU_Type_ID,
        ]);
        $municipality = LGU::create([
            'LGU_ID' => 'municipality-one',
            'LGU_Name' => 'Municipality One',
            'LGU_Telephone_Number' => '0000000000',
            'Income_Class' => 'First',
            'LGU_Type_ID' => $municipalityType->LGU_Type_ID,
        ]);
        $barangay = LGU::create([
            'LGU_ID' => 'barangay-one',
            'LGU_Name' => 'Barangay One',
            'LGU_Telephone_Number' => '0000000000',
            'Income_Class' => 'First',
            'LGU_Type_ID' => $barangayType->LGU_Type_ID,
            'LGU_Parent_ID' => $city->LGU_ID,
        ]);
        $admin = User::factory()->create(['User_Role_ID' => 'system_admin']);

        $this->actingAs($admin)
            ->post(route('systemadmin.accounts.store'), $this->validAccount([
                'User_Role_ID' => 'lgu',
                'LGU_Type_ID' => $barangayType->LGU_Type_ID,
                'LGU_Parent_ID' => $city->LGU_ID,
                'LGU_ID' => $city->LGU_ID,
            ]))
            ->assertSessionHasErrors('LGU_ID');

        $this->actingAs($admin)
            ->post(route('systemadmin.accounts.store'), $this->validAccount([
                'Email' => 'wrong.parent@example.com',
                'User_Role_ID' => 'lgu',
                'LGU_Type_ID' => $barangayType->LGU_Type_ID,
                'LGU_Parent_ID' => $municipality->LGU_ID,
                'LGU_ID' => $barangay->LGU_ID,
            ]))
            ->assertSessionHasErrors('LGU_ID');

        $this->actingAs($admin)
            ->post(route('systemadmin.accounts.store'), $this->validAccount([
                'Email' => 'barangay@example.com',
                'User_Role_ID' => 'lgu',
                'LGU_Type_ID' => $barangayType->LGU_Type_ID,
                'LGU_Parent_ID' => $city->LGU_ID,
                'LGU_ID' => $barangay->LGU_ID,
            ]))
            ->assertRedirect(route('systemadmin.accounts.index'));

        $this->assertDatabaseHas('users', [
            'Email' => 'barangay@example.com',
            'LGU_ID' => $barangay->LGU_ID,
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

    public function test_admin_can_edit_disable_enable_and_delete_an_account(): void
    {
        UserRole::create(['User_Role_ID' => 'super_admin', 'Role_Name' => 'Super Admin']);
        UserRole::create(['User_Role_ID' => 'ldmed_employee', 'Role_Name' => 'LDMED Employee']);
        $admin = User::factory()->create(['User_Role_ID' => 'super_admin']);
        $account = User::factory()->create([
            'User_Role_ID' => 'ldmed_employee',
            'First_Name' => 'Old',
            'Email' => 'old.employee@example.com',
            'Failed_Attempt_Count' => 3,
            'Locked_Until' => now()->addMinutes(10),
        ]);

        $this->actingAs($admin)
            ->get(route('superadmin.accounts.index'))
            ->assertOk()
            ->assertSee('Actions')
            ->assertSee('Disable Account')
            ->assertSee('Edit Account')
            ->assertSee('Save changes')
            ->assertSee('edit-account-dialog-'.$account->User_ID, false)
            ->assertSee('handleAccountAction(this)', false);

        $this->actingAs($admin)
            ->put(route('superadmin.accounts.update', $account->User_ID), [
                'First_Name' => 'New',
                'Surname' => $account->Surname,
                'Email' => $account->Email,
                'User_Address' => $account->User_Address,
                'Phone_Number' => $account->Phone_Number,
                'User_Role_ID' => 'ldmed_employee',
            ])
            ->assertRedirect(route('superadmin.accounts.index'));

        $this->assertSame('New', $account->fresh()->First_Name);

        $this->actingAs($admin)
            ->patch(route('superadmin.accounts.status', $account->User_ID), ['action' => 'disable'])
            ->assertRedirect(route('superadmin.accounts.index'));
        $this->assertSame('Disabled', $account->fresh()->Account_Status);
        $this->assertSame(0, $account->fresh()->Failed_Attempt_Count);
        $this->assertNull($account->fresh()->Locked_Until);

        $this->actingAs($admin)
            ->get(route('superadmin.accounts.index'))
            ->assertSee('Enable Account');

        $this->actingAs($admin)
            ->patch(route('superadmin.accounts.status', $account->User_ID), ['action' => 'enable'])
            ->assertRedirect(route('superadmin.accounts.index'));
        $this->assertSame('Active', $account->fresh()->Account_Status);

        $this->actingAs($admin)
            ->delete(route('superadmin.accounts.destroy', $account->User_ID))
            ->assertRedirect(route('superadmin.accounts.index'));
        $this->assertDatabaseMissing('users', ['User_ID' => $account->User_ID]);
    }

    public function test_system_admin_cannot_manage_admin_accounts(): void
    {
        UserRole::create(['User_Role_ID' => 'system_admin', 'Role_Name' => 'System Admin']);
        UserRole::create(['User_Role_ID' => 'ldmed_employee', 'Role_Name' => 'LDMED Employee']);
        $admin = User::factory()->create(['User_Role_ID' => 'system_admin']);
        $otherAdmin = User::factory()->create(['User_Role_ID' => 'system_admin']);

        $this->actingAs($admin)
            ->delete(route('systemadmin.accounts.destroy', $otherAdmin->User_ID))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['User_ID' => $otherAdmin->User_ID]);
    }

    public function test_accounts_can_be_filtered_by_role_and_status_at_the_same_time(): void
    {
        UserRole::create(['User_Role_ID' => 'super_admin', 'Role_Name' => 'Super Admin']);
        UserRole::create(['User_Role_ID' => 'ldmed_employee', 'Role_Name' => 'LDMED Employee']);
        UserRole::create(['User_Role_ID' => 'ldmed_chief', 'Role_Name' => 'LDMED Chief']);
        $admin = User::factory()->create(['User_Role_ID' => 'super_admin']);
        $disabledEmployee = User::factory()->create([
            'User_Role_ID' => 'ldmed_employee',
            'Account_Status' => 'Disabled',
            'Email' => 'disabled.employee@example.com',
        ]);
        User::factory()->create([
            'User_Role_ID' => 'ldmed_employee',
            'Account_Status' => 'Active',
            'Email' => 'active.employee@example.com',
        ]);
        User::factory()->create([
            'User_Role_ID' => 'ldmed_chief',
            'Account_Status' => 'Disabled',
            'Email' => 'disabled.chief@example.com',
        ]);

        $this->actingAs($admin)
            ->get(route('superadmin.accounts.index', [
                'role' => 'ldmed_employee',
                'status' => 'Disabled',
            ]))
            ->assertOk()
            ->assertSee('disabled.employee@example.com')
            ->assertDontSee('active.employee@example.com')
            ->assertDontSee('disabled.chief@example.com')
            ->assertSee('name="role"', false)
            ->assertSee('name="status"', false)
            ->assertSee('Clear filters');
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
