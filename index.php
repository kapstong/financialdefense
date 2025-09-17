<?php
require_once 'includes/auth.php';
$auth = new Auth();
$auth->requireAuth();
// Ensure UTF-8 output to avoid encoding artifacts
if (!headers_sent()) { header('Content-Type: text/html; charset=UTF-8'); }
// Normalize common mojibake across the rendered HTML without touching data
ob_start(function($html){
    // Simple direct replacements for common mis-decoded sequences
    $map = [
        'Â'    => '',
        'â€¢'  => '•',
        'â€“'  => '–',
        'â€”'  => '—',
        'â€˜'  => '‘',
        'â€™'  => '’',
        'â€œ'  => '“',
        'â€�'  => '”',
        'â€¦'  => '…',
        'â‚±'  => '₱',
        "�,�" => '₱ ',
        '�?�'  => '…'
    ];
    $html = strtr($html, $map);

    // Clean sidebar items that have a junk first <span> due to encoding
    $html = preg_replace(
        '#(<a[^>]*class=\"sidebar-item[^\"]*\"[^>]*>)(?:\s*<span>[^<]*</span>\s*)<span>([^<]*)</span>#u',
        '$1<span>$2</span>',
        $html
    );
    return $html;
});

$user = $auth->getCurrentUser();

// Get real-time dashboard data
$dashboardData = $auth->getDashboardData();
$data = $dashboardData['data'];

// Format currency values
function formatCurrency($amount) {
    return '₱' . number_format($amount, 2);
}

