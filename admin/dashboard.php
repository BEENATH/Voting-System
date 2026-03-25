<?php
require_once '../config/db.php';

// 1. Security Gate
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// 2. Data Aggregation
$dashboard_stats = [
    'students' => $conn->query("SELECT COUNT(*) as t FROM users WHERE role = 'student'")->fetch_assoc()['t'] ?? 0,
    'polls'    => $conn->query("SELECT COUNT(*) as t FROM polls")->fetch_assoc()['t'] ?? 0,
    'votes'    => $conn->query("SELECT COUNT(*) as t FROM votes")->fetch_assoc()['t'] ?? 0
];

$page_title = 'System Admin | VoteSphere';
require_once '../includes/header.php';
?>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-[90rem] mx-auto px-6 w-full flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-[0_0_15px_rgba(168,85,247,0.1)]">
                    <i class="fa-solid fa-terminal text-cyber-500 dark:text-cyber-400 text-sm"></i>
                </div>
                <div>
                    <span class="text-lg font-black tracking-tighter text-slate-900 dark:text-white uppercase hidden sm:block">Command <span class="neon-text-alt">Center</span></span>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="hidden md:block text-right">
                    <p class="text-[9px] font-black text-cyber-500 dark:text-cyber-400 uppercase tracking-widest leading-none mb-1 text-shadow-glow">Root Access</p>
                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider"><?= htmlspecialchars($_SESSION['name']) ?></p>
                </div>
                <div class="h-6 w-px bg-slate-200 dark:bg-white/10 hidden md:block"></div>
                <a href="../auth/logout.php" class="group flex items-center gap-2 px-4 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-red-50 dark:hover:bg-red-500/10 hover:border-red-200 dark:hover:border-red-500/50 hover:text-red-500 dark:hover:text-red-400 transition-all shadow-lg active:scale-95">
                    <i class="fa-solid fa-power-off text-[10px] group-hover:scale-110 transition-transform"></i> Disconnect
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-[90rem] mx-auto w-full px-6 py-10 mt-20 z-10 relative">
        <div class="absolute right-0 top-0 w-64 h-64 bg-cyber-500/10 rounded-full blur-[100px] pointer-events-none -z-10 animate-pulse-glow"></div>
        <div class="absolute left-0 bottom-0 w-64 h-64 bg-brand-500/10 rounded-full blur-[100px] pointer-events-none -z-10"></div>
        
        <?php display_flash_message(); ?>

        <header class="mb-12 relative z-10">
            <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">Metrics Overview</h2>
            <div class="flex items-center gap-3">
                <span class="flex h-2 w-2 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 dark:bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600 dark:bg-emerald-500"></span>
                </span>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-[10px] uppercase tracking-[0.2em]">System Diagnostics Normal</p>
            </div>
        </header>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12 relative z-10">
            <div class="glass-panel rounded-[2rem] p-8 border border-slate-200 dark:border-white/5 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-brand-50 dark:bg-brand-500/10 rounded-full blur-2xl group-hover:bg-brand-100 dark:group-hover:bg-brand-500/20 transition-colors pointer-events-none"></div>
                <div class="flex justify-between items-start mb-6 relative z-10">
                    <div class="w-12 h-12 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-100 dark:border-white/5">
                        <i class="fa-solid fa-users text-brand-500 dark:text-brand-400 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter mb-2 relative z-10"><?= number_format($dashboard_stats['students']) ?></h3>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-[10px] relative z-10">Total Identified Nodes</p>
            </div>

            <div class="glass-panel rounded-[2rem] p-8 border border-slate-200 dark:border-white/5 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-cyber-50 dark:bg-cyber-500/10 rounded-full blur-2xl group-hover:bg-cyber-100 dark:group-hover:bg-cyber-500/20 transition-colors pointer-events-none"></div>
                <div class="flex justify-between items-start mb-6 relative z-10">
                    <div class="w-12 h-12 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-100 dark:border-white/5">
                        <i class="fa-solid fa-network-wired text-cyber-500 dark:text-cyber-400 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter mb-2 relative z-10"><?= number_format($dashboard_stats['polls']) ?></h3>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-[10px] relative z-10">Configured Modules</p>
            </div>

            <div class="glass-panel rounded-[2rem] p-8 border border-slate-200 dark:border-white/5 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 dark:bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-100 dark:group-hover:bg-emerald-500/20 transition-colors pointer-events-none"></div>
                <div class="flex justify-between items-start mb-6 relative z-10">
                    <div class="w-12 h-12 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-100 dark:border-white/5">
                        <i class="fa-solid fa-fingerprint text-emerald-500 dark:text-emerald-400 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter mb-2 relative z-10"><?= number_format($dashboard_stats['votes']) ?></h3>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-[10px] relative z-10">Ledger Injections</p>
            </div>
        </div>

        <!-- Management Portals -->
        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tighter mb-6 relative z-10">Module Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
            <a href="manage_polls.php" class="block group">
                <div class="glass-panel rounded-[2rem] p-8 border border-slate-200 dark:border-white/5 hover:border-brand-500/30 transition-all duration-300 h-full flex items-center gap-6">
                    <div class="w-16 h-16 bg-brand-50 dark:bg-brand-500/10 rounded-2xl flex items-center justify-center text-brand-600 dark:text-brand-400 border border-brand-100 dark:border-brand-500/20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-layer-group text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-black text-slate-900 dark:text-white mb-1 group-hover:text-brand-600 dark:group-hover:text-brand-300 transition-colors">Manage Modules</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">View, edit, or terminate existing protocols and review ledger graphs.</p>
                    </div>
                </div>
            </a>
            
            <a href="create_poll.php" class="block group">
                <div class="glass-panel rounded-[2rem] p-8 border border-slate-200 dark:border-white/5 hover:border-cyber-500/30 transition-all duration-300 h-full flex items-center gap-6">
                    <div class="w-16 h-16 bg-cyber-50 dark:bg-cyber-500/10 rounded-2xl flex items-center justify-center text-cyber-600 dark:text-cyber-400 border border-cyber-100 dark:border-cyber-500/20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-square-plus text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-black text-slate-900 dark:text-white mb-1 group-hover:text-cyber-600 dark:group-hover:text-cyber-300 transition-colors">Deploy New Protocol</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Initialize a fresh voting module with secure custom parameters.</p>
                    </div>
                </div>
            </a>
        </div>
    </main>

<?php require_once '../includes/footer.php'; ?>