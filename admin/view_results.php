<?php
require_once '../config/db.php';

// 1. Security Gate
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$poll_id = intval($_GET['id']);

// Fetch Poll Information safely
$poll_stmt = $conn->prepare("SELECT * FROM polls WHERE id = ?");
$poll_stmt->bind_param("i", $poll_id);
$poll_stmt->execute();
$poll = $poll_stmt->get_result()->fetch_assoc();

if (!$poll) {
    die("Poll not found.");
}

// Ensure total votes handles zero division
$total_votes_query = $conn->prepare("SELECT COUNT(*) as total FROM votes WHERE poll_id = ?");
$total_votes_query->bind_param("i", $poll_id);
$total_votes_query->execute();
$total_votes = $total_votes_query->get_result()->fetch_assoc()['total'];

// Fetch detailed option statistics
$stats_query = $conn->prepare("
    SELECT o.option_text, COUNT(v.id) as vote_count 
    FROM options o
    LEFT JOIN votes v ON o.id = v.option_id AND v.poll_id = ?
    WHERE o.poll_id = ?
    GROUP BY o.id
    ORDER BY vote_count DESC
");
$stats_query->bind_param("ii", $poll_id, $poll_id);
$stats_query->execute();
$results = $stats_query->get_result();

$labels = [];
$data = [];
$table_data = [];

while ($row = $results->fetch_assoc()) {
    $labels[] = htmlspecialchars($row['option_text']);
    $data[] = $row['vote_count'];
    
    $percentage = ($total_votes > 0) ? round(($row['vote_count'] / $total_votes) * 100, 1) : 0;
    
    $table_data[] = [
        'text' => htmlspecialchars($row['option_text']),
        'count' => $row['vote_count'],
        'percentage' => $percentage
    ];
}

$page_title = 'Metrics Decryption | Admin Hub';
require_once '../includes/header.php';
?>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-[90rem] mx-auto px-6 w-full flex justify-between items-center">
            <a href="manage_polls.php" class="flex items-center gap-4 group">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-[0_0_15px_rgba(34,211,238,0.1)] group-hover:border-emerald-300 dark:group-hover:border-emerald-500/50 transition-colors">
                    <i class="fa-solid fa-layer-group text-emerald-500 dark:text-emerald-400 text-sm"></i>
                </div>
                <div>
                    <span class="text-lg font-black tracking-tighter text-slate-900 dark:text-white uppercase hidden sm:block">Archive <span class="text-emerald-600 dark:text-emerald-400">Core</span></span>
                </div>
            </a>
            
            <a href="manage_polls.php" class="group flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-all shadow-lg active:scale-95">
                <i class="fa-solid fa-arrow-left-long"></i> Ledger Return
            </a>
        </div>
    </nav>

    <main class="flex-grow max-w-[90rem] mx-auto w-full px-6 py-12 mt-20 z-10 relative">
        <div class="absolute right-0 top-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[100px] pointer-events-none -z-10"></div>
        <div class="absolute left-0 bottom-0 w-[500px] h-[500px] bg-cyber-500/10 rounded-full blur-[100px] pointer-events-none -z-10"></div>
        
        <div class="flex flex-col md:flex-row justify-between md:items-end mb-12 gap-6 relative z-10">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 mb-6 shadow-[0_0_15px_rgba(16,185,129,0.1)]">
                    <span class="text-[10px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-chart-line"></i> Cryptographic Consensus Audit
                    </span>
                </div>
                <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter mb-4 leading-tight">
                    <?= htmlspecialchars($poll['title']) ?>
                </h2>
                <div class="flex gap-6 mt-4">
                    <div class="flex items-center gap-3 bg-white dark:bg-slate-900/50 px-4 py-2 rounded-xl border border-slate-200 dark:border-white/5">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-500/20 flex items-center justify-center">
                            <i class="fa-solid fa-fingerprint text-emerald-600 dark:text-emerald-400 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[9px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-widest">Validated Entries</p>
                            <p class="text-lg font-black text-slate-900 dark:text-white leading-none"><?= number_format($total_votes) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center gap-3 print:hidden">
                <button onclick="window.print()" class="glow-button group flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 dark:bg-white border border-slate-700 dark:border-slate-200 text-white dark:text-slate-900 text-sm font-bold shadow-xl hover:bg-slate-800 dark:hover:bg-slate-100 transition-all active:scale-95">
                    <i class="fa-solid fa-print text-brand-400 dark:text-brand-500"></i> Generate Audit Report
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 relative z-10">
            <!-- Graphical Visualization -->
            <div class="glass-panel rounded-[2rem] p-8 md:p-12 border border-slate-200 dark:border-white/5 relative overflow-hidden flex flex-col items-center justify-center">
                <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-brand-50 dark:from-brand-500/10 to-transparent pointer-events-none"></div>
                
                <?php if ($total_votes > 0): ?>
                    <div class="w-full max-w-sm aspect-square relative z-10">
                        <canvas id="resultsChart"></canvas>
                    </div>
                <?php else: ?>
                    <div class="text-center py-20 relative z-10">
                        <div class="w-20 h-20 bg-slate-50 dark:bg-slate-900/80 rounded-3xl flex items-center justify-center border border-slate-200 dark:border-white/10 mx-auto mb-6 shadow-inset">
                            <i class="fa-solid fa-ghost text-slate-400 dark:text-slate-600 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-slate-300 mb-2">Null Data</h3>
                        <p class="text-slate-500 text-sm font-medium">No cryptographic entries have been logged for this module yet.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tabular Breakdown -->
            <div class="glass-panel rounded-[2rem] border border-slate-200 dark:border-white/5 overflow-hidden flex flex-col relative z-10">
                <div class="p-8 border-b border-slate-200 dark:border-white/5 bg-slate-50/50 dark:bg-slate-900/30">
                    <h3 class="font-black text-xl text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                        <i class="fa-solid fa-list-check text-brand-500 dark:text-brand-400"></i> Ledger Breakdown
                    </h3>
                </div>
                
                <div class="p-8 flex-grow">
                    <?php if ($total_votes > 0): ?>
                        <div class="space-y-6">
                            <?php foreach ($table_data as $index => $row): 
                                $colors = ['from-brand-500 to-brand-400', 'from-cyber-600 to-cyber-400', 'from-emerald-500 to-emerald-400', 'from-amber-600 to-amber-400'];
                                $bgColor = $colors[$index % count($colors)];
                            ?>
                                <div>
                                    <div class="flex justify-between items-end mb-3">
                                        <div class="flex justify-start gap-4 items-center w-full">
                                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 flex items-center justify-center border border-slate-200 dark:border-white/5 font-black text-slate-500 dark:text-slate-400 text-xs">
                                                #<?= $index + 1 ?>
                                            </div>
                                            <span class="font-bold text-slate-900 dark:text-white text-lg flex-1"><?= $row['text'] ?></span>
                                        </div>
                                        <div class="text-right pl-4">
                                            <span class="text-2xl font-black text-slate-900 dark:text-white"><?= $row['percentage'] ?>%</span>
                                            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest"><?= number_format($row['count']) ?> Entries</p>
                                        </div>
                                    </div>
                                    
                                    <div class="w-full bg-slate-200 dark:bg-slate-800 h-3 rounded-full overflow-hidden border border-slate-100 dark:border-white/5">
                                        <div class="bg-gradient-to-r <?= $bgColor ?> h-full rounded-full relative transition-all duration-1000 ease-out" 
                                             style="width: 0%" data-width="<?= $row['percentage'] ?>%">
                                            <div class="absolute inset-0 bg-white/20 w-1/2 blur-[2px]"></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="h-full flex items-center justify-center text-slate-500 dark:text-slate-400 text-center font-bold">
                            Awaiting ledger entries.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php if ($total_votes > 0): ?>
    <script>
        // Animate Progress Bars
        setTimeout(() => {
            document.querySelectorAll('[data-width]').forEach(el => {
                el.style.width = el.getAttribute('data-width');
            });
        }, 300);

        // Render Chart
        const ctx = document.getElementById('resultsChart').getContext('2d');
        
        // Use a middle-ground slate color for typography so it works on light and dark mode automatically
        Chart.defaults.color = '#64748b';
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.font.weight = 'bold';

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    data: <?= json_encode($data) ?>,
                    backgroundColor: [
                        '#06b6d4', // Brand Cyan (500)
                        '#a855f7', // Cyber Purple
                        '#10b981', // Emerald
                        '#f59e0b', // Amber
                        '#ef4444', // Red
                        '#3b82f6'  // Blue
                    ],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        padding: 15,
                        cornerRadius: 12,
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) { label += ': '; }
                                if (context.parsed !== null) {
                                    label += context.parsed + ' validated entries';
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    </script>
    <?php endif; ?>

<?php require_once '../includes/footer.php'; ?>