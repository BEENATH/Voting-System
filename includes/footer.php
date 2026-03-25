<?php // includes/footer.php ?>
    </main>

    <!-- Global Theme Toggler -->
    <button onclick="toggleTheme()" class="fixed bottom-6 right-6 z-50 w-12 h-12 flex items-center justify-center rounded-full bg-slate-900 border border-slate-700 text-white dark:bg-slate-800 dark:border-white/10 dark:text-brand-400 hover:scale-110 active:scale-95 transition-transform shadow-2xl">
        <i class="fa-solid fa-moon block dark:hidden"></i>
        <i class="fa-solid fa-sun hidden dark:block"></i>
    </button>

    <footer class="py-10 border-t border-slate-200 dark:border-white/5 text-center mt-auto relative z-10 bg-white/50 dark:bg-slate-950/50 backdrop-blur-3xl transition-colors">
        <div class="flex items-center justify-center gap-3 mb-4 opacity-50">
            <div class="h-[1px] w-12 bg-gradient-to-r from-transparent to-brand-500"></div>
            <i class="fa-solid fa-code-merge text-slate-500 text-xs"></i>
            <div class="h-[1px] w-12 bg-gradient-to-l from-transparent to-brand-500"></div>
        </div>
        <p class="text-slate-500 font-black text-[10px] uppercase tracking-[0.3em]">&copy; <?= date('Y') ?> VoteSphere Protocol.</p>
        <p class="text-slate-600 font-medium text-[10px] mt-2">Secured via cryptographic consensus algorithms.</p>
    </footer>
</body>
</html>
