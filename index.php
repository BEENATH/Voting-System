<?php
require_once 'config/db.php';

// Fetching Real Counts safely
$voter_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'")->fetch_assoc()['total'] ?? 0;
$poll_count  = $conn->query("SELECT COUNT(*) as total FROM polls WHERE status = 'open'")->fetch_assoc()['total'] ?? 0;
$vote_count  = $conn->query("SELECT COUNT(*) as total FROM votes")->fetch_assoc()['total'] ?? 0;

$page_title = 'VoteSphere | The Future of Democratic Systems';
require_once 'includes/header.php';
?>

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5">
        <div class="max-w-7xl mx-auto px-6 h-24 flex justify-between items-center">
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="w-12 h-12 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-200 dark:border-white/10 group-hover:border-brand-500/50 group-hover:shadow-[0_0_20px_rgba(34,211,238,0.3)] transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-brand-500/20 to-cyber-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <i class="fa-solid fa-code-merge text-brand-500 dark:text-brand-400 text-xl relative z-10"></i>
                </div>
                <span class="text-2xl font-black tracking-tighter text-slate-900 dark:text-white">Vote<span class="neon-text">Sphere</span></span>
            </div>
            <div class="hidden md:flex items-center gap-6">
                <a href="auth/login.php" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Sign In</a>
                <a href="auth/signup.php" class="glow-button px-6 py-3 rounded-xl bg-slate-900 dark:bg-slate-900 border border-slate-700 dark:border-white/10 text-white font-bold hover:bg-slate-800 transition-all shadow-2xl active:scale-95 group flex items-center gap-2">
                    Register Now <i class="fa-solid fa-arrow-right text-brand-400 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="max-w-7xl mx-auto px-6 pt-40 pb-20 mt-10">
        
        <div class="mb-4">
            <?php display_flash_message(); ?>
        </div>

        <section class="flex flex-col lg:flex-row items-center gap-16 mb-32">
            <div class="lg:w-1/2 z-10">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel border-brand-500/30 mb-8 relative group cursor-default">
                    <div class="absolute inset-0 bg-brand-500/10 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                    </span>
                    <span class="text-xs font-bold text-brand-500 dark:text-brand-400 uppercase tracking-[0.2em]">Secure Node Online</span>
                </div>
                <h1 class="text-6xl lg:text-[5.5rem] font-[800] tracking-tighter leading-[1] mb-8 text-slate-900 dark:text-white">
                    Democratic <br> <span class="neon-text">Consensus.</span>
                </h1>
                <p class="text-xl text-slate-600 dark:text-slate-400 mb-10 leading-relaxed max-w-lg font-medium">
                    The ultra-secure, cryptographically-inspired voting protocol built for the modern campus. Immutability meets elegant design.
                </p>
            </div>

            <div class="lg:w-1/2 relative z-10 w-full animate-float">
                <!-- Decorative Holographic Card -->
                <div class="glass-panel p-8 rounded-[2rem] border-slate-200 dark:border-white/10 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-brand-500/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    
                    <div class="flex justify-between items-center mb-10 border-b border-slate-200 dark:border-white/10 pb-6">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fa-solid fa-shield-halved text-brand-500 dark:text-brand-400"></i>
                                <span class="text-xs font-bold uppercase tracking-widest text-slate-500 dark:text-slate-400">Active Election Module</span>
                            </div>
                            <h3 class="font-black text-2xl text-slate-900 dark:text-white">Faculty Representatives '26</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/5 flex items-center justify-center shadow-[0_0_15px_rgba(34,211,238,0.15)]">
                            <i class="fa-solid fa-fingerprint text-brand-500 dark:text-brand-400 text-xl"></i>
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/5 relative overflow-hidden hover:border-brand-500/30 transition-colors">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-brand-500 shadow-[0_0_10px_rgba(34,211,238,0.8)]"></div>
                            <div class="flex justify-between mb-4">
                                <span class="font-bold text-slate-900 dark:text-white text-lg">Candidate Alpha</span>
                                <span class="text-brand-500 dark:text-brand-400 font-black text-lg">68%</span>
                            </div>
                            <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-brand-400 to-brand-600 h-full w-[68%] rounded-full relative">
                                    <div class="absolute top-0 right-0 bottom-0 w-10 bg-white/20 blur-[2px]"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-white/5 hover:border-cyber-500/30 transition-colors">
                            <div class="flex justify-between mb-4">
                                <span class="font-bold text-slate-600 dark:text-slate-400 text-lg">Candidate Beta</span>
                                <span class="text-cyber-500 dark:text-cyber-400 font-black text-lg">32%</span>
                            </div>
                            <div class="w-full bg-slate-200 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-cyber-600 to-cyber-400 h-full w-[32%] rounded-full relative">
                                    <div class="absolute top-0 right-0 bottom-0 w-10 bg-white/20 blur-[2px]"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Grid -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-32 relative z-10">
            <div class="glass-panel p-8 rounded-3xl border-slate-200 dark:border-white/5 hover:border-brand-500/20 dark:hover:bg-slate-900/80 transition-all duration-500 group">
                <div class="w-14 h-14 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(34,211,238,0.2)] transition-all duration-500 border border-slate-100 dark:border-white/5">
                    <i class="fa-solid fa-users text-brand-500 dark:text-brand-400 text-xl"></i>
                </div>
                <h3 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter mb-2"><?= number_format($voter_count) ?></h3>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-xs">Verified Identities</p>
            </div>

            <div class="glass-panel p-8 rounded-3xl border-slate-200 dark:border-white/5 hover:border-cyber-500/20 dark:hover:bg-slate-900/80 transition-all duration-500 group">
                <div class="w-14 h-14 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(168,85,247,0.2)] transition-all duration-500 border border-slate-100 dark:border-white/5">
                    <i class="fa-solid fa-network-wired text-cyber-500 dark:text-cyber-400 text-xl"></i>
                </div>
                <h3 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter mb-2"><?= number_format($poll_count) ?></h3>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-xs">Active Consensus Modules</p>
            </div>

            <div class="glass-panel p-8 rounded-3xl border-slate-200 dark:border-white/5 hover:border-emerald-500/20 dark:hover:bg-slate-900/80 transition-all duration-500 group">
                <div class="w-14 h-14 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(16,185,129,0.2)] transition-all duration-500 border border-slate-100 dark:border-white/5">
                    <i class="fa-solid fa-link text-emerald-500 dark:text-emerald-400 text-xl"></i>
                </div>
                <h3 class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter mb-2"><?= number_format($vote_count) ?></h3>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-xs">Immutable Ledger Entries</p>
            </div>
        </section>

        <!-- Access Portals -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20 relative z-10">
            <a href="student/dashboard.php" class="block group">
                <div class="relative overflow-hidden glass-panel rounded-[2.5rem] p-10 hover:border-brand-500/30 transition-all duration-500 hover:shadow-[0_10px_40px_-15px_rgba(34,211,238,0.2)] h-full">
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-brand-500/10 rounded-xl flex items-center justify-center mb-6 text-brand-500 dark:text-brand-400">
                            <i class="fa-solid fa-user-astronaut text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-black mb-3 text-slate-900 dark:text-white">Voter Portal</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mb-8 max-w-xs font-medium leading-relaxed">Access your encrypted voting terminal to cast irreversible ledger entries.</p>
                        <span class="inline-flex items-center gap-2 text-brand-500 dark:text-brand-400 font-black text-sm uppercase tracking-widest">
                            Access Node <i class="fa-solid fa-arrow-right-long group-hover:translate-x-2 transition-transform"></i>
                        </span>
                    </div>
                </div>
            </a>

            <a href="admin/dashboard.php" class="block group">
                <div class="relative overflow-hidden glass-panel rounded-[2.5rem] p-10 hover:border-cyber-500/30 transition-all duration-500 hover:shadow-[0_10px_40px_-15px_rgba(168,85,247,0.2)] h-full">
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-cyber-500/10 rounded-xl flex items-center justify-center mb-6 text-cyber-500 dark:text-cyber-400">
                            <i class="fa-solid fa-terminal text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-black mb-3 text-slate-900 dark:text-white">System Admin</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mb-8 max-w-xs font-medium leading-relaxed">Enter the command center to deploy new modules and audit consensus results.</p>
                        <span class="inline-flex items-center gap-2 text-cyber-500 dark:text-cyber-400 font-black text-sm uppercase tracking-widest">
                            Root Access <i class="fa-solid fa-arrow-right-long group-hover:translate-x-2 transition-transform"></i>
                        </span>
                    </div>
                </div>
            </a>
        </section>

    </main>

<?php include_once 'includes/footer.php'; ?>