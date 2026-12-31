<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger class="dropdown-toggle flex items-center text-gray-700 dark:text-gray-400">
        <span class="relative me-2.5 block shrink-0">
            <span class="block h-10 w-10 overflow-hidden rounded-full">
                <img width="40" height="40" class="size-full object-cover" src="/assets/images/user/owner.png" alt="User" />
            </span>
            <span class="absolute -end-0.5 -bottom-0.5 size-2.5 rounded-full border-2 border-white bg-success-500 dark:border-gray-800"></span>
        </span>

        <span class="me-1 hidden shrink-0 whitespace-nowrap text-start sm:block">
            <span class="block whitespace-nowrap text-sm leading-tight font-semibold text-gray-800 dark:text-white/90">{{ auth()->user()?->name }}</span>
            <span class="block whitespace-nowrap text-xs leading-tight text-brand-500 dark:text-brand-400">{{ auth()->user()?->roleLabel() }}</span>
        </span>

        <x-svg.chevron-down class="size-5 text-gray-500 duration-200 dark:text-gray-400" x-bind:class="open ? 'rotate-180' : 'rotate-0'" />
    </x-ui.dropdown-menu.trigger>

    <x-ui.dropdown-menu.content align="end" :side-offset="12" class="w-72 p-3">
        <div class="px-3 py-2">
            <span class="block text-sm font-medium text-gray-700 dark:text-gray-400">{{ auth()->user()?->name }}</span>
            <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()?->email }}</span>
        </div>

        <x-ui.dropdown-menu.separator />

        <x-ui.dropdown-menu.item to="/profile">
            <x-svg.user-circle class="size-6" />
            {{ __('userDropdown.editProfile') }}
        </x-ui.dropdown-menu.item>

        <x-ui.dropdown-menu.item to="{{ route('settings') }}">
            <x-svg.gear class="size-6" />
            {{ __('userDropdown.accountSettings') }}
        </x-ui.dropdown-menu.item>

        <x-ui.dropdown-menu.sub>
            <x-ui.dropdown-menu.sub-trigger>
                <x-svg.globe class="size-6" />
                <span>{{ __('userDropdown.language') }}</span>
                <x-ui.badge variant="light" color="gray" size="sm" class="ms-auto me-1 h-auto gap-1.5 border border-gray-200 bg-gray-50 px-2 py-1 text-xs font-medium text-gray-700 text-shadow-none dark:border-gray-800 dark:bg-white/3 dark:text-gray-300 dark:text-shadow-none [&>img]:size-3.5">
                    <span x-text="$store.direction.current.shortName"></span>
                    <img :src="'/assets/images/icons/' + $store.direction.current.flag" :alt="$store.direction.current.name" class="size-3.5 shrink-0 overflow-hidden rounded-full" />
                </x-ui.badge>
            </x-ui.dropdown-menu.sub-trigger>

            <x-ui.dropdown-menu.sub-content class="w-56 p-2">
                <template x-for="language in $store.direction.languages" :key="language.id">
                    <x-ui.dropdown-menu.item
                        class="flex items-center justify-between gap-2"
                        x-bind:class="$store.direction.locale === language.id && 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'"
                        @click="$store.direction.select(language.id)">
                        <span class="flex items-center gap-2">
                            <span class="size-1.5 shrink-0 rounded-full transition-opacity"
                                x-bind:class="$store.direction.locale === language.id ? 'bg-brand-500 opacity-100 dark:bg-brand-400' : 'opacity-0'"></span>
                            <img :src="'/assets/images/icons/' + language.flag" :alt="language.name" class="size-5 shrink-0 overflow-hidden rounded-full" />
                            <span class="truncate" x-text="language.name"></span>
                        </span>

                        <template x-if="language.badge">
                            <x-ui.badge variant="light" color="warning" class="rounded text-xs" x-text="language.badge"></x-ui.badge>
                        </template>
                    </x-ui.dropdown-menu.item>
                </template>
            </x-ui.dropdown-menu.sub-content>
        </x-ui.dropdown-menu.sub>

        @if (auth()->user() && count(auth()->user()->allRoles()) > 1)
            <x-ui.dropdown-menu.sub>
                <x-ui.dropdown-menu.sub-trigger>
                    <x-svg.users class="size-6" />
                    <span>{{ __('userDropdown.switchRole') }}</span>
                    <x-ui.badge variant="light" color="gray" size="sm" class="ms-auto me-1 h-auto gap-1.5 border border-gray-200 bg-gray-50 px-2 py-1 text-xs font-medium whitespace-nowrap text-gray-700 text-shadow-none dark:border-gray-800 dark:bg-white/3 dark:text-gray-300 dark:text-shadow-none">
                        {{ auth()->user()->roleLabel() }}
                    </x-ui.badge>
                </x-ui.dropdown-menu.sub-trigger>

                <x-ui.dropdown-menu.sub-content class="w-56 p-2">
                    @foreach (auth()->user()->allRoles() as $role)
                        @php $isActiveRole = $role === auth()->user()->activeRole(); @endphp
                        <form method="POST" action="{{ route('role.switch') }}" class="contents">
                            @csrf
                            <input type="hidden" name="role" value="{{ $role }}" />
                            <x-ui.dropdown-menu.item
                                class="flex items-center justify-between gap-2 {{ $isActiveRole ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : '' }}"
                                x-on:click.capture="$el.closest('form').requestSubmit()">
                                <span class="flex items-center gap-2">
                                    <span class="size-1.5 shrink-0 rounded-full transition-opacity {{ $isActiveRole ? 'bg-brand-500' : 'opacity-0' }}"></span>
                                    <x-ui.tooltip :text="auth()->user()->roleLabelFor($role)" side="inline-end" align="start">
                                <span class="truncate">{{ auth()->user()->roleLabelFor($role) }}</span>
                            </x-ui.tooltip>
                                </span>
                            </x-ui.dropdown-menu.item>
                        </form>
                    @endforeach
                </x-ui.dropdown-menu.sub-content>
            </x-ui.dropdown-menu.sub>
        @endif

        {{-- Bantuan: selalu tampil untuk semua role (WhatsApp). --}}
        <x-ui.dropdown-menu.item to="https://wa.me/628112534835" target="_blank" rel="noopener noreferrer">
            <x-svg.headset class="size-6" />
            {{ __('apps.needHelp') }}
        </x-ui.dropdown-menu.item>

        <x-ui.dropdown-menu.separator />

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
        <x-ui.dropdown-menu.item variant="destructive" x-on:click.capture="document.getElementById('logout-form').submit()">
            <x-svg.log-out />
            {{ __('userDropdown.signOut') }}
        </x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
