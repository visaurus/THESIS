@php($isEditingThisAccount = (string) old('_editing_account') === (string) $account->User_ID)

<dialog id="edit-account-dialog-{{ $account->User_ID }}" class="m-auto w-[90vw] max-w-3xl rounded-xl bg-white p-5 shadow-xl backdrop:bg-black/50">
    <section class="max-h-[90vh] overflow-y-auto p-6">
        <header class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Edit account</h2>
                <p class="mt-1 text-sm text-gray-600">Update the account details below.</p>
            </div>
            <button
                class="rounded px-2 py-1 text-gray-600 hover:bg-gray-100"
                type="button"
                aria-label="Close dialog"
                onclick="document.getElementById('edit-account-dialog-{{ $account->User_ID }}').close()"
            >
                Close
            </button>
        </header>

        @if ($isEditingThisAccount && $errors->any())
            <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-800" role="alert">
                <p>Please correct the highlighted fields.</p>
            </div>
        @endif

        <form class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2" method="POST" action="{{ route($routePrefix.'.accounts.update', $account->User_ID) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="_editing_account" value="{{ $account->User_ID }}">

            <div>
                <label class="block text-sm font-medium text-gray-700" for="edit-First_Name-{{ $account->User_ID }}">First name</label>
                <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-First_Name-{{ $account->User_ID }}" name="First_Name" value="{{ $isEditingThisAccount ? old('First_Name', $account->First_Name) : $account->First_Name }}" required maxlength="255" pattern="\p{L}[\p{L}\p{M}]*">
                @if ($isEditingThisAccount) @error('First_Name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="edit-Middle_Name-{{ $account->User_ID }}">Middle name</label>
                <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-Middle_Name-{{ $account->User_ID }}" name="Middle_Name" value="{{ $isEditingThisAccount ? old('Middle_Name', $account->Middle_Name) : $account->Middle_Name }}" maxlength="255" pattern="\p{L}[\p{L}\p{M}]*">
                @if ($isEditingThisAccount) @error('Middle_Name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="edit-Surname-{{ $account->User_ID }}">Surname</label>
                <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-Surname-{{ $account->User_ID }}" name="Surname" value="{{ $isEditingThisAccount ? old('Surname', $account->Surname) : $account->Surname }}" required maxlength="255" pattern="\p{L}[\p{L}\p{M}]*">
                @if ($isEditingThisAccount) @error('Surname') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="edit-Suffix_Name-{{ $account->User_ID }}">Suffix</label>
                <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-Suffix_Name-{{ $account->User_ID }}" name="Suffix_Name" value="{{ $isEditingThisAccount ? old('Suffix_Name', $account->Suffix_Name) : $account->Suffix_Name }}" maxlength="255" pattern="\p{L}[\p{L}\p{M}]*">
                @if ($isEditingThisAccount) @error('Suffix_Name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="edit-Email-{{ $account->User_ID }}">Email address</label>
                <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-Email-{{ $account->User_ID }}" name="Email" type="email" value="{{ $isEditingThisAccount ? old('Email', $account->Email) : $account->Email }}" required maxlength="255">
                @if ($isEditingThisAccount) @error('Email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="edit-Phone_Number-{{ $account->User_ID }}">Phone number</label>
                <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-Phone_Number-{{ $account->User_ID }}" name="Phone_Number" type="tel" value="{{ $isEditingThisAccount ? old('Phone_Number', $account->Phone_Number) : $account->Phone_Number }}" required maxlength="50">
                @if ($isEditingThisAccount) @error('Phone_Number') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700" for="edit-User_Address-{{ $account->User_ID }}">Address</label>
                <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-User_Address-{{ $account->User_ID }}" name="User_Address" value="{{ $isEditingThisAccount ? old('User_Address', $account->User_Address) : $account->User_Address }}" required maxlength="255">
                @if ($isEditingThisAccount) @error('User_Address') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="edit-User_Role_ID-{{ $account->User_ID }}">User role</label>
                <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-User_Role_ID-{{ $account->User_ID }}" name="User_Role_ID" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->User_Role_ID }}" data-role="{{ strtolower($role->Role_Name) }}" @selected(($isEditingThisAccount ? old('User_Role_ID', $account->User_Role_ID) : $account->User_Role_ID) === $role->User_Role_ID)>
                            {{ $role->Role_Name }}
                        </option>
                    @endforeach
                </select>
                @if ($isEditingThisAccount) @error('User_Role_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
            </div>

            <div class="md:col-span-2 grid grid-cols-1 gap-4 md:grid-cols-3" data-lgu-fields hidden>
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="edit-LGU_Type_ID-{{ $account->User_ID }}">LGU type</label>
                    <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-LGU_Type_ID-{{ $account->User_ID }}" name="LGU_Type_ID">
                        <option value="">Select an LGU type</option>
                        @foreach ($lguTypes as $type)
                            <option value="{{ $type->LGU_Type_ID }}" @selected((string) ($isEditingThisAccount ? old('LGU_Type_ID', $account->lgu?->LGU_Type_ID) : $account->lgu?->LGU_Type_ID) === (string) $type->LGU_Type_ID)>
                                {{ $type->Type_Name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($isEditingThisAccount) @error('LGU_Type_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
                </div>

                <div data-lgu-parent-field hidden>
                    <label class="block text-sm font-medium text-gray-700" for="edit-LGU_Parent_ID-{{ $account->User_ID }}">City or municipality</label>
                    <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-LGU_Parent_ID-{{ $account->User_ID }}" name="LGU_Parent_ID" data-initial-value="{{ $isEditingThisAccount ? old('LGU_Parent_ID', $account->lgu?->LGU_Parent_ID) : $account->lgu?->LGU_Parent_ID }}">
                        <option value="">Select a city or municipality</option>
                    </select>
                    @if ($isEditingThisAccount) @error('LGU_Parent_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
                </div>

                <div>
                    <div class="mb-2" data-lgu-search-field hidden>
                        <label class="block text-sm font-medium text-gray-700" for="edit-LGU_Search-{{ $account->User_ID }}">Search barangays</label>
                        <input class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-LGU_Search-{{ $account->User_ID }}" type="search" autocomplete="off" data-lgu-search>
                    </div>
                    <label class="block text-sm font-medium text-gray-700" for="edit-LGU_ID-{{ $account->User_ID }}">LGU</label>
                    <select class="mt-1 w-full rounded-md border-gray-300 shadow-sm" id="edit-LGU_ID-{{ $account->User_ID }}" name="LGU_ID" data-initial-value="{{ $isEditingThisAccount ? old('LGU_ID', $account->LGU_ID) : $account->LGU_ID }}">
                        <option value="">Select an LGU</option>
                    </select>
                    @if ($isEditingThisAccount) @error('LGU_ID') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror @endif
                </div>
            </div>

            <div class="flex justify-end gap-3 md:col-span-2">
                <button
                    class="rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50"
                    type="button"
                    onclick="document.getElementById('edit-account-dialog-{{ $account->User_ID }}').close()"
                >
                    Cancel
                </button>
                <button class="rounded-md bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800" type="submit">Save changes</button>
            </div>
        </form>
    </section>
</dialog>
