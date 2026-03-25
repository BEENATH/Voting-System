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

// 2. Fetch Poll Information via Prepared Statement
$poll_stmt = $conn->prepare("SELECT * FROM polls WHERE id = ?");
$poll_stmt->bind_param("i", $poll_id);
$poll_stmt->execute();
$poll = $poll_stmt->get_result()->fetch_assoc();

if (!$poll) {
    die("Error: Poll module not found.");
}

// 3. Fetch Poll Options via Prepared Statement
$options_stmt = $conn->prepare("SELECT * FROM options WHERE poll_id = ?");
$options_stmt->bind_param("i", $poll_id);
$options_stmt->execute();
$options_result = $options_stmt->get_result();

$options = [];
while ($row = $options_result->fetch_assoc()) {
    $options[] = $row;
}

// 4. Handle Edit Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        set_flash_message('error', 'Invalid cryptographic token. Please retry.');
    } else {
        $title = trim($_POST['title']);
        $deadline = $_POST['deadline'];
        $status = $_POST['status'];

        $posted_options = [];
        $posted_new_options = [];

        if (isset($_POST['options']) && is_array($_POST['options'])) {
            foreach ($_POST['options'] as $id => $text) {
                if (trim($text) !== "") $posted_options[intval($id)] = trim($text);
            }
        }

        if (isset($_POST['new_options']) && is_array($_POST['new_options'])) {
            $posted_new_options = array_filter(array_map('trim', $_POST['new_options']));
        }

        if (empty($title) || empty($deadline)) {
            set_flash_message('error', 'Validation Error: Title and deadline cannot be empty.');
        } else {
            $conn->begin_transaction();
            try {
                // Update Poll Attributes safely
                $update_poll = $conn->prepare("UPDATE polls SET title = ?, deadline = ?, status = ? WHERE id = ?");
                $update_poll->bind_param("sssi", $title, $deadline, $status, $poll_id);
                $update_poll->execute();

                // Update Existing Options
                $update_opt = $conn->prepare("UPDATE options SET option_text = ? WHERE id = ? AND poll_id = ?");
                foreach ($posted_options as $opt_id => $opt_text) {
                    $update_opt->bind_param("sii", $opt_text, $opt_id, $poll_id);
                    $update_opt->execute();
                }

                // Insert New Options
                if (!empty($posted_new_options)) {
                    $insert_opt = $conn->prepare("INSERT INTO options (poll_id, option_text) VALUES (?, ?)");
                    foreach ($posted_new_options as $new_opt) {
                        $insert_opt->bind_param("is", $poll_id, $new_opt);
                        $insert_opt->execute();
                    }
                }

                $conn->commit();
                set_flash_message('success', 'Module parameters updated successfully.');
                header("Location: manage_polls.php");
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                set_flash_message('error', 'System Error: Transaction manually aborted due to an internal fault.');
            }
        }
    }
}

