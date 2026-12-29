<div class="mx-auto max-w-6xl space-y-8">
    <header>
        <h1 class="text-2xl font-bold text-gray-900">Manage Accounts</h1>
        <p class="mt-1 text-sm text-gray-600">Review account details, roles, and statuses.</p>
    </header>

    @if (session('status'))
        <div class="rounded-md bg-green-50 p-4 text-sm text-green-800" role="status">
            {{ session('status') }}
        </div>
    @endif

    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Existing accounts</h2>
        <form class="mt-4 flex flex-wrap items-end gap-4" method="GET" action="{{ route($routePrefix.'.accounts.index') }}">
            <div>
                <label class="block text-sm font-medium text-gray-700" for="filter-role">Role</label>
                <select class="mt-1 rounded-md border-gray-300 shadow-sm" id="filter-role" name="role">
                    <option value="">All roles</option>
                    @foreach ($filterRoles as $filterRole)
                        <option value="{{ $filterRole->User_Role_ID }}" @selected(($filters['role'] ?? '') === $filterRole->User_Role_ID)>
                            {{ $filterRole->Role_Name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700" for="filter-status">Account Status</label>
                <select class="mt-1 rounded-md border-gray-300 shadow-sm" id="filter-status" name="status">
                    <option value="">All statuses</option>
                    @foreach ($statusOptions as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button class="rounded-md bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800" type="submit">Filter</button>
            @if (! empty($filters['role']) || ! empty($filters['status']))
                <a class="rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50" href="{{ route($routePrefix.'.accounts.index') }}">Clear filters</a>
            @endif
        </form>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">User_ID</th>
                        <th class="px-4 py-3 font-medium">Name</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Role</th>
                        <th class="px-4 py-3 font-medium">LGU</th>
                        <th class="px-4 py-3 font-medium">Account Status</th>
                        <th class="px-4 py-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($accounts as $account)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3">{{ $account->User_ID }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                {{ trim($account->First_Name.' '.$account->Middle_Name.' '.$account->Surname.' '.$account->Suffix_Name) }}
                            </td>
                            <td class="px-4 py-3">{{ $account->Email }}</td>
                            <td class="px-4 py-3">{{ $account->role?->Role_Name ?? 'Unknown' }}</td>
                            <td class="px-4 py-3">{{ $account->lgu?->LGU_Name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $account->Account_Status }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($account->User_ID !== auth()->id() && $roles->contains('User_Role_ID', $account->User_Role_ID))
                                    <select
                                        aria-label="Actions for account {{ $account->User_ID }}"
                                        class="rounded-md border-gray-300 text-sm shadow-sm"
                                        onchange="handleAccountAction(this)"
                                    >
                                        <option value="">Choose action</option>
                                        <option value="edit:{{ $account->User_ID }}">Edit Account</option>
                                        <option value="{{ $account->Account_Status === 'Disabled' ? 'enable' : 'disable' }}:{{ $account->User_ID }}">
                                            {{ $account->Account_Status === 'Disabled' ? 'Enable Account' : 'Disable Account' }}
                                        </option>
                                        <option value="delete:{{ $account->User_ID }}">Delete Account</option>
                                    </select>
                                    <form id="account-status-{{ $account->User_ID }}" method="POST" action="{{ route($routePrefix.'.accounts.status', $account->User_ID) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $account->Account_Status === 'Disabled' ? 'enable' : 'disable' }}">
                                    </form>
                                    <form id="account-delete-{{ $account->User_ID }}" method="POST" action="{{ route($routePrefix.'.accounts.destroy', $account->User_ID) }}">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    @include('accounts.edit_dialog', [
                                        'account' => $account,
                                        'routePrefix' => $routePrefix,
                                        'roles' => $roles,
                                        'lguTypes' => $lguTypes,
                                    ])
                                @else
                                    <span class="text-gray-500">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-3 text-gray-600" colspan="7">No accounts have been created.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $accounts->links() }}</div>
    </section>

    <div class="flex justify-end">
        <button
            class="rounded-md bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800"
            type="button"
            onclick="document.getElementById('create-account-dialog').showModal()"
        >
            Create account
        </button>
    </div>

    <dialog id="create-account-dialog" class="m-auto w-[90vw] max-w-3xl rounded-xl bg-white p-5 shadow-xl backdrop:bg-black/50">
        <section class="max-h-[90vh] overflow-y-auto p-6">
            <header class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Create an account</h2>
                    <p class="mt-1 text-sm text-gray-600">Enter the new account details below.</p>
                </div>
                <button
                    class="rounded px-2 py-1 text-gray-600 hover:bg-gray-100"
                    type="button"
                    aria-label="Close dialog"
                    onclick="document.getElementById('create-account-dialog').close()"
                >
                    Close
                </button>
            </header>

            @if ($errors->any())
                <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p>Please correct the highlighted fields.</p>
                </div>
            @endif

            <form class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2" method="POST" action="{{ route($storeRoute) }}">
                @csrf
                <input type="hidden" name="_creating_account" value="1">

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="First_Name">First name</label>
                    <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm capitalize" id="First_Name" name="First_Name" value="{{ old('First_Name') }}" required maxlength="255" pattern="\p{L}[\p{L}\p{M}]*" title="Use letters only." autocapitalize="words" autocomplete="given-name">
                    @error('First_Name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="Middle_Name">Middle name</label>
                    <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm capitalize" id="Middle_Name" name="Middle_Name" value="{{ old('Middle_Name') }}" maxlength="255" pattern="\p{L}[\p{L}\p{M}]*" title="Use letters only." autocapitalize="words" autocomplete="additional-name">
                    @error('Middle_Name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="Surname">Surname</label>
                    <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm capitalize" id="Surname" name="Surname" value="{{ old('Surname') }}" required maxlength="255" pattern="\p{L}[\p{L}\p{M}]*" title="Use letters only." autocapitalize="words" autocomplete="family-name">
                    @error('Surname') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="Suffix_Name">Suffix</label>
                    <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm capitalize" id="Suffix_Name" name="Suffix_Name" value="{{ old('Suffix_Name') }}" maxlength="255" pattern="\p{L}[\p{L}\p{M}]*" title="Use letters only." autocapitalize="words">
                    @error('Suffix_Name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="Email">Email address</label>
                    <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="Email" name="Email" type="email" value="{{ old('Email') }}" required maxlength="255" autocomplete="email">
                    @error('Email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="Phone_Number">Phone number</label>
                    <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="Phone_Number" name="Phone_Number" type="tel" value="{{ old('Phone_Number') }}" required maxlength="50" autocomplete="tel">
                    @error('Phone_Number') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700" for="User_Address">Address</label>
                    <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="User_Address" name="User_Address" value="{{ old('User_Address') }}" required maxlength="255" autocomplete="street-address">
                    @error('User_Address') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="User_Role_ID">User role</label>
                    <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="User_Role_ID" name="User_Role_ID" required>
                        <option value="">Select a role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->User_Role_ID }}" data-role="{{ strtolower($role->Role_Name) }}" @selected(old('User_Role_ID') === $role->User_Role_ID)>
                                {{ $role->Role_Name }}
                            </option>
                        @endforeach
                    </select>
                    @error('User_Role_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2 grid grid-cols-1 gap-4 md:grid-cols-3" data-lgu-fields hidden>
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="LGU_Type_ID">LGU type</label>
                        <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="LGU_Type_ID" name="LGU_Type_ID">
                            <option value="">Select an LGU type</option>
                            @foreach ($lguTypes as $type)
                                <option value="{{ $type->LGU_Type_ID }}" @selected((string) old('LGU_Type_ID') === (string) $type->LGU_Type_ID)>
                                    {{ $type->Type_Name }}
                                </option>
                            @endforeach
                        </select>
                        @error('LGU_Type_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div data-lgu-parent-field hidden>
                        <label class="block text-sm font-medium text-gray-700" for="LGU_Parent_ID">City or municipality</label>
                        <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="LGU_Parent_ID" name="LGU_Parent_ID" data-initial-value="{{ old('LGU_Parent_ID') }}">
                            <option value="">Select a city or municipality</option>
                        </select>
                        @error('LGU_Parent_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="mb-2" data-lgu-search-field hidden>
                            <label class="block text-sm font-medium text-gray-700" for="LGU_Search">Search barangays</label>
                            <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="LGU_Search" type="search" autocomplete="off" data-lgu-search>
                        </div>
                        <label class="block text-sm font-medium text-gray-700" for="LGU_ID">LGU</label>
                        <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="LGU_ID" name="LGU_ID" data-initial-value="{{ old('LGU_ID') }}">
                            <option value="">Select an LGU</option>
                        </select>
                        @error('LGU_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700" for="Password">Temporary password</label>
                    <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="Password" name="Password" type="password" required minlength="8" autocomplete="new-password">
                    <p class="mt-1 text-sm text-gray-500">At least 8 characters, including uppercase, lowercase, a number, and a special character.</p>
                    @error('Password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 md:col-span-2">
                    <button
                        class="rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50"
                        type="button"
                        onclick="document.getElementById('create-account-dialog').close()"
                    >
                        Cancel
                    </button>
                    <button class="rounded-md bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800" type="submit">
                        Create account
                    </button>
                </div>
            </form>
        </section>
    </dialog>

    @if ($errors->any() && old('_editing_account'))
        <script>
            document.getElementById(@json('edit-account-dialog-' . old('_editing_account')))?.showModal();
        </script>
    @elseif ($errors->any() && old('_creating_account'))
        <script>
            document.getElementById('create-account-dialog').showModal();
        </script>
    @endif

    <script>
        const accountLguOptions = @json($lguOptions);
        const accountLguTypeIds = @json($lguTypes->pluck('LGU_Type_ID', 'Type_Name'));

        function setOptions(select, options, placeholder, selectedValue = '') {
            select.replaceChildren(new Option(placeholder, ''));
            options.forEach((option) => select.add(new Option(option.name, option.id)));
            select.value = selectedValue;
        }

        function refreshLguForm(form) {
            const fields = form.querySelector('[data-lgu-fields]');
            const roleSelect = form.querySelector('[name="User_Role_ID"]');
            const isLguAccount = roleSelect.selectedOptions[0]?.dataset.role === 'lgu';
            const typeSelect = fields.querySelector('[name="LGU_Type_ID"]');
            const parentField = fields.querySelector('[data-lgu-parent-field]');
            const parentSelect = fields.querySelector('[name="LGU_Parent_ID"]');
            const searchField = fields.querySelector('[data-lgu-search-field]');
            const searchInput = fields.querySelector('[data-lgu-search]');
            const lguSelect = fields.querySelector('[name="LGU_ID"]');
            const selectedTypeId = typeSelect.value;
            const selectedParentId = parentSelect.dataset.initialValue || parentSelect.value;
            const selectedLguId = lguSelect.dataset.initialValue || lguSelect.value;
            const isBarangay = selectedTypeId === String(accountLguTypeIds.Barangay);

            fields.hidden = !isLguAccount;
            typeSelect.required = isLguAccount;
            parentField.hidden = !isBarangay;
            searchField.hidden = !isBarangay;
            parentSelect.required = isLguAccount && isBarangay;
            lguSelect.required = isLguAccount;

            const parentOptions = accountLguOptions.filter((lgu) =>
                [String(accountLguTypeIds.City), String(accountLguTypeIds.Municipality)].includes(String(lgu.type_id))
            );
            setOptions(parentSelect, parentOptions, 'Select a city or municipality', selectedParentId);

            const lguOptions = accountLguOptions.filter((lgu) =>
                String(lgu.type_id) === selectedTypeId &&
                (isBarangay ? String(lgu.parent_id) === parentSelect.value : !lgu.parent_id) &&
                (!isBarangay || lgu.name.toLowerCase().includes(searchInput.value.trim().toLowerCase()))
            );
            setOptions(lguSelect, lguOptions, 'Select an LGU', selectedLguId);
            parentSelect.dataset.initialValue = '';
            lguSelect.dataset.initialValue = '';
        }

        document.querySelectorAll('form').forEach((form) => {
            const fields = form.querySelector('[data-lgu-fields]');
            if (!fields) {
                return;
            }

            const roleSelect = form.querySelector('[name="User_Role_ID"]');
            const typeSelect = fields.querySelector('[name="LGU_Type_ID"]');
            const parentSelect = fields.querySelector('[name="LGU_Parent_ID"]');
            roleSelect.addEventListener('change', () => {
                const isLguAccount = roleSelect.selectedOptions[0]?.dataset.role === 'lgu';
                if (!isLguAccount) {
                    typeSelect.value = '';
                    parentSelect.value = '';
                    parentSelect.dataset.initialValue = '';
                    fields.querySelector('[data-lgu-search]').value = '';
                    fields.querySelector('[name="LGU_ID"]').value = '';
                    fields.querySelector('[name="LGU_ID"]').dataset.initialValue = '';
                }
                refreshLguForm(form);
            });
            typeSelect.addEventListener('change', () => {
                parentSelect.value = '';
                parentSelect.dataset.initialValue = '';
                fields.querySelector('[data-lgu-search]').value = '';
                const lguSelect = fields.querySelector('[name="LGU_ID"]');
                lguSelect.value = '';
                lguSelect.dataset.initialValue = '';
                refreshLguForm(form);
            });
            parentSelect.addEventListener('change', () => {
                fields.querySelector('[name="LGU_ID"]').dataset.initialValue = '';
                refreshLguForm(form);
            });
            fields.querySelector('[data-lgu-search]').addEventListener('input', () => refreshLguForm(form));
            refreshLguForm(form);
        });

        function handleAccountAction(dropdown) {
            const [action, accountId] = dropdown.value.split(':');
            dropdown.value = '';

            if (!accountId) {
                return;
            }

            if (action === 'edit') {
                document.getElementById(`edit-account-dialog-${accountId}`).showModal();
                return;
            }

            if (action === 'delete' && !confirm('Delete this account? This cannot be undone.')) {
                return;
            }

            const formId = action === 'delete'
                ? `account-delete-${accountId}`
                : `account-status-${accountId}`;
            document.getElementById(formId).requestSubmit();
        }
    </script>
</div>