// Get current month name
$currentMonthName = date('F Y');
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Financial - Dashboard</title>
  <link rel="icon" type="image/png" href="logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="responsive.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

  <style>
    :root{
      --brand:#0f1c49;
      --brand-600:#0c173c;
      --brand-100:#e8ecf9;
      --ink:#000000;
      --muted:#6b7280;
      --ring:0 0 0 3px rgba(15,28,73,.15);
      --card-bg: rgba(255,255,255,.95);
      --card-border: rgba(226,232,240,.9);
    }

    /* Dark mode variables */
    html.dark {
      --ink: #e5e7eb;
      --muted: #9ca3af;
      --card-bg: rgba(17,24,39,.92);
      --card-border: rgba(71,85,105,.55);
    }

    body{ background:#fff; color:var(--ink); padding-top: 0; }
    html.dark body{ 
      background: linear-gradient(140deg, rgba(7,12,38,1) 50%, rgba(11,21,56,1) 50%);
      color: var(--ink);
    }
    .bg-soft{
      background:
        radial-gradient(70% 70% at 0% 0%, var(--brand-100) 0%, transparent 60%),
        radial-gradient(60% 60% at 100% 0%, #eef2ff 0%, transparent 55%),
        linear-gradient(#fff,#fff);
    }
    html.dark .bg-soft{
      background:
        radial-gradient(70% 60% at 8% 10%, rgba(212,175,55,.08) 0, transparent 60%),
        radial-gradient(40% 40% at 100% 0%, rgba(212,175,55,.12) 0, transparent 40%),
        linear-gradient(140deg, rgba(7,12,38,1) 50%, rgba(11,21,56,1) 50%);
    }

    .navbar { background: var(--brand); color:#fff; height: 3.5rem; }
    .navbar * { color:white !important; }

    /* Override navbar text color for profile menu to use proper theme colors */
    #profileMenu,
    #profileMenu * {
      color: var(--ink) !important;
    }

    /* Ensure profile menu has proper background */
    #profileMenu {
      background: white !important;
    }

    html.dark #profileMenu {
      background: rgba(17, 24, 39, 0.95) !important;
    }
    .nav-input{
      background: rgba(255,255,255,.18);
      border: 1px solid rgba(255,255,255,.35);
      padding: .35rem .6rem; border-radius:.6rem;
    }
    .nav-input::placeholder{ color:#f1f5f9; }

    .card{ background:var(--card-bg); border-radius:14px; border:1px solid var(--card-border); box-shadow:0 6px 18px rgba(2,6,23,.04) }
    html.dark .card{ box-shadow:0 16px 48px rgba(0,0,0,.5); }
    .btn{ display:inline-flex; align-items:center; gap:.5rem; padding:.55rem .95rem; border-radius:.65rem; font-weight:600; color:var(--ink) }
    .btn-brand{ background:var(--brand); color:#fff !important } .btn-brand:hover{ background:var(--brand-600) }
    .btn-soft{ background:var(--card-bg); border:1px solid var(--card-border); color:var(--ink) } .btn-soft:hover{ background:rgba(31,41,55,.92) }
    .top-chip{ height:3px; background:var(--brand) }

    .sidebar-transition{ transition:transform .28s ease }
    .overlay{ display:none } .overlay.active{ display:block; position:fixed; inset:0; background:rgba(0,0,0,.35); z-index:40 }

    .sidebar-item{ display:flex; align-items:center; gap:.6rem; width:100%; padding:.5rem .75rem; border-radius:.6rem; color:var(--ink); }
    .sidebar-item:hover{ background:rgba(31,41,55,.92) }
    html.dark .sidebar-item:hover{ background:rgba(31,41,55,.92); }
    .sidebar-item.active{ background:rgba(15,28,73,.06); color:var(--brand); font-weight:700 }

    .tab-pill{ padding:.4rem .8rem; border-radius:9999px; border:1px solid var(--card-border); font-weight:700; font-size:.9rem; color:var(--ink) }
    .tab-pill.active{ background:var(--brand); color:#fff; border-color:var(--brand) }

    .modal{ display:none; position:fixed; inset:0; z-index:60; }
    .modal.active{ display:flex }
    .modal-backdrop{ position:absolute; inset:0; background:rgba(0,0,0,.42) }
    .modal-panel{ position:relative; margin:auto; width:min(680px,92vw); }
    .toast-card{ background:var(--card-bg); border:1px solid var(--card-border); border-radius:.75rem; padding:.6rem .9rem; box-shadow:0 10px 30px rgba(0,0,0,.08); color:var(--ink) }
    
    /* Dark mode specific styles */
    html.dark .btn{ color:var(--ink); }
    html.dark .btn-soft{ background:var(--card-bg); border-color:var(--card-border); color:var(--ink); }
    html.dark .btn-soft:hover{ background:rgba(31,41,55,.92); }
    html.dark .toast-card{ background:var(--card-bg); border-color:var(--card-border); color:var(--ink); }
    
    /* Dark mode context bar */
    html.dark #contextBar {
      background: rgba(17,24,39,.8);
      border-color: rgba(71,85,105,.55);
    }
    
    /* Dark mode sidebar */
    
         /* Dark mode for new dashboard elements */
     html.dark .text-slate-800 { color: var(--ink); }
     html.dark .text-slate-600 { color: var(--muted); }
     html.dark .text-slate-500 { color: var(--muted); }
     html.dark .border-slate-200 { border-color: var(--border); }
     html.dark .hover\:bg-slate-50:hover { background-color: rgba(31,41,55,.92); }
     html.dark .bg-slate-50 { background-color: rgba(31,41,55,.92); }
     html.dark .border-slate-100 { border-color: var(--border); }
     html.dark #sidebar {
       background: var(--card-bg);
       border-color: var(--card-border);
     }
     
     /* Dark mode text colors */
     html.dark .text-slate-500 {
       color: var(--muted);
     }
     
         /* Enhanced Navigation Bar Styles */
    .navbar {
      background: linear-gradient(135deg, var(--brand) 0%, var(--brand-600) 100%);
      box-shadow: 0 4px 20px rgba(15, 28, 73, 0.15);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      height: 3.5rem !important;
      min-height: 3.5rem !important;
      max-height: 3.5rem !important;
    }
     
     .navbar .nav-input {
       background: rgba(255, 255, 255, 0.15);
       border: 1px solid rgba(255, 255, 255, 0.25);
       backdrop-filter: blur(10px);
       transition: all 0.3s ease;
     }
     
     .navbar .nav-input:focus {
       background: rgba(255, 255, 255, 0.25);
       border-color: rgba(255, 255, 255, 0.4);
       box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
     }
     
     .navbar .nav-input::placeholder {
       color: rgba(255, 255, 255, 0.7);
     }
     
     /* Enhanced Profile Button */
     #profileBtn {
       background: rgba(255, 255, 255, 0.1);
       border: 1px solid rgba(255, 255, 255, 0.2);
       backdrop-filter: blur(10px);
       transition: all 0.3s ease;
     }
     
     #profileBtn:hover {
       background: rgba(255, 255, 255, 0.2);
       border-color: rgba(255, 255, 255, 0.3);
       transform: translateY(-1px);
       box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
     }
     
     /* Enhanced Dark Mode Toggle */
     #headerDarkModeToggle {
       background: rgba(255, 255, 255, 0.1);
       border: 1px solid rgba(255, 255, 255, 0.2);
       backdrop-filter: blur(10px);
       transition: all 0.3s ease;
     }
     
     #headerDarkModeToggle:hover {
       background: rgba(255, 255, 255, 0.2);
       border-color: rgba(255, 255, 255, 0.3);
       transform: translateY(-1px);
     }
     
     /* Enhanced Clock Wrap */
     #clockWrap {
       background: rgba(255, 255, 255, 0.1);
       border: 1px solid rgba(255, 255, 255, 0.2);
       border-radius: 8px;
       padding: 4px 8px;
       backdrop-filter: blur(10px);
     }
     
     #liveTime {
       background: rgba(255, 255, 255, 0.15);
       border: 1px solid rgba(255, 255, 255, 0.25);
       transition: all 0.3s ease;
     }
     
     #liveTime:hover {
       background: rgba(255, 255, 255, 0.25);
       border-color: rgba(255, 255, 255, 0.35);
     }
     
     /* Enhanced Sidebar */
     #sidebar {
       background: rgba(255, 255, 255, 0.95);
       backdrop-filter: blur(20px);
       border-right: 1px solid rgba(0, 0, 0, 0.1);
       box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05);
     }
     
     .sidebar-item {
       border-radius: 12px;
       margin: 2px 8px;
       transition: all 0.3s ease;
       border: 1px solid transparent;
     }
     
     .sidebar-item:hover {
       background: rgba(15, 28, 73, 0.08);
       border-color: rgba(15, 28, 73, 0.1);
       transform: translateX(4px);
     }
     
     .sidebar-item.active {
       background: linear-gradient(135deg, rgba(15, 28, 73, 0.15) 0%, rgba(15, 28, 73, 0.1) 100%);
       border-color: rgba(15, 28, 73, 0.2);
       box-shadow: 0 2px 8px rgba(15, 28, 73, 0.1);
     }
     
     /* Dark Mode Enhanced Styles */
     html.dark .navbar {
       background: linear-gradient(135deg, rgba(15, 28, 73, 0.95) 0%, rgba(12, 23, 60, 0.95) 100%);
       border-bottom-color: rgba(255, 255, 255, 0.1);
     }
     
     html.dark #sidebar {
       background: rgba(17, 24, 39, 0.95);
       border-right-color: rgba(255, 255, 255, 0.1);
       box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
     }
     
     html.dark .sidebar-item {
       color: var(--ink);
     }
     
     html.dark .sidebar-item:hover {
       background: rgba(255, 255, 255, 0.08);
       border-color: rgba(255, 255, 255, 0.15);
     }
     
     html.dark .sidebar-item.active {
       background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.1) 100%);
       border-color: rgba(255, 255, 255, 0.2);
       color: var(--brand-100);
     }
     
     html.dark .text-slate-500 {
       color: rgba(255, 255, 255, 0.6);
     }
     
     /* Enhanced Brand Logo */
     .navbar a[href="index.php"] {
       transition: all 0.3s ease;
     }

     .navbar a[href="index.php"]:hover {
       transform: scale(1.05);
     }

     .navbar a[href="index.php"] span {
       background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%);
       -webkit-background-clip: text;
       -webkit-text-fill-color: transparent;
       background-clip: text;
       text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
     }
     
     /* Enhanced Search Input */
     .navbar .nav-input {
       font-weight: 500;
       letter-spacing: 0.025em;
     }
     
     /* Smooth Transitions for All Interactive Elements */
     .navbar button,
     .navbar input,
     .navbar a {
       transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
     }
     
               /* Enhanced Mobile Responsiveness */
    @media (max-width: 768px) {
      .navbar .nav-input {
        width: 200px;
      }
      
      #clockWrap {
        display: none;
      }
    }

    /* NOTIFICATION SYSTEM - LIGHT & DARK MODE COMPATIBLE */
    /* Force light mode styles */
    html:not(.dark) #notificationPanel {
      background: white !important;
      border-color: #e5e7eb !important;
      color: #111827 !important;
    }
    
    html:not(.dark) #notificationPanel .bg-gray-50 {
      background: #f9fafb !important;
      border-color: #e5e7eb !important;
    }
    
    html:not(.dark) #notificationPanel .text-gray-900 {
      color: #111827 !important;
    }
    
    html:not(.dark) #notificationPanel .text-gray-600 {
      color: #4b5563 !important;
    }
    
    html:not(.dark) #notificationPanel .text-gray-400 {
      color: #9ca3af !important;
    }
    
    html:not(.dark) #notificationPanel .text-gray-500 {
      color: #6b7280 !important;
    }
    
    html:not(.dark) #notificationPanel .border-gray-100 {
      border-color: #f3f4f6 !important;
    }
    
    html:not(.dark) #notificationPanel .border-gray-200 {
      border-color: #e5e7eb !important;
    }
    
    html:not(.dark) #notificationPanel .hover\:bg-gray-50:hover {
      background: #f9fafb !important;
    }
    
    html:not(.dark) #notificationPanel .text-blue-600 {
      color: #2563eb !important;
    }
    
    html:not(.dark) #notificationPanel .hover\:text-blue-800:hover {
      color: #1e40af !important;
    }
    
    html:not(.dark) #notificationPanel .text-blue-400 {
      color: #3b82f6 !important;
    }
    
    html:not(.dark) #notificationPanel .hover\:text-blue-300:hover {
      color: #2563eb !important;
    }
    
    /* Light mode base styles */
    #notificationPanel {
      background: white;
      border-color: #e5e7eb;
      color: #111827;
    }
    
    #notificationPanel .notification-header {
      background: #f9fafb;
      border-color: #e5e7eb;
    }
    
    #notificationPanel .notification-title {
      color: #111827;
    }
    
    #notificationPanel .notification-text {
      color: #6b7280;
    }
    
    #notificationPanel .notification-link {
      color: #2563eb;
    }
    
    #notificationPanel .notification-link:hover {
      color: #1d4ed8;
    }
    
    #notificationPanel .notification-item {
      border-color: #f3f4f6;
    }
    
    #notificationPanel .notification-item:hover {
      background: #f9fafb;
    }
    
    /* Dark mode overrides for notification panel */
    html.dark #notificationPanel {
      background: rgba(17,24,39,.95);
      border-color: rgba(71,85,105,.55);
      backdrop-filter: blur(20px);
      color: #e5e7eb;
    }
    
    html.dark #notificationPanel .bg-gray-50 {
      background: rgba(31,41,55,.95) !important;
      border-color: rgba(71,85,105,.55) !important;
    }
    
    html.dark #notificationPanel .text-gray-900 {
      color: #e5e7eb !important;
    }
    
    html.dark #notificationPanel .text-gray-600 {
      color: #9ca3af !important;
    }
    
    html.dark #notificationPanel .text-gray-400 {
      color: #6b7280 !important;
    }
    
    html.dark #notificationPanel .text-gray-500 {
      color: #9ca3af !important;
    }
    
    html.dark #notificationPanel .border-gray-100 {
      border-color: rgba(71,85,105,.3) !important;
    }
    
    html.dark #notificationPanel .border-gray-200 {
      border-color: rgba(71,85,105,.55) !important;
    }
    
    html.dark #notificationPanel .hover\:bg-gray-50:hover {
      background: rgba(55,65,81,.95) !important;
    }
    
    html.dark #notificationPanel .text-blue-600 {
      color: #60a5fa !important;
    }
    
    html.dark #notificationPanel .hover\:text-blue-800:hover {
      color: #93c5fd !important;
    }
    
    html.dark #notificationPanel .text-blue-400 {
      color: #60a5fa !important;
    }
    
    html.dark #notificationPanel .hover\:text-blue-300:hover {
      color: #93c5fd !important;
    }
    
    /* Dark mode for notification badge */
    html.dark #notificationBadge {
      background: #ef4444;
      color: #ffffff;
      box-shadow: 0 0 0 2px rgba(17,24,39,.95);
    }
    
    /* Dark mode for notification bell button */
    html.dark #notificationBell {
      color: #ffffff;
    }
    
    html.dark #notificationBell:hover {
      background: rgba(255,255,255,.15);
    }
    
    /* Enhanced bell hover effects */
    #notificationBell {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    #notificationBell:hover {
      transform: scale(1.1);
    }
    
    #notificationBell:active {
      transform: scale(0.95);
    }
    
    /* Glow effect when there are notifications */
    #notificationBell.has-notifications {
      box-shadow: 0 0 15px rgba(239, 68, 68, 0.6);
    }
    
    html.dark #notificationBell.has-notifications {
      box-shadow: 0 0 15px rgba(239, 68, 68, 0.8);
    }
    
    /* Dark mode for notification badge */
    html.dark #notificationBadge {
      background: #ef4444;
      color: #ffffff;
      box-shadow: 0 0 0 2px rgba(17,24,39,.95);
    }
    
    /* Dark mode for notification bell button */
    html.dark #notificationBell {
      color: #ffffff;
    }
    
    html.dark #notificationBell:hover {
      background: rgba(255,255,255,.15);
    }
    
    /* Enhanced bell hover effects */
    #notificationBell {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    #notificationBell:hover {
      transform: scale(1.1);
      background: rgba(255,255,255,.15);
    }
    
    #notificationBell:active {
      transform: scale(0.95);
    }
    
    /* Glow effect when there are notifications */
    #notificationBell.has-notifications {
      box-shadow: 0 0 15px rgba(239, 68, 68, 0.6);
    }
    
    html.dark #notificationBell.has-notifications {
      box-shadow: 0 0 15px rgba(239, 68, 68, 0.8);
    }
      
      /* Ensure proper spacing for sticky navigation */
      .sticky {
        position: sticky;
        top: 0;
      }
      
      /* Prevent content from being hidden behind sticky nav */
      main {
        position: relative;
        z-index: 10;
        margin-top: 0;
      }
      
      /* Ensure proper spacing for sticky navigation */
      .sticky {
        position: sticky;
        top: 0;
      }
      
      /* Add top margin to main content to prevent overlap */
      .mx-auto.max-w-7xl {
        margin-top: 0;
        padding-top: 0;
      }
      
             /* Ensure sidebar doesn't overlap with sticky nav */
       #sidebar {
         top: 3.5rem !important;
       }
       
      /* Fix sidebar responsiveness */
      @media (max-width: 1023px) {
        #sidebar {
          position: fixed;
          z-index: 30;
          background: white;
          box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
        }
        
        html.dark #sidebar {
          background: #1f2937;
        }
      }
       
       /* Scrollable main content area */
       main {
         scrollbar-width: thin;
         scrollbar-color: rgba(15, 28, 73, 0.3) transparent;
       }
       
       main::-webkit-scrollbar {
         width: 6px;
       }
       
       main::-webkit-scrollbar-track {
         background: transparent;
       }
       
       main::-webkit-scrollbar-thumb {
         background: rgba(15, 28, 73, 0.3);
         border-radius: 3px;
       }
       
       main::-webkit-scrollbar-thumb:hover {
         background: rgba(15, 28, 73, 0.5);
       }
       
               /* Dark mode scrollbar */
        html.dark main {
          scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
        }
        
        html.dark main::-webkit-scrollbar-thumb {
          background: rgba(255, 255, 255, 0.3);
        }
        
        html.dark main::-webkit-scrollbar-thumb:hover {
          background: rgba(255, 255, 255, 0.5);
        }
        
        /* Loading animations */
        @keyframes shimmer {
          0% { background-position: -200px 0; }
          100% { background-position: calc(200px + 100%) 0; }
        }
        
        .shimmer {
          background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
          background-size: 200px 100%;
          animation: shimmer 1.5s infinite;
        }
        
        html.dark .shimmer {
          background: linear-gradient(90deg, #374151 25%, #4b5563 50%, #374151 75%);
          background-size: 200px 100%;
        }
        
        /* Card hover effects */
        .dashboard-card {
          transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .dashboard-card:hover {
          transform: translateY(-4px);
          box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Loading screen transitions */
        #globalLoader {
          transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* KPI value animations */
        .kpi-value {
          transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

    /* Enhanced notification system styles */
    #notificationPanel {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      transform-origin: top right;
    }
    
    #notificationPanel.hidden {
      opacity: 0;
      transform: scale(0.95) translateY(-10px);
      pointer-events: none;
    }
    
    #notificationPanel:not(.hidden) {
      opacity: 1;
      transform: scale(1) translateY(0);
    }
    
    #notificationBadge {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      animation: pulse 2s infinite;
    }
    
    /* Enhanced badge animation */
    #notificationBadge:not(.hidden) {
      animation: badgeBounce 0.6s ease-out, pulse 2s infinite 0.6s;
    }
    
    @keyframes badgeBounce {
      0% { transform: scale(0) rotate(0deg); }
      50% { transform: scale(1.2) rotate(180deg); }
      100% { transform: scale(1) rotate(360deg); }
    }
    
    /* Bell shake animation when there are notifications */
    #notificationBell.has-notifications {
      animation: bellShake 0.5s ease-in-out;
    }
    
    /* Ripple effect for notification arrival */
    #notificationBell::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      transition: all 0.6s ease-out;
      pointer-events: none;
    }
    
    #notificationBell.has-notifications::after {
      width: 40px;
      height: 40px;
      opacity: 0;
    }
    
    @keyframes bellShake {
      0%, 100% { transform: rotate(0deg); }
      10%, 30%, 50%, 70%, 90% { transform: rotate(-8deg); }
      20%, 40%, 60%, 80% { transform: rotate(8deg); }
    }
    
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }
    
    /* Toast notification animations */
    .toast-card {
      animation: slideInRight 0.3s ease-out;
      transition: all 0.3s ease;
    }
    
    .toast-card:hover {
      transform: translateX(-5px);
    }
    
    @keyframes slideInRight {
      from {
        transform: translateX(100%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }
    
    /* Dark mode scrollbar for notification panel */
    html.dark #notificationList::-webkit-scrollbar {
      width: 6px;
    }
    
    html.dark #notificationList::-webkit-scrollbar-track {
      background: rgba(31,41,55,.5);
      border-radius: 3px;
    }
    
    html.dark #notificationList::-webkit-scrollbar-thumb {
      background: rgba(156,163,175,.5);
      border-radius: 3px;
    }
    
    html.dark #notificationList::-webkit-scrollbar-thumb:hover {
      background: rgba(156,163,175,.7);
    }
    
    /* Comprehensive Responsive Design - Mobile First */
    @media (max-width: 1023px) {
      .container {
        padding-left: 1rem;
        padding-right: 1rem;
      }
      
      .navbar {
        height: 4rem;
        padding: 0 1rem;
      }
      
      .nav-input {
        width: 100%;
        max-width: none;
        font-size: 0.875rem;
      }
      
      .card {
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 12px;
      }
      
      .grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
      
      .sidebar {
        width: 100%;
        transform: translateX(-100%);
        z-index: 50;
      }
      
      .sidebar.active {
        transform: translateX(0);
      }
      
      .overlay.active {
        display: block;
      }
      
      .btn {
        width: 100%;
        justify-content: center;
        padding: 0.75rem 1rem;
        min-height: 44px;
      }
      
      .tab-pill {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        min-height: 44px;
      }
      
      .chart-container {
        height: 300px;
        margin: 0 -1rem;
      }
      
      .stats-card {
        padding: 1rem;
      }
      
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin: 0 -1rem;
        padding: 0 1rem;
      }
      
      .table-responsive table {
        min-width: 600px;
      }
      
      .mobile-menu-toggle {
        display: block;
      }
      
      .desktop-only {
        display: none;
      }
      
      .mobile-only {
        display: block;
      }
      
      /* Improve main content spacing on mobile */
      main {
        padding-left: 0;
        padding-right: 0;
      }
      
      .notification-panel {
        width: calc(100vw - 2rem);
        right: 1rem;
        left: 1rem;
      }
      
      .modal-panel {
        width: calc(100vw - 2rem);
        margin: 1rem;
      }
      
      .navbar .nav-input {
        display: none;
      }
      
      .navbar .clockWrap {
        display: none;
      }
    }
    
    @media (min-width: 641px) and (max-width: 1024px) {
      .container {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
      }
      
      .grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
      }
      
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
      }
      
      .chart-container {
        height: 400px;
      }
      
      .sidebar {
        width: 240px;
      }
      
      .mobile-menu-toggle {
        display: none;
      }
      
      .desktop-only {
        display: block;
      }
      
      .mobile-only {
        display: none;
      }
      
      .navbar .nav-input {
        width: 300px;
      }
    }
    
    @media (min-width: 1025px) {
      .container {
        padding-left: 2rem;
        padding-right: 2rem;
      }
      
      .grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
      }
      
      .stats-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
      }
      
      .chart-container {
        height: 500px;
      }
      
      .sidebar {
        width: 280px;
      }
      
      .mobile-menu-toggle {
        display: none;
      }
      
      .desktop-only {
        display: block;
      }
      
      .mobile-only {
        display: none;
      }
      
      .navbar .nav-input {
        width: 400px;
      }
    }
    
    /* Mobile Navigation */
    .mobile-nav {
      display: none;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: white;
      border-top: 1px solid #e5e7eb;
      z-index: 50;
      padding: 0.5rem;
      box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
    }
    
    html.dark .mobile-nav {
      background: #1f2937;
      border-top-color: #374151;
      box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);
    }
    
    .mobile-nav.active {
      display: block;
    }
    
    .mobile-nav-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 0.5rem;
    }
    
    .mobile-nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 0.5rem;
      color: #6b7280;
      text-decoration: none;
      font-size: 0.75rem;
      transition: color 0.2s;
      border-radius: 8px;
    }
    
    .mobile-nav-item.active {
      color: var(--brand);
      background: rgba(15, 28, 73, 0.1);
    }
    
    .mobile-nav-item:hover {
      color: var(--brand);
    }
    
    html.dark .mobile-nav-item {
      color: #9ca3af;
    }
    
    html.dark .mobile-nav-item.active {
      color: #60a5fa;
      background: rgba(96, 165, 250, 0.1);
    }
    
    html.dark .mobile-nav-item:hover {
      color: #60a5fa;
    }
    
    /* Touch-friendly interactions */
    @media (hover: none) and (pointer: coarse) {
      .btn, .sidebar-item, .tab-pill {
        min-height: 44px;
      }
      
      .nav-input {
        min-height: 44px;
      }
      
      .card {
        border-radius: 12px;
      }
      
      .notification-bell {
        min-height: 44px;
        min-width: 44px;
      }
    }
    
    /* High contrast mode support */
    @media (prefers-contrast: high) {
      .card {
        border-width: 2px;
      }
      
      .btn {
        border-width: 2px;
      }
      
      .sidebar-item {
        border-width: 1px;
      }
    }
    
    /* Reduced motion support */
    @media (prefers-reduced-motion: reduce) {
      * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }
    
    /* Landscape mobile optimization */
    @media (max-width: 768px) and (orientation: landscape) {
      .navbar {
        height: 3.5rem;
      }
      
      .chart-container {
        height: 250px;
      }
      
      .mobile-nav {
        padding: 0.25rem;
      }
    }
    
    /* Large screen optimization */
    @media (min-width: 1440px) {
      .container {
        max-width: 1400px;
      }
      
      .grid {
        grid-template-columns: repeat(5, 1fr);
        gap: 2.5rem;
      }
      
      .stats-grid {
        grid-template-columns: repeat(5, 1fr);
        gap: 2.5rem;
      }
    }
    
    /* ===== COMPONENT-SPECIFIC RESPONSIVE FIXES ===== */
    
    /* Chart Container Responsive */
    .chart-container {
      position: relative;
      width: 100%;
      height: 300px;
    }
    
    @media (max-width: 640px) {
      .chart-container {
        height: 250px;
        margin: 0 -1rem;
      }
      
      .chart-container canvas {
        max-height: 250px;
      }
    }
    
    @media (min-width: 641px) and (max-width: 1024px) {
      .chart-container {
        height: 350px;
      }
    }
    
    @media (min-width: 1025px) {
      .chart-container {
        height: 400px;
      }
    }
    
    @media (min-width: 1440px) {
      .chart-container {
        height: 500px;
      }
    }
    
    /* Table Responsive Improvements */
    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      border-radius: 8px;
      border: 1px solid var(--card-border);
    }
    
    .table-responsive table {
      width: 100%;
      border-collapse: collapse;
    }
    
    .table-responsive th,
    .table-responsive td {
      padding: 0.75rem;
      text-align: left;
      border-bottom: 1px solid var(--card-border);
      white-space: nowrap;
    }
    
    .table-responsive th {
      background: #f8fafc;
      font-weight: 600;
      font-size: 0.875rem;
      color: #374151;
    }
    
    html.dark .table-responsive th {
      background: #1f2937;
      color: #d1d5db;
    }
    
    @media (max-width: 640px) {
      .table-responsive {
        margin: 0 -1rem;
        border-radius: 0;
        border-left: none;
        border-right: none;
      }
      
      .table-responsive table {
        min-width: 600px;
        font-size: 0.875rem;
      }
      
      .table-responsive th,
      .table-responsive td {
        padding: 0.5rem 0.75rem;
      }
    }
    
    /* Form Elements Responsive */
    .form-grid {
      display: grid;
      gap: 1rem;
    }
    
    .form-input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid var(--card-border);
      border-radius: 8px;
      font-size: 0.875rem;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    
    .form-input:focus {
      outline: none;
      border-color: var(--brand);
      box-shadow: 0 0 0 3px rgba(15, 28, 73, 0.1);
    }
    
    html.dark .form-input {
      background: #1f2937;
      border-color: #374151;
      color: #f9fafb;
    }
    
    html.dark .form-input:focus {
      border-color: #60a5fa;
      box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1);
    }
    
    @media (max-width: 640px) {
      .form-grid {
        grid-template-columns: 1fr;
        gap: 0.75rem;
      }
      
      .form-input {
        font-size: 16px; /* Prevents zoom on iOS */
        padding: 0.875rem;
        min-height: 44px;
      }
    }
    
    @media (min-width: 641px) and (max-width: 1024px) {
      .form-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
      }
    }
    
    @media (min-width: 1025px) {
      .form-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
      }
    }
    
    /* Quick Actions Grid Responsive */
    .quick-actions-grid {
      display: grid;
      gap: 1rem;
    }
    
    @media (max-width: 640px) {
      .quick-actions-grid {
        grid-template-columns: 1fr;
        gap: 0.75rem;
      }
      
      .quick-actions-grid button {
        padding: 1rem;
        text-align: left;
        min-height: 80px;
      }
    }
    
    @media (min-width: 641px) and (max-width: 1024px) {
      .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
      }
    }
    
    @media (min-width: 1025px) {
      .quick-actions-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
      }
    }
    
    /* KPI Grid Responsive */
    #kpiGrid {
      display: grid;
      gap: 1.25rem;
    }
    
    @media (max-width: 640px) {
      #kpiGrid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
      
      #kpiGrid .card {
        padding: 1rem;
      }
      
      #kpiGrid .text-2xl {
        font-size: 1.5rem;
      }
    }
    
    @media (min-width: 641px) and (max-width: 1024px) {
      #kpiGrid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
      }
    }
    
    @media (min-width: 1025px) {
      #kpiGrid {
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
      }
    }
    
    /* Monthly Summary Grid Responsive */
    .monthly-summary-grid {
      display: grid;
      gap: 1.25rem;
    }
    
    @media (max-width: 640px) {
      .monthly-summary-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
    }
    
    @media (min-width: 641px) and (max-width: 1024px) {
      .monthly-summary-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
      }
    }
    
    @media (min-width: 1025px) {
      .monthly-summary-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
      }
    }
    
    /* Chart and Table Layout Responsive */
    .chart-table-layout {
      display: grid;
      gap: 1.5rem;
    }
    
    @media (max-width: 640px) {
      .chart-table-layout {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
      
      .chart-table-layout .card {
        margin: 0 -1rem;
        border-radius: 0;
        border-left: none;
        border-right: none;
      }
    }
    
    @media (min-width: 641px) and (max-width: 1024px) {
      .chart-table-layout {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }
    }
    
    @media (min-width: 1025px) {
      .chart-table-layout {
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
      }
    }
    
    /* Button Responsive Improvements */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.875rem;
      text-decoration: none;
      transition: all 0.2s;
      border: none;
      cursor: pointer;
      min-height: 44px;
    }
    
    @media (max-width: 640px) {
      .btn {
        width: 100%;
        padding: 0.875rem 1rem;
        font-size: 0.875rem;
        min-height: 48px;
      }
      
      .btn-group {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
      }
    }
    
    @media (min-width: 641px) {
      .btn {
        width: auto;
      }
      
      .btn-group {
        display: flex;
        gap: 0.75rem;
      }
    }
    
    /* Search Input Responsive */
    .nav-input {
      background: rgba(255, 255, 255, 0.18);
      border: 1px solid rgba(255, 255, 255, 0.35);
      padding: 0.5rem 1rem;
      border-radius: 8px;
      color: white;
      font-size: 0.875rem;
      transition: all 0.2s;
    }
    
    .nav-input::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }
    
    .nav-input:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.25);
      border-color: rgba(255, 255, 255, 0.5);
    }
    
    @media (max-width: 640px) {
      .nav-input {
        display: none;
      }
    }
    
    @media (min-width: 641px) and (max-width: 1024px) {
      .nav-input {
        width: 250px;
        font-size: 0.875rem;
      }
    }
    
    @media (min-width: 1025px) {
      .nav-input {
        width: 350px;
        font-size: 0.875rem;
      }
    }
    
    /* Context Bar Responsive */
    #contextBar {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--card-border);
      padding: 0 1rem;
    }
    
    html.dark #contextBar {
      background: rgba(15, 23, 42, 0.9);
    }
    
    @media (max-width: 640px) {
      #contextBar {
        padding: 0 0.75rem;
      }
      
      #contextBar .mx-auto {
        padding: 0;
      }
      
      #contextTabs {
        flex-wrap: wrap;
        gap: 0.5rem;
      }
      
      .tab-pill {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
        min-height: 36px;
      }
    }
    
    /* Modal Responsive */
    .modal-panel {
      width: min(680px, 92vw);
      max-height: 90vh;
      overflow-y: auto;
    }
    
    @media (max-width: 640px) {
      .modal-panel {
        width: calc(100vw - 2rem);
        margin: 1rem;
        max-height: calc(100vh - 2rem);
      }
    }
    
    /* Toast Responsive */
    .toast-card {
      max-width: 400px;
      word-wrap: break-word;
    }
    
    @media (max-width: 640px) {
      .toast-card {
        max-width: calc(100vw - 2rem);
        margin: 0 1rem;
      }
    }
    
    /* Notification Panel Responsive */
    .notification-panel {
      width: 320px;
      max-height: 400px;
    }
    
    @media (max-width: 640px) {
      .notification-panel {
        width: calc(100vw - 2rem);
        right: 1rem;
        left: 1rem;
        max-height: calc(100vh - 8rem);
      }
    }
    
    /* Profile Menu Responsive */
    #profileMenu {
      width: 224px;
      max-height: 400px;
      overflow-y: auto;
    }
    
    @media (max-width: 640px) {
      #profileMenu {
        width: calc(100vw - 2rem);
        right: 1rem;
        max-height: calc(100vh - 8rem);
      }
    }
    
    /* Sidebar Responsive Improvements */
    .sidebar {
      transition: transform 0.3s ease;
    }
    
    @media (max-width: 768px) {
      .sidebar {
        position: fixed;
        left: 0;
        top: 3.5rem;
        width: 100%;
        height: calc(100vh - 3.5rem);
        transform: translateX(-100%);
        z-index: 30;
        background: white;
        border-right: none;
        border-bottom: 1px solid var(--card-border);
      }
      
      html.dark .sidebar {
        background: #1f2937;
        border-bottom-color: #374151;
      }
      
      .sidebar.active {
        transform: translateX(0);
      }
      
      .overlay.active {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 40;
      }
    }
    
    @media (min-width: 769px) {
      .sidebar {
        position: static;
        transform: none;
        width: 240px;
        height: auto;
      }
      
      .overlay {
        display: none !important;
      }
    }
    
    /* Mobile Navigation Responsive */
    .mobile-nav {
      display: none;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: white;
      border-top: 1px solid #e5e7eb;
      z-index: 50;
      padding: 0.5rem;
      box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
    }
    
    html.dark .mobile-nav {
      background: #1f2937;
      border-top-color: #374151;
      box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);
    }
    
    .mobile-nav.active {
      display: block;
    }
    
    .mobile-nav-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 0.5rem;
    }
    
    .mobile-nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 0.5rem;
      color: #6b7280;
      text-decoration: none;
      font-size: 0.75rem;
      transition: color 0.2s;
      border-radius: 8px;
      min-height: 60px;
      justify-content: center;
    }
    
    .mobile-nav-item.active {
      color: var(--brand);
      background: rgba(15, 28, 73, 0.1);
    }
    
    .mobile-nav-item:hover {
      color: var(--brand);
    }
    
    html.dark .mobile-nav-item {
      color: #9ca3af;
    }
    
    html.dark .mobile-nav-item.active {
      color: #60a5fa;
      background: rgba(96, 165, 250, 0.1);
    }
    
    html.dark .mobile-nav-item:hover {
      color: #60a5fa;
    }
    
    @media (max-width: 640px) {
      .mobile-nav {
        padding: 0.25rem;
      }
      
      .mobile-nav-item {
        font-size: 0.7rem;
        min-height: 56px;
        padding: 0.4rem;
      }
      
      .mobile-nav-item span:first-child {
        font-size: 1.25rem;
      }
    }
    
    @media (min-width: 641px) and (max-width: 768px) {
      .mobile-nav-item {
        font-size: 0.75rem;
        min-height: 60px;
      }
    }
    
    @media (min-width: 769px) {
      .mobile-nav {
        display: none !important;
      }
    }
    
    /* Print Styles */
    @media print {
      .navbar,
      .sidebar,
      .mobile-nav,
      .notification-panel,
      .modal,
      .toast,
      .overlay {
        display: none !important;
      }
      
      .card {
        border: 1px solid #000;
        box-shadow: none;
        break-inside: avoid;
      }
      
      .table-responsive {
        overflow: visible;
        border: none;
      }
      
      .table-responsive table {
        border-collapse: collapse;
      }
      
      .table-responsive th,
      .table-responsive td {
        border: 1px solid #000;
        padding: 0.5rem;
      }
      
      body {
        background: white !important;
        color: black !important;
      }
      
      .container {
        max-width: none;
        padding: 0;
      }
    }
    
    /* Fix for main content area to use full width */
    main {
      width: 100%;
      max-width: none;
    }
    
    #contentHost {
      width: 100%;
      max-width: none;
    }
    
    /* Ensure cards use full width */
    .card {
      width: 100%;
      max-width: none;
      margin: 0;
    }
    
    /* Fix filter grid layout */
    .filter-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      width: 100%;
    }
    
    @media (max-width: 1023px) {
      .filter-grid {
        grid-template-columns: 1fr;
      }
    }
    
    /* Ensure table uses full width */
    .table-responsive {
      width: 100%;
      max-width: none;
    }
    
    .table-responsive table {
      width: 100%;
      max-width: none;
    }
    
    /* Fix summary grid to use full width */
    .summary-grid {
      width: 100%;
      max-width: none;
    }
    
    /* Ensure all form elements use full width */
    .filter-grid select,
    .filter-grid input {
      width: 100%;
      max-width: none;
    }
    
    /* Fix button layout in filters */
    .filter-grid .flex {
      grid-column: 1 / -1;
      display: flex;
      gap: 1rem;
    }
    
    .filter-grid .flex .btn {
      flex: 1;
    }
  </style>
