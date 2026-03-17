<footer class="mt-20 border-t border-slate-100 bg-white/50 py-10 backdrop-blur-sm">
    <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
        <div class="flex items-center gap-2">
            <div class="flex items-baseline tracking-tighter opacity-80">
                <span class="text-xl font-black text-brand-deep">OBB</span>
                <span class="text-xl font-light text-brand-vibrant">Tech</span>
            </div>
        </div>

        <div class="text-center md:text-left">
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">
                &copy; {{ date('Y') }} {{ $settings->site_name ?? config('app.name') }} Infrastructure. All rights
                reserved.
            </p>
        </div>

        <div class="flex gap-6">

        </div>
    </div>
</footer>
