@php
    $steps = [
        ['title' => __('calon.stepPersonal'), 'desc' => __('calon.stepPersonalDesc'), 'active' => true],
        ['title' => __('calon.stepProgram'), 'desc' => __('calon.stepProgramDesc'), 'active' => false],
        ['title' => __('calon.stepPayment'), 'desc' => __('calon.stepPaymentDesc'), 'active' => false],
        ['title' => __('calon.stepDocuments'), 'desc' => __('calon.stepDocumentsDesc'), 'active' => false],
        ['title' => __('calon.stepExam'), 'desc' => __('calon.stepExamDesc'), 'active' => false],
        ['title' => __('calon.stepInterview'), 'desc' => __('calon.stepInterviewDesc'), 'active' => false],
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs sm:p-6 dark:border-gray-800 dark:bg-white/3">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ __('calon.flowTitle') }}</h3>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">{{ __('calon.flowSubtitle') }}</p>
        </div>
        <x-ui.badge variant="light" color="success" size="sm" class="rounded-full">{{ __('calon.flowBadge') }}</x-ui.badge>
    </div>

    <h4 class="mt-6 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('calon.flowHistory') }}</h4>

    <ol class="relative mt-5 flex">
        <span class="absolute start-[8.33%] end-[8.33%] top-[5px] h-px bg-gray-200 dark:bg-gray-700" aria-hidden="true"></span>
        <span class="absolute start-[8.33%] top-[5px] h-px w-[8.33%] bg-brand-500" aria-hidden="true"></span>
        @foreach ($steps as $step)
            <li class="relative flex-1 px-1 text-center">
                <span class="relative z-10 mx-auto block size-[11px] rounded-full {{ $step['active'] ? 'bg-brand-500 ring-4 ring-brand-100 dark:ring-brand-500/20' : 'bg-gray-300 dark:bg-gray-600' }}"></span>
                <p class="mt-2.5 text-xs font-semibold text-gray-800 dark:text-white/90">{{ $step['title'] }}</p>
                <p class="mt-1 text-[11px] leading-snug text-gray-400 dark:text-gray-500">{{ $step['desc'] }}</p>
            </li>
        @endforeach
    </ol>

    <div class="mt-6 rounded-xl border border-gray-200 p-5 dark:border-gray-800">
        <h4 class="text-sm font-semibold text-gray-900 dark:text-white/90">{{ __('calon.stepPersonal') }}</h4>
        <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">{{ __('calon.personalDataText') }}</p>
        <x-ui.button size="sm" class="mt-4 rounded-lg bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-200" @click="biodataOpen = true">
            {{ __('calon.completeData') }}
        </x-ui.button>
    </div>
</div>
