<div id="teeth-loader" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white/85 backdrop-blur-sm transition-opacity duration-300">
    <div class="flex flex-col items-center gap-3">
        <svg class="h-14 w-14 animate-bounce text-[#1674C8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M7 3C4.5 3 3 5 3 7.5c0 2.2.9 3.5 1.6 5.2.7 1.7.9 4.3 1.6 6.3.4 1.1 1.2 1.5 2 1.5 1.3 0 1.6-1.9 2.4-1.9s1.1 1.9 2.4 1.9c.8 0 1.6-.4 2-1.5.7-2 .9-4.6 1.6-6.3C19.1 11 21 9.7 21 7.5 21 5 19.5 3 17 3c-1.6 0-2.6.9-5 .9S8.6 3 7 3z"/>
        </svg>
        <p class="text-[11px] font-mono font-semibold uppercase tracking-wider text-slate-500">Loading</p>
    </div>
</div>

<script>
    (function () {
        const loader = document.getElementById('teeth-loader');
        if (!loader) return;

        const show = () => loader.classList.remove('opacity-0', 'pointer-events-none');
        const hide = () => loader.classList.add('opacity-0', 'pointer-events-none');

        window.addEventListener('load', hide);
        window.addEventListener('pageshow', hide);

        document.addEventListener('submit', (e) => {
            if (!e.defaultPrevented) show();
        });

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link || e.defaultPrevented || link.target === '_blank' || link.hasAttribute('download')) return;
            if (link.origin !== location.origin || link.hash) return;
            show();
        });
    })();
</script>
