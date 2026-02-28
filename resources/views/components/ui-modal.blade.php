@props([
    'id',
    'title' => '',
])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4" aria-hidden="true">
    <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl dark:bg-slate-900">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $title }}</h3>
            <button type="button" class="rounded-full p-1 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" data-modal-close>
                <span class="sr-only">Close</span>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="px-5 py-4">
            {{ $slot }}
        </div>
    </div>
</div>
