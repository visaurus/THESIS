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
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-3 text-gray-600" colspan="6">No accounts have been created.</td>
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

    <dialog id="create-account-dialog" class="w-full max-w-3xl rounded-lg p-0 shadow-xl backdrop:bg-gray-900/50">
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
                            <option value="{{ $role->User_Role_ID }}" @selected(old('User_Role_ID') === $role->User_Role_ID)>
                                {{ $role->Role_Name }}
                            </option>
                        @endforeach
                    </select>
                    @error('User_Role_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="LGU_ID">LGU</label>
                    <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="LGU_ID" name="LGU_ID">
                        <option value="">Select an LGU (required for LGU accounts)</option>
                        @foreach ($lgus as $lgu)
                            <option value="{{ $lgu->LGU_ID }}" @selected(old('LGU_ID') === $lgu->LGU_ID)>
                                {{ $lgu->LGU_Name }}
                            </option>
                        @endforeach
                    </select>
                    @error('LGU_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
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

    @if ($errors->any())
        <script>
            document.getElementById('create-account-dialog').showModal();
        </script>
    @endif
</div>
