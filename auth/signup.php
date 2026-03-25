<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        set_flash_message('error', 'Invalid security token. Please try again.');
    } else {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $role = 'student'; // Hardcoded secure role assignment
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            set_flash_message('error', 'Passwords do not match.');
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                set_flash_message('error', 'Email is already registered.');
            } else {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $insert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $insert->bind_param("ssss", $name, $email, $hashed_password, $role);

                if ($insert->execute()) {
                    set_flash_message('success', 'Registration successful! You can now authenticate.');
                    header("Location: login.php");
                    exit();
                } else {
                    set_flash_message('error', 'System Error: Could not register identity.');
                }
            }
        }
    }
}

generate_csrf_token();
$page_title = 'Create Identity | VoteSphere';
require_once '../includes/header.php';
?>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-7xl mx-auto px-6 w-full flex justify-between items-center">
            <a href="../index.php" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/10 group-hover:border-cyan-500/50 transition-all duration-300">
                    <i class="fa-solid fa-arrow-left text-brand-500 dark:text-brand-400 text-sm group-hover:-translate-x-1 transition-transform"></i>
                </div>
                <span class="text-sm font-bold tracking-tight text-slate-900 dark:text-white uppercase sm:inline hidden">Go Back</span>
            </a>
            <span class="text-[10px] font-black tracking-[0.3em] text-slate-500 uppercase">Identity Provisioning</span>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-6 mt-20 z-10 py-12">
        <div class="max-w-xl w-full glass-panel rounded-[2.5rem] p-10 relative overflow-hidden group border border-slate-200 dark:border-white/10 shadow-2xl">
            
            <div class="absolute -top-32 -right-32 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl group-hover:bg-cyan-500/20 transition-colors duration-1000"></div>

            <div class="text-center mb-10 relative z-10">
                <div class="w-16 h-16 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-200 dark:border-white/10 mx-auto mb-6 shadow-[0_0_30px_rgba(168,85,247,0.15)]">
                    <i class="fa-solid fa-user-astronaut text-cyber-500 dark:text-cyber-400 text-3xl"></i>
                </div>
                <h2 class="text-3xl font-black tracking-tighter text-slate-900 dark:text-white">Initialize Identity</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium text-sm">Create your encrypted voting node access.</p>
            </div>

            <?php display_flash_message(); ?>

            <form action="" method="POST" class="space-y-6 relative z-10">
                <?= csrf_field() ?>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Full Identity</label>
                        <div class="relative">
                            <i class="fa-solid fa-id-badge absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm"></i>
                            <input type="text" name="name" required 
                                class="w-full pl-12 pr-5 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white input-glow transition-all"
                                placeholder="John Doe">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Registered Email</label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm"></i>
                            <input type="email" name="email" required 
                                class="w-full pl-12 pr-5 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white input-glow transition-all"
                                placeholder="john@domain.edu">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Access Key (Password)</label>
                    <div class="relative">
                        <i class="fa-solid fa-key absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm"></i>
                        <input type="password" name="password" required 
                            class="w-full pl-12 pr-5 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white input-glow transition-all"
                            placeholder="••••••••••••">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Confirm Key</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm"></i>
                        <input type="password" name="confirm_password" required 
                            class="w-full pl-12 pr-5 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white input-glow transition-all"
                            placeholder="••••••••••••">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="glow-button w-full bg-cyber-500 text-slate-950 font-black text-lg py-4 rounded-2xl hover:bg-cyber-400 transition-all active:scale-95 flex items-center justify-center gap-3">
                        Deploy Identity <i class="fa-solid fa-paper-plane text-sm"></i>
                    </button>
                </div>
                
                <p class="text-[10px] text-center text-slate-500 font-bold uppercase tracking-widest mt-4">
                    <i class="fa-solid fa-shield-halved mr-1 text-slate-400"></i> Keys are cryptographically hashed
                </p>
            </form>

            <div class="mt-8 text-center relative z-10 pt-4 border-t border-slate-200 dark:border-white/5">
                <a href="login.php" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                    Already registered? <span class="text-cyber-500 dark:text-cyber-400">Authenticate Node</span>
                </a>
            </div>
        </div>
    </main>

<?php require_once '../includes/footer.php'; ?>