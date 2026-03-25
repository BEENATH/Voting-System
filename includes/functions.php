<?php
// includes/functions.php

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . generate_csrf_token() . '">';
}

function set_flash_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type, // 'error', 'success'
        'text' => $message
    ];
}

function display_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        $type = $flash['type'];
        $text = htmlspecialchars($flash['text']);
        
        $borderColor = ($type == 'error') ? 'border-red-500/50' : 'border-emerald-500/50';
        $textColor = ($type == 'error') ? 'text-red-400' : 'text-emerald-400';
        $icon = ($type == 'error') ? 'fa-triangle-exclamation' : 'fa-check-circle';
        $shadow = ($type == 'error') ? 'shadow-[0_0_15px_rgba(239,68,68,0.1)]' : 'shadow-[0_0_15px_rgba(16,185,129,0.1)]';

        echo "<div class='bg-slate-900/80 backdrop-blur-md {$borderColor} border-l-4 border-y border-r rounded-r-xl p-4 flex items-center gap-4 text-sm font-bold mb-6 {$shadow} animate-in fade-in slide-in-from-top-2 duration-300 relative overflow-hidden'>";
        echo "<div class='absolute top-0 bottom-0 left-0 w-8 bg-gradient-to-r " . (($type == 'error') ? 'from-red-500/10' : 'from-emerald-500/10') . " to-transparent pointer-events-none'></div>";
        echo "<i class='fa-solid {$icon} {$textColor} text-lg relative z-10'></i>";
        echo "<span class='text-slate-200 relative z-10'>{$text}</span>";
        echo "</div>";

        unset($_SESSION['flash_message']);
    }
}
?>
