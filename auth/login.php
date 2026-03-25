<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        set_flash_message('error', 'Invalid security token. Please try again.');
    } else {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true); // Prevent session fixation
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../student/dashboard.php");
                }
                exit();
            } else {
                set_flash_message('error', 'Invalid credentials.');
            }
        } else {
            set_flash_message('error', 'Authentication failed.');
        }
    }
}

generate_csrf_token();
$page_title = 'Login | VoteSphere';
require_once '../includes/header.php';
?>

    <nav class="fixed top-0 w-full z-50 glass-panel border-x-0 border-t-0 border-b-slate-200 dark:border-b-white/5 h-20 flex items-center">
        <div class="max-w-7xl mx-auto px-6 w-full">
            <a href="../index.php" class="flex items-center gap-3 group w-fit">
                <div class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center border border-slate-200 dark:border-white/10 group-hover:border-brand-500/50 transition-all duration-300">
                    <i class="fa-solid fa-arrow-left text-brand-500 dark:text-brand-400 text-sm"></i>
                </div>
                <span class="text-lg font-black tracking-tight text-slate-900 dark:text-white uppercase">Go <span class="neon-text">Back</span></span>
            </a>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-6 mt-20 z-10">
        <div class="max-w-md w-full glass-panel rounded-[2.5rem] p-10 relative overflow-hidden group">
            
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-brand-500/20 via-transparent to-transparent opacity-50 group-hover:opacity-100 transition-opacity duration-700"></div>

            <div class="text-center mb-10 relative z-10">
                <div class="w-16 h-16 bg-white dark:bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-200 dark:border-white/10 mx-auto mb-6 shadow-[0_0_30px_rgba(34,211,238,0.15)]">
                    <i class="fa-solid fa-fingerprint text-brand-500 dark:text-brand-400 text-3xl"></i>
                </div>
                <h2 class="text-3xl font-black tracking-tighter text-slate-900 dark:text-white">Identity Verification</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium text-sm">Enter your secure credentials to proceed.</p>
            </div>

            <?php display_flash_message(); ?>

            <form action="" method="POST" class="space-y-6 relative z-10">
                <?= csrf_field() ?>
                
                <div>
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Registered Email</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                        <input type="email" name="email" required 
                            class="w-full pl-12 pr-5 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white input-glow transition-all"
                            placeholder="node_operator@domain.edu">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Access Key (Password)</label>
                    <div class="relative">
                        <i class="fa-solid fa-key absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                        <input type="password" name="password" required 
                            class="w-full pl-12 pr-5 py-4 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white input-glow transition-all"
                            placeholder="••••••••••••">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="glow-button w-full bg-brand-500 text-slate-950 font-black text-lg py-4 rounded-2xl hover:bg-brand-400 transition-all active:scale-95 flex items-center justify-center gap-3">
                        Authenticate <i class="fa-solid fa-unlock text-sm"></i>
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center relative z-10">
                <a href="signup.php" class="text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                    No registry found? <span class="text-brand-500 dark:text-brand-400">Initialize Identity</span>
                </a>
            </div>
        </div>
    </main>

<?php require_once '../includes/footer.php'; ?>