generate_csrf_token();
$page_title = 'Revise Module | Admin Hub';
require_once '../includes/header.php';
?>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-[90rem] mx-auto px-6 w-full flex justify-between items-center">
            <a href="manage_polls.php" class="flex items-center gap-4 group">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-[0_0_15px_rgba(245,158,11,0.1)] group-hover:border-amber-300 dark:group-hover:border-amber-500/50 transition-colors">
                    <i class="fa-solid fa-layer-group text-amber-500 dark:text-amber-400 text-sm"></i>
                </div>
                <div>
                    <span class="text-lg font-black tracking-tighter text-slate-900 dark:text-white uppercase hidden sm:block">Archive <span class="neon-text-alt">Core</span></span>
                </div>
            </a>
            
            <a href="manage_polls.php" class="group flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-all shadow-lg active:scale-95">
                <i class="fa-solid fa-arrow-left-long"></i> Ledger Return
            </a>
        </div>
    </nav>

    <main class="flex-grow max-w-4xl mx-auto w-full px-6 py-12 mt-20 z-10 relative">
        <div class="absolute left-0 top-0 w-[500px] h-[500px] bg-amber-500/10 rounded-full blur-[100px] pointer-events-none -z-10 animate-pulse-glow"></div>
        
        <?php display_flash_message(); ?>

        <div class="mb-10 text-center relative z-10">
            <div class="w-20 h-20 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-200 dark:border-white/10 mx-auto mb-6 shadow-[0_0_30px_rgba(245,158,11,0.15)]">
                <i class="fa-solid fa-pen-to-square text-amber-500 dark:text-amber-400 text-3xl"></i>
            </div>
            <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">Revise Module Constants</h2>
            <div class="flex items-center justify-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-slate-400 dark:text-slate-500 text-sm"></i>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-[10px] uppercase tracking-[0.2em]">Modifying live cryptographic structures</p>
            </div>
        </div>

        <form action="" method="POST" class="glass-panel rounded-[2rem] p-8 md:p-12 border border-slate-200 dark:border-white/5 relative z-10 shadow-2xl">
            <?= csrf_field() ?>
            <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-amber-50 dark:from-amber-500/10 to-transparent pointer-events-none rounded-tr-[2rem]"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 relative z-10">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 flex items-center gap-2">
                        <i class="fa-solid fa-heading text-amber-500 dark:text-amber-400"></i> Protocol Designation
                    </label>
                    <input type="text" name="title" value="<?= htmlspecialchars($poll['title']) ?>" required 
                        class="w-full px-6 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white font-bold text-lg focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-all shadow-inner">
                </div>

                <!-- Deadline -->
                <div>
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 flex items-center gap-2">
                        <i class="fa-solid fa-stopwatch text-amber-500 dark:text-amber-400"></i> Termination Timestamp
                    </label>
                    <input type="datetime-local" name="deadline" value="<?= htmlspecialchars($poll['deadline']) ?>" required 
                        class="w-full px-6 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white font-bold focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-all shadow-inner [color-scheme:light] dark:[color-scheme:dark]">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 flex items-center gap-2">
                        <i class="fa-solid fa-power-off text-amber-500 dark:text-amber-400"></i> Module State
                    </label>
                    <select name="status" class="w-full px-6 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white font-bold focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-all shadow-inner">
                        <option value="open" <?= ($poll['status'] == 'open') ? 'selected' : '' ?>>Network Open</option>
                        <option value="closed" <?= ($poll['status'] == 'closed') ? 'selected' : '' ?>>Network Closed (Terminated)</option>
                    </select>
                </div>
            </div>

            <!-- Existing Options -->
            <div class="mb-8 relative z-10 p-6 rounded-2xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-white/5">
                <div class="flex justify-between items-center mb-6">
                    <label class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                        <i class="fa-solid fa-list-ul text-amber-500 dark:text-amber-400"></i> Existing Endpoints
                    </label>
                </div>
                
                <div class="space-y-4">
                    <?php foreach ($options as $index => $opt): ?>
                    <div class="flex items-center gap-3 relative group">
                        <div class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 flex items-center justify-center font-black text-slate-400 dark:text-slate-500 text-xs border border-slate-200 dark:border-white/5 shrink-0">
                            <?= $index + 1 ?>
                        </div>
                        <input type="text" name="options[<?= $opt['id'] ?>]" value="<?= htmlspecialchars($opt['option_text']) ?>" required 
                            class="w-full px-5 py-3 rounded-xl bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white focus:border-amber-400 transition-all font-medium">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- New Options -->
            <div class="mb-10 relative z-10 p-6 rounded-2xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 shadow-inner">
                <div class="flex justify-between items-center mb-6">
                    <label class="text-[10px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-[0.2em] flex items-center gap-2">
                        <i class="fa-solid fa-plus text-emerald-500 dark:text-emerald-400"></i> Inject New Options
                    </label>
                    <button type="button" onclick="addOption()" class="px-4 py-2 rounded-xl bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-xs font-bold border border-emerald-200 dark:border-emerald-500/30 hover:bg-emerald-200 dark:hover:bg-emerald-500/30 transition-colors">
                        Add Row
                    </button>
                </div>
                
                <div id="new_options_container" class="space-y-4"></div>
            </div>

            <button type="submit" class="glow-button w-full bg-amber-500 text-white dark:text-slate-950 font-black py-4 rounded-xl hover:bg-amber-600 dark:hover:bg-amber-400 shadow-xl shadow-amber-500/20 transition-all active:scale-95 flex items-center justify-center gap-3 text-lg relative z-10">
                Execute Revisions <i class="fa-solid fa-compact-disc text-sm"></i>
            </button>
        </form>
    </main>

    <script>
        function addOption() {
            let container = document.getElementById("new_options_container");
            let div = document.createElement("div");
            div.className = "flex items-center gap-3 relative group animate-[pulse-glow_0.3s_ease-out_1]";
            div.innerHTML = `
                <div class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 flex items-center justify-center font-black text-emerald-500 dark:text-emerald-400 text-xs border border-emerald-200 dark:border-emerald-500/30 shrink-0"><i class="fa-solid fa-asterisk"></i></div>
                <input type="text" name="new_options[]" required placeholder="New parameter definition..." 
                    class="w-full px-5 py-3 rounded-xl bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white focus:border-amber-400 transition-all font-medium">
                <button type="button" onclick="removeOption(this)" class="text-slate-400 dark:text-slate-600 hover:text-red-500 dark:hover:text-red-400 transition-colors w-8 text-center"><i class="fa-solid fa-xmark"></i></button>
            `;
            container.appendChild(div);
        }
        function removeOption(btn) {
            btn.parentElement.remove();
        }
    </script>

<?php require_once '../includes/footer.php'; ?>