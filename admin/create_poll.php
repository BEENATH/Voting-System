<?php
require_once '../config/db.php';

// 1. Security Gate
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// 2. Form Submission Handler
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        set_flash_message('error', 'Invalid cryptographic token. Please retry.');
    } else {
        $title = trim($_POST['title']);
        $deadline = $_POST['deadline'];
        
        // Remove empty options and properly escape remaining ones
        $options = array_filter(array_map('trim', $_POST['options']));

        if (empty($title) || empty($deadline) || count($options) < 2) {
            set_flash_message('error', 'Validation Error: Title, deadline, and at least 2 parameters are required.');
        } else {
            $conn->begin_transaction();
            try {
                // Prepared statement for Poll insertion
                $stmt = $conn->prepare("INSERT INTO polls (title, deadline) VALUES (?, ?)");
                $stmt->bind_param("ss", $title, $deadline);
                $stmt->execute();
                
                $poll_id = $conn->insert_id;
                
                // Prepared statement for Options insertion
                $opt_stmt = $conn->prepare("INSERT INTO options (poll_id, option_text) VALUES (?, ?)");
                foreach ($options as $opt) {
                    $opt_stmt->bind_param("is", $poll_id, $opt);
                    $opt_stmt->execute();
                }
                
                $conn->commit();
                set_flash_message('success', 'New consensus module deployed successfully.');
                header("Location: manage_polls.php");
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                set_flash_message('error', 'System Error: Failed to establish protocol.');
            }
        }
    }
}

