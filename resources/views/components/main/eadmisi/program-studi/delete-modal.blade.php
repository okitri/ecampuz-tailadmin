<div x-show="showDelete" x-cloak class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true"
    @keydown.escape.window="closeDelete()">
    <div class="fixed inset-0 bg-gray-900/50" @click="closeDelete()"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div x-show="showDelete" x-transition.opacity.scale.origin-center @click.stop
            class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-lg dark:border dark:border-gray-800 dark:bg-gray-800">
            <div class="flex size-11 items-center justify-center rounded-full bg-red-50 dark:bg-red-500/10">
                <x-svg.trash-bin class="size-5 text-red-500 dark:text-red-400" />
            </div>

            <h2 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white/90">{{ __('programStudi.deleteTitle') }}</h2>
            <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400"
                x-text="deleting ? '{{ __('programStudi.deleteDesc', ['label' => '__LABEL__']) }}'.replace('__LABEL__', deleting.nama + ' (' + deleting.jenjang + ')') : ''"></p>

            <div x-show="deleteError" x-cloak class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 dark:border-red-500/30 dark:bg-red-500/10">
                <p class="text-sm text-red-600 dark:text-red-300" x-text="deleteError"></p>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <x-ui.button variant="outline" size="sm" class="rounded-lg" @click="closeDelete()" x-bind:disabled="deleteSaving">
                    {{ __('programStudi.form.cancel') }}
                </x-ui.button>
                <x-ui.button variant="destructive" size="sm" class="rounded-lg px-4" @click="confirmDelete()" x-bind:disabled="deleteSaving">
                    <span x-show="!deleteSaving">{{ __('programStudi.delete') }}</span>
                    <span x-show="deleteSaving" style="display: none;">{{ __('programStudi.form.saving') }}</span>
                </x-ui.button>
            </div>
        </div>
    </div>
</div>
