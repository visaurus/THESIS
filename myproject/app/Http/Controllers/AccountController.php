<?php

namespace App\Http\Controllers;

use App\Models\LGU;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $actorRole = strtolower(trim((string) $request->user()->role?->Role_Name));
        $view = str_starts_with($actorRole, 'super')
            ? 'superadmin.superadmin_manage_accounts'
            : 'systemadmin.systemadmin_manage_accounts';

        return view($view, [
            'accounts' => User::with(['role', 'lgu'])
                ->orderByDesc('Created_At')
                ->paginate(15),
            'roles' => $this->assignableRoles($request->user()),
            'lgus' => LGU::query()->orderBy('LGU_Name')->get(),
            'storeRoute' => $this->accountsRoute($request->user()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $roles = $this->assignableRoles($request->user());
        $selectedRole = $roles->firstWhere('User_Role_ID', $request->input('User_Role_ID'));
        $isLguRole = strtolower(trim((string) $selectedRole?->Role_Name)) === 'lgu';

        $data = $request->validate([
            'First_Name' => ['required', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M}]*$/u'],
            'Middle_Name' => ['nullable', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M}]*$/u'],
            'Surname' => ['required', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M}]*$/u'],
            'Suffix_Name' => ['nullable', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M}]*$/u'],
            'Email' => ['required', 'email', 'max:255', Rule::unique('users', 'Email')],
            'User_Address' => ['required', 'string', 'max:255'],
            'Phone_Number' => ['required', 'string', 'max:50'],
            'User_Role_ID' => ['required', 'string', Rule::in($roles->pluck('User_Role_ID')->all())],
            'LGU_ID' => [
                Rule::requiredIf($isLguRole),
                'nullable',
                'string',
                Rule::exists('lgu', 'LGU_ID'),
            ],
            'Password' => [
                'required',
                'string',
                PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        foreach (['First_Name', 'Middle_Name', 'Surname', 'Suffix_Name'] as $nameField) {
            if (isset($data[$nameField])) {
                $data[$nameField] = Str::ucfirst($data[$nameField]);
            }
        }

        User::create([
            'User_ID' => (string) Str::uuid(),
            'First_Name' => $data['First_Name'],
            'Middle_Name' => $data['Middle_Name'] ?? null,
            'Surname' => $data['Surname'],
            'Suffix_Name' => $data['Suffix_Name'] ?? null,
            'Email' => $data['Email'],
            'User_Address' => $data['User_Address'],
            'Phone_Number' => $data['Phone_Number'],
            'Password' => $data['Password'],
            'User_Role_ID' => $data['User_Role_ID'],
            'LGU_ID' => $isLguRole ? $data['LGU_ID'] : null,
            'Account_Status' => 'Active',
        ]);

        return redirect()
            ->route($this->accountsRoute($request->user()))
            ->with('status', 'Account created successfully.');
    }

    /**
     * @return Collection<int, UserRole>
     */
    private function assignableRoles(User $actor): Collection
    {
        $roles = UserRole::query()->orderBy('Role_Name')->get();
        $actorRole = strtolower(trim((string) $actor->role?->Role_Name));

        if (in_array($actorRole, ['super admin', 'super administrator'], true)) {
            return $roles->reject(
                static fn (UserRole $role): bool => in_array(
                    strtolower(trim($role->Role_Name)),
                    ['super admin', 'super administrator'],
                    true,
                ),
            )->values();
        }

        return $roles->filter(
            static fn (UserRole $role): bool => in_array(
                strtolower(trim($role->Role_Name)),
                ['ldmed chief', 'ldmed employee', 'lgu'],
                true,
            ),
        )->values();
    }

    private function accountsRoute(User $actor): string
    {
        return str_starts_with(strtolower(trim((string) $actor->role?->Role_Name)), 'super')
            ? 'superadmin.accounts.index'
            : 'systemadmin.accounts.index';
    }

}
