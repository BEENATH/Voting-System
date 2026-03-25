<?php
require_once '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$student_name = $_SESSION['name'];

// Fetch all polls, with logic to mark as expired depending purely on the DB
$polls = $conn->query("
    SELECT p.*, 
    (p.deadline < NOW()) as is_expired,
    (SELECT COUNT(*) FROM votes v WHERE v.poll_id = p.id AND v.user_id = $student_id) as has_voted 
    FROM polls p 
    ORDER BY p.id DESC
");

$page_title = 'Voter Terminal | VoteSphere';
require_once '../includes/header.php';
?>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-[90rem] mx-auto px-6 w-full flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-[0_0_15px_rgba(34,211,238,0.1)]">
                    <i class="fa-solid fa-user-astronaut text-brand-500 dark:text-brand-400 text-sm"></i>
                </div>
                <div>
                    <span class="text-lg font-black tracking-tighter text-slate-900 dark:text-white uppercase hidden sm:block">Voter <span class="neon-text">Terminal</span></span>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="hidden md:block text-right">
                    <p class="text-[9px] font-black text-brand-500 dark:text-brand-400 uppercase tracking-widest leading-none mb-1 text-shadow-glow">Verified Identity</p>
                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider"><?= htmlspecialchars($student_name) ?></p>
                </div>
                <div class="h-6 w-px bg-slate-200 dark:bg-white/10 hidden md:block"></div>
                <a href="../auth/logout.php" class="group flex items-center gap-2 px-4 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-red-50 dark:hover:bg-red-500/10 hover:border-red-200 dark:hover:border-red-500/50 hover:text-red-500 dark:hover:text-red-400 transition-all shadow-lg active:scale-95">
                    <i class="fa-solid fa-power-off text-[10px] group-hover:scale-110 transition-transform"></i> Disconnect
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-[90rem] mx-auto w-full px-6 py-10 mt-20 z-10 relative">
        <div class="absolute -left-10 top-0 w-64 h-64 bg-brand-500/10 rounded-full blur-[100px] pointer-events-none -z-10 animate-pulse-glow"></div>
        <div class="absolute right-0 bottom-0 w-64 h-64 bg-cyber-500/10 rounded-full blur-[100px] pointer-events-none -z-10"></div>
        
        <?php display_flash_message(); ?>

        <header class="mb-12 relative z-10">
            <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">Active Consensus Modules</h2>
            <div class="flex items-center gap-3">
                <span class="flex h-2 w-2 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 dark:bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600 dark:bg-emerald-500"></span>
                </span>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-[10px] uppercase tracking-[0.2em]">Deploying Encrypted Connection</p>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 relative z-10">
            <?php while($poll = $polls->fetch_assoc()): 
                $is_closed = ($poll['status'] !== 'open' || $poll['is_expired'] == 1);
                $has_voted = $poll['has_voted'] > 0;
            ?>
                <div class="glass-panel rounded-[2rem] p-8 relative flex flex-col justify-between overflow-hidden group hover:border-brand-500/30 transition-all duration-500 <?= $is_closed ? 'opacity-70 grayscale-[50%]' : '' ?>">
                    <?php if(!$is_closed && !$has_voted): ?>
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-brand-500/5 dark:bg-brand-500/20 rounded-full blur-3xl group-hover:bg-brand-500/10 dark:group-hover:bg-brand-500/30 transition-colors pointer-events-none"></div>
                    <?php endif; ?>
                    
                    <div>
                        <div class="flex justify-between items-start mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/5 flex items-center justify-center">
                                <?php if($has_voted): ?>
                                    <i class="fa-solid fa-fingerprint text-emerald-500 dark:text-emerald-400 text-xl"></i>
                                <?php elseif($is_closed): ?>
                                    <i class="fa-solid fa-lock text-slate-400 dark:text-slate-500 text-xl"></i>
                                <?php else: ?>
                                    <i class="fa-solid fa-bolt text-brand-500 dark:text-brand-400 text-xl group-hover:scale-110 transition-transform"></i>
                                <?php endif; ?>
                            </div>
                            
                            <?php if($has_voted): ?>
                                <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-600 dark:text-emerald-400 font-bold text-[9px] uppercase tracking-widest rounded-lg flex items-center gap-1.5"><i class="fa-solid fa-check"></i> Recorded</span>
                            <?php elseif($is_closed): ?>
                                <span class="px-3 py-1 bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 font-bold text-[9px] uppercase tracking-widest rounded-lg flex items-center gap-1.5">Terminated</span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-brand-50 dark:bg-brand-500/10 border border-brand-200 dark:border-brand-500/30 text-brand-600 dark:text-brand-400 font-bold text-[9px] uppercase tracking-widest rounded-lg flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500 dark:bg-brand-400 animate-pulse"></span> Action Required
                                </span>
                            <?php endif; ?>
                        </div>

                        <h3 class="text-2xl font-black text-slate-900 dark:text-white leading-tight mb-4 group-hover:text-brand-600 dark:group-hover:text-brand-300 transition-colors"><?= htmlspecialchars($poll['title']) ?></h3>
                        
                        <div class="flex items-center gap-2 mb-8">
                            <i class="fa-regular fa-clock text-slate-400 dark:text-slate-500 text-sm"></i>
                            <span class="text-xs font-bold text-slate-500 dark:text-slate-400">Exp: <?= date("M d, Y - H:i", strtotime($poll['deadline'])) ?></span>
                        </div>
                    </div>

                    <div class="mt-auto border-t border-slate-200 dark:border-white/5 pt-6">
                        <?php if($has_voted): ?>
                            <div class="w-full bg-slate-50 dark:bg-slate-900/50 text-emerald-600 dark:text-emerald-500 font-black text-sm uppercase tracking-widest py-4 border border-emerald-200 dark:border-emerald-500/20 rounded-xl text-center flex items-center justify-center gap-2 cursor-not-allowed">
                                <i class="fa-solid fa-shield-check"></i> Identity Processed
                            </div>
                        <?php elseif($is_closed): ?>
                            <div class="w-full bg-slate-50 dark:bg-slate-900/50 text-slate-400 dark:text-slate-500 font-black text-sm uppercase tracking-widest py-4 border border-slate-200 dark:border-slate-800 rounded-xl text-center cursor-not-allowed">
                                Module Offline
                            </div>
                        <?php else: ?>
                            <a href="vote.php?id=<?= $poll['id'] ?>" class="glow-button block w-full bg-brand-500 text-white dark:text-slate-950 font-black text-sm uppercase tracking-widest py-4 rounded-xl text-center shadow-lg hover:shadow-brand-500/25 hover:bg-brand-400 transition-all active:scale-95 group/btn">
                                Cast Vote <i class="fa-solid fa-arrow-right ml-1 group-hover/btn:translate-x-1 transition-transform"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
            
            <?php if($polls->num_rows === 0): ?>
                <div class="col-span-full py-20 text-center glass-panel rounded-[3rem] border border-slate-200 dark:border-white/5">
                    <div class="w-20 h-20 bg-white dark:bg-slate-900 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-inset border border-slate-100 dark:border-white/5">
                        <i class="fa-solid fa-satellite-dish text-slate-400 dark:text-slate-500 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">No Active Feeds</h3>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">There are currently no active consensus modules available for your node.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
<?php require_once '../includes/footer.php'; ?>