</head>
<body class="min-h-screen text-[15px] bg-soft">

     <!-- Enhanced Loading Screen -->
   <div id="globalLoader" class="fixed inset-0 z-[100] flex items-center justify-center bg-gradient-to-br from-slate-900/95 to-slate-800/95 backdrop-blur-sm">
     <div class="flex flex-col items-center gap-6">
       <!-- Main Spinner -->
       <div class="relative">
         <!-- Outer Ring -->
         <div class="w-20 h-20 border-4 border-slate-600/30 rounded-full animate-pulse"></div>
         <!-- Rotating Ring -->
         <div class="absolute inset-0 w-20 h-20 border-4 border-transparent border-t-blue-500 rounded-full animate-spin"></div>
         <!-- Inner Ring -->
         <div class="absolute inset-2 w-16 h-16 border-4 border-transparent border-t-indigo-400 rounded-full animate-spin" style="animation-direction: reverse; animation-duration: 1.5s;"></div>
         <!-- Center Dot -->
         <div class="absolute inset-6 w-8 h-8 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full animate-pulse"></div>
       </div>
       
       <!-- Loading Text -->
       <div class="text-center">
         <h2 class="text-2xl font-bold text-white mb-2">Loading Dashboard</h2>
         <p class="text-slate-300 text-sm">Preparing your financial overview...</p>
       </div>
       
       <!-- Progress Bar -->
       <div class="w-64 bg-slate-700 rounded-full h-2">
         <div id="loadingProgress" class="bg-gradient-to-r from-blue-500 to-indigo-500 h-2 rounded-full transition-all duration-500 ease-out" style="width: 0%"></div>
       </div>
       
       <!-- Loading Dots -->
       <div class="flex space-x-2">
         <div class="w-2 h-2 bg-blue-400 rounded-full animate-bounce" style="animation-delay: 0ms;"></div>
         <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 150ms;"></div>
         <div class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 300ms;"></div>
       </div>
     </div>
   </div>

  <div id="toast" class="fixed top-4 right-4 z-[120] hidden"></div>

  <!-- AI Assistant Component -->
  <?php include 'includes/ai-assistant.php'; ?>

  <header class="sticky top-0 z-50 border-b border-[var(--ring)] navbar backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-14 flex items-center gap-3">
             <button id="openSidebar" class="lg:hidden p-2 rounded hover:bg-white/20 transition-all duration-300 hover:scale-105" aria-label="Open menu">
         <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/></svg>
       </button>

      <a href="index.php" class="flex items-center gap-3">
        <img src="logo2.png" alt="ATIÃ‰RA" class="h-8 w-auto sm:h-10" draggable="false">
        <span class="font-extrabold tracking-wide text-lg">ATIERA</span>
      </a>

      <div class="ml-auto flex items-center gap-2">
        <!-- Desktop Search -->
        <div class="relative hidden lg:block">
          <input id="searchInput" placeholder="Search anything in your financial system…" class="nav-input text-sm w-72 outline-none" autocomplete="off"/>
          <div id="searchDropdown" class="hidden absolute top-full left-0 right-0 mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-xl z-50 max-h-96 overflow-y-auto">
            <!-- Search results will be populated here -->
          </div>
        </div>

        <!-- Mobile Search Button -->
        <button id="mobileSearchBtn" class="lg:hidden p-2 rounded hover:bg-white/20 transition-all duration-300 hover:scale-105" title="Search" aria-label="Open search">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </button>

        <!-- Mobile Search Overlay -->
        <div id="mobileSearchOverlay" class="fixed inset-0 z-[60] bg-black/50 backdrop-blur-sm hidden lg:hidden">
          <div class="flex items-start justify-center pt-20 px-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-md mx-4">
              <div class="flex items-center gap-3 p-4 border-b border-gray-200 dark:border-gray-600">
                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="mobileSearchInput" placeholder="Search anything in your financial system…" class="flex-1 bg-transparent outline-none text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400" autocomplete="off"/>
                <button id="closeMobileSearch" class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </button>
              </div>
              <div id="mobileSearchDropdown" class="max-h-96 overflow-y-auto">
                <!-- Mobile search results will be populated here -->
              </div>
            </div>
          </div>
        </div>
      </div>

      <div id="clockWrap" class="hidden lg:flex items-center gap-2 mr-1 select-none">
        <span id="liveDate" class="text-sm"></span>
        <button id="liveTime" class="text-sm font-mono px-2 py-0.5 rounded border border-white/30 bg-white/10"
                title="Click to toggle 12/24-hour time"></button>
      </div>

      <!-- Dark Mode Toggle -->
      <button id="headerDarkModeToggle" class="p-2 rounded hover:bg-white/10 text-white" title="Toggle dark mode">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
        </svg>
      </button>



      <!-- Notification Bell (centralized) -->
      <div class="relative">
        <button id="notificationBell" type="button" class="p-2 rounded hover:bg-white/10 text-white relative" title="Notifications">
          <img src="uploads/notif-bell.png" alt="Notifications" class="w-5 h-5 object-contain">
          <span id="notificationBadge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 min-w-[1.25rem] px-1 flex items-center justify-center hidden">0</span>
        </button>
      </div>

      <div class="relative">
        <button id="profileBtn" type="button" class="p-2 rounded hover:bg-white/10 flex items-center gap-2" title="Account">
          <img id="headerProfileImage" src="<?php echo htmlspecialchars($user['profile_image'] !== null ? 'uploads/' . $user['profile_image'] : 'uploads/admindefault.png'); ?>"
               alt="Profile" class="w-8 h-8 rounded-full object-cover border border-white/30">
        </button>
        <div id="profileMenu" class="hidden absolute right-0 mt-2 w-56 bg-[var(--card-bg)] rounded-lg shadow-xl border border-[var(--card-border)] overflow-hidden text-[var(--ink)]">
          <div class="px-4 py-2 text-xs text-[var(--muted)] border-b border-[var(--card-border)] md:hidden">
            <span id="liveDateMobile"></span> â€¢ <span id="liveTimeMobile" class="font-mono"></span>
          </div>
          <div class="px-4 py-2 border-b border-[var(--card-border)]">
            <div class="text-sm font-medium"><?php echo htmlspecialchars($user['username'] ?? ''); ?></div>
            <div class="text-xs text-[var(--muted)]"><?php echo htmlspecialchars($user['role_name'] ?? ''); ?></div>
          </div>
          <a href="settings.php" class="block px-4 py-2 text-[var(--ink)] hover:bg-[var(--card-bg)]">Settings</a>
          <a href="profile.php" class="block px-4 py-2 text-[var(--ink)] hover:bg-[var(--card-bg)]">Profile</a>
          <a href="logout.php" class="block px-4 py-2 text-[var(--ink)] hover:bg-[var(--card-bg)]">Logout</a>
        </div>
      </div>
    </div>
  </header>

  <div id="contextBar" class="sticky top-14 z-20 hidden border-b border-[var(--ring)] bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-12 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <span id="contextTitle" class="font-semibold"></span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2"></nav>
    </div>
  </div>
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row gap-6 py-6">
      <div id="overlay" class="overlay"></div>

      <!-- Sidebar -->
      <aside id="sidebar" class="fixed lg:static left-0 top-14 lg:top-auto w-64 lg:w-60 h-[calc(100vh-56px)] lg:h-auto bg-white dark:bg-gray-800 border-r border-[var(--card-border)] sidebar-transition -translate-x-full lg:translate-x-0 z-0 overflow-y-auto lg:flex-shrink-0">
      <nav id="sidebarNav" class="p-3 space-y-1">
        <div class="text-[11px] uppercase tracking-widest px-2 pt-2 pb-1" style="color: var(--muted)">Navigation</div>

        <a class="sidebar-item active" href="index.php"><span>ðŸ </span><span>Dashboard</span></a>
        <a class="sidebar-item" href="General Ledger.php"><span>ðŸ“˜</span><span>General Ledger</span></a>
        <a class="sidebar-item" href="Accounts Receivable.php"><span>ðŸ’³</span><span>Accounts Receivable</span></a>
        <a class="sidebar-item" href="Collections.php"><span>ðŸ§¾</span><span>Collections</span></a>
        <a class="sidebar-item" href="Accounts Payable.php"><span>ðŸ“„</span><span>Accounts Payable</span></a>
        <a class="sidebar-item" href="Disbursement.php"><span>ðŸ’¸</span><span>Disbursement</span></a>
        <a class="sidebar-item" href="Budget Management.php"><span>ðŸ“Š</span><span>Budget Management</span></a>
        <a class="sidebar-item" href="Reports.php"><span>ðŸ“‘</span><span>Reports</span></a>

        </nav>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 space-y-6 overflow-y-auto min-h-[calc(100vh-8rem)] lg:pr-2">
      <section id="dashboardHome" class="space-y-6">
         <!-- Secondary Navigation Bar -->
         <div class="mb-6">
           <div class="flex items-center justify-between">
             <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Financial Dashboard</h1>
           </div>
         </div>

         <!-- Main Content Header -->
         <div class="mb-6">
           <div class="flex flex-col md:flex-row md:items-center justify-between mb-4 gap-4">
             <div>
               <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">FINANCIAL DASHBOARD</div>
               <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Overview</h2>
             </div>
             <div class="btn-group flex flex-col sm:flex-row gap-3">
                               <button id="refreshDashboard" class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]">
                 <svg id="refreshIcon" class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                   <path stroke-linecap="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                 </svg>
                 <span id="refreshText">Refresh</span>
               </button>
               <button id="exportDashboard" class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]">
                 <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                   <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                 </svg>
                 Export
               </button>
             </div>
           </div>
         </div>
         
         <!-- Context Bar with Last Updated -->
         <div class="card p-4 mb-6">
           <div class="flex items-center justify-between">
             <div class="flex items-center gap-4">
               <span class="text-sm" style="color: var(--muted)">Last updated: <span id="lastUpdated" class="font-semibold" style="color: var(--ink)"><?php echo date('M d, Y H:i:s'); ?></span></span>
             </div>
             <div class="flex items-center gap-2">
                <span class="text-xs" style="color: var(--muted)">Overview • Real-time data</span>
             </div>
           </div>
         </div>
        
        <!-- Quick Actions - Moved to top for better UX -->
        <div class="card p-6">
          <h3 class="text-xl md:text-2xl font-bold mb-6" style="color: var(--ink)">Quick Actions</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            <button onclick="window.location.href='General Ledger.php'" class="p-6 border border-slate-200 dark:border-gray-600 rounded-xl hover:bg-slate-50 dark:hover:bg-gray-700 transition-all duration-300 hover:scale-105 hover:shadow-lg text-left min-h-[120px] group focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
              <div class="text-blue-600 mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-10 h-10 md:w-12 md:h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
              </div>
              <div class="font-bold text-lg mb-2" style="color: var(--ink)">New Journal Entry</div>
              <div class="text-base" style="color: var(--muted)">Record transactions</div>
            </button>

            <button onclick="window.location.href='Accounts Receivable.php'" class="p-6 border border-slate-200 dark:border-gray-600 rounded-xl hover:bg-slate-50 dark:hover:bg-gray-700 transition-all duration-300 hover:scale-105 hover:shadow-lg text-left min-h-[120px] group focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
              <div class="text-green-600 mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-10 h-10 md:w-12 md:h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                </svg>
              </div>
              <div class="font-bold text-lg mb-2" style="color: var(--ink)">Record Receivable</div>
              <div class="text-base" style="color: var(--muted)">Track money owed</div>
            </button>

            <button onclick="window.location.href='Accounts Payable.php'" class="p-6 border border-slate-200 dark:border-gray-600 rounded-xl hover:bg-slate-50 dark:hover:bg-gray-700 transition-all duration-300 hover:scale-105 hover:shadow-lg text-left min-h-[120px] group focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
              <div class="text-red-600 mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-10 h-10 md:w-12 md:h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
              </div>
              <div class="font-bold text-lg mb-2" style="color: var(--ink)">Record Payable</div>
              <div class="text-base" style="color: var(--muted)">Track money owed</div>
            </button>

            <button onclick="window.location.href='Reports.php'" class="p-6 border border-slate-200 dark:border-gray-600 rounded-xl hover:bg-slate-50 dark:hover:bg-gray-700 transition-all duration-300 hover:scale-105 hover:shadow-lg text-left min-h-[120px] group focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
              <div class="text-purple-600 mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-10 h-10 md:w-12 md:h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
              </div>
              <div class="font-bold text-lg mb-2" style="color: var(--ink)">Generate Reports</div>
              <div class="text-base" style="color: var(--muted)">Financial analysis</div>
            </button>
          </div>
        </div>
        
                 <div id="kpiGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6">
           <div class="card p-5 relative overflow-hidden dashboard-card" data-title="cash">
             <div class="absolute inset-x-0 top-0 top-chip"></div>
             <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Cash Balance</div>
              <div class="text-2xl md:text-3xl font-bold mt-2 mb-3" style="color: var(--ink)" id="cashBalanceValue"><?php echo formatCurrency($data['cash_balance']); ?></div>
             <div class="text-sm font-medium mb-4" style="color: var(--muted)">Current Balance</div>
             <button class="w-full btn btn-brand hover:scale-105 transition-transform duration-200 px-4 py-3 min-h-[48px]" onclick="window.location.href='General Ledger.php'">View Ledger</button>
           </div>
           <div class="card p-5 relative overflow-hidden dashboard-card" data-title="ar outstanding">
             <div class="absolute inset-x-0 top-0 top-chip"></div>
             <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">AR Outstanding</div>
              <div class="text-2xl md:text-3xl font-bold mt-2 mb-3" style="color: var(--ink)" id="arOutstandingValue"><?php echo formatCurrency($data['ar_outstanding']); ?></div>
             <div class="text-sm font-medium mb-4" style="color: var(--muted)">Accounts Receivable</div>
             <button class="w-full btn btn-brand hover:scale-105 transition-transform duration-200 px-4 py-3 min-h-[48px]" onclick="window.location.href='Accounts Receivable.php'">View AR</button>
           </div>
           <div class="card p-5 relative overflow-hidden dashboard-card" data-title="ap outstanding">
             <div class="absolute inset-x-0 top-0 top-chip"></div>
             <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">AP Outstanding</div>
              <div class="text-2xl md:text-3xl font-bold mt-2 mb-3" style="color: var(--ink)" id="apOutstandingValue"><?php echo formatCurrency($data['ap_outstanding']); ?></div>
             <div class="text-sm font-medium mb-4" style="color: var(--muted)">Accounts Payable</div>
             <button class="w-full btn btn-brand hover:scale-105 transition-transform duration-200 px-4 py-3 min-h-[48px]" onclick="window.location.href='Accounts Payable.php'">View AP</button>
           </div>
           <div class="card p-5 relative overflow-hidden dashboard-card" data-title="revenue mtd">
             <div class="absolute inset-x-0 top-0 top-chip"></div>
             <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Revenue (MTD)</div>
              <div class="text-2xl md:text-3xl font-bold mt-2 mb-3" style="color: var(--ink)" id="revenueMTDValue"><?php echo formatCurrency($data['revenue_mtd']); ?></div>
             <div class="text-sm font-medium mb-4" style="color: var(--muted)"><?php echo $currentMonthName; ?></div>
             <button class="w-full btn btn-brand hover:scale-105 transition-transform duration-200 px-4 py-3 min-h-[48px]" onclick="window.location.href='Reports.php'">View Reports</button>
           </div>
         </div>

        <!-- Monthly Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6 mb-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Revenue</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2"><?php echo formatCurrency($data['monthly_summary']['total_revenue']); ?></div>
            <div class="text-sm font-medium" style="color: var(--muted)"><?php echo $currentMonthName; ?></div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Expenses</div>
            <div class="text-xl md:text-2xl font-bold text-red-600 mb-2"><?php echo formatCurrency($data['monthly_summary']['total_expenses']); ?></div>
            <div class="text-sm font-medium" style="color: var(--muted)"><?php echo $currentMonthName; ?></div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Net Income</div>
            <div class="text-xl md:text-2xl font-bold <?php echo $data['monthly_summary']['net_income'] >= 0 ? 'text-green-600' : 'text-red-600'; ?> mb-2">
              <?php echo formatCurrency($data['monthly_summary']['net_income']); ?>
            </div>
            <div class="text-sm font-medium" style="color: var(--muted)"><?php echo $currentMonthName; ?></div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                     <div class="card p-0 overflow-hidden">
             <div class="px-6 pt-5 pb-3 flex items-center justify-between">
                <h3 class="text-xl font-bold" style="color: var(--ink)">Sales Trend</h3>
               <div class="flex gap-2">
                 <button class="tab-pill active text-sm px-4 py-2 min-h-[40px]" data-period="7d">7D</button>
                 <button class="tab-pill text-sm px-4 py-2 min-h-[40px]" data-period="30d">30D</button>
                 <button class="tab-pill text-sm px-4 py-2 min-h-[40px]" data-period="90d">90D</button>
               </div>
             </div>
             <div class="p-6 pt-0 relative">
               <div id="chartLoader" class="absolute inset-0 flex items-center justify-center bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm z-10 rounded-lg">
                 <div class="flex flex-col items-center gap-4">
                   <div class="w-10 h-10 border-4 border-blue-200 border-t-blue-500 rounded-full animate-spin"></div>
                   <p class="text-base text-slate-600 dark:text-gray-300 font-medium">Loading chart...</p>
                 </div>
               </div>
               <canvas id="salesChart" height="300" role="img" aria-label="Sales trend chart showing financial data over time"></canvas>
             </div>
           </div>

          <div class="card p-0 overflow-hidden">
            <div class="px-6 pt-5 pb-3 flex items-center justify-between">
               <h3 class="text-xl font-bold" style="color: var(--ink)">Recent Transactions</h3>
              <a href="#" class="text-base text-blue-600 hover:underline font-semibold">View All</a>
            </div>
            <div class="table-responsive">
              <table class="w-full text-base">
                <thead class="bg-slate-50 dark:bg-gray-700">
                  <tr>
                    <th class="text-left p-4 font-semibold" style="color: var(--ink)">Date</th>
                    <th class="text-left p-4 font-semibold" style="color: var(--ink)">Description</th>
                    <th class="text-left p-4 font-semibold" style="color: var(--ink)">Type</th>
                    <th class="text-right p-4 font-semibold" style="color: var(--ink)">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($data['recent_transactions'])): ?>
                    <?php foreach ($data['recent_transactions'] as $transaction): ?>
                      <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-slate-50 dark:hover:bg-gray-700 transition-colors">
                        <td class="p-4" style="color: var(--muted)"><?php echo date('M d, Y', strtotime($transaction['date'])); ?></td>
                        <td class="p-4 font-medium" style="color: var(--ink)"><?php echo htmlspecialchars($transaction['description'] ?? ''); ?></td>
                        <td class="p-4">
                          <?php if ($transaction['type'] === 'Income'): ?>
                            <span class="px-3 py-1.5 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-medium">Income</span>
                          <?php elseif ($transaction['type'] === 'Expense'): ?>
                            <span class="px-3 py-1.5 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm font-medium">Expense</span>
                          <?php else: ?>
                            <span class="px-3 py-1.5 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-medium">Transaction</span>
                          <?php endif; ?>
                        </td>
                        <td class="p-4 text-right font-bold text-lg">
                          <?php
                          $amount = $transaction['amount'];
                          $prefix = ($transaction['entry_type'] === 'debit' && $transaction['type'] === 'Expense') ? '-' : '';
                           $colorClass = ($transaction['type'] === 'Income') ? 'text-green-600' : (($transaction['type'] === 'Expense') ? 'text-red-600' : '');
                          $style = $colorClass ? '' : 'style="color: var(--ink)"';
                          echo '<span class="' . $colorClass . '" ' . $style . '>' . $prefix . formatCurrency($amount) . '</span>';
                          ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                       <td colspan="4" class="p-6 text-center text-lg" style="color: var(--muted)">No recent transactions found</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>
      </main>
    </div>
  </div>

  <script>
    const $ = (s, r=document)=>r.querySelector(s);
    
    // Dashboard data from PHP
    const dashboardData = {
      salesTrend: <?php echo json_encode($data['sales_trend']); ?>,
      currentMonth: '<?php echo $currentMonthName; ?>',
      cashBalance: <?php echo $data['cash_balance']; ?>,
      arOutstanding: <?php echo $data['ar_outstanding']; ?>,
      apOutstanding: <?php echo $data['ap_outstanding']; ?>,
      revenueMTD: <?php echo $data['revenue_mtd']; ?>
    };
    
         function updateClock() {
       const now = new Date();
       const dateStr = now.toLocaleDateString('en-US', { 
         weekday: 'short', 
         month: 'short', 
         day: 'numeric' 
       });
       const timeStr = now.toLocaleTimeString('en-US', { 
         hour12: false, 
         hour: '2-digit', 
         minute: '2-digit',
         second: '2-digit'
       });
       
       $('#liveDate').textContent = dateStr;
       $('#liveTime').textContent = timeStr;
       $('#liveDateMobile').textContent = dateStr;
       $('#liveTimeMobile').textContent = timeStr;
     }

         function initCharts() {
       // Initialize with default 7-day period and current theme
       setTimeout(() => {
         updateSalesChart('7d');
       }, 200);
     }

    function initSidebar() {
      const sidebar = $('#sidebar');
      const overlay = $('#overlay');
      const openBtn = $('#openSidebar');
      
      openBtn.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.add('active');
      });
      
      overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.remove('active');
      });
    }

    function initProfileMenu() {
      const profileBtn = $('#profileBtn');
      const profileMenu = $('#profileMenu');

      if (profileBtn && profileMenu) {
        // Handle clicks on the button itself
        profileBtn.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          profileMenu.classList.toggle('hidden');
          console.log('Profile dropdown toggled');
          return false;
        });

        // Also handle clicks on the image inside the button
        const profileImg = profileBtn.querySelector('img');
        if (profileImg) {
          profileImg.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            profileMenu.classList.toggle('hidden');
            console.log('Profile dropdown toggled via image');
            return false;
          });
        }

        // Handle menu item clicks - ensure links work properly
        const menuItems = profileMenu.querySelectorAll('a');
        menuItems.forEach(item => {
          item.addEventListener('click', (e) => {
            // Close dropdown immediately when link is clicked
            profileMenu.classList.add('hidden');
            console.log('Menu item clicked:', item.href);
            // Don't prevent default - let the link work normally
          });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
          if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
            profileMenu.classList.add('hidden');
          }
        });
      } else {
        console.error('Profile button or menu not found');
      }
    }

    // ===== ENHANCED GLOBAL SEARCH SYSTEM =====

    // Search data and configuration
    const searchConfig = {
      maxResults: 8,
      minQueryLength: 2,
      debounceDelay: 300,
      recentSearchesLimit: 10,
      searchAnalytics: true
    };

    // Global search data - this would typically come from an API
    const searchData = {
      modules: [
        { id: 'dashboard', name: 'Dashboard', url: 'index.php', icon: 'ðŸ ', description: 'Financial overview and KPIs' },
        { id: 'ledger', name: 'General Ledger', url: 'General Ledger.php', icon: 'ðŸ“˜', description: 'Complete transaction history' },
        { id: 'ar', name: 'Accounts Receivable', url: 'Accounts Receivable.php', icon: 'ðŸ’³', description: 'Track money owed to you' },
        { id: 'ap', name: 'Accounts Payable', url: 'Accounts Payable.php', icon: 'ðŸ“„', description: 'Track money you owe' },
        { id: 'collections', name: 'Collections', url: 'Collections.php', icon: 'ðŸ§¾', description: 'Manage outstanding payments' },
        { id: 'disbursement', name: 'Disbursement', url: 'Disbursement.php', icon: 'ðŸ’¸', description: 'Process payments' },
        { id: 'budget', name: 'Budget Management', url: 'Budget Management.php', icon: 'ðŸ“Š', description: 'Financial planning and budgets' },
        { id: 'reports', name: 'Reports', url: 'Reports.php', icon: 'ðŸ“‘', description: 'Generate financial reports' }
      ],
      actions: [
        { id: 'new-journal', name: 'New Journal Entry', url: 'General Ledger.php', icon: 'âœï¸', description: 'Record a new transaction', category: 'Transaction' },
        { id: 'new-invoice', name: 'Create Invoice', url: 'Accounts Receivable.php', icon: 'ðŸ“„', description: 'Generate new invoice', category: 'AR' },
        { id: 'record-payment', name: 'Record Payment', url: 'Collections.php', icon: 'ðŸ’°', description: 'Record customer payment', category: 'Collections' },
        { id: 'pay-bill', name: 'Pay Bill', url: 'Disbursement.php', icon: 'ðŸ’³', description: 'Process vendor payment', category: 'AP' },
        { id: 'generate-report', name: 'Generate Report', url: 'Reports.php', icon: 'ðŸ“Š', description: 'Create financial report', category: 'Reports' },
        { id: 'export-data', name: 'Export Data', url: '#', icon: 'ðŸ“¤', description: 'Export financial data', category: 'Tools' }
      ],
      financialTerms: [
        { term: 'Cash Balance', description: 'Current available cash', category: 'KPI' },
        { term: 'Accounts Receivable', description: 'Money owed by customers', category: 'AR' },
        { term: 'Accounts Payable', description: 'Money owed to vendors', category: 'AP' },
        { term: 'Revenue MTD', description: 'Month-to-date revenue', category: 'Revenue' },
        { term: 'Net Income', description: 'Profit after expenses', category: 'Profit' },
        { term: 'Budget Variance', description: 'Difference from budgeted amounts', category: 'Budget' }
      ],
      recentSearches: [],
      searchHistory: []
    };

    // Search state management
    let searchState = {
      isOpen: false,
      currentQuery: '',
      selectedIndex: -1,
      searchTimeout: null,
      analytics: {
        searchesPerformed: 0,
        popularTerms: {},
        averageResults: 0
      }
    };

    // Initialize enhanced search system
    function initSearch() {
      const searchInput = $('#searchInput');
      const searchDropdown = $('#searchDropdown');
      const mobileSearchBtn = $('#mobileSearchBtn');
      const mobileSearchOverlay = $('#mobileSearchOverlay');
      const mobileSearchInput = $('#mobileSearchInput');
      const mobileSearchDropdown = $('#mobileSearchDropdown');
      const closeMobileSearch = $('#closeMobileSearch');

      if (!searchInput || !searchDropdown) return;

      // Load search history from localStorage
      loadSearchHistory();

      // Desktop search event listeners
      searchInput.addEventListener('input', handleSearchInput);
      searchInput.addEventListener('keydown', handleSearchKeydown);
      searchInput.addEventListener('focus', handleSearchFocus);
      searchInput.addEventListener('blur', handleSearchBlur);

      // Mobile search event listeners
      if (mobileSearchBtn) {
        mobileSearchBtn.addEventListener('click', () => {
          showMobileSearchOverlay();
        });
      }

      if (closeMobileSearch) {
        closeMobileSearch.addEventListener('click', () => {
          hideMobileSearchOverlay();
        });
      }

      if (mobileSearchInput) {
        mobileSearchInput.addEventListener('input', handleMobileSearchInput);
        mobileSearchInput.addEventListener('keydown', handleMobileSearchKeydown);
        mobileSearchInput.addEventListener('focus', handleMobileSearchFocus);
      }

      // Close dropdown when clicking outside
      document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
          hideSearchDropdown();
        }
      });

      // Close mobile overlay when clicking outside
      if (mobileSearchOverlay) {
        mobileSearchOverlay.addEventListener('click', (e) => {
          if (e.target === mobileSearchOverlay) {
            hideMobileSearchOverlay();
          }
        });
      }

      // Keyboard shortcuts
      document.addEventListener('keydown', (e) => {
        // Ctrl+K or Cmd+K to focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
          e.preventDefault();
          if (window.innerWidth < 1024) {
            showMobileSearchOverlay();
          } else {
            searchInput.focus();
            showSearchDropdown();
          }
        }

        // Escape to close search
        if (e.key === 'Escape') {
          if (searchState.isOpen) {
            hideSearchDropdown();
            searchInput.blur();
          }
          if (mobileSearchOverlay && !mobileSearchOverlay.classList.contains('hidden')) {
            hideMobileSearchOverlay();
          }
        }
      });

      // Initialize search analytics
      if (searchConfig.searchAnalytics) {
        initSearchAnalytics();
      }
    }

    // Handle search input with debouncing
    function handleSearchInput(e) {
      const query = e.target.value.trim();
      searchState.currentQuery = query;

      // Clear previous timeout
      if (searchState.searchTimeout) {
        clearTimeout(searchState.searchTimeout);
      }

      // Hide dropdown if query is too short
      if (query.length < searchConfig.minQueryLength) {
        hideSearchDropdown();
        return;
      }

      // Debounce search
      searchState.searchTimeout = setTimeout(() => {
        performSearch(query);
      }, searchConfig.debounceDelay);
    }

    // Handle keyboard navigation
    function handleSearchKeydown(e) {
      const dropdown = $('#searchDropdown');
      if (!dropdown || !searchState.isOpen) return;

      const results = dropdown.querySelectorAll('.search-result-item');
      if (results.length === 0) return;

      switch (e.key) {
        case 'ArrowDown':
          e.preventDefault();
          searchState.selectedIndex = Math.min(searchState.selectedIndex + 1, results.length - 1);
          updateSelection(results);
          break;
        case 'ArrowUp':
          e.preventDefault();
          searchState.selectedIndex = Math.max(searchState.selectedIndex - 1, -1);
          updateSelection(results);
          break;
        case 'Enter':
          e.preventDefault();
          if (searchState.selectedIndex >= 0) {
            const selectedResult = results[searchState.selectedIndex];
            if (selectedResult) {
              executeSearchResult(selectedResult.dataset);
            }
          } else {
            // Perform general search with current query
            performGeneralSearch(searchState.currentQuery);
          }
          break;
        case 'Tab':
          if (searchState.selectedIndex >= 0) {
            e.preventDefault();
            const selectedResult = results[searchState.selectedIndex];
            if (selectedResult) {
              executeSearchResult(selectedResult.dataset);
            }
          }
          break;
      }
    }

    // Update visual selection in dropdown
    function updateSelection(results) {
      results.forEach((result, index) => {
        if (index === searchState.selectedIndex) {
          result.classList.add('selected');
          result.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        } else {
          result.classList.remove('selected');
        }
      });
    }

    // Handle search focus
    function handleSearchFocus() {
      if (searchState.currentQuery.length >= searchConfig.minQueryLength) {
        showSearchDropdown();
      } else {
        showDefaultSearchState();
      }
    }

    // Handle search blur
    function handleSearchBlur() {
      // Delay hiding to allow for clicks on dropdown items
      setTimeout(() => {
        if (!searchState.isOpen) return;
        const activeElement = document.activeElement;
        const searchInput = $('#searchInput');
        const searchDropdown = $('#searchDropdown');

        if (!searchInput.contains(activeElement) && !searchDropdown.contains(activeElement)) {
          hideSearchDropdown();
        }
      }, 150);
    }

    // Perform search and display results
    function performSearch(query) {
      const results = searchAllData(query);
      displaySearchResults(results, query);
      showSearchDropdown();

      // Track search analytics
      if (searchConfig.searchAnalytics) {
        trackSearch(query, results.length);
      }
    }

    // Search across all data sources
    function searchAllData(query) {
      const results = [];
      const queryLower = query.toLowerCase();

      // Search modules
      searchData.modules.forEach(module => {
        if (module.name.toLowerCase().includes(queryLower) ||
            module.description.toLowerCase().includes(queryLower)) {
          results.push({
            type: 'module',
            ...module,
            relevance: calculateRelevance(queryLower, module.name + ' ' + module.description)
          });
        }
      });

      // Search actions
      searchData.actions.forEach(action => {
        if (action.name.toLowerCase().includes(queryLower) ||
            action.description.toLowerCase().includes(queryLower) ||
            action.category.toLowerCase().includes(queryLower)) {
          results.push({
            type: 'action',
            ...action,
            relevance: calculateRelevance(queryLower, action.name + ' ' + action.description)
          });
        }
      });

      // Search financial terms
      searchData.financialTerms.forEach(term => {
        if (term.term.toLowerCase().includes(queryLower) ||
            term.description.toLowerCase().includes(queryLower) ||
            term.category.toLowerCase().includes(queryLower)) {
          results.push({
            type: 'term',
            ...term,
            relevance: calculateRelevance(queryLower, term.term + ' ' + term.description)
          });
        }
      });

      // Sort by relevance
      return results.sort((a, b) => b.relevance - a.relevance).slice(0, searchConfig.maxResults);
    }

    // Calculate search relevance score
    function calculateRelevance(query, text) {
      const queryLower = query.toLowerCase();
      const textLower = text.toLowerCase();

      let score = 0;

      // Exact matches get highest score
      if (textLower === queryLower) return 100;

      // Starts with query gets high score
      if (textLower.startsWith(queryLower)) score += 50;

      // Contains query gets medium score
      if (textLower.includes(queryLower)) score += 30;

      // Word boundary matches get bonus
      const words = queryLower.split(' ');
      words.forEach(word => {
        if (textLower.includes(' ' + word) || textLower.includes(word + ' ')) {
          score += 10;
        }
      });

      return score;
    }

    // Display search results in dropdown
    function displaySearchResults(results, query) {
      const dropdown = $('#searchDropdown');

      if (results.length === 0) {
        dropdown.innerHTML = `
          <div class="p-4 text-center text-gray-500 dark:text-gray-400">
            <div class="text-2xl mb-2">ðŸ”</div>
            <div class="text-sm">No results found for "${query}"</div>
            <div class="text-xs mt-1">Try searching for modules, actions, or financial terms</div>
          </div>
        `;
        return;
      }

      const resultsHTML = results.map((result, index) => {
        const isSelected = index === searchState.selectedIndex;
        return generateResultHTML(result, isSelected);
      }).join('');

      dropdown.innerHTML = `
        <div class="p-2">
          <div class="text-xs text-gray-500 dark:text-gray-400 px-2 py-1 mb-2">
            ${results.length} result${results.length !== 1 ? 's' : ''} for "${query}"
          </div>
          ${resultsHTML}
        </div>
      `;
    }

    // Generate HTML for individual search result
    function generateResultHTML(result, isSelected) {
      const selectedClass = isSelected ? 'selected' : '';
      const baseClasses = `search-result-item ${selectedClass} flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors`;

      switch (result.type) {
        case 'module':
          return `
            <div class="${baseClasses}" data-type="module" data-url="${result.url}" data-name="${result.name}">
              <div class="text-2xl">${result.icon}</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">${result.name}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400 truncate">${result.description}</div>
              </div>
              <div class="text-xs text-gray-400 dark:text-gray-500">Module</div>
            </div>
          `;

        case 'action':
          return `
            <div class="${baseClasses}" data-type="action" data-url="${result.url}" data-name="${result.name}">
              <div class="text-2xl">${result.icon}</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">${result.name}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400 truncate">${result.description}</div>
              </div>
              <div class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">
                ${result.category}
              </div>
            </div>
          `;

        case 'term':
          return `
            <div class="${baseClasses}" data-type="term" data-name="${result.term}">
              <div class="text-2xl">ðŸ“š</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">${result.term}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400 truncate">${result.description}</div>
              </div>
              <div class="text-xs bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 px-2 py-1 rounded">
                ${result.category}
              </div>
            </div>
          `;
      }
    }

    // Show default search state when input is focused but empty
    function showDefaultSearchState() {
      const dropdown = $('#searchDropdown');
      dropdown.innerHTML = `
        <div class="p-4">
          <div class="text-sm text-gray-500 dark:text-gray-400 mb-3">Quick Actions</div>
          <div class="space-y-1">
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="General Ledger.php" data-name="New Journal Entry">
              <div class="text-2xl">âœï¸</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">New Journal Entry</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Record a new transaction</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Accounts Receivable.php" data-name="Create Invoice">
              <div class="text-2xl">ðŸ“„</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Create Invoice</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Generate new invoice</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Reports.php" data-name="Generate Report">
              <div class="text-2xl">ðŸ“Š</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Generate Report</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Create financial report</div>
              </div>
            </div>
          </div>
          <div class="text-xs text-gray-400 dark:text-gray-500 mt-4 pt-3 border-t border-gray-200 dark:border-gray-600">
            Press Ctrl+K for quick search â€¢ Type to search anything
          </div>
        </div>
      `;
      showSearchDropdown();
    }

    // Show search dropdown
    function showSearchDropdown() {
      const dropdown = $('#searchDropdown');
      if (dropdown) {
        dropdown.classList.remove('hidden');
        searchState.isOpen = true;
        searchState.selectedIndex = -1;
      }
    }

    // Hide search dropdown
    function hideSearchDropdown() {
      const dropdown = $('#searchDropdown');
      if (dropdown) {
        dropdown.classList.add('hidden');
        searchState.isOpen = false;
        searchState.selectedIndex = -1;
      }
    }

    // Execute search result action
    function executeSearchResult(data) {
      const type = data.type;
      const url = data.url;
      const name = data.name;

      // Add to recent searches
      addToRecentSearches(name);

      // Track analytics
      if (searchConfig.searchAnalytics) {
        trackResultClick(type, name);
      }

      // Hide dropdown
      hideSearchDropdown();

      // Clear search input
      const searchInput = $('#searchInput');
      if (searchInput) {
        searchInput.value = '';
      }

      // Navigate or perform action
      if (url && url !== '#') {
        window.location.href = url;
      } else if (type === 'action') {
        performQuickAction(name);
      } else if (type === 'term') {
        showTermDefinition(name);
      }
    }

    // Perform general search when no specific result is selected
    function performGeneralSearch(query) {
      // Add to recent searches
      addToRecentSearches(query);

      // Hide dropdown
      hideSearchDropdown();

      // Clear search input
      const searchInput = $('#searchInput');
      if (searchInput) {
        searchInput.value = '';
      }

      // Show toast with search info
        if (window.NotificationCenter) { NotificationCenter.notify('info', `Searching for "${query}" across all modules...`); }

      // Here you could implement a global search across all modules
      // For now, we'll just show a message
      setTimeout(() => {
        if (window.NotificationCenter) { NotificationCenter.notify('info','Global search feature coming soon! Try searching for specific modules or actions.'); }
      }, 1000);
    }

    // Perform quick actions
    function performQuickAction(actionName) {
      switch (actionName) {
        case 'Export Data':
          // Trigger export functionality
          const exportBtn = $('#exportDashboard');
          if (exportBtn) {
            exportBtn.click();
          }
          break;
        default:
          if (window.NotificationCenter) { NotificationCenter.notify('success', `Action "${actionName}" performed!`); }
      }
    }

    // Show term definition
    function showTermDefinition(term) {
      const termData = searchData.financialTerms.find(t => t.term === term);
      if (termData) {
        if (window.NotificationCenter) { NotificationCenter.notify('info', `${termData.term}: ${termData.description}`); }
      }
    }

    // Add to recent searches
    function addToRecentSearches(query) {
      if (!searchData.recentSearches.includes(query)) {
        searchData.recentSearches.unshift(query);
        if (searchData.recentSearches.length > searchConfig.recentSearchesLimit) {
          searchData.recentSearches.pop();
        }
        saveSearchHistory();
      }
    }

    // Load search history from localStorage
    function loadSearchHistory() {
      try {
        const saved = localStorage.getItem('searchHistory');
        if (saved) {
          const history = JSON.parse(saved);
          searchData.recentSearches = history.recentSearches || [];
          searchData.searchHistory = history.searchHistory || [];
          searchState.analytics = history.analytics || searchState.analytics;
        }
      } catch (error) {
        console.warn('Failed to load search history:', error);
      }
    }

    // Save search history to localStorage
    function saveSearchHistory() {
      try {
        const history = {
          recentSearches: searchData.recentSearches,
          searchHistory: searchData.searchHistory,
          analytics: searchState.analytics,
          lastUpdated: new Date().toISOString()
        };
        localStorage.setItem('searchHistory', JSON.stringify(history));
      } catch (error) {
        console.warn('Failed to save search history:', error);
      }
    }

    // Initialize search analytics
    function initSearchAnalytics() {
      // Track search analytics periodically
      setInterval(() => {
        saveSearchHistory();
      }, 30000); // Save every 30 seconds
    }

    // Track search analytics
    function trackSearch(query, resultCount) {
      searchState.analytics.searchesPerformed++;
      searchState.analytics.averageResults =
        (searchState.analytics.averageResults + resultCount) / 2;

      // Track popular terms
      if (!searchState.analytics.popularTerms[query]) {
        searchState.analytics.popularTerms[query] = 0;
      }
      searchState.analytics.popularTerms[query]++;
    }

    // Track result clicks
    function trackResultClick(type, name) {
      const clickData = {
        type: type,
        name: name,
        timestamp: new Date().toISOString()
      };
      searchData.searchHistory.push(clickData);

      // Keep only last 100 clicks
      if (searchData.searchHistory.length > 100) {
        searchData.searchHistory = searchData.searchHistory.slice(-100);
      }
    }

    // ===== MOBILE SEARCH FUNCTIONS =====

    // Show mobile search overlay
    function showMobileSearchOverlay() {
      const overlay = $('#mobileSearchOverlay');
      const input = $('#mobileSearchInput');

      if (overlay) {
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent background scrolling

        // Focus the input after a short delay to ensure overlay is visible
        setTimeout(() => {
          if (input) {
            input.focus();
            showMobileDefaultSearchState();
          }
        }, 100);
      }
    }

    // Hide mobile search overlay
    function hideMobileSearchOverlay() {
      const overlay = $('#mobileSearchOverlay');
      const input = $('#mobileSearchInput');

      if (overlay) {
        overlay.classList.add('hidden');
        document.body.style.overflow = ''; // Restore scrolling

        // Clear input and reset state
        if (input) {
          input.value = '';
        }
        searchState.currentQuery = '';
        searchState.selectedIndex = -1;
      }
    }

    // Handle mobile search input
    function handleMobileSearchInput(e) {
      const query = e.target.value.trim();
      searchState.currentQuery = query;

      // Clear previous timeout
      if (searchState.searchTimeout) {
        clearTimeout(searchState.searchTimeout);
      }

      // Hide dropdown if query is too short
      if (query.length < searchConfig.minQueryLength) {
        hideMobileSearchDropdown();
        return;
      }

      // Debounce search
      searchState.searchTimeout = setTimeout(() => {
        performMobileSearch(query);
      }, searchConfig.debounceDelay);
    }

    // Handle mobile search keyboard navigation
    function handleMobileSearchKeydown(e) {
      const dropdown = $('#mobileSearchDropdown');
      if (!dropdown || !searchState.isOpen) return;

      const results = dropdown.querySelectorAll('.search-result-item');
      if (results.length === 0) return;

      switch (e.key) {
        case 'ArrowDown':
          e.preventDefault();
          searchState.selectedIndex = Math.min(searchState.selectedIndex + 1, results.length - 1);
          updateMobileSelection(results);
          break;
        case 'ArrowUp':
          e.preventDefault();
          searchState.selectedIndex = Math.max(searchState.selectedIndex - 1, -1);
          updateMobileSelection(results);
          break;
        case 'Enter':
          e.preventDefault();
          if (searchState.selectedIndex >= 0) {
            const selectedResult = results[searchState.selectedIndex];
            if (selectedResult) {
              executeSearchResult(selectedResult.dataset);
            }
          } else {
            performGeneralSearch(searchState.currentQuery);
          }
          break;
        case 'Escape':
          hideMobileSearchOverlay();
          break;
      }
    }

    // Handle mobile search focus
    function handleMobileSearchFocus() {
      if (searchState.currentQuery.length >= searchConfig.minQueryLength) {
        showMobileSearchDropdown();
      } else {
        showMobileDefaultSearchState();
      }
    }

    // Update mobile selection
    function updateMobileSelection(results) {
      results.forEach((result, index) => {
        if (index === searchState.selectedIndex) {
          result.classList.add('selected');
          result.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        } else {
          result.classList.remove('selected');
        }
      });
    }

    // Perform mobile search
    function performMobileSearch(query) {
      const results = searchAllData(query);
      displayMobileSearchResults(results, query);
      showMobileSearchDropdown();
    }

    // Display mobile search results
    function displayMobileSearchResults(results, query) {
      const dropdown = $('#mobileSearchDropdown');

      if (results.length === 0) {
        dropdown.innerHTML = `
          <div class="p-4 text-center text-gray-500 dark:text-gray-400">
            <div class="text-2xl mb-2">ðŸ”</div>
            <div class="text-sm">No results found for "${query}"</div>
            <div class="text-xs mt-1">Try searching for modules, actions, or financial terms</div>
          </div>
        `;
        return;
      }

      const resultsHTML = results.map((result, index) => {
        const isSelected = index === searchState.selectedIndex;
        return generateMobileResultHTML(result, isSelected);
      }).join('');

      dropdown.innerHTML = `
        <div class="p-2">
          <div class="text-xs text-gray-500 dark:text-gray-400 px-2 py-1 mb-2">
            ${results.length} result${results.length !== 1 ? 's' : ''} for "${query}"
          </div>
          ${resultsHTML}
        </div>
      `;
    }

    // Generate mobile result HTML
    function generateMobileResultHTML(result, isSelected) {
      const selectedClass = isSelected ? 'selected' : '';
      const baseClasses = `search-result-item ${selectedClass} flex items-center gap-3 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-b border-gray-100 dark:border-gray-700 last:border-b-0`;

      switch (result.type) {
        case 'module':
          return `
            <div class="${baseClasses}" data-type="module" data-url="${result.url}" data-name="${result.name}">
              <div class="text-3xl">${result.icon}</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">${result.name}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400 truncate">${result.description}</div>
              </div>
              <div class="text-xs bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 px-2 py-1 rounded">
                Module
              </div>
            </div>
          `;

        case 'action':
          return `
            <div class="${baseClasses}" data-type="action" data-url="${result.url}" data-name="${result.name}">
              <div class="text-3xl">${result.icon}</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">${result.name}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400 truncate">${result.description}</div>
              </div>
              <div class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">
                ${result.category}
              </div>
            </div>
          `;

        case 'term':
          return `
            <div class="${baseClasses}" data-type="term" data-name="${result.term}">
              <div class="text-3xl">ðŸ“š</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">${result.term}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400 truncate">${result.description}</div>
              </div>
              <div class="text-xs bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 px-2 py-1 rounded">
                ${result.category}
              </div>
            </div>
          `;
      }
    }

    // Show mobile default search state
    function showMobileDefaultSearchState() {
      const dropdown = $('#mobileSearchDropdown');
      dropdown.innerHTML = `
        <div class="p-4">
          <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">Quick Actions</div>
          <div class="space-y-2">
            <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-b border-gray-100 dark:border-gray-700" data-type="action" data-url="General Ledger.php" data-name="New Journal Entry">
              <div class="text-3xl">âœï¸</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">New Journal Entry</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Record a new transaction</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-b border-gray-100 dark:border-gray-700" data-type="action" data-url="Accounts Receivable.php" data-name="Create Invoice">
              <div class="text-3xl">ðŸ“„</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Create Invoice</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Generate new invoice</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Reports.php" data-name="Generate Report">
              <div class="text-3xl">ðŸ“Š</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Generate Report</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Create financial report</div>
              </div>
            </div>
          </div>
          <div class="text-xs text-gray-400 dark:text-gray-500 mt-6 pt-4 border-t border-gray-200 dark:border-gray-600 text-center">
            Press Ctrl+K for quick search â€¢ Type to search anything
          </div>
        </div>
      `;
      showMobileSearchDropdown();
    }

    // Show mobile search dropdown
    function showMobileSearchDropdown() {
      const dropdown = $('#mobileSearchDropdown');
      if (dropdown) {
        dropdown.classList.remove('hidden');
        searchState.isOpen = true;
        searchState.selectedIndex = -1;
      }
    }

    // Hide mobile search dropdown
    function hideMobileSearchDropdown() {
      const dropdown = $('#mobileSearchDropdown');
      if (dropdown) {
        dropdown.classList.add('hidden');
        searchState.isOpen = false;
        searchState.selectedIndex = -1;
      }
    }

    // Add selected class styles
    const selectedStyles = `
      <style>
        .search-result-item.selected {
          background-color: rgba(15, 28, 73, 0.1);
          border-left: 3px solid var(--brand);
        }
        html.dark .search-result-item.selected {
          background-color: rgba(255, 255, 255, 0.1);
        }

        /* Mobile search overlay animations */
        #mobileSearchOverlay {
          animation: fadeIn 0.2s ease-out;
        }

        #mobileSearchOverlay.hidden {
          animation: fadeOut 0.2s ease-out;
        }

        @keyframes fadeIn {
          from { opacity: 0; }
          to { opacity: 1; }
        }

        @keyframes fadeOut {
          from { opacity: 1; }
          to { opacity: 0; }
        }

        /* Mobile search input focus styles */
        #mobileSearchInput:focus {
          outline: none;
          box-shadow: 0 0 0 2px rgba(15, 28, 73, 0.2);
        }

        html.dark #mobileSearchInput:focus {
          box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.2);
        }
      </style>
    `;

    // Inject styles
    document.head.insertAdjacentHTML('beforeend', selectedStyles);

    // Dark mode functionality
    function initDarkMode() {
      const headerDarkModeToggle = document.getElementById('headerDarkModeToggle');
      
      // Toggle dark mode
      function toggleDarkMode() {
        const root = document.documentElement;
        const isDark = root.classList.toggle('dark');
        
        // Save preference to localStorage
        localStorage.setItem('darkMode', isDark ? 'enabled' : 'disabled');
        
        // Update toggle icon
        updateHeaderToggleIcon(isDark);
        
        // Refresh chart with new theme colors
        refreshChartForTheme();
      }
      
      // Function to refresh chart when theme changes
      function refreshChartForTheme() {
        // Get current active period
        const activePeriod = document.querySelector('[data-period].active');
        const period = activePeriod ? activePeriod.dataset.period : '7d';
        
        // Update chart with current period and new theme
        setTimeout(() => {
          updateSalesChart(period);
        }, 100);
      }
      
      // Update header toggle icon
      function updateHeaderToggleIcon(isDark) {
        if (headerDarkModeToggle) {
          const svg = headerDarkModeToggle.querySelector('svg');
          if (svg) {
            if (isDark) {
              // Sun icon for dark mode
              svg.innerHTML = '<path stroke-linecap="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>';
            } else {
              // Moon icon for light mode
              svg.innerHTML = '<path stroke-linecap="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>';
            }
          }
        }
      }
      
      // Initialize dark mode on page load
      function initDarkModeOnLoad() {
        const savedMode = localStorage.getItem('darkMode');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        // Use saved preference or system preference
        if (savedMode === 'enabled' || (!savedMode && prefersDark)) {
          document.documentElement.classList.add('dark');
          updateHeaderToggleIcon(true);
        } else {
          updateHeaderToggleIcon(false);
        }
      }
      
      // Event listeners
      if (headerDarkModeToggle) {
        headerDarkModeToggle.addEventListener('click', toggleDarkMode);
      }
      
      // Initialize on page load
    initDarkModeOnLoad();
    
    // Make refreshChartForTheme globally available
    window.refreshChartForTheme = refreshChartForTheme;

    // Profile image update listener
    function initProfileImageUpdate() {
      // Listen for profile image updates from other modules
      window.addEventListener('storage', function(e) {
        if (e.key === 'profileImageUpdate') {
          try {
            const updateData = JSON.parse(e.newValue);
            if (updateData && updateData.newImagePath) {
              // Update header profile image with cache busting
              const headerProfileImg = document.getElementById('headerProfileImage');
              if (headerProfileImg) {
                const separator = updateData.newImagePath.includes('?') ? '&' : '?';
                const cacheBustedSrc = updateData.newImagePath + separator + 't=' + Date.now();
                headerProfileImg.src = cacheBustedSrc;
                console.log('Updated header profile image from localStorage:', cacheBustedSrc);
              }
            }
          } catch (error) {
            console.warn('Error processing profile image update:', error);
          }
        }
      });

      // Also check for existing updates on page load
      try {
        const existingUpdate = localStorage.getItem('profileImageUpdate');
        if (existingUpdate) {
          const updateData = JSON.parse(existingUpdate);
          if (updateData && updateData.newImagePath) {
            const headerProfileImg = document.getElementById('headerProfileImage');
            if (headerProfileImg) {
              const separator = updateData.newImagePath.includes('?') ? '&' : '?';
              const cacheBustedSrc = updateData.newImagePath + separator + 't=' + Date.now();
              headerProfileImg.src = cacheBustedSrc;
              console.log('Updated header profile image from existing localStorage:', cacheBustedSrc);
            }
          }
        }
      } catch (error) {
        console.warn('Error processing existing profile image update:', error);
      }
    }

    // Initialize profile image update listener
    initProfileImageUpdate();
  }
  
     // Dashboard refresh functionality
   function initDashboardRefresh() {
     const refreshBtn = $('#refreshDashboard');
     const lastUpdated = $('#lastUpdated');
     const refreshIcon = $('#refreshIcon');
     const refreshText = $('#refreshText');
     
     if (refreshBtn) {
       refreshBtn.addEventListener('click', function() {
         // Show loading state
         this.disabled = true;
         refreshIcon.classList.add('animate-spin');
         refreshText.textContent = 'Refreshing...';
         
         // Simulate loading with progress
         let progress = 0;
         const progressInterval = setInterval(() => {
           progress += 10;
           if (progress >= 100) {
             clearInterval(progressInterval);
             // Refresh the page after loading animation
             setTimeout(() => {
               window.location.reload();
             }, 500);
           }
         }, 100);
       });
     }
     
     // Auto-refresh every 5 minutes
     setInterval(() => {
       if (lastUpdated) {
         const now = new Date();
         lastUpdated.textContent = now.toLocaleDateString('en-US', { 
           month: 'short', 
           day: 'numeric', 
           year: 'numeric' 
         }) + ' ' + now.toLocaleTimeString('en-US', { 
           hour: '2-digit', 
           minute: '2-digit', 
           second: '2-digit' 
         });
       }
     }, 5000);
   }

    // Debug profile image loading
    document.addEventListener('DOMContentLoaded', function() {
      const profileImg = document.querySelector('#profileBtn img');
      if (profileImg) {
        console.log('Profile image src:', profileImg.src);
        console.log('Profile image complete:', profileImg.complete);
        console.log('Profile image naturalWidth:', profileImg.naturalWidth);
        console.log('Profile image naturalHeight:', profileImg.naturalHeight);
        
        // Test if image loads
        profileImg.addEventListener('load', function() {
          console.log('Profile image loaded successfully');
        });
        
        profileImg.addEventListener('error', function() {
          console.log('Profile image failed to load');
        });
      }
    });

         // Dashboard tabs functionality
     function initDashboardTabs() {
       const tabButtons = document.querySelectorAll('[data-period]');

       tabButtons.forEach(button => {
         button.addEventListener('click', () => {
           const period = button.dataset.period;

           // Update active tab button
           tabButtons.forEach(btn => btn.classList.remove('active'));
           button.classList.add('active');

           // Update chart with selected period
           updateSalesChart(period);

           console.log('Switched to period:', period);
         });
       });
     }

     // Update sales chart based on selected period
     function updateSalesChart(period) {
       const ctx = document.getElementById('salesChart');
       if (!ctx) return;

       const chartLoader = $('#chartLoader');
       if (chartLoader) {
         chartLoader.style.display = 'flex';
         chartLoader.style.opacity = '1';
       }

       // Process sales trend data based on period
       const salesData = dashboardData.salesTrend;
       let filteredData = salesData;
       let periodLabel = '';

       // Filter data based on period
       const now = new Date();
       switch(period) {
         case '7d':
           filteredData = salesData.filter(item => {
             const itemDate = new Date(item.date);
             const diffTime = Math.abs(now - itemDate);
             const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
             return diffDays <= 7;
           });
           periodLabel = 'Last 7 Days';
           break;
         case '30d':
           filteredData = salesData.filter(item => {
             const itemDate = new Date(item.date);
             const diffTime = Math.abs(now - itemDate);
             const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
             return diffDays <= 30;
           });
           periodLabel = 'Last 30 Days';
           break;
         case '90d':
           filteredData = salesData.filter(item => {
             const itemDate = new Date(item.date);
             const diffTime = Math.abs(now - itemDate);
             const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
             return diffDays <= 90;
           });
           periodLabel = 'Last 90 Days';
           break;
         default:
           periodLabel = 'Sales Trend';
       }

       // Prepare chart data
       const labels = filteredData.map(item => {
         const date = new Date(item.date);
         return date.toLocaleDateString('en-US', {
           month: 'short',
           day: 'numeric',
           ...(period === '90d' && { year: '2-digit' })
         });
       }).reverse();

       const data = filteredData.map(item => item.sales).reverse();

       // Destroy existing chart if it exists
       if (window.salesChartInstance) {
         window.salesChartInstance.destroy();
       }

      // Create new chart with improved styling and dark mode support
      setTimeout(() => {
        // Detect dark mode
        const isDarkMode = document.documentElement.classList.contains('dark');
        
        // Define colors based on theme
        const colors = {
          primary: isDarkMode ? '#60a5fa' : '#0f1c49',
          primaryLight: isDarkMode ? 'rgba(96, 165, 250, 0.2)' : 'rgba(15, 28, 73, 0.1)',
          text: isDarkMode ? '#e5e7eb' : '#374151',
          muted: isDarkMode ? '#9ca3af' : '#6b7280',
          grid: isDarkMode ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)',
          pointBorder: isDarkMode ? '#1f2937' : '#ffffff'
        };
        
        window.salesChartInstance = new Chart(ctx, {
          type: 'line',
          data: {
            labels: labels.length > 0 ? labels : ['No Data'],
            datasets: [{
              label: periodLabel,
              data: data.length > 0 ? data : [0],
              borderColor: colors.primary,
              backgroundColor: colors.primaryLight,
              borderWidth: 3,
              fill: true,
              tension: 0.4,
              pointBackgroundColor: colors.primary,
              pointBorderColor: colors.pointBorder,
              pointBorderWidth: 2,
              pointRadius: 5,
              pointHoverRadius: 7,
              pointHoverBackgroundColor: colors.primary,
              pointHoverBorderColor: colors.pointBorder,
              pointHoverBorderWidth: 3
            }]
          },
           options: {
             responsive: true,
             maintainAspectRatio: false,
             interaction: {
               intersect: false,
               mode: 'index'
             },
              plugins: {
               legend: {
                 display: true,
                 position: 'top',
                 labels: {
                   font: {
                     size: 14,
                     weight: 'bold'
                   },
                   color: colors.text,
                   padding: 20
                 }
               },
               tooltip: {
                 backgroundColor: isDarkMode ? 'rgba(17, 24, 39, 0.95)' : 'rgba(15, 28, 73, 0.95)',
                 titleColor: '#ffffff',
                 bodyColor: '#ffffff',
                 borderColor: isDarkMode ? 'rgba(255, 255, 255, 0.3)' : 'rgba(255, 255, 255, 0.2)',
                 borderWidth: 1,
                 cornerRadius: 8,
                 displayColors: false,
                 callbacks: {
                   title: function(context) {
                     return context[0].label;
                   },
                   label: function(context) {
                     return 'â‚±' + context.parsed.y.toLocaleString('en-US', {
                       minimumFractionDigits: 2,
                       maximumFractionDigits: 2
                     });
                   }
                 }
               }
             },
             scales: {
               y: {
                 beginAtZero: true,
                 grid: {
                   display: true,
                   color: colors.grid,
                   lineWidth: 1
                 },
                 ticks: {
                   callback: function(value) {
                     if (value >= 1000000) {
                       return '₱' + (value / 1000000).toFixed(1) + 'M';
                     } else if (value >= 1000) {
                       return '₱' + (value / 1000).toFixed(1) + 'K';
                     }
                     return '₱' + value.toLocaleString('en-US');
                   },
                   font: {
                     size: 12,
                     weight: '500'
                   },
                   color: colors.muted,
                   padding: 10
                 },
                 title: {
                   display: true,
                   text: 'Sales Amount (₱)',
                   font: {
                     size: 14,
                     weight: 'bold'
                   },
                   color: colors.text,
                   padding: { top: 10, bottom: 10 }
                 }
               },
               x: {
                 grid: {
                   display: false
                 },
                 ticks: {
                   font: {
                     size: 12,
                     weight: '500'
                   },
                   color: colors.muted,
                   padding: 10,
                   maxRotation: 45,
                   minRotation: 0
                 },
                 title: {
                   display: true,
                   text: 'Date',
                   font: {
                     size: 14,
                     weight: 'bold'
                   },
                   color: colors.text,
                   padding: { top: 10 }
                 }
               }
             },
             elements: {
               point: {
                 hoverRadius: 8
               }
             },
             animation: {
               duration: 1000,
               easing: 'easeInOutQuart'
             }
           }
         });

         // Hide chart loader
         if (chartLoader) {
           chartLoader.style.opacity = '0';
           setTimeout(() => {
             chartLoader.style.display = 'none';
           }, 300);
         }
       }, 500);
     }
     
           // Initialize loading screen
      function initLoadingScreen() {
        const loader = $('#globalLoader');
        const progressBar = $('#loadingProgress');
        
        // Simulate loading progress
        let progress = 0;
        const progressInterval = setInterval(() => {
          progress += Math.random() * 15 + 5; // Random progress between 5-20
          if (progress >= 100) {
            progress = 100;
            clearInterval(progressInterval);
            
            // Hide loader with fade out effect
            setTimeout(() => {
              loader.style.opacity = '0';
              loader.style.transform = 'scale(0.95)';
              setTimeout(() => {
                loader.style.display = 'none';
                // Animate KPI values in
                animateKPIValues();
              }, 300);
            }, 200);
          }
          progressBar.style.width = progress + '%';
        }, 100);
      }
      
      // Animate KPI values with counting effect
      function animateKPIValues() {
        const kpiElements = [
          { element: $('#cashBalanceValue'), value: dashboardData.cashBalance },
          { element: $('#arOutstandingValue'), value: dashboardData.arOutstanding },
          { element: $('#apOutstandingValue'), value: dashboardData.apOutstanding },
          { element: $('#revenueMTDValue'), value: dashboardData.revenueMTD }
        ];
        
        kpiElements.forEach((kpi, index) => {
          setTimeout(() => {
            if (kpi.element) {
              kpi.element.style.opacity = '0';
              kpi.element.style.transform = 'translateY(10px)';
              
              // Animate counting up
              let current = 0;
              const target = kpi.value;
              const increment = target / 30; // 30 steps
              const countInterval = setInterval(() => {
                current += increment;
                if (current >= target) {
                  current = target;
                  clearInterval(countInterval);
                  
                  // Show final value with animation
                  kpi.element.style.opacity = '1';
                  kpi.element.style.transform = 'translateY(0)';
                  kpi.element.style.transition = 'all 0.5s ease-out';
                }
                kpi.element.textContent = 'â‚±' + Math.floor(current).toLocaleString('en-US');
              }, 20);
            }
          }, index * 200); // Stagger the animations
        });
      }
      
      document.addEventListener('DOMContentLoaded', () => {
        // Start loading screen
        initLoadingScreen();

        updateClock();
        setInterval(updateClock, 1000);
        initCharts();
        initSidebar();
        initProfileMenu();
        initSearch();
        initDarkMode();
        initDashboardTabs();
        initDashboardRefresh();
        initExport();
        // Initialize centralized notification center 
        setTimeout(() => { 
          if (window.NotificationCenter) { 
            window.NotificationCenter.init(); 
            simulateDashboardNotifications(); 
          } 
        }, 100); 
      });

      // ===== NOTIFICATION SYSTEM (centralized) =====
      function toggleNotificationPanel() {
        if (window.NotificationCenter && typeof window.NotificationCenter.togglePanel === 'function') {
          window.NotificationCenter.togglePanel();
          return;
        }
        const panel = document.getElementById('notificationPanel');
        if (!panel) return;
        const computed = window.getComputedStyle(panel);
        const isHidden = panel.classList.contains('hidden') || computed.display === 'none' || panel.style.display === 'none';
        if (isHidden) {
          panel.classList.remove('hidden');
          panel.style.display = 'block';
        } else {
          panel.style.display = 'none';
          panel.classList.add('hidden');
        }
      }

      /*
      // Add notification to panel 
      function addNotificationToPanel(type, message) {
        const config = notificationTypes[type];
        if (!config) return;

        notificationCount++;
        updateNotificationBadge();

        const notification = {
          id: Date.now(),
          type: type,
          message: message,
          time: new Date().toLocaleTimeString(),
          icon: config.icon
        };

        notifications.unshift(notification);
        updateNotificationList();

        // Store in localStorage
        localStorage.setItem('notifications', JSON.stringify(notifications));
        
        // Also show toast notification
        if (window.NotificationCenter) { NotificationCenter.notify(type === 'system' ? 'info' : 'success', message); }
      }

      // Update notification badge
      function updateNotificationBadge() {
        const badge = $('#notificationBadge');
        const bell = $('#notificationBell');
        
        if (notificationCount > 0) {
          badge.textContent = notificationCount > 99 ? '99+' : notificationCount;
          badge.classList.remove('hidden');
          
          // Add bell shake animation
          bell.classList.add('has-notifications');
          // Remove the class after animation to allow it to repeat
          setTimeout(() => {
            bell.classList.remove('has-notifications');
          }, 500);
        } else {
          badge.classList.add('hidden');
          bell.classList.remove('has-notifications');
        }
      }

      // Update notification list
      function updateNotificationList() {
        const list = $('#notificationList');
        if (notifications.length === 0) {
          list.innerHTML = '<div class="p-4 text-center text-gray-500 dark:text-gray-400 text-sm">No new notifications</div>';
          return;
        }

        list.innerHTML = notifications.map(notification => `
          <div class="p-3 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            <div class="flex items-start gap-3">
              <span class="text-lg">${notification.icon}</span>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">${notificationTypes[notification.type].title}</p>
                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">${notification.message}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">${notification.time}</p>
              </div>
              <button onclick="removeNotification(${notification.id})" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        `).join('');
      }

      // Remove individual notification
      function removeNotification(id) {
        notifications = notifications.filter(n => n.id !== id);
        notificationCount = Math.max(0, notificationCount - 1);
        updateNotificationBadge();
        updateNotificationList();
        localStorage.setItem('notifications', JSON.stringify(notifications));
      }

      // Clear all notifications
      function clearAllNotifications() {
        notifications = [];
        notificationCount = 0;
        updateNotificationBadge();
        updateNotificationList();
        localStorage.setItem('notifications', JSON.stringify(notifications));
      }

      // Load notifications from localStorage
      function loadNotifications() {
        const saved = localStorage.getItem('notifications');
        if (saved) {
          notifications = JSON.parse(saved);
          notificationCount = notifications.length;
          updateNotificationBadge();
          updateNotificationList();
        }
      }

      // Simulate dashboard-specific notifications
      function simulateDashboardNotifications() {
        // Financial updates (every 2 minutes)
        setInterval(() => {
          if (Math.random() < 0.2) { // 20% chance
            const updates = [
              'Cash balance updated: â‚±' + Math.floor(Math.random() * 100000 + 50000).toLocaleString('en-US'),
              'New AR transaction: Invoice #' + Math.floor(Math.random() * 1000 + 100) + ' for â‚±' + Math.floor(Math.random() * 50000 + 10000).toLocaleString('en-US'),
              'AP payment processed: â‚±' + Math.floor(Math.random() * 30000 + 5000).toLocaleString('en-US') + ' to vendor',
              'Revenue milestone: Monthly target reached at ' + Math.floor(Math.random() * 20 + 80) + '%'
            ];
            const randomUpdate = updates[Math.floor(Math.random() * updates.length)];
            if (window.NotificationCenter) { NotificationCenter.notify('success', randomUpdate); }
          }
        }, 120000);

        // System alerts (every 3 minutes)
        setInterval(() => {
          if (Math.random() < 0.15) { // 15% chance
            const alerts = [
              'Dashboard data refreshed successfully',
              'New user login detected',
              'System performance: All modules running optimally',
              'Database connection: Stable and responsive'
            ];
            const randomAlert = alerts[Math.floor(Math.random() * alerts.length)];
            if (window.NotificationCenter) { NotificationCenter.notify('info', randomAlert); }
          }
        }, 180000);
      }

      // Show toast notification with theme support
      function showToast(message, type = 'info', duration = 5000) {
        const toast = $('#toast');
        const toastId = 'toast-' + Date.now();
        
        const typeConfig = {
          info: { icon: 'â„¹ï¸', bg: 'bg-blue-500', text: 'text-blue-500' },
          success: { icon: 'âœ…', bg: 'bg-green-500', text: 'text-green-500' },
          warning: { icon: 'âš ï¸', bg: 'bg-yellow-500', text: 'text-yellow-500' },
          error: { icon: 'âŒ', bg: 'bg-red-500', text: 'text-red-500' }
        };
        
        const config = typeConfig[type] || typeConfig.info;
        
        const toastHTML = `
          <div id="${toastId}" class="toast-card mb-3 border-l-4 ${config.bg} border-l-current dark:bg-gray-800 dark:border-gray-600">
            <div class="flex items-center gap-3">
              <span class="text-lg">${config.icon}</span>
              <p class="text-sm font-medium text-gray-900 dark:text-gray-100">${message}</p>
              <button onclick="dismissToast('${toastId}')" class="ml-auto text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        `;
        
        toast.insertAdjacentHTML('beforeend', toastHTML);
        toast.classList.remove('hidden');
        
        // Auto-dismiss after duration
        setTimeout(() => {
          dismissToast(toastId);
        }, duration);
      }
      
      // Dismiss specific toast
      function dismissToast(toastId) {
        const toastElement = document.getElementById(toastId);
        if (toastElement) {
          toastElement.remove();
          
          // Hide toast container if no more toasts
          const toast = $('#toast');
          if (toast.children.length === 0) {
            toast.classList.add('hidden');
          }
        }
      }
      
      // Clear all toasts
      function clearAllToasts() {
        const toast = $('#toast');
        toast.innerHTML = '';
        toast.classList.add('hidden');
      }

      // Close notification panel when clicking outside 
      document.addEventListener('click', function(e) {
        const panel = $('#notificationPanel');
        const bell = $('#notificationBell');

        if (panel && !panel.contains(e.target) && !bell.contains(e.target)) {
          panel.classList.add('hidden');
        }
      }); 
      */

      // Minimal simulation using centralized notifications
      function simulateDashboardNotifications() {
        try {
          // Financial updates (every 2 minutes)
          setInterval(() => {
            if (!window.NotificationCenter) return;
            if (Math.random() < 0.2) {
              const updates = [
                'Cash balance updated: ₱ ' + (Math.floor(Math.random()*100000)+50000).toLocaleString('en-US'),
                'New AR transaction posted',
                'AP payment processed to vendor',
                'Revenue milestone: target progress updated'
              ];
              const msg = updates[Math.floor(Math.random()*updates.length)];
              NotificationCenter.notify('success', msg);
            }
          }, 120000);

          // System alerts (every 3 minutes)
          setInterval(() => {
            if (!window.NotificationCenter) return;
            if (Math.random() < 0.15) {
              const alerts = [
                'Dashboard data refreshed',
                'New user login detected',
                'All systems operational',
                'Database connection stable'
              ];
              const msg = alerts[Math.floor(Math.random()*alerts.length)];
              NotificationCenter.notify('info', msg);
            }
          }, 180000);
        } catch (e) { /* no-op */ }
      }

      // ===== EXPORT FUNCTIONALITY ===== 

      // Initialize export functionality
      function initExport() {
        const exportBtn = $('#exportDashboard');
        if (exportBtn) {
          exportBtn.addEventListener('click', handleExport);
        }
      }

      // Handle export button click
      async function handleExport() {
        const exportBtn = $('#exportDashboard');

        // Show loading state
        const originalText = exportBtn.innerHTML;
        exportBtn.innerHTML = `
          <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Exporting...
        `;
        exportBtn.disabled = true;

        try {
          await generateDashboardPDF();
          if (window.NotificationCenter) { NotificationCenter.notify('success','Dashboard exported successfully!'); }
        } catch (error) {
          console.error('Export failed:', error);
          if (window.NotificationCenter) { NotificationCenter.notify('error','Export failed. Please try again.'); }
        } finally {
          // Restore original button state
          exportBtn.innerHTML = originalText;
          exportBtn.disabled = false;
        }
      }

      // Generate PDF with dashboard data
      async function generateDashboardPDF() {
        const { jsPDF } = window.jspdf;

        // Create new PDF document
        const pdf = new jsPDF({
          orientation: 'portrait',
          unit: 'mm',
          format: 'a4'
        });

        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const margin = 20;
        let currentY = margin;

        // Add logo watermark (centered, 0.5 opacity)
        try {
          // Load logo image
          const logoImg = new Image();
          logoImg.crossOrigin = 'anonymous';

          await new Promise((resolve, reject) => {
            logoImg.onload = resolve;
            logoImg.onerror = reject;
            logoImg.src = 'logo2.png';
          });

          // Calculate logo dimensions (maintain aspect ratio, max 80mm wide)
          const logoMaxWidth = 80;
          const logoAspectRatio = logoImg.width / logoImg.height;
          const logoWidth = Math.min(logoMaxWidth, logoImg.width);
          const logoHeight = logoWidth / logoAspectRatio;

          // Center logo on page
          const logoX = (pageWidth - logoWidth) / 2;
          const logoY = (pageHeight - logoHeight) / 2;

          // Add logo with 0.2 opacity as watermark (stamp-like appearance)
          pdf.saveGraphicsState();
          pdf.setGState(new pdf.GState({ opacity: 0.2 }));
          pdf.addImage(logoImg, 'PNG', logoX, logoY, logoWidth, logoHeight);
          pdf.restoreGraphicsState();
        } catch (error) {
          console.warn('Could not load logo for watermark:', error);
        }

        // Add header
        pdf.setFontSize(24);
        pdf.setFont('helvetica', 'bold');
        pdf.text('Financial Dashboard Report', margin, currentY);
        currentY += 15;

        // Add generation date
        pdf.setFontSize(12);
        pdf.setFont('helvetica', 'normal');
        const now = new Date();
        pdf.text(`Generated on: ${now.toLocaleDateString()} ${now.toLocaleTimeString()}`, margin, currentY);
        currentY += 10;

        // Add current month
        pdf.text(`Report Period: ${dashboardData.currentMonth}`, margin, currentY);
        currentY += 20;

        // Add KPI Summary
        pdf.setFontSize(16);
        pdf.setFont('helvetica', 'bold');
        pdf.text('Key Performance Indicators', margin, currentY);
        currentY += 15;

        pdf.setFontSize(12);
        pdf.setFont('helvetica', 'normal');

        const kpis = [
          { label: 'Cash Balance', value: dashboardData.cashBalance },
          { label: 'AR Outstanding', value: dashboardData.arOutstanding },
          { label: 'AP Outstanding', value: dashboardData.apOutstanding },
          { label: 'Revenue (MTD)', value: dashboardData.revenueMTD }
        ];

        kpis.forEach(kpi => {
          if (currentY > pageHeight - 30) {
            pdf.addPage();
            currentY = margin;
          }

          pdf.text(`${kpi.label}: PHP ${kpi.value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`, margin, currentY);
          currentY += 8;
        });

        currentY += 10;

        // Add Monthly Summary
        pdf.setFontSize(16);
        pdf.setFont('helvetica', 'bold');
        pdf.text('Monthly Summary', margin, currentY);
        currentY += 15;

        pdf.setFontSize(12);
        pdf.setFont('helvetica', 'normal');

        // Get monthly summary data from PHP
        const monthlyData = <?php echo json_encode($data['monthly_summary']); ?>;

        const monthlyItems = [
          { label: 'Total Revenue', value: monthlyData.total_revenue },
          { label: 'Total Expenses', value: monthlyData.total_expenses },
          { label: 'Net Income', value: monthlyData.net_income }
        ];

        monthlyItems.forEach(item => {
          if (currentY > pageHeight - 30) {
            pdf.addPage();
            currentY = margin;
          }

          pdf.text(`${item.label}: PHP ${item.value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`, margin, currentY);
          currentY += 8;
        });

        currentY += 20;

        // Add Recent Transactions
        pdf.setFontSize(16);
        pdf.setFont('helvetica', 'bold');
        pdf.text('Recent Transactions', margin, currentY);
        currentY += 15;

        // Get transactions data from PHP
        const transactions = <?php echo json_encode($data['recent_transactions']); ?>;

        if (transactions && transactions.length > 0) {
          pdf.setFontSize(10);
          pdf.setFont('helvetica', 'normal');

          // Table headers
          const headers = ['Date', 'Description', 'Type', 'Amount'];
          const colWidths = [25, 80, 25, 35];
          let startX = margin;

          headers.forEach((header, index) => {
            pdf.setFont('helvetica', 'bold');
            pdf.text(header, startX, currentY);
            startX += colWidths[index];
          });

          currentY += 8;

          // Table rows
          pdf.setFont('helvetica', 'normal');
          transactions.slice(0, 10).forEach(transaction => { // Limit to 10 transactions
            if (currentY > pageHeight - 20) {
              pdf.addPage();
              currentY = margin;

              // Repeat headers on new page
              startX = margin;
              headers.forEach((header, index) => {
                pdf.setFont('helvetica', 'bold');
                pdf.text(header, startX, currentY);
                startX += colWidths[index];
              });
              currentY += 8;
              pdf.setFont('helvetica', 'normal');
            }

            startX = margin;
            const date = new Date(transaction.date).toLocaleDateString('en-US', {
              month: 'short',
              day: 'numeric',
              year: 'numeric'
            });

            const amount = (transaction.entry_type === 'debit' && transaction.type === 'Expense' ? '-' : '') +
                          'PHP ' + parseFloat(transaction.amount).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                          });

            const rowData = [
              date,
              transaction.description ? transaction.description.substring(0, 25) + (transaction.description.length > 25 ? '...' : '') : '',
              transaction.type || 'Transaction',
              amount
            ];

            rowData.forEach((data, index) => {
              pdf.text(data, startX, currentY);
              startX += colWidths[index];
            });

            currentY += 6;
          });
        } else {
          pdf.setFontSize(12);
          pdf.text('No recent transactions found.', margin, currentY);
        }

        currentY += 20;

        // Add Sales Trend Summary
        pdf.setFontSize(16);
        pdf.setFont('helvetica', 'bold');
        pdf.text('Sales Trend Summary', margin, currentY);
        currentY += 15;

        const salesData = dashboardData.salesTrend;
        if (salesData && salesData.length > 0) {
          pdf.setFontSize(12);
          pdf.setFont('helvetica', 'normal');

          // Calculate summary statistics
          const totalSales = salesData.reduce((sum, item) => sum + parseFloat(item.sales), 0);
          const avgSales = totalSales / salesData.length;
          const maxSales = Math.max(...salesData.map(item => parseFloat(item.sales)));
          const minSales = Math.min(...salesData.map(item => parseFloat(item.sales)));

          const stats = [
            `Total Sales: PHP ${totalSales.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`,
            `Average Daily Sales: PHP ${avgSales.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`,
            `Highest Daily Sales: PHP ${maxSales.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`,
            `Lowest Daily Sales: PHP ${minSales.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`
          ];

          stats.forEach(stat => {
            if (currentY > pageHeight - 20) {
              pdf.addPage();
              currentY = margin;
            }
            pdf.text(stat, margin, currentY);
            currentY += 8;
          });
        }

        // Add footer
        const totalPages = pdf.internal.getNumberOfPages();
        for (let i = 1; i <= totalPages; i++) {
          pdf.setPage(i);
          pdf.setFontSize(8);
          pdf.setFont('helvetica', 'normal');
          pdf.text(`Page ${i} of ${totalPages}`, pageWidth - 30, pageHeight - 10);
          pdf.text('Generated by ATIERA Financial Suite', margin, pageHeight - 10);
        }

        // Save the PDF
        const fileName = `dashboard-report-${now.getFullYear()}${(now.getMonth()+1).toString().padStart(2,'0')}${now.getDate().toString().padStart(2,'0')}.pdf`;
        pdf.save(fileName);
      }

      // Initialize export functionality when DOM is loaded
      document.addEventListener('DOMContentLoaded', () => {
        // ... existing initialization code ...
        initExport();
      });

  </script>



  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script>
  // Fix legacy encoding artifacts for currency (₱ -> ₱)
  document.addEventListener('DOMContentLoaded', function() {
    try {
      const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
      const nodes = [];
      while (walker.nextNode()) nodes.push(walker.currentNode);
      nodes.forEach(n => { n.nodeValue = n.nodeValue.replace(/\uFFFD,\uFFFD/g, '₱ '); });
    } catch (e) {}
  });
  </script>
</body>
</html>
