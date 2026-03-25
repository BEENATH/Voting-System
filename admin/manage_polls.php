<?php
require_once '../config/db.php';

// 1. Security Gate
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

generate_csrf_token(); // Refresh CSRF exclusively for form interactions here

// Optimized Query: Joining poll stats natively for faster rendering
$query = "
    SELECT p.*, 
    (SELECT COUNT(*) FROM votes v WHERE v.poll_id = p.id) as total_votes,
    (p.deadline < NOW()) as is_expired
    FROM polls p
    ORDER BY p.id DESC
";
$polls = $conn->query($query);

$page_title = 'Archive Core | Admin Hub';
require_once '../includes/header.php';
?>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-[90rem] mx-auto px-6 w-full flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-[0_0_15px_rgba(34,211,238,0.1)]">
                    <i class="fa-solid fa-layer-group text-brand-500 dark:text-brand-400 text-sm"></i>
                </div>
                <div>
                    <span class="text-lg font-black tracking-tighter text-slate-900 dark:text-white uppercase hidden sm:block">Archive <span class="neon-text">Core</span></span>
                </div>
            </div>
            
            <a href="dashboard.php" class="group flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-all shadow-lg active:scale-95">
                <i class="fa-solid fa-arrow-left-long"></i> Return Base
            </a>
        </div>
    </nav>

    <main class="flex-grow max-w-[90rem] mx-auto w-full px-6 py-12 mt-20 z-10 relative">
        <div class="absolute right-0 top-0 w-[500px] h-[500px] bg-brand-500/10 rounded-full blur-[100px] pointer-events-none -z-10 animate-pulse-glow"></div>
        <div class="absolute left-0 bottom-0 w-[500px] h-[500px] bg-cyber-500/10 rounded-full blur-[100px] pointer-events-none -z-10"></div>
        
        <?php display_flash_message(); ?>

        <div class="flex flex-col md:flex-row justify-between md:items-end mb-10 gap-6 relative z-10">
            <div>
                <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">Module Registry</h2>
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-database text-slate-400 dark:text-slate-500 text-sm"></i>
                    <p class="text-slate-500 dark:text-slate-400 font-bold text-[10px] uppercase tracking-[0.2em]">Listing all configured protocols</p>
                </div>
            </div>
            
            <a href="create_poll.php" class="glow-button group flex items-center gap-2 px-6 py-3 rounded-xl bg-brand-500 text-white dark:text-slate-950 text-sm font-black shadow-xl hover:bg-brand-600 dark:hover:bg-brand-400 transition-all active:scale-95 whitespace-nowrap">
                Deploy Module <i class="fa-solid fa-plus group-hover:rotate-90 transition-transform"></i>
            </a>
        </div>

        <div class="glass-panel rounded-[2rem] border border-slate-200 dark:border-white/5 overflow-hidden relative z-10">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-white/5 bg-slate-50 dark:bg-slate-900/50">
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Protocol Designation</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status / Expiration</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Injections</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-white/5">
                        <?php while($poll = $polls->fetch_assoc()): 
                            $is_closed_db = ($poll['status'] !== 'open');
                            $is_expired_time = ($poll['is_expired'] == 1);
                            $effectively_closed = $is_closed_db || $is_expired_time;
                        ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-white/[0.02] transition-colors group">
                            <!-- Title -->
                            <td class="p-6">
                                <p class="font-bold text-slate-900 dark:text-white text-lg mb-1 group-hover:text-brand-600 dark:group-hover:text-brand-300 transition-colors">
                                    <?= htmlspecialchars($poll['title']) ?>
                                </p>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">
                                    Module ID: #<?= sprintf("%04d", $poll['id']) ?>
                                </p>
                            </td>
                            
                            <!-- Status -->
                            <td class="p-6">
                                <?php if ($effectively_closed): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 font-black text-[9px] uppercase tracking-widest mb-2">
                                        Terminated
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-600 dark:text-emerald-400 font-black text-[9px] uppercase tracking-widest mb-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span> Open
                                    </span>
                                <?php endif; ?>
                                <p class="text-xs font-bold text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                    <i class="fa-regular fa-clock text-[10px]"></i> <?= date("M d, H:i", strtotime($poll['deadline'])) ?>
                                </p>
                            </td>
                            
                            <!-- Injections -->
                            <td class="p-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/5 flex items-center justify-center">
                                        <i class="fa-solid fa-fingerprint text-brand-500 dark:text-brand-400 text-xs text-shadow-glow"></i>
                                    </div>
                                    <span class="text-xl font-black text-slate-900 dark:text-white"><?= number_format($poll['total_votes']) ?></span>
                                </div>
                            </td>
                            
                            <!-- Actions -->
                            <td class="p-6 text-right space-x-2 whitespace-nowrap">
                                <a href="view_results.php?id=<?= $poll['id'] ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-brand-500 dark:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-500/20 hover:border-brand-300 dark:hover:border-brand-500/50 transition-all shadow-sm group/btn" title="Audit Results">
                                    <i class="fa-solid fa-chart-pie group-hover/btn:scale-110 transition-transform"></i>
                                </a>
                                
                                <a href="edit_poll.php?id=<?= $poll['id'] ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-amber-500 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/20 hover:border-amber-300 dark:hover:border-amber-500/50 transition-all shadow-sm group/btn" title="Edit Parameters">
                                    <i class="fa-solid fa-pen-to-square group-hover/btn:scale-110 transition-transform"></i>
                                </a>
                                
                                <form action="delete_poll.php" method="POST" class="inline-block" onsubmit="return confirm('CRITICAL WARNING: Terminating this module will permanently erase all ledger entries. Proceed?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $poll['id'] ?>">
                                    <button type="submit" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/20 hover:border-red-300 dark:hover:border-red-500/50 transition-all shadow-sm group/btn" title="Purge Module">
                                        <i class="fa-solid fa-trash-can group-hover/btn:scale-110 transition-transform"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if($polls->num_rows === 0): ?>
                        <tr>
                            <td colspan="4" class="p-12 text-center">
                                <div class="w-16 h-16 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100 dark:border-white/5">
                                    <i class="fa-solid fa-folder-open text-slate-400 dark:text-slate-500 text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Archive Empty</h3>
                                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">No protocols have been configured yet.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

<?php require_once '../includes/footer.php'; ?>