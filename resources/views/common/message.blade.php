@if (Session::has('success'))
    <div class="flex items-center p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-800 shadow-sm" role="alert">
        <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-600">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
        </div>
        <div class="ml-3 font-medium text-sm">
            {{ Session::get('success') }}
        </div>
    </div>
@endif

@if (Session::has('error'))
    <div class="flex items-center p-4 rounded-2xl bg-red-50 border border-red-100 text-red-800 shadow-sm" role="alert">
        <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-red-100 text-red-600">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
        </div>
        <div class="ml-3 font-medium text-sm">
            {{ Session::get('error') }}
        </div>
    </div>
@endif