generate_csrf_token();
$page_title = 'Deploy Module | Admin Hub';
require_once '../includes/header.php';
?>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-[90rem] mx-auto px-6 w-full flex justify-between items-center">
            <a href="manage_polls.php" class="flex items-center gap-4 group">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-[0_0_15px_rgba(168,85,247,0.1)] group-hover:border-cyber-300 dark:group-hover:border-cyber-500/50 transition-colors">
                    <i class="fa-solid fa-layer-group text-cyber-500 dark:text-cyber-400 text-sm"></i>
                </div>
                <div>
                    <span class="text-lg font-black tracking-tighter text-slate-900 dark:text-white uppercase hidden sm:block">Archive <span class="neon-text-alt">Core</span></span>
                </div>
            </a>
            
            <a href="dashboard.php" class="group flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-all shadow-lg active:scale-95">
                <i class="fa-solid fa-arrow-left-long"></i> Return Base
            </a>
        </div>
    </nav>

    <main class="flex-grow max-w-4xl mx-auto w-full px-6 py-12 mt-20 z-10 relative">
        <div class="absolute right-0 top-0 w-[500px] h-[500px] bg-cyber-500/10 rounded-full blur-[100px] pointer-events-none -z-10 animate-pulse-glow"></div>
        
        <?php display_flash_message(); ?>

        <div class="mb-10 text-center relative z-10">
            <div class="w-20 h-20 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-200 dark:border-white/10 mx-auto mb-6 shadow-[0_0_30px_rgba(168,85,247,0.15)]">
                <i class="fa-solid fa-square-plus text-cyber-500 dark:text-cyber-400 text-3xl"></i>
            </div>
            <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">Deploy New Protocol</h2>
            <div class="flex items-center justify-center gap-3">
                <i class="fa-solid fa-code text-slate-400 dark:text-slate-500 text-sm"></i>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-[10px] uppercase tracking-[0.2em]">Configuring cryptographic node structures</p>
            </div>
        </div>

        <form action="" method="POST" class="glass-panel rounded-[2rem] p-8 md:p-12 border border-slate-200 dark:border-white/5 relative z-10 shadow-2xl">
            <?= csrf_field() ?>
            <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-cyber-50 dark:from-cyber-500/10 to-transparent pointer-events-none rounded-tr-[2rem]"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 relative z-10">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 flex items-center gap-2">
                        <i class="fa-solid fa-heading text-cyber-500 dark:text-cyber-400"></i> Protocol Designation
                    </label>
                    <input type="text" name="title" required placeholder="e.g. Student Council Delegate '26" 
                        class="w-full px-6 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white font-bold text-lg focus:border-cyber-400 focus:ring-1 focus:ring-cyber-400 transition-all shadow-inner placeholder-slate-400 dark:placeholder-slate-600">
                </div>

                <!-- Deadline -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2 flex items-center gap-2">
                        <i class="fa-solid fa-stopwatch text-cyber-500 dark:text-cyber-400"></i> Termination Timestamp
                    </label>
                    <input type="datetime-local" name="deadline" required 
                        class="w-full px-6 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white font-bold focus:border-cyber-400 focus:ring-1 focus:ring-cyber-400 transition-all shadow-inner [color-scheme:light] dark:[color-scheme:dark]">
                </div>
            </div>

            <!-- Options Logic -->
            <div class="mb-10 relative z-10 p-6 rounded-2xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-white/5">
                <div class="flex justify-between items-center mb-6">
                    <label class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                        <i class="fa-solid fa-list-ul text-cyber-500 dark:text-cyber-400"></i> Module Parameters
                    </label>
                    <button type="button" onclick="addOption()" class="px-4 py-2 rounded-xl bg-cyber-50 dark:bg-cyber-500/10 text-cyber-600 dark:text-cyber-400 text-xs font-bold border border-cyber-200 dark:border-cyber-500/30 hover:bg-cyber-100 dark:hover:bg-cyber-500/20 transition-colors">
                        <i class="fa-solid fa-plus mr-1"></i> Add Parameter
                    </button>
                </div>
                
                <div id="options_container" class="space-y-4">
                    <div class="flex items-center gap-3 relative group">
                        <div class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 flex items-center justify-center font-black text-slate-400 dark:text-slate-500 text-xs border border-slate-200 dark:border-white/5 shrink-0">1</div>
                        <input type="text" name="options[]" required placeholder="Parameter definition..." 
                            class="w-full px-5 py-3 rounded-xl bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white focus:border-cyber-400 transition-all font-medium">
                    </div>
                    
                    <div class="flex items-center gap-3 relative group">
                        <div class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 flex items-center justify-center font-black text-slate-400 dark:text-slate-500 text-xs border border-slate-200 dark:border-white/5 shrink-0">2</div>
                        <input type="text" name="options[]" required placeholder="Parameter definition..." 
                            class="w-full px-5 py-3 rounded-xl bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white focus:border-cyber-400 transition-all font-medium">
                        <button type="button" onclick="removeOption(this)" class="text-slate-400 dark:text-slate-600 hover:text-red-500 dark:hover:text-red-400 transition-colors w-8 text-center"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                </div>
            </div>

            <button type="submit" class="glow-button w-full bg-cyber-500 text-white dark:text-slate-950 font-black py-4 rounded-xl hover:bg-cyber-600 dark:hover:bg-cyber-400 shadow-xl shadow-cyber-500/20 transition-all active:scale-95 flex items-center justify-center gap-3 text-lg relative z-10">
                Initialize Protocol <i class="fa-solid fa-satellite-dish text-sm"></i>
            </button>
        </form>
    </main>

    <script>
        let optCount = 2;
        function addOption() {
            optCount++;
            let container = document.getElementById("options_container");
            let div = document.createElement("div");
            div.className = "flex items-center gap-3 relative group animate-[pulse-glow_0.3s_ease-out_1]";
            div.innerHTML = `
                <div class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 flex items-center justify-center font-black text-slate-400 dark:text-slate-500 text-xs border border-slate-200 dark:border-white/5 shrink-0">${optCount}</div>
                <input type="text" name="options[]" required placeholder="Parameter definition..." 
                    class="w-full px-5 py-3 rounded-xl bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white focus:border-cyber-400 transition-all font-medium">
                <button type="button" onclick="removeOption(this)" class="text-slate-400 dark:text-slate-600 hover:text-red-500 dark:hover:text-red-400 transition-colors w-8 text-center"><i class="fa-solid fa-xmark"></i></button>
            `;
            container.appendChild(div);
            updateNumbers();
        }
        function removeOption(btn) {
            btn.parentElement.remove();
            updateNumbers();
        }
        function updateNumbers() {
            let container = document.getElementById("options_container");
            let rows = container.children;
            optCount = rows.length;
            for(let i=0; i<rows.length; i++) {
                rows[i].querySelector('div').innerText = i+1;
            }
        }
    </script>

<?php require_once '../includes/footer.php'; ?>