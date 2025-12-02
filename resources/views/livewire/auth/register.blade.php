<x-layouts.auth>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Full name')"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                viewable
            />

            <!-- Role Selection -->
            <div>
                <label class="block text-sm font-medium mb-3 text-gray-700 dark:text-gray-300">Account Type <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-4" id="role-selection">
                    <label class="role-option relative flex items-center justify-center p-5 border-2 rounded-xl cursor-pointer transition-all hover:shadow-lg hover:scale-105
                        {{ old('role', 'user') === 'user' ? 'border-orange-500 bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/30 dark:to-orange-800/20 shadow-md' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800' }}">
                        <input type="radio" name="role" value="user" {{ old('role', 'user') === 'user' ? 'checked' : '' }} class="sr-only role-radio">
                        <div class="flex flex-col items-center text-center w-full">
                            <div class="relative mb-2">
                                <span class="text-3xl block">👤</span>
                                <svg class="absolute -top-1 -right-1 w-6 h-6 text-orange-500 {{ old('role', 'user') === 'user' ? 'block' : 'hidden' }} check-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-bold text-gray-800 dark:text-gray-200 text-base">User</span>
                            <span class="text-xs text-gray-600 dark:text-gray-400 mt-1">Book tickets</span>
                        </div>
                    </label>
                    <label class="role-option relative flex items-center justify-center p-5 border-2 rounded-xl cursor-pointer transition-all hover:shadow-lg hover:scale-105
                        {{ old('role') === 'admin' ? 'border-purple-500 bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/30 dark:to-purple-800/20 shadow-md' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800' }}">
                        <input type="radio" name="role" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }} class="sr-only role-radio">
                        <div class="flex flex-col items-center text-center w-full">
                            <div class="relative mb-2">
                                <span class="text-3xl block">👑</span>
                                <svg class="absolute -top-1 -right-1 w-6 h-6 text-purple-500 {{ old('role') === 'admin' ? 'block' : 'hidden' }} check-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="font-bold text-gray-800 dark:text-gray-200 text-base">Admin</span>
                            <span class="text-xs text-gray-600 dark:text-gray-400 mt-1">Manage system</span>
                        </div>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-2 text-center" id="selected-role-text">
                    Selected: <span class="font-semibold text-orange-600">{{ old('role', 'user') === 'user' ? 'User' : 'Admin' }}</span>
                </p>
            </div>

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Create account') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleRadios = document.querySelectorAll('.role-radio');
            const roleOptions = document.querySelectorAll('.role-option');
            const selectedRoleText = document.getElementById('selected-role-text');

            function updateSelection() {
                roleOptions.forEach((option, index) => {
                    const radio = option.querySelector('.role-radio');
                    const checkIcon = option.querySelector('.check-icon');
                    const isChecked = radio.checked;

                    if (isChecked) {
                        // Selected state
                        if (radio.value === 'user') {
                            option.classList.remove('border-gray-300', 'dark:border-gray-600', 'bg-white', 'dark:bg-gray-800');
                            option.classList.add('border-orange-500', 'bg-gradient-to-br', 'from-orange-50', 'to-orange-100', 'dark:from-orange-900/30', 'dark:to-orange-800/20', 'shadow-md');
                            checkIcon.classList.remove('hidden');
                            checkIcon.classList.add('block');
                            if (selectedRoleText) {
                                selectedRoleText.innerHTML = 'Selected: <span class="font-semibold text-orange-600">User</span>';
                            }
                        } else {
                            option.classList.remove('border-gray-300', 'dark:border-gray-600', 'bg-white', 'dark:bg-gray-800');
                            option.classList.add('border-purple-500', 'bg-gradient-to-br', 'from-purple-50', 'to-purple-100', 'dark:from-purple-900/30', 'dark:to-purple-800/20', 'shadow-md');
                            checkIcon.classList.remove('hidden');
                            checkIcon.classList.add('block');
                            if (selectedRoleText) {
                                selectedRoleText.innerHTML = 'Selected: <span class="font-semibold text-purple-600">Admin</span>';
                            }
                        }
                    } else {
                        // Unselected state
                        option.classList.remove('border-orange-500', 'border-purple-500', 'bg-gradient-to-br', 'from-orange-50', 'to-orange-100', 'from-purple-50', 'to-purple-100', 'dark:from-orange-900/30', 'dark:to-orange-800/20', 'dark:from-purple-900/30', 'dark:to-purple-800/20', 'shadow-md');
                        option.classList.add('border-gray-300', 'dark:border-gray-600', 'bg-white', 'dark:bg-gray-800');
                        checkIcon.classList.remove('block');
                        checkIcon.classList.add('hidden');
                    }
                });
            }

            // Add click handlers
            roleOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const radio = this.querySelector('.role-radio');
                    if (radio) {
                        radio.checked = true;
                        updateSelection();
                    }
                });
            });

            // Add change handlers to radios
            roleRadios.forEach(radio => {
                radio.addEventListener('change', updateSelection);
            });

            // Initial update
            updateSelection();
        });
    </script>
</x-layouts.auth>
