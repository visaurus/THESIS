<?php

namespace App\Http\Controllers;

use App\Models\LGU;
use App\Models\LGUType;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;
use RuntimeException;

class AccountController extends Controller
{
    private const ACCOUNT_STATUSES = ['Active', 'Inactive', 'Locked', 'Disabled'];
    private const NCR_LGU_TYPES = ['Barangay', 'City', 'Municipality'];

    public function index(Request $request): View
    {
        $actorRole = strtolower(trim((string) $request->user()->role?->Role_Name));
        $view = str_starts_with($actorRole, 'super')
            ? 'superadmin.superadmin_manage_accounts'
            : 'systemadmin.systemadmin_manage_accounts';

        $filters = $request->validate([
            'role' => ['nullable', 'string', Rule::exists('user_roles', 'User_Role_ID')],
            'status' => ['nullable', Rule::in(self::ACCOUNT_STATUSES)],
        ]);

        $accounts = User::with(['role', 'lgu'])
            ->when($filters['role'] ?? null, fn ($query, $roleId) => $query->where('User_Role_ID', $roleId))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('Account_Status', $status))
            ->orderByDesc('Created_At')
            ->paginate(15)
            ->withQueryString();

        return view($view, [
            'accounts' => $accounts,
            'roles' => $this->assignableRoles($request->user()),
            'filterRoles' => UserRole::query()->orderBy('Role_Name')->get(),
            'statusOptions' => self::ACCOUNT_STATUSES,
            'filters' => $filters,
            'lguTypes' => LGUType::query()
                ->whereIn('Type_Name', self::NCR_LGU_TYPES)
                ->orderBy('Type_Name')
                ->get(),
            'lguOptions' => LGU::query()
                ->select(['LGU_ID', 'LGU_Name', 'LGU_Type_ID', 'LGU_Parent_ID'])
                ->orderBy('LGU_Name')
                ->get()
                ->map(static fn (LGU $lgu): array => [
                    'id' => $lgu->LGU_ID,
                    'name' => $lgu->LGU_Name,
                    'type_id' => $lgu->LGU_Type_ID,
                    'parent_id' => $lgu->LGU_Parent_ID,
                ])
                ->values(),
            'storeRoute' => $this->accountsRoute($request->user()),
            'routePrefix' => $this->accountsRoutePrefix($request->user()),
        ]);
    }

    public function update(Request $request, int $account): RedirectResponse
    {
        $target = $this->manageableAccount($request->user(), $account);
        $roles = $this->assignableRoles($request->user());
        $selectedRole = $roles->firstWhere('User_Role_ID', $request->input('User_Role_ID'));
        $isLguRole = strtolower(trim((string) $selectedRole?->Role_Name)) === 'lgu';

        $data = $request->validate([
            'First_Name' => ['required', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M}]*$/u'],
            'Middle_Name' => ['nullable', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M}]*$/u'],
            'Surname' => ['required', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M}]*$/u'],
            'Suffix_Name' => ['nullable', 'string', 'max:255', 'regex:/^\p{L}[\p{L}\p{M}]*$/u'],
            'Email' => ['required', 'email', 'max:255', Rule::unique('users', 'Email')->ignore($target->User_ID, 'User_ID')],
            'User_Address' => ['required', 'string', 'max:255'],
            'Phone_Number' => ['required', 'string', 'max:50'],
            'User_Role_ID' => ['required', 'string', Rule::in($roles->pluck('User_Role_ID')->all())],
            ...$this->lguValidationRules($request, $isLguRole),
        ]);

        foreach (['First_Name', 'Middle_Name', 'Surname', 'Suffix_Name'] as $nameField) {
            if (isset($data[$nameField])) {
                $data[$nameField] = Str::ucfirst($data[$nameField]);
            }
        }

        $target->update([
            'First_Name' => $data['First_Name'],
            'Middle_Name' => $data['Middle_Name'] ?? null,
            'Surname' => $data['Surname'],
            'Suffix_Name' => $data['Suffix_Name'] ?? null,
            'Email' => $data['Email'],
            'User_Address' => $data['User_Address'],
            'Phone_Number' => $data['Phone_Number'],
            'User_Role_ID' => $data['User_Role_ID'],
            'LGU_ID' => $isLguRole ? $data['LGU_ID'] : null,
        ]);

        return redirect()
            ->route($this->accountsRoute($request->user()))
            ->with('status', 'Account updated successfully.');
    }

    public function updateStatus(Request $request, int $account): RedirectResponse
    {
        $target = $this->manageableAccount($request->user(), $account);
        $data = $request->validate([
            'action' => ['required', Rule::in(['disable', 'enable'])],
        ]);

        $target->update([
            'Account_Status' => $data['action'] === 'disable' ? 'Disabled' : 'Active',
            'Locked_Until' => null,
            'Failed_Attempt_Count' => 0,
        ]);

        $message = $data['action'] === 'disable'
            ? 'Account disabled successfully.'
            : 'Account enabled successfully.';

        return redirect()
            ->route($this->accountsRoute($request->user()))
            ->with('status', $message);
    }

    public function destroy(Request $request, int $account): RedirectResponse
    {
        $target = $this->manageableAccount($request->user(), $account);
        $disk = Storage::disk('local');
        $idPaths = DB::table('password_reset_requests')
            ->where('user_id', $target->User_ID)
            ->whereNotNull('government_id_path')
            ->pluck('government_id_path');

        foreach ($idPaths as $path) {
            if (! $disk->delete($path) && $disk->exists($path)) {
                throw new RuntimeException('The account has a stored government ID that could not be deleted.');
            }
        }

        $target->delete();

        return redirect()
            ->route($this->accountsRoute($request->user()))
            ->with('status', 'Account deleted successfully.');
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
            ...$this->lguValidationRules($request, $isLguRole),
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
        return $this->accountsRoutePrefix($actor).'.accounts.index';
    }

    private function accountsRoutePrefix(User $actor): string
    {
        return str_starts_with(strtolower(trim((string) $actor->role?->Role_Name)), 'super')
            ? 'superadmin'
            : 'systemadmin';
    }

    private function manageableAccount(User $actor, int $accountId): User
    {
        $account = User::query()->findOrFail($accountId);

        abort_unless(
            $account->User_ID !== $actor->User_ID
                && $this->assignableRoles($actor)->contains('User_Role_ID', $account->User_Role_ID),
            403,
        );

        return $account;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function lguValidationRules(Request $request, bool $isLguRole): array
    {
        $typeId = $request->input('LGU_Type_ID');
        $parentId = $request->input('LGU_Parent_ID');
        $typeId = is_string($typeId) || is_int($typeId) ? $typeId : null;
        $parentId = is_string($parentId) || is_int($parentId) ? $parentId : null;

        $type = $typeId === null
            ? null
            : LGUType::query()
                ->where('LGU_Type_ID', $typeId)
                ->whereIn('Type_Name', self::NCR_LGU_TYPES)
                ->first();
        $isBarangay = $type?->Type_Name === 'Barangay';
        $parentTypeIds = LGUType::query()
            ->whereIn('Type_Name', ['City', 'Municipality'])
            ->pluck('LGU_Type_ID');

        $lguExists = Rule::exists('lgu', 'LGU_ID');
        if ($isLguRole) {
            $lguExists
                ->where('LGU_Type_ID', $type?->LGU_Type_ID)
                ->where('LGU_Parent_ID', $isBarangay ? $parentId : null);
        }

        return [
            'LGU_Type_ID' => [
                Rule::requiredIf($isLguRole),
                'nullable',
                'integer',
                Rule::exists('lgu_types', 'LGU_Type_ID')->whereIn('Type_Name', self::NCR_LGU_TYPES),
            ],
            'LGU_Parent_ID' => [
                Rule::requiredIf($isLguRole && $isBarangay),
                'nullable',
                'string',
                Rule::exists('lgu', 'LGU_ID')->whereIn('LGU_Type_ID', $parentTypeIds),
            ],
            'LGU_ID' => [
                Rule::requiredIf($isLguRole),
                'nullable',
                'string',
                $lguExists,
            ],
        ];
    }

}
