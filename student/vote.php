<?php
require_once '../config/db.php';

// 1. Security Gate
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$poll_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// 2. Fetch Poll and Validate Time via MySQL NOW()
$poll_stmt = $conn->prepare("SELECT *, (deadline < NOW()) as is_expired FROM polls WHERE id = ?");
$poll_stmt->bind_param("i", $poll_id);
$poll_stmt->execute();
$poll = $poll_stmt->get_result()->fetch_assoc();

if (!$poll) {
    die("Poll not found.");
}

// Block if status is not 'open' OR if the database says it is expired
if ($poll['status'] !== 'open' || $poll['is_expired'] == 1) {
    set_flash_message('error', 'Action Denied: This protocol has already been terminated.');
    header("Location: dashboard.php");
    exit();
}

// 3. Double-vote prevention
$check_vote = $conn->prepare("SELECT id FROM votes WHERE user_id = ? AND poll_id = ?");
$check_vote->bind_param("ii", $user_id, $poll_id);
$check_vote->execute();
if ($check_vote->get_result()->num_rows > 0) {
    set_flash_message('error', 'Identity has already registered an entry for this module.');
    header("Location: dashboard.php");
    exit();
}

// 4. Handle Vote Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        set_flash_message('error', 'Invalid cryptographic token.');
    } else {
        if ($poll['is_expired'] == 1) {
            set_flash_message('error', 'Action Denied: Protocol terminated mid-request.');
            header("Location: dashboard.php");
            exit();
        }

        if (!isset($_POST['option_id'])) {
            set_flash_message('error', 'Please select a valid parameter before transmitting.');
        } else {
            $option_id = intval($_POST['option_id']);
            
            $stmt = $conn->prepare("INSERT INTO votes (user_id, poll_id, option_id) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $user_id, $poll_id, $option_id);
            
            if ($stmt->execute()) {
                set_flash_message('success', 'Terminal entry successfully injected to the ledger.');
                header("Location: dashboard.php");
                exit();
            }
        }
    }
}

// 5. Fetch Options
$options_stmt = $conn->prepare("SELECT * FROM options WHERE poll_id = ?");
$options_stmt->bind_param("i", $poll_id);
$options_stmt->execute();
$options = $options_stmt->get_result();

generate_csrf_token();
$page_title = 'Transmit Entry | VoteSphere';
require_once '../includes/header.php';
?>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-7xl mx-auto px-6 w-full flex justify-between items-center">
            <a href="dashboard.php" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/10 group-hover:border-brand-500/50 transition-all duration-300 shadow-[0_0_15px_rgba(34,211,238,0.1)]">
                    <i class="fa-solid fa-arrow-left text-brand-500 dark:text-brand-400 text-sm group-hover:-translate-x-1 transition-transform"></i>
                </div>
                <span class="text-sm font-bold tracking-tight text-slate-900 dark:text-white uppercase sm:inline hidden">Abort Terminal</span>
            </a>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600 dark:text-emerald-400">Encrypted Relay Open</span>
            </div>
        </div>
    </nav>

    <main class="flex-grow w-full max-w-xl mx-auto px-6 py-12 mt-20 z-10 relative">
        <div class="absolute inset-0 bg-brand-500/5 rounded-full blur-[120px] pointer-events-none -z-10 animate-pulse-glow"></div>
        
        <div class="glass-panel rounded-[3rem] p-10 relative overflow-hidden group border border-slate-200 dark:border-white/10 shadow-2xl">
            <div class="absolute -top-32 -right-32 w-64 h-64 bg-brand-500/10 dark:bg-brand-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="text-center mb-10 relative z-10 pt-4">
                <div class="w-20 h-20 bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-[0_0_30px_rgba(34,211,238,0.2)]">
                    <i class="fa-solid fa-check-to-slot text-4xl text-brand-500 dark:text-brand-400"></i>
                </div>
                <h1 class="text-3xl font-black tracking-tighter text-slate-900 dark:text-white leading-tight mb-2"><?= htmlspecialchars($poll['title']) ?></h1>
                <p class="text-[10px] text-brand-600 dark:text-brand-400 uppercase tracking-widest font-black"><i class="fa-solid fa-lock mr-2"></i>Irreversible Ledger Entry</p>
            </div>

            <div class="relative z-10 -mt-2 mb-6">
                <?php display_flash_message(); ?>
            </div>

            <form action="" method="POST" class="relative z-10 w-full max-w-sm mx-auto">
                <?= csrf_field() ?>
                
                <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-6 text-center">Available Parameters</h3>
                
                <div class="space-y-4 mb-10 w-full">
                    <?php while($opt = $options->fetch_assoc()): ?>
                        <label class="block relative w-full cursor-pointer group/label">
                            <input type="radio" name="option_id" value="<?= $opt['id'] ?>" required class="peer sr-only">
                            <div class="w-full flex items-center p-5 border border-slate-200 dark:border-white/10 rounded-2xl bg-slate-50 dark:bg-slate-900/50 hover:bg-white dark:hover:bg-slate-800 transition-all duration-300 peer-checked:border-brand-500 peer-checked:bg-brand-50 dark:peer-checked:bg-brand-500/10 peer-checked:shadow-[0_0_20px_rgba(34,211,238,0.15)] flex-row justify-start gap-4 ring-1 ring-transparent peer-focus-visible:ring-brand-400">
                                
                                <div class="w-6 h-6 rounded-full border-2 border-slate-300 dark:border-slate-600 flex items-center justify-center group-hover/label:border-brand-400/50 peer-checked:border-brand-500 dark:peer-checked:border-brand-400 transition-all shadow-inner">
                                    <div class="w-3 h-3 rounded-full bg-brand-500 dark:bg-brand-400 scale-0 peer-checked:scale-100 transition-transform shadow-[0_0_10px_rgba(34,211,238,0.8)]"></div>
                                </div>
                                <span class="font-bold text-slate-800 dark:text-slate-300 peer-checked:text-slate-900 dark:peer-checked:text-white transition-colors text-lg">
                                    <?= htmlspecialchars($opt['option_text']) ?>
                                </span>
                            </div>
                        </label>
                    <?php endwhile; ?>
                </div>

                <div class="pt-4 border-t border-slate-200 dark:border-white/5">
                    <button type="submit" 
                        class="glow-button w-full bg-brand-500 text-white dark:text-slate-950 font-black py-5 rounded-[2rem] hover:bg-brand-600 dark:hover:bg-brand-400 shadow-xl shadow-brand-500/20 transition-all active:scale-95 flex items-center justify-center gap-3 text-lg">
                        TRANSMIT ENTRY
                        <i class="fa-solid fa-paper-plane text-sm"></i>
                    </button>
                    
                    <p class="text-center text-slate-500 dark:text-slate-600 text-[9px] font-black uppercase tracking-widest mt-6 pb-2">
                        <i class="fa-solid fa-shield-halved mr-1 shadow-glow text-slate-400 dark:text-inherit"></i> End-to-End Encrypted Selection
                    </p>
                </div>
            </form>
        </div>
    </main>

<?php require_once '../includes/footer.php'; ?>