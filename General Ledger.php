<?php
require_once 'includes/auth.php';
$auth = new Auth();
$auth->requireAuth();

$user = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <?php if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(16)); }
  ?>
  <meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES); ?>"/>
  <title>Financial - General Ledger</title>
  <link rel="icon" type="image/png" href="logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="responsive.css">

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

      /* Watermark tuning */
      --wm-opacity:.08;   /* lighter=.06 / darker=.12 */
      --wm-max-w:900px;   /* absolute width cap */
      --wm-max-h:70vh;    /* vertical cap */
      --wm-scale:0.65;    /* ~65% of table width */
    }
    
    /* Dark mode variables */
    html.dark {
      --ink: #e5e7eb;
      --muted: #9ca3af;
      --card-bg: rgba(17,24,39,.92);
      --card-border: rgba(71,85,105,.55);
    }

    body{ background:#fff; color:var(--ink); }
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

    .navbar { 
      background: linear-gradient(135deg, var(--brand) 0%, var(--brand-600) 100%);
      color:#fff; 
      height: 3.5rem !important;
      min-height: 3.5rem !important;
      max-height: 3.5rem !important;
      box-shadow: 0 4px 20px rgba(15, 28, 73, 0.15);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .navbar * { color:white !important; }

    .nav-input {
      background: rgba(255, 255, 255, 0.18);
      border: 1px solid rgba(255, 255, 255, 0.35);
      padding: 0.5rem 1rem;
      border-radius: 8px;
      color: white;
      font-size: 0.875rem;
      transition: all 0.2s;
      font-weight: 500;
      letter-spacing: 0.025em;
    }

    .nav-input:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.25);
      border-color: rgba(255, 255, 255, 0.5);
    }

    .nav-input::placeholder { color: rgba(255, 255, 255, 0.7); }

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

    .navbar a[href="index.php"] {
      transition: all 0.3s ease;
    }

    .navbar a[href="index.php"]:hover {
      transform: scale(1.05);
    }

    .navbar a[href="index.php"] span {
      background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%);
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    /* Simplified loading animations */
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
    }
    
    /* Card hover effects */
    .ledger-card {
      transition: all 0.3s ease;
    }

    .ledger-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    /* Loading screen transitions */
    #globalLoader {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Button loading states */
    .btn-loading {
      position: relative;
      pointer-events: none;
    }
    
    .btn-loading::after {
      content: '';
      position: absolute;
      width: 16px;
      height: 16px;
      top: 50%;
      left: 50%;
      margin-left: -8px;
      margin-top: -8px;
      border: 2px solid transparent;
      border-top: 2px solid currentColor;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    /* Dark Mode Enhanced Styles */
    html.dark .navbar {
      background: linear-gradient(135deg, rgba(15, 28, 73, 0.95) 0%, rgba(12, 23, 60, 0.95) 100%);
      border-bottom-color: rgba(255, 255, 255, 0.1);
    }

    /* Cards / Buttons / Tabs */
    .card{ background:var(--card-bg); border-radius:14px; border:1px solid var(--card-border); box-shadow:0 6px 18px rgba(2,6,23,.04) }
    html.dark .card{ box-shadow:0 16px 48px rgba(0,0,0,.5); }
    
    /* Enhanced Button Styling to match Dashboard */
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
      color: var(--ink);
    }
    .btn-brand{ background:var(--brand); color:#fff !important } 
    .btn-brand:hover{ background:var(--brand-600); transform: translateY(-1px); }
    .btn-soft{ background:var(--card-bg); border:1px solid var(--card-border); color:var(--ink) } 
    .btn-soft:hover{ background:rgba(31,41,55,.92); transform: translateY(-1px); }
    html.dark .btn-soft{ background:var(--card-bg); border-color:var(--card-border); color:var(--ink); }
    html.dark .btn-soft:hover{ background:rgba(31,41,55,.92); }
    
    .tab-pill{ padding:.4rem .8rem; border-radius:9999px; border:1px solid var(--card-border); font-weight:700; font-size:.9rem; color:var(--ink); transition: all 0.2s; }
    .tab-pill.active{ background:var(--brand); color:#fff; border-color:var(--brand) }
    .tab-pill:hover{ background: rgba(15,28,73,.05); }
    
    /* Enhanced Form Elements */
    .form-input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid var(--card-border);
      border-radius: 8px;
      font-size: 0.875rem;
      transition: border-color 0.2s, box-shadow 0.2s;
      background: var(--card-bg);
      color: var(--ink);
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

    .sidebar-transition{ transition:transform .28s ease }
    .overlay{ display:none } .overlay.active{ display:block; position:fixed; inset:0; background:rgba(0,0,0,.35); z-index:40 }

    /* Enhanced Sidebar */
    #sidebar {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-right: 1px solid rgba(0, 0, 0, 0.1);
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05);
    }
    
    .sidebar-item {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      width: 100%;
      padding: 0.5rem 0.75rem;
      border-radius: 12px;
      margin: 2px 8px;
      transition: all 0.3s ease;
      border: 1px solid transparent;
      color: var(--ink);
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
      color: var(--brand);
      font-weight: 700;
    }
    
    /* Dark Mode Enhanced Styles */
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

    th, td { white-space: nowrap; }
    thead tr { background: #f8fafc; }
    /* table row hover unified in responsive.css */
    /* table header (dark mode) unified in responsive.css */
    /* table row hover (dark mode) unified in responsive.css */
    .empty-state { border: 2px dashed var(--card-border); border-radius: 12px; padding: 20px; text-align: center; color: var(--muted); }

    .print-only{ display:none; }
    @media print{
      header,#contextBar,aside,.no-print,#toast{ display:none !important; }
      body{ background:#fff; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
      .card{ box-shadow:none; border:0; }
      .print-only{ display:block !important; }
      thead{ display:table-header-group; }
      @page{ margin:16mm 14mm; }

      .print-header{ border-bottom:1px solid #e5e7eb; margin-bottom:12px; padding-bottom:8px; position:relative; z-index:2; }
      .print-header .title{ font-size:18px; font-weight:800; }
      .print-header .sub{ font-size:12px; color:#334155; }
      .logo-line{ display:flex; align-items:center; gap:12px; }
      .logo-line img{ height:38px; width:auto; }

      .table-wrap, .table-wrap table{ position:relative; z-index:1; }

      .table-wrap #printWM{
        display:block !important;
        position:absolute; inset:0; z-index:0; pointer-events:none;
        display:flex; align-items:center; justify-content:center;
      }
      .table-wrap #printWM img{
        width:clamp(260px, 50%, var(--wm-max-w));
        max-height:var(--wm-max-h);
        height:auto;
        opacity:var(--wm-opacity);
        filter:grayscale(12%);
      }
    }
    
    /* Dark mode specific styles */
    html.dark .btn{ color:var(--ink); }
    
    #contextBar {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--card-border);
      padding: 0 1rem;
    }

    html.dark #contextBar {
      background: rgba(15, 23, 42, 0.9);
    }

    html.dark .text-slate-800 { color: var(--ink); }
    html.dark .text-slate-500 { color: var(--muted); }
    
    /* Dark mode for tables */
    /* table header (dark mode) unified in responsive.css */
    
    /* table row hover (dark mode) unified in responsive.css */
    
    html.dark .empty-state {
      border-color: var(--border);
      color: var(--muted);
    }
    
    /* Consolidated dark mode styles */
    html.dark .bg-blue-50 { background: rgba(30,58,138,.2); border-color: rgba(59,130,246,.3); }
    html.dark .bg-green-50 { background: rgba(5,122,85,.2); border-color: rgba(16,185,129,.3); }
    html.dark .bg-slate-50 { background: rgba(51,65,85,.2); border-color: rgba(100,116,139,.3); }
    html.dark .text-blue-800 { color: #93c5fd; }
    html.dark .text-green-800 { color: #6ee7b7; }
    html.dark .text-slate-800 { color: #e2e8f0; }
    html.dark .text-blue-600, html.dark .text-green-600 { color: #60a5fa; }
    html.dark .text-slate-600 { color: #94a3b8; }
    html.dark .text-slate-700 { color: var(--muted); }
    html.dark .text-slate-500 { color: var(--muted); }
    html.dark .border-slate-200, html.dark .border-slate-100 { border-color: var(--card-border); }
    html.dark input[type="date"], html.dark select { background: var(--card-bg); border-color: var(--card-border); color: var(--ink); }
    html.dark input[type="date"]:focus, html.dark select:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(15,28,73,.15); }
    html.dark .hover\:bg-blue-50:hover { background-color: rgba(30,58,138,.2); }
    html.dark .hover\:bg-slate-50:hover { background-color: rgba(51,65,85,.2); }
    html.dark .hover\:bg-red-50:hover { background-color: rgba(239,68,68,.2); }

    /* Notification System */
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
    
    /* Dark mode overrides for notification panel */
    html.dark #notificationPanel {
      background: rgba(17,24,39,.95);
      border-color: rgba(71,85,105,.55);
      backdrop-filter: blur(20px);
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
        z-index: 30;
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
      
      .notification-panel {
        width: calc(100vw - 2rem);
        right: 1rem;
        left: 1rem;
      }
      
      .navbar .nav-input {
        display: none;
      }
      
      .navbar .clockWrap {
        display: none;
      }
      
      #contextBar {
        padding: 0 1rem;
      }
      
      #contextTabs {
        flex-wrap: wrap;
        gap: 0.5rem;
      }
      
      .tab-pill {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
      }
      
      .form-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
      
      .form-input {
        font-size: 16px; /* Prevents zoom on iOS */
      }
      
      /* Improve main content spacing on mobile */
      main {
        padding-left: 0;
        padding-right: 0;
      }
      
      .modal-panel {
        width: calc(100vw - 2rem);
        margin: 1rem;
      }
      
      /* Fix sidebar responsiveness */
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
    
    @media (min-width: 641px) and (max-width: 1024px) {
      .container {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
      }
      
      .grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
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
      
      .form-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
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
      
      .form-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
      }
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
      
      .form-input {
        min-height: 44px;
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
    
    /* Enhanced Table Responsive Styling */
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
    
    /* Print Styles */
    @media print {
      .navbar,
      .sidebar,
      .notification-panel,
      .modal,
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
    
    /* Dark mode scrollbar for notifications */
    html.dark #notificationPanel::-webkit-scrollbar {
      width: 6px;
    }
    
    html.dark #notificationPanel::-webkit-scrollbar-track {
      background: #374151;
    }
    
    html.dark #notificationPanel::-webkit-scrollbar-thumb {
      background: #6b7280;
    }
    
html.dark #notificationPanel::-webkit-scrollbar-thumb:hover {
      background: #9ca3af;
    }
    
    /* Native dialog backdrop styling */
    dialog.fixed{ border:0; background:transparent; }
    dialog::backdrop{ background: rgba(0,0,0,0.5); }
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
        <h2 class="text-2xl font-bold text-white mb-2">Loading General Ledger</h2>
        <p class="text-slate-300 text-sm">Preparing your financial records...</p>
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
        <img src="logo2.png" alt="ATIÉRA" class="h-8 w-auto sm:h-10" draggable="false">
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
                <button id="closeMobileSearch" class="p-1 rounded hover:bg-gray-100 dark:hover:bg-white-700 transition-colors">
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
        <button id="notificationBell" type="button" class="p-2 rounded hover:bg-white/10 text-white relative" title="Notifications" onclick="toggleNotificationPanel()">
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
            <span id="liveDateMobile"></span> • <span id="liveTimeMobile" class="font-mono"></span>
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
        <span id="contextTitle" class="font-semibold" style="color: var(--ink)">General Ledger</span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2 items-center">
        <a class="tab-pill" href="#General%20Ledger/gl-je">Journal Entries</a>
        <a class="tab-pill" href="#General%20Ledger/gl-coa">Chart of Accounts</a>
        <a class="tab-pill" href="#General%20Ledger/gl-tb">Trial Balance</a>
        <a class="tab-pill" href="#General%20Ledger/gl-ledger">Ledger Report</a>
        <?php if (!empty($user) && (int)($user['role_id'] ?? 0) === 4): ?>
        <button type="button" class="btn btn-soft ml-2 no-print" onclick="openResetLedgerModal()" title="Purge all journal data and reset account balances">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-7 0a1 1 0 011-1h4a1 1 0 011 1m-7 0h8"/></svg>
          Reset Ledger
        </button>
        <?php endif; ?>
      </nav>
    </div>
  </div>

  <!-- PRINT HEADER (print-only) -->
  <div id="printHeader" class="print-only px-2">  
    <div class="print-header">
      <div class="logo-line">
        <img src="logo.png" alt="ATIERA logo">
        <div> 
          <div class="title" id="printTitle">ATIERA — General Ledger — Journal Entries</div>
          <div class="sub">Prepared <span id="printWhen"></span> • <span id="printContext">All records</span></div>
        </div>
      </div>
    </div>
  </div>

  <!-- PRINT WATERMARK (logo only; moved to active table on print) -->
  <div id="printWM" class="print-only" aria-hidden="true">
    <img src="logo.png" alt="Logo watermark">
  </div>

  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row gap-6 py-6">
      <div id="overlay" class="overlay"></div>

      <!-- Sidebar -->
      <aside id="sidebar" class="fixed lg:static left-0 top-14 lg:top-auto w-64 lg:w-60 h-[calc(100vh-56px)] lg:h-auto bg-white dark:bg-gray-800 border-r border-[var(--card-border)] sidebar-transition -translate-x-full lg:translate-x-0 z-0 overflow-y-auto lg:flex-shrink-0">
      <nav id="sidebarNav" class="p-3 space-y-1">
        <div class="text-[11px] uppercase tracking-widest px-2 pt-2 pb-1" style="color: var(--muted)">Navigation</div>

        <a class="sidebar-item" href="index.php"><span>Dashboard</span></a>
        <a class="sidebar-item active" href="General Ledger.php"><span>General Ledger</span></a>
        <a class="sidebar-item" href="Accounts Receivable.php"><span>Accounts Receivable</span></a>
        <a class="sidebar-item" href="Collections.php"><span>Collections</span></a>
        <a class="sidebar-item" href="Accounts Payable.php"><span>Accounts Payable</span></a>
        <a class="sidebar-item" href="Disbursement.php"><span>Disbursement</span></a>
        <a class="sidebar-item" href="Budget Management.php"><span>Budget Management</span></a>
        <a class="sidebar-item" href="Reports.php"><span>Reports</span></a>

        </nav>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 space-y-6 overflow-y-auto min-h-[calc(100vh-8rem)] lg:pr-2">
      <section id="contentHost" class="space-y-6">
         <!-- Main Content Header -->
         <div class="mb-6">
           <div class="flex flex-col md:flex-row md:items-center justify-between mb-4 gap-4">
             <div>
               <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">FINANCIAL SYSTEM</div>
               <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">General Ledger</h2>
             </div>
           </div>
         </div>
      </section>
      </main>
    </div>
  </div>

    <!-- MODALS -->
    <!-- Create Journal Entry Modal -->
    <dialog id="createJournalEntryModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Create Journal Entry</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Record a new financial transaction</p>
            </div>
            <button type="button" onclick="closeCreateJournalEntryModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" aria-label="Close">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <form id="journalEntryForm" class="p-6 space-y-6">
            <!-- Entry Date -->
            <div>
              <label for="entry-date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Entry Date *</label>
              <input type="date" id="entry-date" name="entry-date" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
            </div>

            <!-- Account Selection -->
            <div>
              <label for="entry-account" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account *</label>
              <select id="entry-account" name="entry-account" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
                <option value="">Select Account</option>
              </select>
            </div>

            <!-- Transaction Type -->
            <fieldset>
              <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Transaction Type *</legend>
              <div class="flex gap-4" role="radiogroup">
                <label for="entry-type-debit" class="flex items-center">
                  <input type="radio" id="entry-type-debit" name="transaction-type" value="debit" class="mr-2" required>
                  <span class="text-sm text-gray-700 dark:text-gray-300">Debit</span>
                </label>
                <label for="entry-type-credit" class="flex items-center">
                  <input type="radio" id="entry-type-credit" name="transaction-type" value="credit" class="mr-2" required>
                  <span class="text-sm text-gray-700 dark:text-gray-300">Credit</span>
                </label>
              </div>
            </fieldset>

            <!-- Amount -->
            <div>
              <label for="entry-amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount (₱) *</label>
              <input type="number" id="entry-amount" name="entry-amount" step="0.01" min="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" placeholder="0.00" required>
            </div>

            <!-- Description -->
            <div>
              <label for="entry-description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description *</label>
              <textarea id="entry-description" name="entry-description" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" placeholder="Enter transaction description..." required></textarea>
            </div>

            <!-- Reference -->
            <div>
              <label for="entry-reference" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference (Optional)</label>
              <input type="text" id="entry-reference" name="entry-reference" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" placeholder="Reference number or note">
            </div>
          </form>

          <div class="flex items-center justify-between p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
            <div class="text-sm text-gray-600 dark:text-gray-400">
              * Required fields
            </div>
            <div class="flex gap-3">
              <button type="button" class="btn btn-soft" onclick="closeCreateJournalEntryModal()">Cancel</button>
              <button type="button" class="btn btn-brand" onclick="saveJournalEntry()">Save Entry</button>
            </div>
          </div>
        </div>
      </div>
    </dialog>

    <!-- Reset Ledger Confirmation (Admin) -->
    <dialog id="resetLedgerModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-lg w-full overflow-hidden">
          <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Reset General Ledger</h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">This will permanently delete all journal entries and reset all account balances to 0. This action cannot be undone.</p>
          </div>
          <div class="p-6 flex items-center justify-end gap-3">
            <button type="button" class="btn btn-soft" onclick="closeResetLedgerModal()">Cancel</button>
            <button type="button" class="btn btn-brand" onclick="confirmResetLedger()">Yes, Reset</button>
          </div>
        </div>
      </div>
    </dialog>

    <!-- Edit Journal Entry Modal -->
    <dialog id="editJournalEntryModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Journal Entry</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Modify existing transaction details</p>
            </div>
            <button type="button" onclick="closeEditJournalEntryModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" aria-label="Close">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <form id="editJournalEntryForm" class="p-6 space-y-6">
            <input type="hidden" id="edit-entry-id">
            <!-- Entry Date -->
            <div>
              <label for="edit-entry-date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Entry Date *</label>
              <input type="date" id="edit-entry-date" name="edit-entry-date" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required aria-describedby="edit-entry-date-help">
            </div>

            <!-- Account Selection -->
            <div>
              <label for="edit-entry-account" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account *</label>
              <select id="edit-entry-account" name="edit-entry-account" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required aria-describedby="edit-entry-account-help">
                <option value="">Select Account</option>
                <!-- Accounts will be populated dynamically -->
              </select>
            </div>

            <!-- Transaction Type -->
            <fieldset>
              <legend class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Transaction Type *</legend>
              <div class="flex gap-4" role="radiogroup" aria-labelledby="edit-transaction-type-legend">
                <label for="edit-transaction-type-debit" class="flex items-center">
                  <input type="radio" id="edit-transaction-type-debit" name="edit-transaction-type" value="debit" class="mr-2" required aria-describedby="edit-transaction-type-help">
                  <span class="text-sm text-gray-700 dark:text-gray-300">Debit</span>
                </label>
                <label for="edit-transaction-type-credit" class="flex items-center">
                  <input type="radio" id="edit-transaction-type-credit" name="edit-transaction-type" value="credit" class="mr-2" required aria-describedby="edit-transaction-type-help">
                  <span class="text-sm text-gray-700 dark:text-gray-300">Credit</span>
                </label>
              </div>
            </fieldset>

            <!-- Amount -->
            <div>
              <label for="edit-entry-amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount (₱) *</label>
              <input type="number" id="edit-entry-amount" name="edit-entry-amount" step="0.01" min="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" placeholder="0.00" required aria-describedby="edit-entry-amount-help">
            </div>

            <!-- Description -->
            <div>
              <label for="edit-entry-description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description *</label>
              <textarea id="edit-entry-description" name="edit-entry-description" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" placeholder="Enter transaction description..." required aria-describedby="edit-entry-description-help"></textarea>
            </div>

            <!-- Reference -->
            <div>
              <label for="edit-entry-reference" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference (Optional)</label>
              <input type="text" id="edit-entry-reference" name="edit-entry-reference" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" placeholder="Reference number or note" aria-describedby="edit-entry-reference-help">
            </div>
          </form>

          <div class="flex items-center justify-between p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
            <div class="text-sm text-gray-600 dark:text-gray-400">
              * Required fields
            </div>
            <div class="flex gap-3">
              <button type="button" class="btn btn-soft" onclick="closeEditJournalEntryModal()">Cancel</button>
              <button type="button" class="btn btn-brand" onclick="updateJournalEntry()">Update Entry</button>
            </div>
          </div>
        </div>
      </div>
    </dialog>

    <!-- Delete Confirmation Modal -->
    <dialog id="deleteConfirmationModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
          <div class="p-6">
            <div class="flex items-center mb-4">
              <div class="flex-shrink-0 w-12 h-12 bg-red-100 dark:bg-red-900/20 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Journal Entry</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">This action cannot be undone.</p>
              </div>
            </div>

            <div class="mb-6">
              <p class="text-sm text-gray-700 dark:text-gray-300">
                Are you sure you want to delete this journal entry? This will permanently remove the transaction from the ledger.
              </p>
            </div>

            <div class="flex gap-3">
              <button type="button" class="flex-1 btn btn-soft" onclick="closeDeleteConfirmationModal()">Cancel</button>
              <button type="button" class="flex-1 btn bg-red-600 hover:bg-red-700 text-white" onclick="confirmDeleteJournalEntry()">Delete</button>
            </div>
          </div>
        </div>
      </div>
    </dialog>

    <!-- View Journal Entry Modal -->
    <dialog id="viewJournalEntryModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-xl w-full max-h-[90vh] overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Journal Entry</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Read-only details</p>
            </div>
            <button type="button" onclick="closeViewJournalEntryModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" aria-label="Close">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <div class="text-xs text-gray-500">Date</div>
                <div id="view-entry-date" class="font-medium text-gray-900 dark:text-gray-100">-</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Reference</div>
                <div id="view-entry-reference" class="font-mono text-gray-900 dark:text-gray-100">-</div>
              </div>
              <div class="col-span-2">
                <div class="text-xs text-gray-500">Account</div>
                <div id="view-entry-account" class="font-medium text-gray-900 dark:text-gray-100">-</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Type</div>
                <div id="view-entry-type" class="text-gray-900 dark:text-gray-100">-</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Amount</div>
                <div id="view-entry-amount" class="font-mono text-gray-900 dark:text-gray-100">-</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Status</div>
                <div id="view-entry-status" class="text-gray-900 dark:text-gray-100">-</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Created</div>
                <div id="view-entry-created" class="text-gray-900 dark:text-gray-100">-</div>
              </div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Description</div>
              <div id="view-entry-description" class="text-gray-900 dark:text-gray-100">-</div>
            </div>
          </div>

          <div class="flex items-center justify-end p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
            <button type="button" class="btn btn-brand" onclick="closeViewJournalEntryModal()">Close</button>
          </div>
        </div>
      </div>
    </dialog>

    <!-- Trial Balance Modal -->
    <dialog id="trialBalanceModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Trial Balance Report</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Comprehensive view of all account balances</p>
            </div>
            <button type="button" onclick="closeTrialBalanceModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" aria-label="Close">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <div class="p-6">
            <!-- Modal Filter Section -->
            <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4 mb-6">
              <div class="flex flex-wrap gap-4 items-end">
                <div>
                  <label for="modal-tb-as-of-date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">As of Date</label>
                  <input type="date" id="modal-tb-as-of-date" class="w-40 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>
                <div>
                  <label for="modal-tb-account-category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Category</label>
                  <select id="modal-tb-account-category" class="w-40 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <option value="">All Categories</option>
                    <option value="asset">Assets</option>
                    <option value="liability">Liabilities</option>
                    <option value="equity">Equity</option>
                    <option value="revenue">Revenue</option>
                    <option value="expense">Expenses</option>
                  </select>
                </div>
                <button type="button" class="btn btn-brand px-6" onclick="generateModalTrialBalance()">Generate Report</button>
                <button type="button" class="btn btn-soft px-6" onclick="resetModalTrialBalance()">Reset</button>
              </div>
            </div>

            <!-- Modal Content Area -->
            <div id="trialBalanceModalContent" class="space-y-6">
              <!-- Loading State -->
              <div class="flex items-center justify-center py-12">
                <div class="text-center">
                  <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto mb-4"></div>
                  <p class="text-gray-600 dark:text-gray-400">Loading Trial Balance...</p>
                </div>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
            <div class="text-sm text-gray-600 dark:text-gray-400">
              <span id="trialBalanceCount">0</span> accounts • Generated on <span id="trialBalanceDate"></span>
            </div>
            <div class="flex gap-3">
              <button type="button" class="btn btn-soft" onclick="exportTrialBalance()">Export CSV</button>
              <button type="button" class="btn btn-soft" onclick="printTrialBalanceModal()">Print</button>
              <button type="button" class="btn btn-brand" onclick="closeTrialBalanceModal()">Close</button>
            </div>
          </div>
        </div>
      </div>
    </dialog>

    <!-- Ledger Report Modal -->
    <dialog id="ledgerReportModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Ledger Report</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Detailed transaction history for selected account</p>
            </div>
            <button type="button" onclick="closeLedgerReportModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" aria-label="Close">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <div class="p-6">
            <!-- Modal Filter Section -->
            <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4 mb-6">
              <div class="flex flex-wrap gap-4 items-end">
                <div>
                  <label for="modal-ledger-account" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account</label>
                  <select id="modal-ledger-account" class="w-48 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <option value="">Select Account</option>
                    <!-- Accounts will be populated dynamically -->
                  </select>
                </div>
                <div>
                  <label for="modal-ledger-from-date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Date</label>
                  <input type="date" id="modal-ledger-from-date" class="w-40 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>
                <div>
                  <label for="modal-ledger-to-date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">To Date</label>
                  <input type="date" id="modal-ledger-to-date" class="w-40 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>
                <button type="button" class="btn btn-brand px-6" onclick="generateModalLedgerReport()">Generate Ledger</button>
                <button type="button" class="btn btn-soft px-6" onclick="resetModalLedgerReport()">Reset</button>
              </div>
            </div>

            <!-- Modal Content Area -->
            <div id="ledgerReportModalContent" class="space-y-6">
              <!-- Loading State -->
              <div class="flex items-center justify-center py-12">
                <div class="text-center">
                  <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto mb-4"></div>
                  <p class="text-gray-600 dark:text-gray-400">Loading Ledger Report...</p>
                </div>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
            <div class="text-sm text-gray-600 dark:text-gray-400">
              <span id="ledgerTransactionCount">0</span> transactions • Final Balance: ₱<span id="ledgerFinalBalance">0.00</span>
            </div>
            <div class="flex gap-3">
              <button type="button" class="btn btn-soft" onclick="exportLedgerReport()">Export CSV</button>
              <button type="button" class="btn btn-soft" onclick="printLedgerReportModal()">Print</button>
              <button type="button" class="btn btn-brand" onclick="closeLedgerReportModal()">Close</button>
            </div>
          </div>
        </div>
      </div>
    </dialog>

    <!-- Chart of Accounts Modals -->
    
    <!-- Create Account Modal -->
    <dialog id="createAccountModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Create New Account</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Add a new account to your chart of accounts</p>
            </div>
            <button type="button" onclick="closeCreateAccountModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" aria-label="Close">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <form id="createAccountForm" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Account Code -->
              <div>
                <label for="account-code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Code *</label>
                <input type="text" id="account-code" name="account-code" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required placeholder="e.g., 1001">
              </div>

              <!-- Account Name -->
              <div>
                <label for="account-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Name *</label>
                <input type="text" id="account-name" name="account-name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required placeholder="e.g., Cash in Bank">
              </div>

              <!-- Account Category -->
              <div>
                <label for="account-category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category *</label>
                <select id="account-category" name="account-category" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
                  <option value="">Select Category</option>
                  <option value="asset">Asset</option>
                  <option value="liability">Liability</option>
                  <option value="equity">Equity</option>
                  <option value="revenue">Revenue</option>
                  <option value="expense">Expense</option>
                </select>
              </div>

              <!-- Account Type -->
              <div>
                <label for="account-type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type *</label>
                <select id="account-type" name="account-type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
                  <option value="">Select Type</option>
                  <option value="current">Current</option>
                  <option value="non-current">Non-Current</option>
                  <option value="operating">Operating</option>
                  <option value="non-operating">Non-Operating</option>
                </select>
              </div>
            </div>

            <!-- Description -->
            <div>
              <label for="account-description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
              <textarea id="account-description" name="account-description" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" placeholder="Optional description of the account"></textarea>
            </div>

            <div class="text-sm text-gray-600 dark:text-gray-400">
              * Required fields
            </div>
            <div class="flex gap-3">
              <button type="button" class="btn btn-soft" onclick="closeCreateAccountModal()">Cancel</button>
              <button type="button" class="btn btn-brand" onclick="saveAccount()">Create Account</button>
            </div>
          </form>
        </div>
      </div>
    </dialog>

    <!-- View Account Modal -->
    <dialog id="viewAccountModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Account Details</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View account information and balance</p>
            </div>
            <button type="button" onclick="closeViewAccountModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" aria-label="Close">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <div id="viewAccountContent" class="p-6">
            <!-- Content will be populated by JavaScript -->
          </div>

          <div class="flex justify-end gap-3 p-6 border-t border-gray-200 dark:border-gray-700">
            <button type="button" class="btn btn-soft" onclick="closeViewAccountModal()">Close</button>
          </div>
        </div>
      </div>
    </dialog>

    <!-- Edit Account Modal -->
    <dialog id="editAccountModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Account</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update account information</p>
            </div>
            <button type="button" onclick="closeEditAccountModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" aria-label="Close">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <form id="editAccountForm" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Account Code -->
              <div>
                <label for="edit-account-code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Code *</label>
                <input type="text" id="edit-account-code" name="edit-account-code" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
              </div>

              <!-- Account Name -->
              <div>
                <label for="edit-account-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Name *</label>
                <input type="text" id="edit-account-name" name="edit-account-name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
              </div>

              <!-- Account Category -->
              <div>
                <label for="edit-account-category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category *</label>
                <select id="edit-account-category" name="edit-account-category" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
                  <option value="">Select Category</option>
                  <option value="asset">Asset</option>
                  <option value="liability">Liability</option>
                  <option value="equity">Equity</option>
                  <option value="revenue">Revenue</option>
                  <option value="expense">Expense</option>
                </select>
              </div>

              <!-- Account Type -->
              <div>
                <label for="edit-account-type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type *</label>
                <select id="edit-account-type" name="edit-account-type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
                  <option value="">Select Type</option>
                  <option value="current">Current</option>
                  <option value="non-current">Non-Current</option>
                  <option value="operating">Operating</option>
                  <option value="non-operating">Non-Operating</option>
                </select>
              </div>
            </div>

            <!-- Description -->
            <div>
              <label for="edit-account-description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
              <textarea id="edit-account-description" name="edit-account-description" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white" placeholder="Optional description of the account"></textarea>
            </div>

            <!-- Active Status -->
            <div>
              <label class="flex items-center">
                <input type="checkbox" id="edit-account-active" name="edit-account-active" class="mr-2 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 dark:bg-gray-800" checked>
                <span class="text-sm text-gray-700 dark:text-gray-300">Account is active</span>
              </label>
            </div>

            <div class="text-sm text-gray-600 dark:text-gray-400">
              * Required fields
            </div>
            <div class="flex gap-3">
              <button type="button" class="btn btn-soft" onclick="closeEditAccountModal()">Cancel</button>
              <button type="button" class="btn btn-brand" onclick="updateAccount()">Update Account</button>
            </div>
          </form>
        </div>
      </div>
    </dialog>

    <!-- Delete Account Confirmation Modal -->
    <dialog id="deleteAccountModal" class="fixed inset-0 z-50 hidden p-0">
      <div class="w-full h-full flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
          <div class="p-6">
            <div class="flex items-center mb-4">
              <div class="flex-shrink-0 w-12 h-12 bg-red-100 dark:bg-red-900/20 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
              </div>
              <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Account</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">This action cannot be undone.</p>
              </div>
            </div>

            <div class="mb-6">
              <p class="text-sm text-gray-700 dark:text-gray-300">
                Are you sure you want to delete this account? This will permanently remove the account from your chart of accounts.
              </p>
              <p class="text-sm text-gray-700 dark:text-gray-300 mt-2">
                <strong>Warning:</strong> If this account has transactions, they may be affected.
              </p>
            </div>

            <div class="flex gap-3">
              <button type="button" class="flex-1 btn btn-soft" onclick="closeDeleteAccountModal()">Cancel</button>
              <button type="button" class="flex-1 btn bg-red-600 hover:bg-red-700 text-white" onclick="confirmDeleteAccount()">Delete Account</button>
            </div>
          </div>
        </div>
      </div>
    </dialog>
  </div>

  <script>
    const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>Array.from(r.querySelectorAll(s));
    const fmtMoney = (n,curr='PHP') => Number(n).toLocaleString(undefined,{style:'currency',currency:curr});
    const DEV_BYPASS = /^(localhost|127\.0\.0\.1)$/i.test(location.hostname);

    // Safe helpers
    const esc = (s) => String((s==null)?'':s)
      .replace(/&/g,'&amp;')
      .replace(/</g,'&lt;')
      .replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;')
      .replace(/'/g,'&#39;');

    const formatDate = (s) => {
      if (!s) return '';
      const iso = String(s).split('T')[0];
      const parts = iso.split('-');
      if (parts.length === 3) {
        const dt = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        if (!isNaN(dt)) return dt.toLocaleDateString();
      }
      const d = new Date(s);
      return isNaN(d) ? String(s) : d.toLocaleDateString();
    };

    const getCsrfToken = () => {
      var m = document.querySelector('meta[name="csrf-token"]');
      if (m && m.getAttribute) return m.getAttribute('content');
      var match = document.cookie.match(/(?:^|; )csrf_token=([^;]+)/);
      var val = match && match[1] ? match[1] : '';
      try { return decodeURIComponent(val.replace(/\+/g,'%20')); } catch(_) { return val; }
    };

    async function fetchAPI(endpoint, params = {}, method = 'GET', body = null) {
      try {
        var cleaned = {};
        Object.keys(params || {}).forEach(function(k){
          var v = params[k];
          if (v !== undefined && v !== null && String(v) !== '') cleaned[k] = v;
        });
        if (DEV_BYPASS) cleaned.bypass_auth = '1';
        
        var url = `api/v1/endpoints/${endpoint}`;
        var options = {
          method: method,
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        };
        
        // Add CSRF token for non-GET requests
        if (method !== 'GET') {
          options.headers['X-CSRF-Token'] = getCsrfToken();
          options.headers['Content-Type'] = 'application/json';
        }
        
        if (method === 'GET') {
          var urlParams = new URLSearchParams(cleaned);
          url += `?${urlParams}`;
        } else if (method === 'DELETE') {
          // For DELETE requests, put parameters in URL
          var urlParams = new URLSearchParams(cleaned);
          url += `?${urlParams}`;
        } else {
          if (body) {
            options.body = JSON.stringify(body);
          } else if (Object.keys(cleaned).length > 0) {
            options.body = JSON.stringify(cleaned);
          }
        }
        
        const response = await fetch(url, options);
        if (!response.ok) throw new Error(`Failed to fetch ${endpoint}`);
        const data = await response.json();
        return (data && data.status === "success") ? data.data : [];
      } catch (error) {
        console.error(`Error fetching ${endpoint}:`, error);
        Toast(`Failed to load ${endpoint}`);
        return [];
      }
    }

    

    function currentMonthRange(){
      const now=new Date();
      const from = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
      const to = new Date(now.getFullYear(), now.getMonth()+1, 0).toISOString().split('T')[0];
      return {from,to};
    }
    const fetchJournalEntries = (fromDate, toDate, status) => {
      const range = currentMonthRange();
      const params = { date_from: fromDate || range.from, date_to: toDate || range.to };
      if (status) params.status = status;
      return fetchAPI('journal.php', params, 'GET');
    };
    const fetchTrialBalance = (asOfDate) => fetchAPI('accounts.php', { trial_balance: '1', as_of_date: asOfDate }, 'GET');
    const fetchLedgerReport = (accountId, fromDate, toDate) => fetchAPI('journal.php', { ledger: '1', account_id: accountId, date_from: fromDate, date_to: toDate }, 'GET');
    const fetchJournalLine = async (id) => {
      const params = { id };
      if (DEV_BYPASS) params.bypass_auth = '1';
      const data = await fetchAPI('journal.php', params, 'GET');
      return data;
    };

    // Lightweight cache for account list (5 minutes)
    var _accountCache = null, _accountCacheT = 0;
    async function loadAccounts() {
      var now = Date.now();
      if (_accountCache && (now - _accountCacheT) < 5*60*1000) return _accountCache;
      var accounts = await fetchTrialBalance();
      _accountCache = accounts; _accountCacheT = now;
      return accounts;
    }

    // Focus trap for dialogs
    function attachFocusTrap(modal) {
      if (!modal) return;
      var selector = 'a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])';
      function handler(e){
        if (e.key !== 'Tab') return;
        var nodes = modal.querySelectorAll(selector);
        if (!nodes || !nodes.length) return;
        var first = nodes[0], last = nodes[nodes.length-1];
        if (e.shiftKey) {
          if (document.activeElement === first) { last.focus(); e.preventDefault(); }
        } else {
          if (document.activeElement === last) { first.focus(); e.preventDefault(); }
        }
      }
      modal._focusTrap = handler;
      modal.addEventListener('keydown', handler);
    }
    function detachFocusTrap(modal){ if (modal && modal._focusTrap){ modal.removeEventListener('keydown', modal._focusTrap); delete modal._focusTrap; } }

    const Loader=(()=>{const el=$('#globalLoader');let on=false,t0=0;const MIN=250;
      function show(){if(on)return;on=true;t0=performance.now();el.classList.remove('hidden');el.classList.add('flex');}
      function hide(){if(!on)return;const d=Math.max(0,MIN-(performance.now()-t0));setTimeout(()=>{el.classList.add('hidden');el.classList.remove('flex');on=false;},d);}
      async function wrap(job){show();try{return typeof job==='function'?await job():await job;}finally{hide();}}
      return{show,hide,wrap};
    })();
    const Toast=(msg,ms=1500)=>{
      const t=$('#toast');
      if(!t) return;
      t.setAttribute('role','status');
      t.setAttribute('aria-live','polite');
      t.textContent='';
      const card=document.createElement('div');
      card.className='toast-card bg-white border border-[var(--card-border)] rounded-md px-3 py-2 shadow';
      card.textContent=String(msg ?? '');
      t.appendChild(card);
      t.classList.remove('hidden');
      setTimeout(()=>t.classList.add('hidden'),ms);
    };

    /* ===== Sidebar, profile, theme, clock ===== */
    const overlay=$('#overlay'), sidebar=$('#sidebar');
    if ($('#openSidebar')) $('#openSidebar').addEventListener('click', function(){sidebar.classList.remove('-translate-x-full'); overlay.classList.add('active');});
    if (overlay) overlay.addEventListener('click', function(){sidebar.classList.add('-translate-x-full'); overlay.classList.remove('active');});
    const pBtn=$('#profileBtn'), pMenu=$('#profileMenu');
    if (pBtn) pBtn.addEventListener('click', function(e){ e.stopPropagation(); pMenu.classList.toggle('hidden');});
    document.addEventListener('click', function(e){ if(pBtn && pMenu && !pBtn.contains(e.target) && !pMenu.contains(e.target)) pMenu.classList.add('hidden'); });
    if ($('#darkModeToggle')) $('#darkModeToggle').addEventListener('click', function(){ 
      document.documentElement.classList.toggle('dark'); 
      document.body.classList.toggle('bg-soft');
      
      // Force notification panel style recalculation
      const notificationPanel = document.getElementById('notificationPanel');
      if (notificationPanel) {
        notificationPanel.style.display = 'none';
        notificationPanel.offsetHeight; // Force reflow
        notificationPanel.style.display = '';
      }
    });
    (function clock(){
      var t=$('#liveTime'), d=$('#liveDate'), tm=$('#liveTimeMobile'), dm=$('#liveDateMobile'); var is24=localStorage.getItem('fmt24')==='1';
      var fD=function(n){ return new Intl.DateTimeFormat(undefined,{year:'numeric',month:'short',day:'2-digit',weekday:'short'}).format(n); };
      var fT=function(n){ return new Intl.DateTimeFormat(undefined,{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:!is24}).format(n); };
      function tick(){var n=new Date(); if(d) d.textContent=fD(n); if(t) t.textContent=fT(n); if(dm) dm.textContent=fD(n); if(tm) tm.textContent=fT(n);}    
      if (t) t.addEventListener('click', function(){is24=!is24; localStorage.setItem('fmt24',is24?'1':'0'); tick();});
      tick(); setInterval(tick,1000); if ($('#clockWrap')) $('#clockWrap').classList.remove('hidden');
    })();

    /* ===== Tabs (hash-based like your original) ===== */
    const GL_TABS = [
      { id:'gl-je', label:'Journal Entries' },
      { id:'gl-coa', label:'Chart of Accounts' },
      { id:'gl-tb', label:'Trial Balance' },
      { id:'gl-ledger', label:'Ledger Report' },
    ];

    function decodeHash(){
      const h=(location.hash||'#General%20Ledger/gl-je').slice(1);
      const [mod, tab]=h.split('/');
      return { module: decodeURIComponent(mod||'General Ledger'), tab: decodeURIComponent(tab||'gl-je') };
    }

    function markActiveTab(tabId){
      $$('#contextTabs .tab-pill').forEach(a=>{
        a.classList.toggle('active', a.getAttribute('href') === `#General%20Ledger/${tabId}`);
      });
    }

    /* ===== Search state ===== */
    let STATE = { q:'', from:'', to:'', currency:'PHP' };
    const searchEl=$('#globalSearch'), clearBtn=$('#clearSearch');
    function setSearch(q){
      STATE.q=q; searchEl.value=q; clearBtn.classList.toggle('hidden', !q);
      if(q) { Toast(`Searching for "${q}"`); } else { Toast('Search cleared'); }
    }
    if (searchEl) searchEl.addEventListener('input', function(e){ setSearch(e.target.value); });
    if (clearBtn) clearBtn.addEventListener('click', function(){ setSearch(''); });

    /* ===== Content loading ===== */
    async function loadContent(tabId){
      const content = $('#contentHost');
      let html = '';

      // Show loading state
      content.innerHTML = `
        <div class="flex items-center justify-center py-12">
          <div class="text-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto mb-4"></div>
            <p class="text-slate-600">Loading ${tabId === 'gl-je' ? 'Journal Entries' : tabId === 'gl-tb' ? 'Trial Balance' : tabId === 'gl-coa' ? 'Chart of Accounts' : 'Ledger Report'}...</p>
          </div>
        </div>
      `;

      try {
        let data = [];

        if(tabId === 'gl-je'){
          data = await fetchJournalEntries();
        } else if(tabId === 'gl-tb'){
          data = await fetchTrialBalance();
        } else if(tabId === 'gl-coa'){
          data = await loadAccounts();
        } else if(tabId === 'gl-ledger'){
          // For ledger report, we need to show account selection first
          // This will be handled by the HTML template below
          data = [];
        }

        if(tabId === 'gl-je'){
          html = `
            <section class="card p-6">
                <div class="flex items-center justify-between mb-6">
                  <div>
                    <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">GENERAL LEDGER</div>
                    <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Journal Entries</h2>
                  </div>
                  <div class="btn-group flex flex-col sm:flex-row gap-3">
                    <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="openCreateJournalEntryModal()">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                      </svg>
                      New Entry
                    </button>
                    <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportJournalEntries()">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                      </svg>
                      Export CSV
                    </button>
                    <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="printTable('gl-je')">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                      </svg>
                      Print
                    </button>
                  </div>
                </div>

              <div class="mt-6 space-y-6">
                <!-- Enhanced Filter Section -->
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                  <div class="flex flex-wrap gap-4 items-end">
                    <div>
                      <label for="je-from-date" class="block text-sm font-medium mb-2" style="color: var(--muted)">From Date</label>
                      <input type="date" id="je-from-date" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                      <label for="je-to-date" class="block text-sm font-medium mb-2" style="color: var(--muted)">To Date</label>
                      <input type="date" id="je-to-date" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                      <label for="je-account-type" class="block text-sm font-medium mb-2" style="color: var(--muted)">Account Type</label>
                      <select id="je-account-type" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Accounts</option>
                        <option value="asset">Assets</option>
                        <option value="liability">Liabilities</option>
                        <option value="equity">Equity</option>
                        <option value="revenue">Revenue</option>
                        <option value="expense">Expenses</option>
                      </select>
                    </div>
                    <div>
                      <label for="je-status" class="block text-sm font-medium mb-2" style="color: var(--muted)">Status</label>
                      <select id="je-status" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All</option>
                        <option value="draft">Draft</option>
                        <option value="posted">Posted</option>
                        <option value="voided">Voided</option>
                      </select>
                    </div>
                    <button class="btn btn-brand px-6" onclick="filterJournalEntries()">Apply Filters</button>
                    <button class="btn btn-soft px-6" onclick="resetJournalEntries()">Reset</button>
                  </div>
                </div>

                <!-- Enhanced Table Section -->
                <div class="table-responsive">
                  <table class="w-full text-base">
                    <thead class="bg-slate-50 dark:bg-gray-700">
                      <tr>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Date</th>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Reference</th>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Description</th>
                        <th class="text-right p-4 font-semibold" style="color: var(--ink)">Debit</th>
                        <th class="text-right p-4 font-semibold" style="color: var(--ink)">Credit</th>
                        <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      ${data.length > 0 ? data.map(row => `
                        <tr class="border-b border-slate-100 dark:border-white-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
                          <td class="p-4" style="color: var(--muted)">${formatDate(row.entry_date)}</td>
                          <td class="p-4 font-mono font-medium" style="color: var(--ink)">${row.reference || 'N/A'}</td>
                          <td class="p-4 font-medium" style="color: var(--ink)">${esc(row.description)}</td>
                          <td class="p-4 text-right font-bold text-lg">
                            ${row.type === 'debit' && row.amount > 0 ? `<span class="text-red-600">${fmtMoney(row.amount)}</span>` : '-'}
                          </td>
                          <td class="p-4 text-right font-bold text-lg">
                            ${row.type === 'credit' && row.amount > 0 ? `<span class="text-green-600">${fmtMoney(row.amount)}</span>` : '-'}
                          </td>
                          <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                              <button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewJournalEntry('${row.id}')">View</button>
                              <button class="text-slate-600 hover:text-slate-800 text-sm font-medium px-2 py-1 rounded hover:bg-slate-50" onclick="openEditJournalEntryModal('${row.id}')">Edit</button>
                              <button class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50" onclick="openDeleteConfirmationModal('${row.id}')">Delete</button>
                            </div>
                          </td>
                        </tr>
                      `).join('') : `
                        <tr>
                          <td colspan="6" class="p-6 text-center text-lg" style="color: var(--muted)">
                            No journal entries found. <a href="#" class="text-blue-600 hover:text-blue-800">Create your first entry</a>
                          </td>
                        </tr>
                      `}
                    </tbody>
                  </table>
                </div>

                <!-- Enhanced Summary Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6">
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Debits</div>
                    <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">${fmtMoney(data.filter(function(row){return row.type==='debit';}).reduce(function(sum,row){return sum + parseFloat(row.amount||0);}, 0))}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Debit Transactions</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Credits</div>
                    <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">${fmtMoney(data.filter(function(row){return row.type==='credit';}).reduce(function(sum,row){return sum + parseFloat(row.amount||0);}, 0))}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Credit Transactions</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Entries</div>
                    <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">${data.length}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Journal Entries</div>
                  </div>
                </div>

                <div class="text-sm text-center py-2" style="color: var(--muted)">
                  Showing ${data.length} journal entries • Last updated: ${new Date().toLocaleString()}
                </div>
              </div>
            </section>
          `;
        } else if(tabId === 'gl-tb'){
          html = `
            <section class="card p-6">
              <div class="flex items-center justify-between mb-6">
                <div>
                  <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">GENERAL LEDGER</div>
                  <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Trial Balance</h2>
                </div>
                <div class="btn-group flex flex-col sm:flex-row gap-3">
                  <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportTrialBalanceMain()">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Export CSV
                  </button>
                  <button class="btn btn-brand flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="printTable('gl-tb')">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Print
                  </button>
                </div>
              </div>

              <div class="mt-6 space-y-6">
                <!-- Enhanced Filter Section -->
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                  <div class="flex flex-wrap gap-4 items-end">
                    <div>
                      <label for="tb-as-of-date" class="block text-sm font-medium text-slate-700 mb-2">As of Date</label>
                      <input type="date" id="tb-as-of-date" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                      <label for="tb-account-category" class="block text-sm font-medium mb-2" style="color: var(--muted)">Account Category</label>
                      <select id="tb-account-category" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Categories</option>
                        <option value="asset">Assets</option>
                        <option value="liability">Liabilities</option>
                        <option value="equity">Equity</option>
                        <option value="revenue">Revenue</option>
                        <option value="expense">Expenses</option>
                      </select>
                    </div>
                    <button class="btn btn-brand px-6" onclick="filterTrialBalance()">Generate Report</button>
                    <button class="btn btn-soft px-6" onclick="resetTrialBalance()">Reset</button>
                  </div>
                </div>

                <!-- Enhanced Table Section -->
                <div class="table-responsive">
                  <table class="w-full text-base">
                    <thead class="bg-slate-50 dark:bg-gray-700">
                      <tr>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Account</th>
                        <th class="text-right p-4 font-semibold" style="color: var(--ink)">Debit Balance</th>
                        <th class="text-right p-4 font-semibold" style="color: var(--ink)">Credit Balance</th>
                        <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      ${data.length > 0 ? data.map(row => `
                        <tr class="border-b border-slate-100 dark:border-white-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
                          <td class="p-4 font-medium" style="color: var(--ink)">${esc(row.name)} (${esc(row.code)})</td>
                          <td class="p-4 text-right font-bold text-lg">
                            ${(parseFloat(row.debit) || 0) > 0 ? `<span class="text-red-600">${fmtMoney(row.debit)}</span>` : '-'}
                          </td>
                          <td class="p-4 text-right font-bold text-lg">
                            ${(parseFloat(row.credit) || 0) > 0 ? `<span class="text-green-600">${fmtMoney(row.credit)}</span>` : '-'}
                          </td>
                          <td class="p-4 text-center">
                            <button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewTrialBalanceDetails('${row.id}')">View Details</button>
                          </td>
                        </tr>
                      `).join('') : `
                        <tr>
                          <td colspan="4" class="p-6 text-center text-lg" style="color: var(--muted)">
                            No accounts found for trial balance.
                          </td>
                        </tr>
                      `}
                    </tbody>
                  </table>
                </div>

                <!-- Enhanced Summary Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6">
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Debits</div>
                    <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">${fmtMoney(data.reduce(function(sum,row){return sum + (parseFloat(row.debit||0));},0))}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Debit Balances</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Credits</div>
                    <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">${fmtMoney(data.reduce(function(sum,row){return sum + (parseFloat(row.credit||0));},0))}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Credit Balances</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Accounts</div>
                    <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">${data.length}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Active Accounts</div>
                  </div>
                </div>

                <div class="text-sm text-center py-2" style="color: var(--muted)">
                  Trial Balance as of ${new Date().toLocaleDateString()} • ${data.length} accounts • Last updated: ${new Date().toLocaleString()}
                </div>
              </div>
            </section>
          `;
        } else if(tabId === 'gl-coa'){
          html = `
            <section class="card p-6">
              <div class="flex items-center justify-between mb-6">
                <div>
                  <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">GENERAL LEDGER</div>
                  <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Chart of Accounts</h2>
                  <p class="text-base mt-1" style="color: var(--muted)">Manage your accounting structure and account codes</p>
                </div>
                <div class="btn-group flex flex-col sm:flex-row gap-3">
                  <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="openCreateAccountModal()">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    New Account
                  </button>
                  <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportChartOfAccounts()">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Export CSV
                  </button>
                  <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="printTable('gl-coa')">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Print
                  </button>
                </div>
              </div>

              <div class="mt-6 space-y-6">
                <!-- Enhanced Filter Section -->
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                  <div class="flex flex-wrap gap-4 items-end">
                    <div>
                      <label for="coa-category" class="block text-sm font-medium mb-2" style="color: var(--muted)">Account Category</label>
                      <select id="coa-category" class="w-48 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Categories</option>
                        <option value="asset">Assets</option>
                        <option value="liability">Liabilities</option>
                        <option value="equity">Equity</option>
                        <option value="revenue">Revenue</option>
                        <option value="expense">Expenses</option>
                      </select>
                    </div>
                    <div>
                      <label for="coa-search" class="block text-sm font-medium mb-2" style="color: var(--muted)">Search Accounts</label>
                      <input type="text" id="coa-search" placeholder="Search by name or code..." class="w-48 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <button class="btn btn-brand px-6" onclick="filterChartOfAccounts()">Apply Filters</button>
                    <button class="btn btn-soft px-6" onclick="resetChartOfAccounts()">Reset</button>
                  </div>
                </div>

                <!-- Enhanced Table Section -->
                <div class="table-responsive">
                  <table class="w-full text-base">
                    <thead class="bg-slate-50 dark:bg-gray-700">
                      <tr>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Account Code</th>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Account Name</th>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Category</th>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Type</th>
                        <th class="text-right p-4 font-semibold" style="color: var(--ink)">Balance</th>
                        <th class="text-center p-4 font-semibold" style="color: var(--ink)">Status</th>
                        <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      ${data.length > 0 ? data.map(row => `
                        <tr class="border-b border-slate-100 dark:border-white-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
                          <td class="p-4 font-mono font-medium" style="color: var(--ink)">${esc(row.code)}</td>
                          <td class="p-4 font-medium" style="color: var(--ink)">${esc(row.name)}</td>
                          <td class="p-4" style="color: var(--muted)">${esc(row.category || 'N/A')}</td>
                          <td class="p-4" style="color: var(--muted)">${esc(row.type || 'N/A')}</td>
                          <td class="p-4 text-right font-bold text-lg" style="color: var(--ink)">${fmtMoney((parseFloat(row.balance) || 0))}</td>
                          <td class="p-4 text-center">
                            <span class="px-3 py-1.5 rounded-full text-sm font-medium ${row.active ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200'}">
                              ${row.active ? 'Active' : 'Inactive'}
                            </span>
                          </td>
                          <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                              <button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewAccountDetails('${row.id}')">View</button>
                              <button class="text-slate-600 hover:text-slate-800 text-sm font-medium px-2 py-1 rounded hover:bg-slate-50" onclick="openEditAccountModal('${row.id}')">Edit</button>
                              <button class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50" onclick="openDeleteAccountModal('${row.id}')">Delete</button>
                            </div>
                          </td>
                        </tr>
                      `).join('') : `
                        <tr>
                          <td colspan="7" class="p-6 text-center text-lg" style="color: var(--muted)">
                            No accounts found. <a href="#" class="text-blue-600 hover:text-blue-800">Create your first account</a>
                          </td>
                        </tr>
                      `}
                    </tbody>
                  </table>
                </div>

                <!-- Enhanced Summary Section -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6">
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Asset Accounts</div>
                    <div class="text-xl md:text-2xl font-bold text-blue-600 mb-2">${data.filter(function(row){return row.category === 'asset';}).length}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Assets</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Liability Accounts</div>
                    <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">${data.filter(function(row){return row.category === 'liability';}).length}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Liabilities</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Equity Accounts</div>
                    <div class="text-xl md:text-2xl font-bold text-purple-600 mb-2">${data.filter(function(row){return row.category === 'equity';}).length}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Equity</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Accounts</div>
                    <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">${data.length}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">All Categories</div>
                  </div>
                </div>

                <div class="text-sm text-center py-2" style="color: var(--muted)">
                  Chart of Accounts • ${data.length} accounts • Last updated: ${new Date().toLocaleString()}
                </div>
              </div>
            </section>
          `;
        } else if(tabId === 'gl-ledger'){
          html = `
            <section class="card p-6">
              <div class="flex items-center justify-between mb-6">
                <div>
                  <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">GENERAL LEDGER</div>
                  <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Ledger Report</h2>
                </div>
                <div class="btn-group flex flex-col sm:flex-row gap-3">
                  <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportLedgerReportMain()">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Export CSV
                  </button>
                  <button class="btn btn-brand flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="printTable('gl-ledger')">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Print
                  </button>
                </div>
              </div>

              <div class="mt-6 space-y-6">
                <!-- Enhanced Filter Section -->
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                  <div class="flex flex-wrap gap-4 items-end">
                    <div>
                      <label for="ledger-account" class="block text-sm font-medium mb-2" style="color: var(--muted)">Account</label>
                      <select id="ledger-account" class="w-48 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Select Account</option>
                      </select>
                    </div>
                    <div>
                      <label for="ledger-from-date" class="block text-sm font-medium mb-2" style="color: var(--muted)">From Date</label>
                      <input type="date" id="ledger-from-date" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                      <label for="ledger-to-date" class="block text-sm font-medium mb-2" style="color: var(--muted)">To Date</label>
                      <input type="date" id="ledger-to-date" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <button class="btn btn-brand px-6" onclick="filterLedgerReport()">Generate Ledger</button>
                    <button class="btn btn-soft px-6" onclick="resetLedgerReport()">Reset</button>
                  </div>
                </div>

                <!-- Enhanced Table Section -->
                <div class="table-responsive">
                  <table class="w-full text-base">
                    <thead class="bg-slate-50 dark:bg-gray-700">
                      <tr>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Date</th>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Reference</th>
                        <th class="text-left p-4 font-semibold" style="color: var(--ink)">Description</th>
                        <th class="text-right p-4 font-semibold" style="color: var(--ink)">Debit</th>
                        <th class="text-right p-4 font-semibold" style="color: var(--ink)">Credit</th>
                        <th class="text-right p-4 font-semibold" style="color: var(--ink)">Balance</th>
                        <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      ${data.length > 0 ? data.map(row => `
                        <tr class="border-b border-slate-100 dark:border-white-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
                          <td class="p-4" style="color: var(--muted)">${formatDate(row.entry_date)}</td>
                          <td class="p-4 font-mono font-medium" style="color: var(--ink)">${row.reference || 'N/A'}</td>
                          <td class="p-4 font-medium" style="color: var(--ink)">${esc(row.description)}</td>
                          <td class="p-4 text-right font-bold text-lg">
                            ${row.debit > 0 ? `<span class="text-red-600">${fmtMoney(row.debit)}</span>` : '-'}
                          </td>
                          <td class="p-4 text-right font-bold text-lg">
                            ${row.credit > 0 ? `<span class="text-green-600">${fmtMoney(row.credit)}</span>` : '-'}
                          </td>
                          <td class="p-4 text-right font-bold text-lg" style="color: var(--ink)">${fmtMoney(row.balance || 0)}</td>
                          <td class="p-4 text-center">
                            ${row.id ? `<button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewJournalEntry('${row.id}')">View</button>` : `<button class="text-slate-400 text-sm font-medium px-2 py-1 rounded" disabled>View</button>`}
                          </td>
                        </tr>
                      `).join('') : `
                        <tr>
                          <td colspan="7" class="p-6 text-center text-lg" style="color: var(--muted)">
                            No ledger entries found. Select an account to view its ledger.
                          </td>
                        </tr>
                      `}
                    </tbody>
                  </table>
                </div>

                <!-- Enhanced Summary Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6">
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Debits</div>
                    <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">${fmtMoney(data.reduce(function(sum,row){return sum + (parseFloat(row.debit)||0);},0))}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Debit Transactions</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Credits</div>
                    <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">${fmtMoney(data.reduce(function(sum,row){return sum + (parseFloat(row.credit)||0);},0))}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Credit Transactions</div>
                  </div>
                  <div class="card p-4 text-center">
                    <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Final Balance</div>
                    <div class="text-xl md:text-2xl font-bold mb-2 ${data.length>0 && Number(data[data.length-1].balance||0) >= 0 ? 'text-green-600' : 'text-red-600'}">${fmtMoney(data.length>0 ? Number(data[data.length-1].balance||0) : 0)}</div>
                    <div class="text-sm font-medium" style="color: var(--muted)">Account Balance</div>
                  </div>
                </div>

                <div class="text-sm text-center py-2" style="color: var(--muted)">
                  Ledger Report • ${data.length} transactions • Last updated: ${new Date().toLocaleString()}
                </div>
              </div>
            </section>
          `;
        }

        content.innerHTML = html;
        updatePrintInfo(tabId);

        // Populate ledger account select on main tab after render
        if (tabId === 'gl-ledger') {
          try {
            const sel = $('#ledger-account');
            if (sel) {
              const accounts = await loadAccounts();
              sel.innerHTML = '<option value="">Select Account</option>' + accounts.map(function(a){
                return `<option value="${a.id}">${esc(a.name)} (${esc(a.code)})</option>`;
              }).join('');
            }
          } catch(e) { /* noop */ }
        }

        // Update Trial Balance footer As-of label on initial render
        if (tabId === 'gl-tb') {
          try {
            const asOfInput = $('#tb-as-of-date');
            if (asOfInput && !asOfInput.value) {
              asOfInput.value = new Date().toISOString().split('T')[0];
            }
            const asOfLabel = asOfInput && asOfInput.value ? formatDate(asOfInput.value) : new Date().toLocaleDateString();
            const footer = content.querySelector('.text-sm.text-slate-500.text-center.py-2');
            if (footer) {
              footer.innerHTML = `Trial Balance as of ${asOfLabel} • ${data.length} accounts • Last updated: ${new Date().toLocaleString()}`;
            }
          } catch (e) { /* noop */ }
        }

      } catch (error) {
        console.error('Error loading content:', error);
        content.innerHTML = `
          <div class="card p-5">
            <div class="text-center py-12">
              <div class="text-red-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-slate-800 mb-2">Failed to Load Data</h3>
              <p class="text-slate-600 mb-4">Unable to load ${tabId === 'gl-je' ? 'journal entries' : tabId === 'gl-tb' ? 'trial balance' : 'ledger report'}. Please try again.</p>
              <button class="btn btn-brand" onclick="loadContent('${tabId}')">Retry</button>
            </div>
          </div>
        `;
      }
    }

    function updatePrintInfo(tabId){
      const tab = GL_TABS.find(t => t.id === tabId);
      if(tab){
        $('#printTitle').textContent = `ATIERA — General Ledger — ${tab.label}`;
        $('#printWhen').textContent = new Date().toLocaleDateString();
        $('#printContext').textContent = 'All records';
      }
    }

    function printTable(tabId){
      window.print();
    }

    /* ===== Hash change handling ===== */
    function handleHashChange(){
      const { tab } = decodeHash();
      markActiveTab(tab);
      loadContent(tab);
    }

    window.addEventListener('hashchange', handleHashChange);
    window.addEventListener('load', handleHashChange);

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
              // Animate content in
              animateContentIn();
            }, 300);
          }, 200);
        }
        progressBar.style.width = progress + '%';
      }, 100);
    }
    
    // Animate content in
    function animateContentIn() {
      const cards = document.querySelectorAll('.ledger-card, .card');
      cards.forEach((card, index) => {
        setTimeout(() => {
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          card.style.transition = 'all 0.5s ease-out';
          
          setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          }, 100);
        }, index * 100);
      });
    }
    
    // Add loading state to buttons
    function initButtonLoading() {
      const buttons = document.querySelectorAll('button[onclick*="addEntry"], button[onclick*="deleteEntry"], button[onclick*="editEntry"], button[onclick*="saveEntry"]');
      buttons.forEach(button => {
        button.addEventListener('click', function() {
          if (!this.classList.contains('btn-loading')) {
            const originalText = this.textContent;
            this.classList.add('btn-loading');
            this.textContent = 'Processing...';
            
            // Reset after 2 seconds (or you can reset after actual operation)
            setTimeout(() => {
              this.classList.remove('btn-loading');
              this.textContent = originalText;
            }, 2000);
          }
        });
      });
    }
    
    // ===== ENHANCED SEARCH SYSTEM =====
    function initSearch() {
      const searchInput = $('#searchInput');
      const searchDropdown = $('#searchDropdown');
      const mobileSearchBtn = $('#mobileSearchBtn');
      const mobileSearchOverlay = $('#mobileSearchOverlay');
      const mobileSearchInput = $('#mobileSearchInput');
      const mobileSearchDropdown = $('#mobileSearchDropdown');
      const closeMobileSearch = $('#closeMobileSearch');

      if (!searchInput || !searchDropdown) return;

      // Desktop search event listeners
      searchInput.addEventListener('input', (e) => {
        const query = e.target.value.trim();
        if (query.length >= 2) Toast(`Searching for "${query}"...`);
      });

      searchInput.addEventListener('focus', () => {
        if (searchInput.value.length >= 2) {
          showSearchDropdown();
        }
      });

      searchInput.addEventListener('blur', () => {
        // Delay hiding to allow for clicks on dropdown items
        setTimeout(() => {
          hideSearchDropdown();
        }, 150);
      });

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
        mobileSearchInput.addEventListener('input', (e) => {
          const query = e.target.value.trim();
          if (query.length >= 2) Toast(`Searching for "${query}"...`);
        });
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
          hideSearchDropdown();
          if (mobileSearchOverlay && !mobileSearchOverlay.classList.contains('hidden')) {
            hideMobileSearchOverlay();
          }
        }
      });
    }

    // Show search dropdown
    function showSearchDropdown() {
      const dropdown = $('#searchDropdown');
      if (dropdown) {
        dropdown.classList.remove('hidden');
      }
    }

    // Hide search dropdown
    function hideSearchDropdown() {
      const dropdown = $('#searchDropdown');
      if (dropdown) {
        dropdown.classList.add('hidden');
      }
    }

    // Show mobile search overlay
    function showMobileSearchOverlay() {
      const overlay = $('#mobileSearchOverlay');
      const input = $('#mobileSearchInput');

      if (overlay) {
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Focus the input after a short delay
        setTimeout(() => {
          if (input) {
            input.focus();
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
        document.body.style.overflow = '';

        // Clear input
        if (input) {
          input.value = '';
        }
      }
    }

    /* ===== Initialize ===== */
    document.addEventListener('DOMContentLoaded', () => {
      // Start loading screen
      initLoadingScreen();

      // Set initial hash if none exists
      if(!location.hash){
        location.hash = '#General%20Ledger/gl-je';
      }

      // Show context bar
      const contextBar = document.getElementById('contextBar');
      if (contextBar) {
        contextBar.classList.remove('hidden');
      }

      // Initialize dark mode
      initDarkMode();
      initButtonLoading();
      initSearch();
      initSidebar();
      initProfileMenu();

      // Initialize notification system
      initNotificationSystem();

      // Add click event listener to close button
      const closeBtn = document.getElementById('closeModalBtn');
      if (closeBtn) {
        closeBtn.addEventListener('click', closeCreateJournalEntryModal);
      }
    });

    // Initialize sidebar functionality
    function initSidebar() {
      const sidebar = $('#sidebar');
      const overlay = $('#overlay');
      const openBtn = $('#openSidebar');
      
      if (openBtn) {
        openBtn.addEventListener('click', () => {
          sidebar.classList.remove('-translate-x-full');
          overlay.classList.add('active');
        });
      }
      
      if (overlay) {
        overlay.addEventListener('click', () => {
          sidebar.classList.add('-translate-x-full');
          overlay.classList.remove('active');
        });
      }
    }

    // Initialize profile menu functionality
    function initProfileMenu() {
      const profileBtn = $('#profileBtn');
      const profileMenu = $('#profileMenu');

      if (profileBtn && profileMenu) {
        // Handle clicks on the button itself
        profileBtn.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          profileMenu.classList.toggle('hidden');
          return false;
        });

        // Handle menu item clicks - ensure links work properly
        const menuItems = profileMenu.querySelectorAll('a');
        menuItems.forEach(item => {
          item.addEventListener('click', (e) => {
            // Close dropdown immediately when link is clicked
            profileMenu.classList.add('hidden');
          });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
          if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
            profileMenu.classList.add('hidden');
          }
        });
      }
    }

    // ===== TRANSACTION TYPE SELECTION FUNCTION =====
    function selectTransactionType(type) {
      // Get all radio options in the current modal
      const currentModal = document.querySelector('dialog[open]');
      if (!currentModal) return;

      const debitRadio = currentModal.querySelector('input[name="transaction-type"][value="debit"]');
      const creditRadio = currentModal.querySelector('input[name="transaction-type"][value="credit"]');

      if (type === 'debit' && debitRadio) {
        debitRadio.checked = true;
        Toast('Transaction type set to Debit', 1000);
      } else if (type === 'credit' && creditRadio) {
        creditRadio.checked = true;
        Toast('Transaction type set to Credit', 1000);
      }
    }



    // ===== CHART OF ACCOUNTS FUNCTIONS =====
    async function filterChartOfAccounts() {
      const category = (function(){ var el=$('#coa-category'); return el?el.value:''; })();
      const search = (function(){ var el=$('#coa-search'); return el?el.value.toLowerCase():''; })();

      try {
        let data = await loadAccounts();

        // Apply category filter
        if (category) {
          data = data.filter(row => row.category === category);
        }

        // Apply search filter
        if (search) {
          data = data.filter(row =>
            row.name.toLowerCase().includes(search) ||
            row.code.toLowerCase().includes(search)
          );
        }

        // Re-render the chart of accounts table
        const content = $('#contentHost');
        const tableBody = content.querySelector('tbody');
        if (tableBody) {
          if (data.length > 0) {
            tableBody.innerHTML = data.map(row => `
              <tr class="border-b border-slate-100 dark:border-white-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
                <td class="p-4 font-mono font-medium" style="color: var(--ink)">${esc(row.code)}</td>
                <td class="p-4 font-medium" style="color: var(--ink)">${esc(row.name)}</td>
                <td class="p-4" style="color: var(--muted)">${esc(row.category || 'N/A')}</td>
                <td class="p-4" style="color: var(--muted)">${esc(row.type || 'N/A')}</td>
                <td class="p-4 text-right font-bold text-lg" style="color: var(--ink)">${fmtMoney((parseFloat(row.balance) || 0))}</td>
                <td class="p-4 text-center">
                  <span class="px-3 py-1.5 rounded-full text-sm font-medium ${row.active ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200'}">
                    ${row.active ? 'Active' : 'Inactive'}
                  </span>
                </td>
                <td class="p-4 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewAccountDetails('${row.id}')">View</button>
                    <button class="text-slate-600 hover:text-slate-800 text-sm font-medium px-2 py-1 rounded hover:bg-slate-50" onclick="openEditAccountModal('${row.id}')">Edit</button>
                    <button class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50" onclick="openDeleteAccountModal('${row.id}')">Delete</button>
                  </div>
                </td>
              </tr>
            `).join('');

            // Update summary cards
            const cards = content.querySelectorAll('.grid .text-2xl');
            const assetCount = data.filter(function(row){return row.category === 'asset';}).length;
            const liabilityCount = data.filter(function(row){return row.category === 'liability';}).length;
            const equityCount = data.filter(function(row){return row.category === 'equity';}).length;
            const totalCount = data.length;

            if (cards && cards.length >= 4) {
              cards[0].textContent = assetCount;
              cards[1].textContent = liabilityCount;
              cards[2].textContent = equityCount;
              cards[3].textContent = totalCount;
            }

            // Update footer
            const footer = content.querySelector('.text-sm.text-slate-500.text-center.py-2');
            if (footer) {
              footer.innerHTML = `Chart of Accounts • ${data.length} accounts • Last updated: ${new Date().toLocaleString()}`;
            }
          } else {
            tableBody.innerHTML = `
              <tr>
                <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                  <div class="empty-state">No accounts found matching the criteria.</div>
                </td>
              </tr>`;
          }
        }
        Toast('Chart of Accounts filtered successfully');
      } catch (error) {
        console.error('Error filtering chart of accounts:', error);
        Toast('Failed to filter chart of accounts');
      }
    }

    async function resetChartOfAccounts() {
      $('#coa-category').value = '';
      $('#coa-search').value = '';
      await loadContent('gl-coa');
      Toast('Filters reset');
    }

    function exportChartOfAccounts() {
      const table = document.querySelector('table');
      if (!table) {
        Toast('No data to export');
        return;
      }

      const escapeCsv = (v) => `"${String(v).replace(/"/g,'""')}"`;
      let csv = '\uFEFFAccount Code,Account Name,Category,Type,Balance,Status\n';
      const rows = table.querySelectorAll('tbody tr');

      rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 6) {
          const code = cells[0].textContent.trim();
          const name = cells[1].textContent.trim();
          const category = cells[2].textContent.trim();
          const type = cells[3].textContent.trim();
          const balance = cells[4].textContent.trim();
          const status = cells[5].textContent.trim();
          csv += `${escapeCsv(code)},${escapeCsv(name)},${escapeCsv(category)},${escapeCsv(type)},${escapeCsv(balance)},${escapeCsv(status)}\n`;
        }
      });

      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `chart_of_accounts_${new Date().toISOString().split('T')[0]}.csv`;
      a.click();
      window.URL.revokeObjectURL(url);

      Toast('Chart of Accounts exported successfully');
    }

    // ===== CHART OF ACCOUNTS CRUD FUNCTIONS =====

    function openCreateAccountModal() {
      const modal = $('#createAccountModal');
      if (!modal) {
        console.error('Create Account modal not found');
        return;
      }

      // Reset form
      const form = modal.querySelector('#createAccountForm');
      if (form) form.reset();

      // Show modal
      if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
        modal.showModal();
        modal.classList.remove('hidden');
      } else if (modal) {
        modal.classList.remove('hidden');
        modal.setAttribute('role','dialog');
        modal.setAttribute('aria-modal','true');
        const first = modal.querySelector('input, select, textarea, button');
        if (first) first.focus();
        const escHandler = (e) => { if (e.key === 'Escape') closeCreateAccountModal(); };
        modal._escHandler = escHandler;
        document.addEventListener('keydown', escHandler);
      }
      document.body.style.overflow = 'hidden';
      attachFocusTrap(modal);
    }

    function closeCreateAccountModal() {
      const modal = $('#createAccountModal');
      if (!modal) return;
      
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      document.body.style.overflow = '';
      detachFocusTrap(modal);
    }

    async function saveAccount() {
      const form = $('#createAccountForm');
      if (!form) return;

      const formData = {
        code: form.querySelector('#account-code')?.value?.trim(),
        name: form.querySelector('#account-name')?.value?.trim(),
        category: form.querySelector('#account-category')?.value,
        type: form.querySelector('#account-type')?.value,
        description: form.querySelector('#account-description')?.value?.trim()
      };

      // Validation
      if (!formData.code) {
        Toast('Account code is required');
        return;
      }
      if (!formData.name) {
        Toast('Account name is required');
        return;
      }
      if (!formData.category) {
        Toast('Account category is required');
        return;
      }
      if (!formData.type) {
        Toast('Account type is required');
        return;
      }

      // Show loading state
      const saveBtn = $('#createAccountModal .btn-brand');
      const originalText = saveBtn.textContent;
      saveBtn.textContent = 'Creating...';
      saveBtn.disabled = true;

      try {
        // Use improved fetchAPI for POST request
        const result = await fetchAPI('accounts.php', formData, 'POST');

        if (result) {
          Toast('Account created successfully!', 3000);
          closeCreateAccountModal();
          await loadContent('gl-coa');
        } else {
          throw new Error('Failed to create account');
        }

      } catch (error) {
        console.error('Error creating account:', error);
        Toast('Failed to create account: ' + error.message, 5000);
      } finally {
        saveBtn.textContent = originalText;
        saveBtn.disabled = false;
      }
    }

    async function viewAccountDetails(accountId) {
      const modal = $('#viewAccountModal');
      if (!modal) {
        console.error('View Account modal not found');
        return;
      }

      try {
        // Show modal
        if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
          modal.showModal();
          modal.classList.remove('hidden');
        } else if (modal) {
          modal.classList.remove('hidden');
          modal.setAttribute('role','dialog');
          modal.setAttribute('aria-modal','true');
          const first = modal.querySelector('button');
          if (first) first.focus();
          const escHandler = (e) => { if (e.key === 'Escape') closeViewAccountModal(); };
          modal._escHandler = escHandler;
          document.addEventListener('keydown', escHandler);
        }
        document.body.style.overflow = 'hidden';
        attachFocusTrap(modal);

        // Show loading state
        const content = modal.querySelector('#viewAccountContent');
        if (content) {
          content.innerHTML = `
            <div class="flex items-center justify-center py-8">
              <div class="text-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto mb-4"></div>
                <p class="text-gray-600 dark:text-gray-400">Loading account details...</p>
              </div>
            </div>
          `;
        }

        // Fetch account details
        const params = { id: accountId };
        if (DEV_BYPASS) params.bypass_auth = '1';
        const response = await fetch(`api/v1/endpoints/accounts.php?${new URLSearchParams(params)}`, {
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
          throw new Error('Failed to load account details');
        }

        const result = await response.json();
        if (!result || result.status !== 'success' || !result.data) {
          throw new Error('Account not found');
        }

        const account = result.data;
        
        // Display account details
        if (content) {
          content.innerHTML = `
            <div class="space-y-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Code</h4>
                  <p class="text-lg font-mono text-gray-900 dark:text-white">${esc(account.code)}</p>
                </div>
                <div>
                  <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Name</h4>
                  <p class="text-lg text-gray-900 dark:text-white">${esc(account.name)}</p>
                </div>
                <div>
                  <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category</h4>
                  <p class="text-sm text-gray-900 dark:text-white capitalize">${esc(account.category || 'N/A')}</p>
                </div>
                <div>
                  <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</h4>
                  <p class="text-sm text-gray-900 dark:text-white capitalize">${esc(account.type || 'N/A')}</p>
                </div>
                <div>
                  <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Current Balance</h4>
                  <p class="text-lg font-mono font-semibold text-gray-900 dark:text-white">${fmtMoney(parseFloat(account.balance) || 0)}</p>
                </div>
                <div>
                  <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</h4>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    account.active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                  }">
                    ${account.active ? 'Active' : 'Inactive'}
                  </span>
                </div>
              </div>
              ${account.description ? `
                <div>
                  <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</h4>
                  <p class="text-sm text-gray-900 dark:text-white">${esc(account.description)}</p>
                </div>
              ` : ''}
              <div>
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Created</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">${account.created_at ? new Date(account.created_at).toLocaleString() : 'N/A'}</p>
              </div>
            </div>
          `;
        }

      } catch (error) {
        console.error('Error loading account details:', error);
        const content = modal.querySelector('#viewAccountContent');
        if (content) {
          content.innerHTML = `
            <div class="text-center py-8">
              <div class="text-red-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">Failed to Load Account</h3>
              <p class="text-gray-600 dark:text-gray-400 mb-4">Unable to load account details. Please try again.</p>
              <button class="btn btn-brand" onclick="viewAccountDetails('${accountId}')">Retry</button>
            </div>
          `;
        }
        Toast('Failed to load account details: ' + error.message, 5000);
      }
    }

    function closeViewAccountModal() {
      const modal = $('#viewAccountModal');
      if (!modal) return;
      
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      document.body.style.overflow = '';
      detachFocusTrap(modal);
    }

    async function openEditAccountModal(accountId) {
      const modal = $('#editAccountModal');
      if (!modal) {
        console.error('Edit Account modal not found');
        return;
      }

      try {
        // Show modal
        if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
          modal.showModal();
          modal.classList.remove('hidden');
        } else if (modal) {
          modal.classList.remove('hidden');
          modal.setAttribute('role','dialog');
          modal.setAttribute('aria-modal','true');
          const first = modal.querySelector('input, select, textarea, button');
          if (first) first.focus();
          const escHandler = (e) => { if (e.key === 'Escape') closeEditAccountModal(); };
          modal._escHandler = escHandler;
          document.addEventListener('keydown', escHandler);
        }
        document.body.style.overflow = 'hidden';
        attachFocusTrap(modal);

        // Store account ID for update
        modal.dataset.accountId = accountId;

        // Show loading state in form
        const form = modal.querySelector('#editAccountForm');
        if (form) {
          const inputs = form.querySelectorAll('input, select, textarea');
          inputs.forEach(input => input.disabled = true);
        }

        // Fetch account details
        const params = { id: accountId };
        if (DEV_BYPASS) params.bypass_auth = '1';
        const response = await fetch(`api/v1/endpoints/accounts.php?${new URLSearchParams(params)}`, {
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
          throw new Error('Failed to load account details');
        }

        const result = await response.json();
        if (!result || result.status !== 'success' || !result.data) {
          throw new Error('Account not found');
        }

        const account = result.data;
        
        // Populate form
        if (form) {
          const codeInput = form.querySelector('#edit-account-code');
          const nameInput = form.querySelector('#edit-account-name');
          const categorySelect = form.querySelector('#edit-account-category');
          const typeSelect = form.querySelector('#edit-account-type');
          const descriptionInput = form.querySelector('#edit-account-description');
          const activeCheckbox = form.querySelector('#edit-account-active');

          if (codeInput) codeInput.value = account.code || '';
          if (nameInput) nameInput.value = account.name || '';
          if (categorySelect) categorySelect.value = account.category || '';
          if (typeSelect) typeSelect.value = account.type || '';
          if (descriptionInput) descriptionInput.value = account.description || '';
          if (activeCheckbox) activeCheckbox.checked = !!account.active;

          // Re-enable inputs
          const inputs = form.querySelectorAll('input, select, textarea');
          inputs.forEach(input => input.disabled = false);
        }

      } catch (error) {
        console.error('Error loading account for edit:', error);
        Toast('Failed to load account for editing: ' + error.message, 5000);
        closeEditAccountModal();
      }
    }

    function closeEditAccountModal() {
      const modal = $('#editAccountModal');
      if (!modal) return;
      
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      delete modal.dataset.accountId;
      document.body.style.overflow = '';
      detachFocusTrap(modal);
    }

    async function updateAccount() {
      const modal = $('#editAccountModal');
      const form = $('#editAccountForm');
      if (!modal || !form) return;

      const accountId = modal.dataset.accountId;
      if (!accountId) {
        Toast('No account selected for update');
        return;
      }

      const formData = {
        id: accountId,
        code: form.querySelector('#edit-account-code')?.value?.trim(),
        name: form.querySelector('#edit-account-name')?.value?.trim(),
        category: form.querySelector('#edit-account-category')?.value,
        type: form.querySelector('#edit-account-type')?.value,
        description: form.querySelector('#edit-account-description')?.value?.trim(),
        active: form.querySelector('#edit-account-active')?.checked ? 1 : 0
      };

      // Validation
      if (!formData.code) {
        Toast('Account code is required');
        return;
      }
      if (!formData.name) {
        Toast('Account name is required');
        return;
      }
      if (!formData.category) {
        Toast('Account category is required');
        return;
      }
      if (!formData.type) {
        Toast('Account type is required');
        return;
      }

      // Show loading state
      const updateBtn = $('#editAccountModal .btn-brand');
      const originalText = updateBtn.textContent;
      updateBtn.textContent = 'Updating...';
      updateBtn.disabled = true;

      try {
        // Use improved fetchAPI for PUT request
        const result = await fetchAPI('accounts.php', formData, 'PUT');

        if (result) {
          Toast('Account updated successfully!', 3000);
          closeEditAccountModal();
          await loadContent('gl-coa');
        } else {
          throw new Error('Update failed');
        }

      } catch (error) {
        console.error('Error updating account:', error);
        Toast('Failed to update account: ' + error.message, 5000);
      } finally {
        updateBtn.textContent = originalText;
        updateBtn.disabled = false;
      }
    }

    function openDeleteAccountModal(accountId) {
      const modal = $('#deleteAccountModal');
      if (!modal) {
        console.error('Delete Account modal not found');
        return;
      }

      // Show modal
      if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
        modal.showModal();
        modal.classList.remove('hidden');
      } else if (modal) {
        modal.classList.remove('hidden');
        modal.setAttribute('role','dialog');
        modal.setAttribute('aria-modal','true');
        const first = modal.querySelector('button, [tabindex]:not([tabindex="-1"])');
        if (first) first.focus();
        const escHandler = (e) => { if (e.key === 'Escape') closeDeleteAccountModal(); };
        modal._escHandler = escHandler;
        document.addEventListener('keydown', escHandler);
      }
      document.body.style.overflow = 'hidden';
      attachFocusTrap(modal);
      // Store account ID for deletion
      modal.dataset.accountId = accountId;
    }

    function closeDeleteAccountModal() {
      const modal = $('#deleteAccountModal');
      if (!modal) return;
      
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      delete modal.dataset.accountId;
      document.body.style.overflow = '';
      detachFocusTrap(modal);
    }

    async function confirmDeleteAccount() {
      const modal = $('#deleteAccountModal');
      const accountId = modal?.dataset?.accountId;

      if (!accountId) {
        Toast('No account selected for deletion');
        return;
      }

      // Show loading state
      const deleteBtn = $('#deleteAccountModal .btn:last-child');
      const originalText = deleteBtn.textContent;
      deleteBtn.textContent = 'Deleting...';
      deleteBtn.disabled = true;

      try {
        // Use improved fetchAPI for DELETE request
        const result = await fetchAPI('accounts.php', { id: accountId }, 'DELETE');

        if (result) {
          Toast('Account deleted successfully!', 3000);
          closeDeleteAccountModal();
          await loadContent('gl-coa');
        } else {
          throw new Error('Delete failed');
        }

      } catch (error) {
        console.error('Error deleting account:', error);
        Toast('Failed to delete account: ' + error.message, 5000);
      } finally {
        deleteBtn.textContent = originalText;
        deleteBtn.disabled = false;
      }
    }

    // Secure function exposure using event delegation - No global pollution
    (function(){
      // Create a secure namespace for GL functions
      const GL = {
        // Journal entry CRUD
        openCreateJournalEntryModal,
        closeCreateJournalEntryModal,
        saveJournalEntry,
        selectTransactionType,
        openEditJournalEntryModal,
        closeEditJournalEntryModal,
        updateJournalEntry,
        openDeleteConfirmationModal,
        closeDeleteConfirmationModal,
        confirmDeleteJournalEntry,
        viewJournalEntry,
        closeViewJournalEntryModal,
        exportJournalEntries,
        // Trial balance
        openTrialBalanceModal,
        closeTrialBalanceModal,
        generateModalTrialBalance,
        resetModalTrialBalance,
        exportTrialBalance,
        exportTrialBalanceMain,
        printTrialBalanceModal,
        filterTrialBalance,
        resetTrialBalance,
        viewTrialBalanceDetails,
        // Ledger report
        openLedgerReportModal,
        closeLedgerReportModal,
        generateModalLedgerReport,
        resetModalLedgerReport,
        exportLedgerReport,
        printLedgerReportModal,
        filterLedgerReport,
        resetLedgerReport,
        // Journal entries filtering
        filterJournalEntries,
        resetJournalEntries,
        // Chart of accounts
        filterChartOfAccounts,
        resetChartOfAccounts,
        exportChartOfAccounts,
        openCreateAccountModal,
        closeCreateAccountModal,
        saveAccount,
        viewAccountDetails,
        closeViewAccountModal,
        openEditAccountModal,
        closeEditAccountModal,
        updateAccount,
        openDeleteAccountModal,
        closeDeleteAccountModal,
        confirmDeleteAccount,
        // Admin functions
        openResetLedgerModal,
        closeResetLedgerModal,
        confirmResetLedger,
        // Notifications
        toggleNotificationPanel,
        clearAllNotifications,
        removeNotification,
        // Utility functions
        printTable
      };

      // Secure event delegation - intercept clicks and call appropriate functions
      document.addEventListener('click', function(e) {
        const target = e.target.closest('[data-gl-action]');
        if (!target) return;

        const action = target.getAttribute('data-gl-action');
        if (GL[action] && typeof GL[action] === 'function') {
          e.preventDefault();
          GL[action].apply(null, target.getAttribute('data-gl-params') ?
            JSON.parse(target.getAttribute('data-gl-params')) : []);
        }
      });

      // Minimal global exposure for backward compatibility (only essential functions)
      const essentialFunctions = ['printTable', 'toggleNotificationPanel', 'clearAllNotifications'];
      essentialFunctions.forEach(funcName => {
        if (GL[funcName] && typeof GL[funcName] === 'function') {
          window[funcName] = GL[funcName];
        }
      });

      console.log('General Ledger initialized securely with', Object.keys(GL).length, 'functions in protected namespace');
    })();

    // From Trial Balance: jump to Ledger modal for the account
    async function viewTrialBalanceDetails(accountId){
      await openLedgerReportModal();
      try{
        const sel = $('#modal-ledger-account');
        if (sel){ sel.value = String(accountId || ''); }
        await generateModalLedgerReport();
      } catch(e){ /* no-op */ }
    }

    // Reset Ledger (Admin)
    function openResetLedgerModal(){
      const modal = $('#resetLedgerModal');
      if (!modal) return;
      if (typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') { modal.showModal(); }
      modal.classList.remove('hidden');
      attachFocusTrap(modal);
      document.body.style.overflow = 'hidden';
    }
    function closeResetLedgerModal(){
      const modal = $('#resetLedgerModal');
      if (!modal) return;
      if (typeof modal.close === 'function' && modal.tagName.toLowerCase() === 'dialog') { modal.close(); }
      modal.classList.add('hidden');
      detachFocusTrap(modal);
      document.body.style.overflow = '';
    }
    async function confirmResetLedger(){
      const btns = $$('#resetLedgerModal .btn');
      btns.forEach(b=>b.disabled=true);
      try{
        const res = await fetch('api/v1/endpoints/journal.php?reset_all=1', {
          method: 'DELETE',
          headers: { 'X-CSRF-Token': getCsrfToken(), 'Accept':'application/json' },
          credentials: 'same-origin'
        });
        if(!res.ok){ const t = await res.text().catch(()=> ''); throw new Error(`HTTP ${res.status} ${t}`.trim()); }
        const json = await res.json();
        if (!json || json.status !== 'success') throw new Error(json && json.message ? json.message : 'Reset failed');
        Toast('General ledger reset successfully');
        closeResetLedgerModal();
        // Refresh tabs impacted
        await loadContent('gl-je');
        await loadContent('gl-tb');
      }catch(e){
        console.error(e);
        Toast('Failed to reset ledger: ' + e.message, 5000);
      } finally {
        btns.forEach(b=>b.disabled=false);
      }
    }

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
    }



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

    // Initialize notification system
    function initNotificationSystem() {
      // Initialize centralized notification center 
      setTimeout(() => { 
        if (window.NotificationCenter) { 
          window.NotificationCenter.init(); 
        } 
      }, 100); 
    }

    // Clear all notifications (compatibility function)
    function clearAllNotifications() {
      if (window.NotificationCenter && typeof window.NotificationCenter.clearAll === 'function') {
        window.NotificationCenter.clearAll();
      }
    }

    // Remove notification (compatibility function)
    function removeNotification(id) {
      if (window.NotificationCenter && typeof window.NotificationCenter.remove === 'function') {
        window.NotificationCenter.remove(id);
      }
    }

    // Close notification panel when clicking outside
    document.addEventListener('click', function(e) {
      const panel = $('#notificationPanel');
      const bell = $('#notificationBell');

      if (panel && !panel.contains(e.target) && !bell.contains(e.target)) {
        panel.classList.add('hidden');
      }
    });

    // ===== FILTER FUNCTIONS =====
    async function filterJournalEntries() {
      const fromDate = (function(){ var el=$('#je-from-date'); return el?el.value:''; })();
      const toDate = (function(){ var el=$('#je-to-date'); return el?el.value:''; })();
      const accountType = (function(){ var el=$('#je-account-type'); return el?el.value:''; })();
      const status = (function(){ var el=$('#je-status'); return el?el.value:''; })();

      try {
        let data = await fetchJournalEntries(fromDate, toDate, status);
        // Apply account type filter client-side if provided
        if (accountType) {
          data = data.filter(function(row){ return row && row.account && row.account.type === accountType; });
        }
        // Re-render the journal entries table with filtered data
        const content = $('#contentHost');
        const tableBody = content.querySelector('tbody');
        if (tableBody && data.length > 0) {
          tableBody.innerHTML = data.map(row => `
            <tr class="border-b border-slate-100 dark:border-white-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
              <td class="p-4" style="color: var(--muted)">${formatDate(row.entry_date)}</td>
              <td class="p-4 font-mono font-medium" style="color: var(--ink)">${row.reference || 'N/A'}</td>
              <td class="p-4 font-medium" style="color: var(--ink)">${esc(row.description)}</td>
              <td class="p-4 text-right font-bold text-lg">
                ${row.type === 'debit' && row.amount > 0 ? `<span class="text-red-600">${fmtMoney(row.amount)}</span>` : '-'}
              </td>
              <td class="p-4 text-right font-bold text-lg">
                ${row.type === 'credit' && row.amount > 0 ? `<span class="text-green-600">${fmtMoney(row.amount)}</span>` : '-'}
              </td>
              <td class="p-4 text-center">
                <div class="flex items-center justify-center gap-2">
                  ${row.id ? `<button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewJournalEntry('${row.id}')">View</button>` : ''}
                  <button class="text-slate-600 hover:text-slate-800 text-sm font-medium px-2 py-1 rounded hover:bg-slate-50" onclick="openEditJournalEntryModal('${row.id}')">Edit</button>
                  <button class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50" onclick="openDeleteConfirmationModal('${row.id}')">Delete</button>
                </div>
              </td>
            </tr>
          `).join('');
        }
        Toast('Journal entries filtered successfully');
      } catch (error) {
        console.error('Error filtering journal entries:', error);
        Toast('Failed to filter journal entries');
      }
    }

    async function resetJournalEntries() {
      $('#je-from-date').value = '';
      $('#je-to-date').value = '';
      $('#je-account-type').value = '';
      $('#je-status').value = '';
      await loadContent('gl-je');
      Toast('Filters reset');
    }

    async function filterTrialBalance() {
      const asOfDate = (function(){ var el=$('#tb-as-of-date'); return el?el.value:''; })();
      const accountCategory = (function(){ var el=$('#tb-account-category'); return el?el.value:''; })();

      try {
        let data = await fetchTrialBalance(asOfDate);
        // Apply category filter if selected
        if (accountCategory) data = data.filter(r => r.type === accountCategory);

        // Re-render the trial balance table with filtered data
        const content = $('#contentHost');
        const tableBody = content.querySelector('tbody');
        if (tableBody) {
          if (data.length > 0) {
          tableBody.innerHTML = data.map(row => `
            <tr class="border-b border-slate-100 dark:border-white-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
              <td class="p-4 font-medium" style="color: var(--ink)">${esc(row.name)} (${esc(row.code)})</td>
              <td class="p-4 text-right font-bold text-lg">
                ${(parseFloat(row.debit)||0) > 0 ? `<span class="text-red-600">${fmtMoney(row.debit)}</span>` : '-'}
              </td>
              <td class="p-4 text-right font-bold text-lg">
                ${(parseFloat(row.credit)||0) > 0 ? `<span class="text-green-600">${fmtMoney(row.credit)}</span>` : '-'}
              </td>
              <td class="p-4 text-center">
                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewTrialBalanceDetails('${row.id}')">View Details</button>
              </td>
            </tr>
          `).join('');

            // Update summary cards within the same section
            const cards = content.querySelectorAll('.grid .text-2xl');
            const totalDebit = data.reduce((s,r)=> s + (parseFloat(r.debit||0)), 0);
            const totalCredit = data.reduce((s,r)=> s + (parseFloat(r.credit||0)), 0);
            if (cards && cards.length >= 3) {
              cards[0].textContent = fmtMoney(totalDebit);
              cards[1].textContent = fmtMoney(totalCredit);
              cards[2].textContent = data.length;
            }

            // Update footer info with As-of date
            const footer = content.querySelector('.text-sm.text-slate-500.text-center.py-2');
            if (footer) {
              const asOfLabel = asOfDate ? formatDate(asOfDate) : new Date().toLocaleDateString();
              footer.innerHTML = `Trial Balance as of <span id="tbAsOfLabel">${asOfLabel}</span> • ${data.length} accounts • Last updated: ${new Date().toLocaleString()}`;
            }
          } else {
            tableBody.innerHTML = `
              <tr>
                <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                  <div class="empty-state">No accounts found for trial balance.</div>
                </td>
              </tr>`;
          }
        }
        Toast('Trial balance filtered successfully');
      } catch (error) {
        console.error('Error filtering trial balance:', error);
        Toast('Failed to filter trial balance');
      }
    }

    async function resetTrialBalance() {
      $('#tb-as-of-date').value = '';
      $('#tb-account-category').value = '';
      await loadContent('gl-tb');
      Toast('Filters reset');
    }

    async function filterLedgerReport() {
      const accountId = (function(){ var el=$('#ledger-account'); return el?el.value:''; })();
      const fromDate = (function(){ var el=$('#ledger-from-date'); return el?el.value:''; })();
      const toDate = (function(){ var el=$('#ledger-to-date'); return el?el.value:''; })();

      try {
        const data = await fetchLedgerReport(accountId, fromDate, toDate);
        // Re-render the ledger report table with filtered data
        const content = $('#contentHost');
        const tableBody = content.querySelector('tbody');
        if (tableBody && data.length > 0) {
          tableBody.innerHTML = data.map(row => `
            <tr class="border-b border-slate-100 dark:border-white-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
              <td class="p-4" style="color: var(--muted)">${formatDate(row.entry_date)}</td>
              <td class="p-4 font-mono font-medium" style="color: var(--ink)">${row.reference || 'N/A'}</td>
              <td class="p-4 font-medium" style="color: var(--ink)">${esc(row.description)}</td>
              <td class="p-4 text-right font-bold text-lg">
                ${row.debit > 0 ? `<span class="text-red-600">${fmtMoney(row.debit)}</span>` : '-'}
              </td>
              <td class="p-4 text-right font-bold text-lg">
                ${row.credit > 0 ? `<span class="text-green-600">${fmtMoney(row.credit)}</span>` : '-'}
              </td>
              <td class="p-4 text-right font-bold text-lg" style="color: var(--ink)">${fmtMoney(row.balance || 0)}</td>
              <td class="p-4 text-center">
                ${row.id ? `<button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewJournalEntry('${row.id}')">View</button>` : `<button class="text-slate-400 text-sm font-medium px-2 py-1 rounded" disabled>View</button>`}
              </td>
            </tr>
          `).join('');
        }
        Toast('Ledger report filtered successfully');
      } catch (error) {
        console.error('Error filtering ledger report:', error);
        Toast('Failed to filter ledger report');
      }
    }

    async function resetLedgerReport() {
      $('#ledger-account').value = '';
      $('#ledger-from-date').value = '';
      $('#ledger-to-date').value = '';
      await loadContent('gl-ledger');
      Toast('Filters reset');
    }

    // ===== CRUD FUNCTIONS =====

    // View Journal Entry (read-only modal)
    async function viewJournalEntry(entryId) {
      const modal = $('#viewJournalEntryModal');
      try {
        // Open modal quickly
        if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') { modal.showModal(); }
        if (modal) { modal.classList.remove('hidden'); attachFocusTrap(modal); document.body.style.overflow='hidden'; }

        // Loading placeholder
        $('#view-entry-date').textContent = 'Loading...';
        $('#view-entry-reference').textContent = '—';
        $('#view-entry-account').textContent = '—';
        $('#view-entry-type').textContent = '—';
        $('#view-entry-amount').textContent = '—';
        $('#view-entry-status').textContent = '—';
        $('#view-entry-created').textContent = '—';
        $('#view-entry-description').textContent = '—';

        const entry = await fetchJournalLine(entryId);

        $('#view-entry-date').textContent = formatDate(entry.entry_date);
        $('#view-entry-reference').textContent = entry.reference || 'N/A';
        $('#view-entry-account').textContent = `${entry.account.name} (${entry.account.code})`;
        $('#view-entry-type').textContent = entry.type.toUpperCase();
        $('#view-entry-amount').textContent = fmtMoney(entry.amount);
        $('#view-entry-status').textContent = (entry.status || '').toUpperCase();
        $('#view-entry-created').textContent = formatDate(entry.created_at);
        $('#view-entry-description').textContent = entry.description || '—';

      } catch (e) {
        console.error('Failed to view entry', e);
        Toast('Failed to load entry details: ' + e.message, 4000);
        if (modal) { closeViewJournalEntryModal(); }
      }
    }

    function closeViewJournalEntryModal(){
      const modal = $('#viewJournalEntryModal');
      if (!modal) return;
      if (typeof modal.close === 'function' && modal.tagName.toLowerCase() === 'dialog') { modal.close(); }
      modal.classList.add('hidden');
      detachFocusTrap(modal);
      document.body.style.overflow = '';
    }

    // Export Journal Entries Function
    function exportJournalEntries() {
      // Simple CSV export for journal entries
      const table = document.querySelector('table');
      if (!table) {
        Toast('No data to export');
        return;
      }

      let csv = 'Date,Reference,Description,Debit,Credit\n';
      const rows = table.querySelectorAll('tbody tr');

      rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 5) {
          const date = cells[0].textContent.trim();
          const reference = cells[1].textContent.trim();
          const description = cells[2].textContent.trim();
          const debit = cells[3].textContent.trim();
          const credit = cells[4].textContent.trim();
          csv += `"${date}","${reference}","${description}","${debit}","${credit}"\n`;
        }
      });

      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `journal_entries_${new Date().toISOString().split('T')[0]}.csv`;
      a.click();
      window.URL.revokeObjectURL(url);

      Toast('Journal entries exported successfully');
    }

    // Create Journal Entry Functions
    function openCreateJournalEntryModal() {
      console.log('=== OPENING CREATE JOURNAL ENTRY MODAL ===');

      // Check if modal exists
      const modal = document.getElementById('createJournalEntryModal');
      console.log('Modal element:', modal);

      if (!modal) {
        console.error('❌ Modal element not found!');
        Toast('Modal element not found. Please refresh the page.', 5000);
        return;
      }

      // Show the modal (support both <dialog> and <div>)
      if (typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
        modal.showModal();
        modal.classList.remove('hidden');
      } else {
        modal.classList.remove('hidden');
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');
        const first = modal.querySelector('input, select, textarea, button, [tabindex]:not([tabindex="-1"])');
        if (first) first.focus();
        const escHandler = (e) => { if (e.key === 'Escape') closeCreateJournalEntryModal(); };
        modal._escHandler = escHandler;
        document.addEventListener('keydown', escHandler);
      }
      attachFocusTrap(modal);

      // Prevent body scroll
      document.body.style.overflow = 'hidden';

      console.log('✅ Modal should now be visible');

      // Populate account dropdown (async)
      setTimeout(async () => {
        try {
          const accountSelect = document.getElementById('entry-account');
          if (accountSelect) {
            console.log('Loading accounts...');
            const accounts = await loadAccounts();
            const accountOptions = accounts.map(account =>
              `<option value="${account.id}">${esc(account.name)} (${esc(account.code)})</option>`
            ).join('');
            accountSelect.innerHTML = '<option value="">Select Account</option>' + accountOptions;
            console.log('Accounts loaded successfully');
          }

          // Set default date
          const dateInput = document.getElementById('entry-date');
          if (dateInput) {
            dateInput.value = new Date().toISOString().split('T')[0];
            console.log('Date set successfully');
          }
        } catch (error) {
          console.error('Error loading accounts:', error);
          Toast('Failed to load accounts. Please try again.', 3000);
        }
      }, 100);
    }

    function closeCreateJournalEntryModal() {
      const modal = $('#createJournalEntryModal');

      // Close the modal gracefully
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      detachFocusTrap(modal);

      // Reset form
      $('#journalEntryForm').reset();

      // Restore body scroll
      document.body.style.overflow = '';

      // Clear any event listeners or state
      setTimeout(() => {
        // Ensure modal is completely hidden
        modal.classList.add('hidden');
      }, 100);
    }

    async function saveJournalEntry() {
      const form = $('#journalEntryForm');

      // Validate form
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      // Extra runtime validation
      const amountVal = parseFloat($('#entry-amount').value);
      if (isNaN(amountVal) || amountVal <= 0) {
        Toast('Amount must be greater than 0');
        $('#entry-amount').focus();
        return;
      }
      const typeEl = $('input[name="transaction-type"]:checked');
      const typeVal = typeEl ? typeEl.value : undefined;
      if (!typeVal) {
        Toast('Please select a transaction type');
        return;
      }

      // Get form data
      const formData = {
        entry_date: $('#entry-date').value,
        account_id: $('#entry-account').value,
        type: typeVal,
        amount: amountVal,
        description: $('#entry-description').value.trim(),
        reference: $('#entry-reference').value.trim()
      };

      // Show loading state
      const saveBtn = $('#createJournalEntryModal .btn-brand');
      const originalText = saveBtn.textContent;
      saveBtn.textContent = 'Saving...';
      saveBtn.disabled = true;

      try {
        // Send to API using improved fetchAPI
        const result = await fetchAPI('journal.php', formData, 'POST');

        if (result) {
          Toast('Journal entry created successfully!', 3000);

          // Close modal and refresh data
          closeCreateJournalEntryModal();
          await loadContent('gl-je'); // Refresh the journal entries tab
        } else {
          throw new Error('Failed to create journal entry');
        }

      } catch (error) {
        console.error('Error saving journal entry:', error);
        Toast('Failed to create journal entry: ' + error.message, 5000);
      } finally {
        // Reset button state
        saveBtn.textContent = originalText;
        saveBtn.disabled = false;
      }
    }

    // Edit Journal Entry Functions
    async function openEditJournalEntryModal(entryId) {
      const modal = $('#editJournalEntryModal');
      const accountSelect = $('#edit-entry-account');

      // Show modal (support <dialog> or <div>)
      if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
        modal.showModal();
        modal.classList.remove('hidden');
      } else if (modal) {
        modal.classList.remove('hidden');
        modal.setAttribute('role','dialog');
        modal.setAttribute('aria-modal','true');
        const first = modal.querySelector('input, select, textarea, button, [tabindex]:not([tabindex="-1"])');
        if (first) first.focus();
        const escHandler = (e) => { if (e.key === 'Escape') closeEditJournalEntryModal(); };
        modal._escHandler = escHandler;
        document.addEventListener('keydown', escHandler);
      }
      attachFocusTrap(modal);
      document.body.style.overflow = 'hidden';

      // Store entry ID
      $('#edit-entry-id').value = entryId;

      // Show loading
      const form = $('#editJournalEntryForm');
      form.style.opacity = '0.5';
      form.style.pointerEvents = 'none';

      try {
        // Fetch current entry (real data)
        const entry = await fetchJournalLine(entryId);

        // Populate form
        $('#edit-entry-date').value = entry.entry_date;
        $('#edit-entry-amount').value = entry.amount;
        $('#edit-entry-description').value = entry.description;
        $('#edit-entry-reference').value = entry.reference || '';

        // Set transaction type
        const typeInputs = $$('input[name="edit-transaction-type"]');
        typeInputs.forEach(input => { input.checked = (input.value === entry.type); });

        // Populate account dropdown
        const accounts = await loadAccounts();
        const accountOptions = accounts.map(account =>
          `<option value="${account.id}" ${account.id === entry.account.id ? 'selected' : ''}>${esc(account.name)} (${esc(account.code)})</option>`
        ).join('');

        accountSelect.innerHTML = '<option value="">Select Account</option>' + accountOptions;

      } catch (error) {
        console.error('Error loading entry data:', error);
        Toast('Failed to load entry data');
        closeEditJournalEntryModal();
        return;
      } finally {
        // Hide loading
        form.style.opacity = '1';
        form.style.pointerEvents = 'auto';
      }
    }

    function closeEditJournalEntryModal() {
      const modal = $('#editJournalEntryModal');
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      // Reset form
      $('#editJournalEntryForm').reset();
      document.body.style.overflow = '';
      detachFocusTrap(modal);
    }

    async function updateJournalEntry() {
      const form = $('#editJournalEntryForm');

      // Validate form
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      // Get form data
      const formData = {
        id: $('#edit-entry-id').value,
        entry_date: $('#edit-entry-date').value,
        account_id: $('#edit-entry-account').value,
        type: (function(){ var el=$('input[name="edit-transaction-type"]:checked'); return el?el.value:undefined; })(),
        amount: parseFloat($('#edit-entry-amount').value),
        description: $('#edit-entry-description').value.trim(),
        reference: $('#edit-entry-reference').value.trim()
      };

      // Show loading state
      const updateBtn = $('#editJournalEntryModal .btn-brand');
      const originalText = updateBtn.textContent;
      updateBtn.textContent = 'Updating...';
      updateBtn.disabled = true;

      try {
        // Use improved fetchAPI for PUT request
        const result = await fetchAPI('journal.php', formData, 'PUT');

        if (result) {
          Toast('Journal entry updated successfully!', 3000);
          closeEditJournalEntryModal();
          await loadContent('gl-je');
        } else {
          throw new Error('Update failed');
        }

      } catch (error) {
        console.error('Error updating journal entry:', error);
        Toast('Failed to update journal entry: ' + error.message, 5000);
      } finally {
        // Reset button state
        updateBtn.textContent = originalText;
        updateBtn.disabled = false;
      }
    }

    // Delete Journal Entry Functions
    function openDeleteConfirmationModal(entryId) {
      const modal = $('#deleteConfirmationModal');
      if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
        modal.showModal();
        modal.classList.remove('hidden');
      } else if (modal) {
        modal.classList.remove('hidden');
        modal.setAttribute('role','dialog');
        modal.setAttribute('aria-modal','true');
        const first = modal.querySelector('button, [tabindex]:not([tabindex="-1"])');
        if (first) first.focus();
        const escHandler = (e) => { if (e.key === 'Escape') closeDeleteConfirmationModal(); };
        modal._escHandler = escHandler;
        document.addEventListener('keydown', escHandler);
      }
      document.body.style.overflow = 'hidden';
      attachFocusTrap(modal);
      // Store entry ID for deletion
      modal.dataset.entryId = entryId;
    }

    function closeDeleteConfirmationModal() {
      const modal = $('#deleteConfirmationModal');
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      delete modal.dataset.entryId;
      document.body.style.overflow = '';
      detachFocusTrap(modal);
    }

    async function confirmDeleteJournalEntry() {
      const modal = $('#deleteConfirmationModal');
      const entryId = modal.dataset.entryId;

      if (!entryId) {
        Toast('No entry selected for deletion');
        return;
      }

      // Show loading state
      const deleteBtn = $('#deleteConfirmationModal .btn:last-child');
      const originalText = deleteBtn.textContent;
      deleteBtn.textContent = 'Deleting...';
      deleteBtn.disabled = true;

      try {
        // Use improved fetchAPI for DELETE request
        const result = await fetchAPI('journal.php', { id: entryId }, 'DELETE');

        if (result) {
          Toast('Journal entry deleted successfully!', 3000);
          closeDeleteConfirmationModal();
          await loadContent('gl-je');
        } else {
          throw new Error('Delete failed');
        }

      } catch (error) {
        console.error('Error deleting journal entry:', error);
        Toast('Failed to delete journal entry: ' + error.message, 5000);
      } finally {
        // Reset button state
        deleteBtn.textContent = originalText;
        deleteBtn.disabled = false;
      }
    }

    // ===== MODAL FUNCTIONS =====

    // Trial Balance Modal Functions
    async function openTrialBalanceModal() {
      const modal = $('#trialBalanceModal');
      const content = $('#trialBalanceModalContent');

      // Show modal
      if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
        modal.showModal();
        modal.classList.remove('hidden');
      } else if (modal) {
        modal.classList.remove('hidden');
        modal.setAttribute('role','dialog');
        modal.setAttribute('aria-modal','true');
        const first = modal.querySelector('input, select, textarea, button');
        if (first) first.focus();
        const escHandler = (e) => { if (e.key === 'Escape') closeTrialBalanceModal(); };
        modal._escHandler = escHandler;
        document.addEventListener('keydown', escHandler);
      }
      document.body.style.overflow = 'hidden';
      attachFocusTrap(modal);

      // Load initial data
      await generateModalTrialBalance();

      // Update date
      $('#trialBalanceDate').textContent = new Date().toLocaleDateString();
    }

    function closeTrialBalanceModal() {
      const modal = $('#trialBalanceModal');
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      document.body.style.overflow = '';
      detachFocusTrap(modal);
    }

    async function generateModalTrialBalance() {
      const content = $('#trialBalanceModalContent');
      const countElement = $('#trialBalanceCount');

      // Show loading
      content.innerHTML = `
        <div class="flex items-center justify-center py-12">
          <div class="text-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto mb-4"></div>
            <p class="text-gray-600 dark:text-gray-400">Generating Trial Balance...</p>
          </div>
        </div>
      `;

      try {
        const asOfDate = (function(){ var el=$('#modal-tb-as-of-date'); return el?el.value:''; })();
        const accountCategory = (function(){ var el=$('#modal-tb-account-category'); return el?el.value:''; })();

        const data = await fetchTrialBalance(asOfDate);

        // Filter by category if selected
        let filteredData = data;
        if (accountCategory) {
          filteredData = data.filter(row => row.type === accountCategory);
        }

        // Generate table HTML
        const tableHtml = `
          <div class="overflow-x-auto border border-gray-200 dark:border-gray-600 rounded-lg">
            <table class="min-w-full text-sm">
              <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                <tr>
                  <th class="text-left px-4 py-3 font-semibold text-gray-900 dark:text-white">Account</th>
                  <th class="text-right px-4 py-3 font-semibold text-gray-900 dark:text-white">Debit Balance</th>
                  <th class="text-right px-4 py-3 font-semibold text-gray-900 dark:text-white">Credit Balance</th>
                  <th class="text-center px-4 py-3 font-semibold text-gray-900 dark:text-white">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100 dark:divide-gray-600">
                ${filteredData.length > 0 ? filteredData.map(row => `
                  <tr class="hover:bg-gray-50 dark:hover:bg-white-700 transition-colors">
                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">${esc(row.name)} (${esc(row.code)})</td>
                    <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-white">${(parseFloat(row.debit)||0) > 0 ? fmtMoney(row.debit) : '-'}</td>
                    <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-white">${(parseFloat(row.credit)||0) > 0 ? fmtMoney(row.credit) : '-'}</td>
                    <td class="px-4 py-3 text-center">
                      <button class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50 dark:hover:bg-blue-900/20" onclick="viewTrialBalanceDetails('${row.id}')">View Details</button>
                    </td>
                  </tr>
                `).join('') : `
                  <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                      No accounts found for the selected criteria.
                    </td>
                  </tr>
                `}
              </tbody>
            </table>
          </div>

          <!-- Summary Section -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
              <div class="text-xs uppercase tracking-wide text-blue-600 dark:text-blue-400 font-semibold">Total Debits</div>
              <div class="text-2xl font-bold text-blue-800 dark:text-blue-300 mt-1">${fmtMoney(filteredData.reduce(function(sum,row){return sum + (parseFloat(row.debit||0));},0))}</div>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
              <div class="text-xs uppercase tracking-wide text-green-600 dark:text-green-400 font-semibold">Total Credits</div>
              <div class="text-2xl font-bold text-green-800 dark:text-green-300 mt-1">${fmtMoney(filteredData.reduce(function(sum,row){return sum + (parseFloat(row.credit||0));},0))}</div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4">
              <div class="text-xs uppercase tracking-wide text-gray-600 dark:text-gray-400 font-semibold">Total Accounts</div>
              <div class="text-2xl font-bold text-gray-800 dark:text-gray-300 mt-1">${filteredData.length}</div>
            </div>
          </div>
        `;

        content.innerHTML = tableHtml;
        countElement.textContent = filteredData.length;

        Toast('Trial Balance generated successfully');

      } catch (error) {
        console.error('Error generating trial balance:', error);
        content.innerHTML = `
          <div class="text-center py-12">
            <div class="text-red-500 mb-4">
              <svg class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Failed to Generate Report</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4">Unable to generate trial balance. Please try again.</p>
            <button class="btn btn-brand" onclick="generateModalTrialBalance()">Retry</button>
          </div>
        `;
        Toast('Failed to generate trial balance');
      }
    }

    async function resetModalTrialBalance() {
      $('#modal-tb-as-of-date').value = '';
      $('#modal-tb-account-category').value = '';
      await generateModalTrialBalance();
      Toast('Filters reset');
    }

    // Ledger Report Modal Functions
    async function openLedgerReportModal() {
      const modal = $('#ledgerReportModal');
      const accountSelect = $('#modal-ledger-account');

      // Show modal
      if (modal && typeof modal.showModal === 'function' && modal.tagName.toLowerCase() === 'dialog') {
        modal.showModal();
        modal.classList.remove('hidden');
      } else if (modal) {
        modal.classList.remove('hidden');
        modal.setAttribute('role','dialog');
        modal.setAttribute('aria-modal','true');
        const first = modal.querySelector('input, select, textarea, button');
        if (first) first.focus();
        const escHandler = (e) => { if (e.key === 'Escape') closeLedgerReportModal(); };
        modal._escHandler = escHandler;
        document.addEventListener('keydown', escHandler);
      }
      document.body.style.overflow = 'hidden';
      attachFocusTrap(modal);

      // Populate account dropdown
      try {
        const accounts = await loadAccounts(); // Get all accounts
        const accountOptions = accounts.map(account =>
          `<option value="${account.id}">${esc(account.name)} (${esc(account.code)})</option>`
        ).join('');

        accountSelect.innerHTML = '<option value="">Select Account</option>' + accountOptions;
      } catch (error) {
        console.error('Error loading accounts:', error);
        accountSelect.innerHTML = '<option value="">Error loading accounts</option>';
      }
    }

    function closeLedgerReportModal() {
      const modal = $('#ledgerReportModal');
      if (modal && typeof modal.close === 'function' && modal.tagName && modal.tagName.toLowerCase() === 'dialog') {
        modal.close();
      } else if (modal) {
        modal.classList.add('hidden');
        if (modal._escHandler) { document.removeEventListener('keydown', modal._escHandler); delete modal._escHandler; }
      }
      document.body.style.overflow = '';
      detachFocusTrap(modal);
    }

    async function generateModalLedgerReport() {
      const content = $('#ledgerReportModalContent');
      const countElement = $('#ledgerTransactionCount');
      const balanceElement = $('#ledgerFinalBalance');

      // Show loading
      content.innerHTML = `
        <div class="flex items-center justify-center py-12">
          <div class="text-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto mb-4"></div>
            <p class="text-gray-600 dark:text-gray-400">Generating Ledger Report...</p>
          </div>
        </div>
      `;

      try {
        const accountId = (function(){ var el=$('#modal-ledger-account'); return el?el.value:''; })();
        const fromDate = (function(){ var el=$('#modal-ledger-from-date'); return el?el.value:''; })();
        const toDate = (function(){ var el=$('#modal-ledger-to-date'); return el?el.value:''; })();

        if (!accountId) {
          content.innerHTML = `
            <div class="text-center py-12">
              <div class="text-yellow-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Account Required</h3>
              <p class="text-gray-600 dark:text-gray-400 mb-4">Please select an account to generate the ledger report.</p>
            </div>
          `;
          return;
        }

        const data = await fetchLedgerReport(accountId, fromDate, toDate);

        // Generate table HTML
        const tableHtml = `
          <div class="overflow-x-auto border border-gray-200 dark:border-gray-600 rounded-lg">
            <table class="min-w-full text-sm">
              <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                <tr>
                  <th class="text-left px-4 py-3 font-semibold text-gray-900 dark:text-black">Date</th>
                  <th class="text-left px-4 py-3 font-semibold text-gray-900 dark:text-black">Reference</th>
                  <th class="text-left px-4 py-3 font-semibold text-gray-900 dark:text-black">Description</th>
                  <th class="text-right px-4 py-3 font-semibold text-gray-900 dark:text-black">Debit</th>
                  <th class="text-right px-4 py-3 font-semibold text-gray-900 dark:text-black">Credit</th>
                  <th class="text-right px-4 py-3 font-semibold text-gray-900 dark:text-black">Balance</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100 dark:divide-gray-600">
                ${data.length > 0 ? data.map(row => `
                  <tr class="hover:bg-gray-50 dark:hover:bg-white-700 transition-colors">
                    <td class="px-4 py-3 text-gray-900 dark:text-white">${formatDate(row.entry_date)}</td>
                    <td class="px-4 py-3 font-mono font-medium text-gray-900 dark:text-white">${esc(row.reference || 'N/A')}</td>
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">${esc(row.description)}</td>
                    <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-white">${row.debit > 0 ? fmtMoney(row.debit) : '-'}</td>
                    <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-white">${row.credit > 0 ? fmtMoney(row.credit) : '-'}</td>
                    <td class="px-4 py-3 text-right font-mono font-semibold text-gray-900 dark:text-white">${fmtMoney(row.balance || 0)}</td>
                  </tr>
                `).join('') : `
                  <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                      No transactions found for the selected account and date range.
                    </td>
                  </tr>
                `}
              </tbody>
            </table>
          </div>

          <!-- Summary Section -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
              <div class="text-xs uppercase tracking-wide text-blue-600 dark:text-blue-400 font-semibold">Total Debits</div>
              <div class="text-2xl font-bold text-blue-800 dark:text-blue-300 mt-1">${fmtMoney(data.reduce(function(sum,row){return sum + (parseFloat(row.debit)||0);},0))}</div>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
              <div class="text-xs uppercase tracking-wide text-green-600 dark:text-green-400 font-semibold">Total Credits</div>
              <div class="text-2xl font-bold text-green-800 dark:text-green-300 mt-1">${fmtMoney(data.reduce(function(sum,row){return sum + (parseFloat(row.credit)||0);},0))}</div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4">
              <div class="text-xs uppercase tracking-wide text-gray-600 dark:text-gray-400 font-semibold">Final Balance</div>
              <div class="text-2xl font-bold text-gray-800 dark:text-gray-300 mt-1">${fmtMoney(data.length>0 ? Number(data[data.length-1].balance||0) : 0)}</div>
            </div>
          </div>
        `;

        content.innerHTML = tableHtml;
        countElement.textContent = data.length;
        balanceElement.textContent = data.length > 0 ? parseFloat(data[data.length - 1].balance || 0).toFixed(2) : '0.00';

        Toast('Ledger Report generated successfully');

      } catch (error) {
        console.error('Error generating ledger report:', error);
        content.innerHTML = `
          <div class="text-center py-12">
            <div class="text-red-500 mb-4">
              <svg class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Failed to Generate Report</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4">Unable to generate ledger report. Please try again.</p>
            <button class="btn btn-brand" onclick="generateModalLedgerReport()">Retry</button>
          </div>
        `;
        Toast('Failed to generate ledger report');
      }
    }

    async function resetModalLedgerReport() {
      $('#modal-ledger-account').value = '';
      $('#modal-ledger-from-date').value = '';
      $('#modal-ledger-to-date').value = '';
      await generateModalLedgerReport();
      Toast('Filters reset');
    }

    // Export and Print Functions
    function exportTrialBalance() {
      // Simple CSV export
      const table = $('#trialBalanceModal').querySelector('table');
      if (!table) {
        Toast('No data to export');
        return;
      }

      const escapeCsv = (v) => `"${String(v).replace(/"/g,'""')}"`;
      let csv = '\uFEFFAccount,Debit Balance,Credit Balance\n';
      const rows = table.querySelectorAll('tbody tr');

      rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 3) {
          const account = cells[0].textContent.trim();
          const debit = cells[1].textContent.trim();
          const credit = cells[2].textContent.trim();
          csv += `${escapeCsv(account)},${escapeCsv(debit)},${escapeCsv(credit)}\n`;
        }
      });

      const blob = new Blob([csv], { type: 'text/csv' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `trial_balance_${new Date().toISOString().split('T')[0]}.csv`;
      a.click();
      window.URL.revokeObjectURL(url);

      Toast('Trial Balance exported successfully');
    }

    function exportLedgerReport() {
      // Simple CSV export
      const table = $('#ledgerReportModal').querySelector('table');
      if (!table) {
        Toast('No data to export');
        return;
      }

      const escapeCsv = (v) => `"${String(v).replace(/"/g,'""')}"`;
      let csv = '\uFEFFDate,Reference,Description,Debit,Credit,Balance\n';
      const rows = table.querySelectorAll('tbody tr');

      rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 6) {
          const date = cells[0].textContent.trim();
          const reference = cells[1].textContent.trim();
          const description = cells[2].textContent.trim();
          const debit = cells[3].textContent.trim();
          const credit = cells[4].textContent.trim();
          const balance = cells[5].textContent.trim();
          csv += `${escapeCsv(date)},${escapeCsv(reference)},${escapeCsv(description)},${escapeCsv(debit)},${escapeCsv(credit)},${escapeCsv(balance)}\n`;
        }
      });

      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `ledger_report_${new Date().toISOString().split('T')[0]}.csv`;
      a.click();
      window.URL.revokeObjectURL(url);

      Toast('Ledger Report exported successfully');
    }

    // Export Ledger Report from main tab
    function exportLedgerReportMain() {
      const host = $('#contentHost');
      if (!host) { Toast('No data to export'); return; }
      const table = host.querySelector('table');
      if (!table) { Toast('No data to export'); return; }

      const escapeCsv = (v) => `"${String(v).replace(/"/g,'""')}"`;
      let csv = '\uFEFFDate,Reference,Description,Debit,Credit,Balance\n';
      const rows = table.querySelectorAll('tbody tr');
      if (!rows || rows.length === 0) { Toast('No data to export'); return; }

      rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 6) {
          const date = (cells[0]?.textContent || '').trim();
          const ref = (cells[1]?.textContent || '').trim();
          const desc = (cells[2]?.textContent || '').trim();
          const debit = (cells[3]?.textContent || '').trim();
          const credit = (cells[4]?.textContent || '').trim();
          const balance = (cells[5]?.textContent || '').trim();
          csv += `${escapeCsv(date)},${escapeCsv(ref)},${escapeCsv(desc)},${escapeCsv(debit)},${escapeCsv(credit)},${escapeCsv(balance)}\n`;
        }
      });

      const blob = new Blob([csv], { type: 'text/csv' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `ledger_report_${new Date().toISOString().split('T')[0]}.csv`;
      a.click();
      window.URL.revokeObjectURL(url);

      Toast('Ledger Report exported successfully');
    }

    function printTrialBalanceModal() {
      const modalContent = $('#trialBalanceModalContent').innerHTML;
      const printWindow = window.open('', '_blank');
      printWindow.document.write(`
        <html>
          <head>
            <title>Trial Balance Report</title>
            <style>
              body { font-family: Arial, sans-serif; margin: 20px; }
              table { width: 100%; border-collapse: collapse; margin-top: 20px; }
              th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
              th { background-color: #f2f2f2; }
              .text-right { text-align: right; }
              h1 { color: #333; }
              .summary { margin-top: 20px; display: flex; gap: 20px; }
              .summary div { flex: 1; padding: 10px; border: 1px solid #ddd; }
            </style>
          </head>
          <body>
            <h1>Trial Balance Report</h1>
            <p>Generated on: ${new Date().toLocaleDateString()}</p>
            ${modalContent}
          </body>
        </html>
      `);
      printWindow.document.close();
      printWindow.print();
    }

    function printLedgerReportModal() {
      const modalContent = $('#ledgerReportModalContent').innerHTML;
      const printWindow = window.open('', '_blank');
      printWindow.document.write(`
        <html>
          <head>
            <title>Ledger Report</title>
            <style>
              body { font-family: Arial, sans-serif; margin: 20px; }
              table { width: 100%; border-collapse: collapse; margin-top: 20px; }
              th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
              th { background-color: #f2f2f2; }
              .text-right { text-align: right; }
              h1 { color: #333; }
              .summary { margin-top: 20px; display: flex; gap: 20px; }
              .summary div { flex: 1; padding: 10px; border: 1px solid #ddd; }
            </style>
          </head>
          <body>
            <h1>Ledger Report</h1>
            <p>Generated on: ${new Date().toLocaleDateString()}</p>
            ${modalContent}
          </body>
        </html>
      `);
      printWindow.document.close();
      printWindow.print();
    }

    // Export Trial Balance from main tab
    function exportTrialBalanceMain() {
      const host = $('#contentHost');
      if (!host) { Toast('No data to export'); return; }
      const table = host.querySelector('table');
      if (!table) { Toast('No data to export'); return; }

      const escapeCsv = (v) => `"${String(v).replace(/"/g,'""')}"`;
      let csv = '\uFEFFAccount,Debit Balance,Credit Balance\n';
      const rows = table.querySelectorAll('tbody tr');
      if (!rows || rows.length === 0) { Toast('No data to export'); return; }

      rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 3) {
          const account = (cells[0]?.textContent || '').trim();
          const debit = (cells[1]?.textContent || '').trim();
          const credit = (cells[2]?.textContent || '').trim();
          csv += `${escapeCsv(account)},${escapeCsv(debit)},${escapeCsv(credit)}\n`;
        }
      });

      const blob = new Blob([csv], { type: 'text/csv' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `trial_balance_${new Date().toISOString().split('T')[0]}.csv`;
      a.click();
      window.URL.revokeObjectURL(url);

      Toast('Trial Balance exported successfully');
    }


  </script>
  <script>
    // Ensure inline onclick handlers always find their functions
    (function(){
      try {
        const expose = {
          // Journal entry CRUD
          openCreateJournalEntryModal,
          closeCreateJournalEntryModal,
          saveJournalEntry,
          openEditJournalEntryModal,
          closeEditJournalEntryModal,
          updateJournalEntry,
          openDeleteConfirmationModal,
          closeDeleteConfirmationModal,
          confirmDeleteJournalEntry,
          // Trial balance (main + modal)
          filterTrialBalance,
          resetTrialBalance,
          viewTrialBalanceDetails,
          openTrialBalanceModal,
          closeTrialBalanceModal,
          generateModalTrialBalance,
          resetModalTrialBalance,
          exportTrialBalance,
          exportTrialBalanceMain,
          printTrialBalanceModal,
          // Ledger report (main + modal)
          filterLedgerReport,
          resetLedgerReport,
          openLedgerReportModal,
          closeLedgerReportModal,
          generateModalLedgerReport,
          resetModalLedgerReport,
          exportLedgerReport,
          printLedgerReportModal,
          // Chart of Accounts
          openCreateAccountModal,
          closeCreateAccountModal,
          saveAccount,
          viewAccountDetails,
          closeViewAccountModal,
          openEditAccountModal,
          closeEditAccountModal,
          updateAccount,
          openDeleteAccountModal,
          closeDeleteAccountModal,
          confirmDeleteAccount,
          // Misc UI
          openResetLedgerModal,
          closeResetLedgerModal,
          confirmResetLedger,
          exportJournalEntries,
          printTable,
          viewJournalEntry,
          closeViewJournalEntryModal,
          filterJournalEntries,
          resetJournalEntries,
          // Notifications (if page-local versions are present)
          toggleNotificationPanel,
          clearAllNotifications
        };
        Object.keys(expose).forEach(function(k){
          if (typeof window[k] !== 'function' && typeof expose[k] === 'function') {
            window[k] = expose[k];
          }
        });
      } catch (e) { /* noop */ }
    })();
  </script>

  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script src="includes/notify-compat.js"></script>
</body>
</html>
