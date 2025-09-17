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
  <title>Financial - Accounts Receivable</title>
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
     
     /* Dark Mode Enhanced Styles */
     html.dark .navbar {
       background: linear-gradient(135deg, rgba(15, 28, 73, 0.95) 0%, rgba(12, 23, 60, 0.95) 100%);
       border-bottom-color: rgba(255, 255, 255, 0.1);
     }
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
    
    .sidebar-transition{ transition:transform .28s ease }
    .overlay{ display:none } .overlay.active{ display:block; position:fixed; inset:0; background:rgba(0,0,0,.35); z-index:40 }
    
    .toast-card{ background:var(--card-bg); border:1px solid var(--card-border); border-radius:.75rem; padding:.6rem .9rem; box-shadow:0 10px 30px rgba(0,0,0,.08); color:var(--ink) }
    
    /* Dark mode specific styles */
    html.dark .btn{ color:var(--ink); }
    html.dark .toast-card{ background:var(--card-bg); border-color:var(--card-border); color:var(--ink); }
    
    /* Dark mode text colors */
    html.dark .text-slate-700 {
      color: var(--muted);
    }
    
    /* Dark mode for tables */
    html.dark thead tr {
      /* background unified in responsive.css */
    }

    /* table row hover (dark mode) unified in responsive.css */
    
    html.dark .bg-orange-50 {
      background: rgba(194,65,12,.2);
    }
    
    html.dark .text-orange-800 {
      color: #fb923c;
    }
    
    html.dark .text-red-600 {
      color: #f87171;
    }
    
    /* Dark mode for status badges */
    html.dark .bg-orange-100 {
      background: rgba(194,65,12,.3);
    }
    
    /* Dark mode for table borders */
    html.dark .border-t {
      border-color: var(--border);
    }
    
    /* Dark mode context bar */
    html.dark #contextBar {
      background: rgba(17,24,39,.8);
      border-color: var(--border);
    }
    
    /* Dark mode sidebar */
    html.dark #sidebar {
      background: var(--card);
      border-color: var(--border);
    }
    
    /* Enhanced Sidebar */
    #sidebar {
      background: rgba(255, 255, 255, 0.95) !important;
      backdrop-filter: blur(20px) !important;
      border-right: 1px solid rgba(0, 0, 0, 0.1) !important;
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05) !important;
    }
    
    .sidebar-item {
      border-radius: 12px !important;
      margin: 2px 8px !important;
      transition: all 0.3s ease !important;
      border: 1px solid transparent !important;
      display: flex !important;
      align-items: center !important;
      gap: 0.6rem !important;
      width: 100% !important;
      padding: 0.5rem 0.75rem !important;
      color: var(--ink) !important;
    }
    
    .sidebar-item:hover {
      background: rgba(15, 28, 73, 0.08) !important;
      border-color: rgba(15, 28, 73, 0.1) !important;
      transform: translateX(4px) !important;
    }
    
    .sidebar-item.active {
      background: linear-gradient(135deg, rgba(15, 28, 73, 0.15) 0%, rgba(15, 28, 73, 0.1) 100%) !important;
      border-color: rgba(15, 28, 73, 0.2) !important;
      box-shadow: 0 2px 8px rgba(15, 28, 73, 0.1) !important;
      color: var(--brand) !important;
      font-weight: 700 !important;
    }
    
    /* Dark Mode Enhanced Sidebar */
    html.dark #sidebar {
      background: rgba(17, 24, 39, 0.95) !important;
      border-right-color: rgba(255, 255, 255, 0.1) !important;
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3) !important;
    }
    
    html.dark .sidebar-item {
      color: var(--ink) !important;
    }
    
    html.dark .sidebar-item:hover {
      background: rgba(255, 255, 255, 0.08) !important;
      border-color: rgba(255, 255, 255, 0.15) !important;
    }
    
    html.dark .sidebar-item.active {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.1) 100%) !important;
      border-color: rgba(255, 255, 255, 0.2) !important;
      color: var(--brand-100) !important;
    }
    
    /* Dark mode for enhanced filter sections */
    html.dark .bg-slate-50 {
      background: rgba(31,41,55,.92);
      border-color: var(--border);
    }
    
    /* Dark mode for filter inputs and selects */
    html.dark input[type="date"],
    html.dark select {
      background: var(--card);
      border-color: var(--border);
      color: var(--ink);
    }
    
    html.dark input[type="date"]:focus,
    html.dark select:focus {
      border-color: var(--brand);
      box-shadow: 0 0 0 3px rgba(15,28,73,.15);
    }
    
    /* Dark mode for enhanced table borders */
    html.dark .border-slate-200 {
      border-color: var(--border);
    }
    
    html.dark .border-slate-100 {
      border-color: var(--border);
    }
    
    /* Dark mode for table rows */
    html.dark tbody tr {
      background: rgba(31, 41, 55, 0.92) !important;
      /* text color unified in responsive.css */
    }
    
    /* table row hover (dark mode) unified in responsive.css */
    
    html.dark thead tr {
      /* background and text color unified in responsive.css */
    }
    
    /* Dark mode for table text */
    html.dark .text-gray-900 {
      color: var(--ink) !important;
    }
    
    html.dark .text-gray-600 {
      color: var(--muted) !important;
    }
    
    /* Dark mode for summary cards */
    html.dark .bg-blue-50 {
      background: rgba(30,58,138,.2);
      border-color: rgba(59,130,246,.3);
    }
    
    html.dark .bg-green-50 {
      background: rgba(5,122,85,.2);
      border-color: rgba(16,185,129,.3);
    }
    
    html.dark .bg-orange-50 {
      background: rgba(194,65,12,.2);
      border-color: rgba(251,146,60,.3);
    }
    
    html.dark .bg-slate-50 {
      background: rgba(51,65,85,.2);
      border-color: rgba(100,116,139,.3);
    }
    
    /* Dark mode for summary card text */
    html.dark .text-blue-800 {
      color: #93c5fd;
    }
    
    html.dark .text-green-800 {
      color: #6ee7b7;
    }
    
    html.dark .text-orange-800 {
      color: #fb923c;
    }
    
    html.dark .text-slate-800 {
      color: #e2e8f0;
    }
    
    html.dark .text-blue-600 {
      color: #60a5fa;
    }
    
    html.dark .text-green-600 {
      color: #34d399;
    }
    
    html.dark .text-orange-600 {
      color: #f97316;
    }
    
    html.dark .text-slate-600 {
      color: #94a3b8;
    }
    
    /* Dark mode for action buttons */
    html.dark .hover\:bg-blue-50:hover {
      background-color: rgba(30,58,138,.2);
    }
    
    html.dark .hover\:bg-slate-50:hover {
      background-color: rgba(51,65,85,.2);
    }
    
    html.dark .hover\:bg-red-50:hover {
      background-color: rgba(239,68,68,.2);
    }
    
    /* Dark mode for labels */
    html.dark .text-slate-700 {
      color: var(--muted);
    }
    
        /* Dark mode for status text */
    html.dark .text-slate-500 {
      color: var(--muted);
      }    
    /* Dark mode text color  */
    html.dark .text-slate-800 {
      color: var(--ink);
    }
    
    html.dark .text-slate-500 {
      color: var(--muted);
    }
    
    html.dark .text-slate-600 {
      color: var(--muted);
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
    .ar-card {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .ar-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 5px 10px -5px rgba(0, 0, 0, 0.04);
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
          <h2 class="text-2xl font-bold text-white mb-2">Loading Accounts Receivable</h2>
          <p class="text-slate-300 text-sm">Preparing your receivables data...</p>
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



  <!-- TOAST -->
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
        <span id="contextTitle" class="font-semibold" style="color: var(--ink)">Accounts Receivable</span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2">
        <a class="tab-pill" href="#Accounts%20Receivable/ar-folios">Guest Folios</a>
        <a class="tab-pill" href="#Accounts%20Receivable/ar-pos">POS On-Account</a>
        <a class="tab-pill" href="#Accounts%20Receivable/ar-events">Events</a>
        <a class="tab-pill" href="#Accounts%20Receivable/ar-invoices">Invoices</a>
        <a class="tab-pill" href="#Accounts%20Receivable/ar-payments">Payments</a>
        <a class="tab-pill" href="#Accounts%20Receivable/ar-aging">Aging Report</a>
      </nav>
    </div>
  </div>

  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row gap-6 py-6">
      <div id="overlay" class="overlay"></div>

      <!-- Sidebar -->
      <aside id="sidebar" class="fixed lg:static left-0 top-14 lg:top-auto w-64 lg:w-60 h-[calc(100vh-56px)] lg:h-auto bg-white dark:bg-gray-800 border-r border-[var(--card-border)] sidebar-transition -translate-x-full lg:translate-x-0 z-0 overflow-y-auto lg:flex-shrink-0">
      <nav id="sidebarNav" class="p-3 space-y-1">
        <div class="text-[11px] uppercase tracking-widest px-2 pt-2 pb-1" style="color: var(--muted)">Navigation</div>

        <a class="sidebar-item" href="index.php"><span>Dashboard</span></a>
        <a class="sidebar-item" href="General Ledger.php"><span>General Ledger</span></a>
        <a class="sidebar-item active" href="Accounts Receivable.php"><span>Accounts Receivable</span></a>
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
               <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Accounts Receivable</h2>
             </div>
           </div>
         </div>
      </section>
      </main>
    </div>
  </div>

  <script>
    const qs=(s,r=document)=>r.querySelector(s), qsa=(s,r=document)=>Array.from(r.querySelectorAll(s));

    /* loader */
    const Loader=(()=>{const el=qs('#globalLoader');let on=false,t0=0;const MIN=350;
      function show(){if(on) return; on=true;t0=performance.now();el.classList.remove('hidden');el.classList.add('flex');}
      function hide(){if(!on) return;const d=Math.max(0,MIN-(performance.now()-t0));setTimeout(()=>{el.classList.add('hidden');el.classList.remove('flex');on=false;},d);}
      async function wrap(job){show();try{return typeof job==='function'?await job():await job;}finally{hide();}}
      return{show,hide,wrap};
    })();

    /* header interactions */
    const overlay=qs('#overlay'), sidebar=qs('#sidebar');
    qs('#openSidebar')?.addEventListener('click', ()=>{sidebar.classList.remove('-translate-x-full'); overlay.classList.add('active');});
    overlay?.addEventListener('click', ()=>{sidebar.classList.add('-translate-x-full'); overlay.classList.remove('active');});
    const pBtn=qs('#profileBtn'), pMenu=qs('#profileMenu');
    pBtn?.addEventListener('click', ()=>pMenu.classList.toggle('hidden'));
    document.addEventListener('click', (e)=>{ if(pBtn && pMenu && !pBtn.contains(e.target) && !pMenu.contains(e.target)) pMenu.classList.add('hidden'); });
    qs('#darkModeToggle')?.addEventListener('click', ()=>{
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

    /* live clock */
    (function(){
      const t=qs('#liveTime'), d=qs('#liveDate'), tm=qs('#liveTimeMobile'), dm=qs('#liveTimeMobile'); let is24=localStorage.getItem('fmt24')==='1';
      const fD=n=>new Intl.DateTimeFormat(undefined,{year:'numeric',month:'short',day:'2-digit',weekday:'short'}).format(n);
      const fT=n=>new Intl.DateTimeFormat(undefined,{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:!is24}).format(n);
      function tick(){const n=new Date(); if(d) d.textContent=fD(n); if(t) t.textContent=fT(n); if(dm) dm.textContent=fD(n); if(tm) tm.textContent=fT(n);}
      t?.addEventListener('click',()=>{is24=!is24; localStorage.setItem('fmt24',is24?'1':'0'); tick();});
      tick(); setInterval(tick,1000); qs('#clockWrap')?.classList.remove('hidden');
    })();

    /* --------- AR tabs + view --------- */
    const AR_TABS = [
      { id:'ar-folios',  label:'Guest Folios' },
      { id:'ar-pos',     label:'POS On-Account' },
      { id:'ar-events',  label:'Events' },
      { id:'ar-invoices', label:'Invoices' },
      { id:'ar-payments', label:'Payments' },
      { id:'ar-aging',   label:'Aging Report' },
    ];

    // Global data storage
    let currentData = {
      customers: [],
      folios: [],
      posTransactions: [],
      events: [],
      invoices: [],
      payments: [],
      summary: {},
      aging: []
    };

    // API base URLs
    const API_BASE = window.location.origin + '/financial/';
    const FOLIOS_API = API_BASE + 'api/v1/folios';
    const POS_API = API_BASE + 'api/v1/pos';
    const ROOMS_API = API_BASE + 'api/v1/rooms';
    const AR_API = API_BASE + 'api/v1/accounts';

    // Toast notification system
    function Toast(message, duration = 3000) {
      const toast = qs('#toast');
      if (!toast) return;

      const toastCard = document.createElement('div');
      toastCard.className = 'toast-card animate-pulse';
      toastCard.innerHTML = `
        <div class="flex items-center gap-3">
          <div class="text-green-500">✓</div>
          <div class="flex-1">${message}</div>
          <button onclick="this.parentElement.parentElement.remove()" class="text-gray-400 hover:text-gray-600">×</button>
        </div>
      `;

      toast.appendChild(toastCard);

      // Auto remove after duration
      setTimeout(() => {
        if (toastCard.parentElement) {
          toastCard.remove();
        }
      }, duration);
    }

    function decodeHash(){
      const h=(location.hash||'#Accounts%20Receivable/ar-folios').slice(1);
      const [mod, tab]=h.split('/');
      return { module: decodeURIComponent(mod||'Accounts Receivable'), tab: decodeURIComponent(tab||'ar-folios') };
    }

    function markActiveTab(tabId){
      qsa('#contextTabs .tab-pill').forEach(a=>{
        a.classList.toggle('active', a.getAttribute('href') === `#Accounts%20Receivable/${tabId}`);
      });
    }

    // API helper functions
    async function apiRequest(endpoint, method = 'GET', data = null) {
      const url = `${API_BASE}/${endpoint}`;
      const config = {
        method: method,
        headers: {
          'Content-Type': 'application/json',
        },
        credentials: 'same-origin', // Include session cookies
      };

      if (data && (method === 'POST' || method === 'PUT')) {
        config.body = JSON.stringify(data);
      }

      try {
        const response = await fetch(url, config);
        const result = await response.json();
        return result;
      } catch (error) {
        console.error('API request failed:', error);
        throw error;
      }
    }

    // Load data from API
    async function loadData() {
      try {
        // Load summary data from AR API
        const summaryResponse = await fetch(`${AR_API}?action=summary&bypass_auth=1`);
        const summaryResult = await summaryResponse.json();
        if (summaryResult.success) {
          currentData.summary = summaryResult.data;
        }

        // Load customers for dropdown from AR API
        const customersResponse = await fetch(`${AR_API}?action=customers&bypass_auth=1`);
        const customersResult = await customersResponse.json();
        if (customersResult.success) {
          currentData.customers = customersResult.data;
        }

        // Load folios from folios API
        const foliosResponse = await fetch(`${FOLIOS_API}?bypass_auth=1`);
        const foliosResult = await foliosResponse.json();
        if (foliosResult.success) {
          currentData.folios = foliosResult.data.folios || [];
        }

        // Load POS transactions from POS API
        const posResponse = await fetch(`${POS_API}?bypass_auth=1`);
        const posResult = await posResponse.json();
        if (posResult.success) {
          currentData.posTransactions = posResult.data.transactions || [];
        }

        // Load events from events API
        const eventsResponse = await fetch(`${API_BASE}api/v1/endpoints/events.php?bypass_auth=1`);
        const eventsResult = await eventsResponse.json();
        if (eventsResult.success) {
          currentData.events = eventsResult.data.events || [];
        }

        // Load invoices from AR API
        const invoicesResponse = await fetch(`${AR_API}?action=invoices&bypass_auth=1`);
        const invoicesResult = await invoicesResponse.json();
        if (invoicesResult.success) {
          currentData.invoices = invoicesResult.data;
        }

        // Load payments from AR API
        const paymentsResponse = await fetch(`${AR_API}?action=payments&bypass_auth=1`);
        const paymentsResult = await paymentsResponse.json();
        if (paymentsResult.success) {
          currentData.payments = paymentsResult.data;
        }

        // Load aging report from AR API
        const agingResponse = await fetch(`${AR_API}?action=aging&bypass_auth=1`);
        const agingResult = await agingResponse.json();
        if (agingResult.success) {
          currentData.aging = agingResult.data;
        }

      } catch (error) {
        console.error('Failed to load data:', error);
        // Show error message to user
        Toast('Failed to load data. Please try again.');
      }
    }

    function renderView(tabId){
      const tab = AR_TABS.find(t=>t.id===tabId) || AR_TABS[0];
      const host = qs('#contentHost');

      // Show loading state
      host.innerHTML = `
        <section class="card p-5">
          <div class="flex items-center justify-between">
            <div>
              <div class="text-xs uppercase tracking-wide text-[var(--muted)]">ACCOUNTS RECEIVABLE</div>
              <h2 class="text-xl font-bold">${tab.label}</h2>
            </div>
            <div class="flex gap-2">
              <button class="btn btn-soft" onclick="showCreateModal('${tabId}')">+ Add</button>
              <button class="btn btn-brand" onclick="exportData('${tabId}')">Export</button>
            </div>
          </div>
          <div class="mt-6 flex justify-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
            <span class="ml-2" style="color: var(--muted)">Loading ${tab.label}...</span>
          </div>
        </section>
      `;

      // Load data and render content
      loadData().then(() => {
        renderTabContent(tabId);
      }).catch(() => {
        renderErrorState(tabId);
      });
    }

    function renderTabContent(tabId) {
      const tab = AR_TABS.find(t=>t.id===tabId) || AR_TABS[0];
      const host = qs('#contentHost');

      let tableContent = '';
      let summaryCards = '';

      switch(tabId) {
        case 'ar-folios':
          tableContent = renderFoliosTable(currentData.folios);
          summaryCards = renderFoliosSummaryCards();
          break;
        case 'ar-pos':
          tableContent = renderPOSTable(currentData.posTransactions);
          summaryCards = renderPOSSummaryCards();
          break;
        case 'ar-events':
          tableContent = renderEventsTable(currentData.events);
          summaryCards = renderEventsSummaryCards();
          break;
        case 'ar-invoices':
          tableContent = renderInvoicesTable(currentData.invoices);
          summaryCards = renderSummaryCards();
          break;
        case 'ar-payments':
          tableContent = renderPaymentsTable(currentData.payments);
          summaryCards = renderPaymentSummaryCards();
          break;
        case 'ar-aging':
          tableContent = renderAgingTable(currentData.aging);
          summaryCards = renderAgingSummaryCards();
          break;
      }

      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">ACCOUNTS RECEIVABLE</div>
              <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h2>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="showCreateModal('${tabId}')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add ${tabId === 'ar-folios' ? 'Folio' : tabId === 'ar-pos' ? 'Transaction' : tabId === 'ar-events' ? 'Event' : tabId === 'ar-invoices' ? 'Invoice' : 'Payment'}
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportData('${tabId}')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Export
              </button>
            </div>
          </div>

          <div class="mt-6 space-y-6">
            <!-- Enhanced Filter Section -->
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
              <div class="flex flex-wrap gap-4 items-end">
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--muted)">Customer</label>
                  <select id="customerFilter" class="w-48 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Customers</option>
                    ${currentData.customers.map(c => `<option value="${c.id}">${c.company_name}</option>`).join('')}
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--muted)">Status</label>
                  <select id="statusFilter" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="sent">Sent</option>
                    <option value="paid">Paid</option>
                    <option value="partially_paid">Partially Paid</option>
                    <option value="overdue">Overdue</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--muted)">From Date</label>
                  <input type="date" id="fromDateFilter" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--muted)">To Date</label>
                  <input type="date" id="toDateFilter" class="w-40 px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <button class="btn btn-brand px-6" onclick="applyFilters('${tabId}')">Apply Filters</button>
                <button class="btn btn-soft px-6" onclick="resetFilters('${tabId}')">Reset</button>
              </div>
            </div>

            <!-- Table Section -->
            ${tableContent}

            <!-- Summary Section -->
            ${summaryCards}

            <div class="text-sm text-center py-2" style="color: var(--muted)">
              ${tab.label} • Last updated: ${new Date().toLocaleString()}
            </div>
          </div>
        </section>
      `;
    }

    function renderInvoicesTable(invoices) {
      if (!invoices || invoices.length === 0) {
        return `
          <div class="text-center py-8" style="color: var(--muted)">
            <div class="text-4xl mb-4">📄</div>
            <div>No invoices found</div>
          </div>
        `;
      }

      return `
        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Date</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Invoice #</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Customer</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Amount</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Balance Due</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Status</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${invoices.map(invoice => `
                <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-slate-50 dark:hover:bg-gray-700 transition-colors">
                  <td class="p-4" style="color: var(--muted)">${formatDate(invoice.invoice_date)}</td>
                  <td class="p-4 font-mono font-medium" style="color: var(--ink)">${invoice.invoice_number}</td>
                  <td class="p-4 font-medium" style="color: var(--ink)">${invoice.customer_name || 'N/A'}</td>
                  <td class="p-4 text-right font-bold text-lg" style="color: var(--ink)">₱${formatCurrency(invoice.total_amount)}</td>
                  <td class="p-4 text-right font-bold text-lg">
                    <span class="${invoice.balance_due > 0 ? 'text-red-600' : 'text-green-600'}">₱${formatCurrency(invoice.balance_due)}</span>
                  </td>
                  <td class="p-4 text-center">
                    ${getStatusBadge(invoice.status)}
                  </td>
                  <td class="p-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                      <button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewInvoice(${invoice.id})">View</button>
                      <button class="text-slate-600 hover:text-slate-800 text-sm font-medium px-2 py-1 rounded hover:bg-slate-50" onclick="editInvoice(${invoice.id})">Edit</button>
                      <button class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50" onclick="deleteInvoice(${invoice.id})">Delete</button>
                    </div>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      `;
    }

    function renderPaymentsTable(payments) {
      if (!payments || payments.length === 0) {
        return `
          <div class="text-center py-8" style="color: var(--muted)">
            <div class="text-4xl mb-4">💰</div>
            <div>No payments found</div>
          </div>
        `;
      }

      return `
        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Date</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Payment #</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Customer</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Method</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Amount</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Unallocated</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${payments.map(payment => `
                <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-slate-50 dark:hover:bg-gray-700 transition-colors">
                  <td class="p-4" style="color: var(--muted)">${formatDate(payment.payment_date)}</td>
                  <td class="p-4 font-mono font-medium" style="color: var(--ink)">${payment.payment_number}</td>
                  <td class="p-4 font-medium" style="color: var(--ink)">${payment.customer_name || 'N/A'}</td>
                  <td class="p-4" style="color: var(--muted)">${formatPaymentMethod(payment.payment_method)}</td>
                  <td class="p-4 text-right font-bold text-lg">
                    <span class="text-green-600">₱${formatCurrency(payment.amount)}</span>
                  </td>
                  <td class="p-4 text-right font-bold text-lg">
                    <span class="${payment.unallocated_amount > 0 ? 'text-orange-600' : 'text-green-600'}">₱${formatCurrency(payment.unallocated_amount)}</span>
                  </td>
                  <td class="p-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                      <button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewPayment(${payment.id})">View</button>
                      <button class="text-slate-600 hover:text-slate-800 text-sm font-medium px-2 py-1 rounded hover:bg-slate-50" onclick="allocatePayment(${payment.id})">Allocate</button>
                    </div>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      `;
    }

    function renderAgingTable(agingData) {
      if (!agingData || agingData.length === 0) {
        return `
          <div class="text-center py-8" style="color: var(--muted)">
            <div class="text-4xl mb-4">📊</div>
            <div>No aging data available</div>
          </div>
        `;
      }

      return `
        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Customer</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Current</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">1-30 Days</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">31-60 Days</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">61-90 Days</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">91+ Days</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Total</th>
              </tr>
            </thead>
            <tbody>
              ${agingData.map(customer => `
                <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-slate-50 dark:hover:bg-gray-700 transition-colors">
                  <td class="p-4 font-medium" style="color: var(--ink)">${customer.company_name}</td>
                  <td class="p-4 text-right font-bold text-lg">
                    <span class="text-green-600">₱${formatCurrency(customer.current)}</span>
                  </td>
                  <td class="p-4 text-right font-bold text-lg">
                    <span class="text-yellow-600">₱${formatCurrency(customer['1_30'])}</span>
                  </td>
                  <td class="p-4 text-right font-bold text-lg">
                    <span class="text-orange-600">₱${formatCurrency(customer['31_60'])}</span>
                  </td>
                  <td class="p-4 text-right font-bold text-lg">
                    <span class="text-red-600">₱${formatCurrency(customer['61_90'])}</span>
                  </td>
                  <td class="p-4 text-right font-bold text-lg">
                    <span class="text-red-800">₱${formatCurrency(customer['91_plus'])}</span>
                  </td>
                  <td class="p-4 text-right font-bold text-lg" style="color: var(--ink)">₱${formatCurrency(customer.total)}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      `;
    }

    function renderSummaryCards() {
      return `
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Outstanding</div>
            <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">₱${formatCurrency(currentData.summary.total_outstanding || 0)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Unpaid Invoices</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Paid This Month</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">₱${formatCurrency(currentData.summary.total_paid_this_month || 0)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Monthly Collections</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Overdue</div>
            <div class="text-xl md:text-2xl font-bold text-orange-600 mb-2">₱${formatCurrency(currentData.summary.total_overdue || 0)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Past Due Amount</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Invoices</div>
            <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">${currentData.summary.total_invoices || 0}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">All Invoices</div>
          </div>
        </div>
      `;
    }

    function renderPaymentSummaryCards() {
      const totalPayments = currentData.payments.reduce((sum, p) => sum + parseFloat(p.amount || 0), 0);
      const totalUnallocated = currentData.payments.reduce((sum, p) => sum + parseFloat(p.unallocated_amount || 0), 0);

      return `
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Payments</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">₱${formatCurrency(totalPayments)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">All Payments</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Unallocated</div>
            <div class="text-xl md:text-2xl font-bold text-orange-600 mb-2">₱${formatCurrency(totalUnallocated)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Pending Allocation</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Allocated</div>
            <div class="text-xl md:text-2xl font-bold text-blue-600 mb-2">₱${formatCurrency(totalPayments - totalUnallocated)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Applied to Invoices</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Payment Count</div>
            <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">${currentData.payments.length}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Total Payments</div>
          </div>
        </div>
      `;
    }

    function renderAgingSummaryCards() {
      const totalCurrent = currentData.aging.reduce((sum, c) => sum + parseFloat(c.current || 0), 0);
      const totalOverdue = currentData.aging.reduce((sum, c) => sum + parseFloat(c['1_30'] || 0) + parseFloat(c['31_60'] || 0) + parseFloat(c['61_90'] || 0) + parseFloat(c['91_plus'] || 0), 0);

      return `
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Current</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">₱${formatCurrency(totalCurrent)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Not Yet Due</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">1-30 Days</div>
            <div class="text-xl md:text-2xl font-bold text-yellow-600 mb-2">₱${formatCurrency(currentData.aging.reduce((sum, c) => sum + parseFloat(c['1_30'] || 0), 0))}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Recently Overdue</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">31+ Days</div>
            <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">₱${formatCurrency(currentData.aging.reduce((sum, c) => sum + parseFloat(c['31_60'] || 0) + parseFloat(c['61_90'] || 0) + parseFloat(c['91_plus'] || 0), 0))}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Seriously Overdue</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Outstanding</div>
            <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">₱${formatCurrency(totalCurrent + totalOverdue)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">All Outstanding</div>
          </div>
        </div>
      `;
    }

    // Enhanced folio management functions
    function renderFoliosTable(folios) {
      if (!folios || folios.length === 0) {
        return `
          <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
              <svg class="w-16 h-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No Guest Folios Found</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-4">Create guest folios to track hotel room charges and billing.</p>
            <button onclick="showFolioModal()" class="btn btn-brand">
              <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Create Guest Folio
            </button>
          </div>
        `;
      }

      return `
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-gray-200 dark:border-gray-700">
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Folio #</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Guest</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Room</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Check In</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Check Out</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Status</th>
                <th class="text-right py-3 px-4 font-medium" style="color: var(--muted)">Balance</th>
                <th class="text-center py-3 px-4 font-medium" style="color: var(--muted)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${folios.map(folio => `
                <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                  <td class="py-3 px-4">
                    <div class="font-medium" style="color: var(--ink)">${folio.folio_number}</div>
                    <div class="text-xs" style="color: var(--muted)">ID: ${folio.id}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="font-medium" style="color: var(--ink)">${folio.guest?.name || folio.guest_name || 'N/A'}</div>
                    <div class="text-sm" style="color: var(--muted)">${folio.guest?.email || folio.guest_email || ''}</div>
                    <div class="text-xs" style="color: var(--muted)">${folio.guest?.phone || folio.guest_phone || ''}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="font-medium" style="color: var(--ink)">${folio.room?.number || folio.room_number || 'N/A'}</div>
                    <div class="text-sm" style="color: var(--muted)">${folio.room?.type || folio.room_type || ''}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="text-sm" style="color: var(--ink)">${formatDate(folio.stay?.check_in_date || folio.check_in_date)}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="text-sm" style="color: var(--ink)">${formatDate(folio.stay?.check_out_date || folio.check_out_date)}</div>
                  </td>
                  <td class="py-3 px-4">
                    ${getFolioStatusBadge(folio.status)}
                  </td>
                  <td class="py-3 px-4 text-right">
                    <div class="font-medium ${parseFloat(folio.financials?.balance || folio.balance || 0) > 0 ? 'text-red-600' : 'text-green-600'}" style="color: var(--ink)">
                      ₱${formatCurrency(folio.financials?.balance || folio.balance || 0)}
                    </div>
                    <div class="text-xs" style="color: var(--muted)">
                      Charges: ₱${formatCurrency(folio.financials?.total_charges || folio.total_charges || 0)}
                    </div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="flex items-center justify-center gap-1">
                      <button onclick="viewFolio(${folio.id})" class="btn btn-sm btn-outline" title="View Details">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                      </button>
                      <button onclick="addFolioCharge(${folio.id})" class="btn btn-sm btn-brand" title="Add Charge">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                      </button>
                      <button onclick="editFolio(${folio.id})" class="btn btn-sm btn-outline" title="Edit Folio">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      `;
    }

    function renderPOSTable(posTransactions) {
      if (!posTransactions || posTransactions.length === 0) {
        return `
          <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
              <svg class="w-16 h-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"/>
              </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No POS Transactions Found</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-4">Create POS transactions for restaurant, bar, and other on-account charges.</p>
            <button onclick="showPOSTransactionModal()" class="btn btn-brand">
              <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Create POS Transaction
            </button>
          </div>
        `;
      }

      return `
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-gray-200 dark:border-gray-700">
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Transaction #</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Date</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Type</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Payment Method</th>
                <th class="text-right py-3 px-4 font-medium" style="color: var(--muted)">Amount</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Folio</th>
                <th class="text-center py-3 px-4 font-medium" style="color: var(--muted)">Status</th>
                <th class="text-center py-3 px-4 font-medium" style="color: var(--muted)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${posTransactions.map(transaction => `
                <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                  <td class="py-3 px-4">
                    <div class="font-medium" style="color: var(--ink)">${transaction.transaction_id}</div>
                    <div class="text-xs" style="color: var(--muted)">ID: ${transaction.id}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="text-sm" style="color: var(--ink)">${formatDate(transaction.transaction_date)}</div>
                    <div class="text-xs" style="color: var(--muted)">${transaction.time || ''}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="font-medium" style="color: var(--ink)">${transaction.transaction_type || 'POS'}</div>
                    <div class="text-xs" style="color: var(--muted)">${transaction.location || ''}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="text-sm" style="color: var(--ink)">${formatPaymentMethod(transaction.payment_method)}</div>
                  </td>
                  <td class="py-3 px-4 text-right">
                    <div class="font-medium text-green-600" style="color: var(--ink)">
                      ₱${formatCurrency(transaction.total_amount || transaction.amount || 0)}
                    </div>
                    <div class="text-xs" style="color: var(--muted)">
                      Items: ${transaction.item_count || 0}
                    </div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="text-sm" style="color: var(--ink)">${transaction.folio_number || 'N/A'}</div>
                    <div class="text-xs" style="color: var(--muted)">${transaction.guest_name || ''}</div>
                  </td>
                  <td class="py-3 px-4">
                    ${getPOSTransactionStatusBadge(transaction.status)}
                  </td>
                  <td class="py-3 px-4">
                    <div class="flex items-center justify-center gap-1">
                      <button onclick="viewPOSTransaction(${transaction.id})" class="btn btn-sm btn-outline" title="View Details">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                      </button>
                      ${transaction.status === 'completed' ? `
                        <button onclick="voidPOSTransaction(${transaction.id})" class="btn btn-sm btn-outline" title="Void Transaction">
                          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                          </svg>
                        </button>
                      ` : ''}
                    </div>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      `;
    }

    function renderFoliosSummaryCards() {
      const totalFolios = currentData.folios?.length || 0;
      const activeFolios = currentData.folios?.filter(f => f.status === 'active').length || 0;
      const totalBalance = currentData.folios?.reduce((sum, f) => sum + parseFloat(f.balance || 0), 0) || 0;

      return `
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Folios</div>
            <div class="text-xl md:text-2xl font-bold text-blue-600 mb-2">${totalFolios}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">All Guest Folios</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Active Folios</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">${activeFolios}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Currently Active</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Balance</div>
            <div class="text-xl md:text-2xl font-bold text-orange-600 mb-2">₱${formatCurrency(totalBalance)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Outstanding Amount</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Avg Balance</div>
            <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">₱${formatCurrency(totalFolios > 0 ? totalBalance / totalFolios : 0)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Per Folio</div>
          </div>
        </div>
      `;
    }

    function renderPOSSummaryCards() {
      const totalTransactions = currentData.posTransactions?.length || 0;
      const totalRevenue = currentData.posTransactions?.reduce((sum, t) => sum + parseFloat(t.total_amount || 0), 0) || 0;
      const cashTransactions = currentData.posTransactions?.filter(t => t.payment_method === 'cash').length || 0;

      return `
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Transactions</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">${totalTransactions}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">POS Transactions</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Revenue</div>
            <div class="text-xl md:text-2xl font-bold text-blue-600 mb-2">₱${formatCurrency(totalRevenue)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Total Sales</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Cash Transactions</div>
            <div class="text-xl md:text-2xl font-bold text-orange-600 mb-2">${cashTransactions}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Cash Payments</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Avg Transaction</div>
            <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">₱${formatCurrency(totalTransactions > 0 ? totalRevenue / totalTransactions : 0)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Average Sale</div>
          </div>
        </div>
      `;
    }

    function getFolioStatusBadge(status) {
      const badges = {
        'active': '<span class="px-3 py-1.5 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-medium">Active</span>',
        'checked_out': '<span class="px-3 py-1.5 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-medium">Checked Out</span>',
        'cancelled': '<span class="px-3 py-1.5 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm font-medium">Cancelled</span>',
        'no_show': '<span class="px-3 py-1.5 bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 rounded-full text-sm font-medium">No Show</span>'
      };
      return badges[status] || `<span class="px-3 py-1.5 bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded-full text-sm font-medium">${status}</span>`;
    }

    function getPOSTransactionStatusBadge(status) {
      const badges = {
        'completed': '<span class="px-3 py-1.5 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-medium">Completed</span>',
        'pending': '<span class="px-3 py-1.5 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-medium">Pending</span>',
        'voided': '<span class="px-3 py-1.5 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm font-medium">Voided</span>',
        'refunded': '<span class="px-3 py-1.5 bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 rounded-full text-sm font-medium">Refunded</span>'
      };
      return badges[status] || `<span class="px-3 py-1.5 bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded-full text-sm font-medium">${status}</span>`;
    }

    // Events table rendering
    function renderEventsTable(events) {
      if (!events || events.length === 0) {
        return `
          <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
              <svg class="w-16 h-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No Events Found</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-4">Create events for conferences, weddings, and other special occasions.</p>
            <button onclick="showEventModal()" class="btn btn-brand">
              <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Create Event
            </button>
          </div>
        `;
      }

      return `
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-gray-200 dark:border-gray-700">
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Event Code</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Event Name</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Customer</th>
                <th class="text-left py-3 px-4 font-medium" style="color: var(--muted)">Event Date</th>
                <th class="text-right py-3 px-4 font-medium" style="color: var(--muted)">Contract Amount</th>
                <th class="text-right py-3 px-4 font-medium" style="color: var(--muted)">Balance Due</th>
                <th class="text-center py-3 px-4 font-medium" style="color: var(--muted)">Status</th>
                <th class="text-center py-3 px-4 font-medium" style="color: var(--muted)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${events.map(event => `
                <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                  <td class="py-3 px-4">
                    <div class="font-medium" style="color: var(--ink)">${event.event_code}</div>
                    <div class="text-xs" style="color: var(--muted)">ID: ${event.id}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="font-medium" style="color: var(--ink)">${event.event_name}</div>
                    <div class="text-xs" style="color: var(--muted)">${event.event_type || ''}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="text-sm" style="color: var(--ink)">${event.customer_name || 'N/A'}</div>
                    <div class="text-xs" style="color: var(--muted)">${event.customer_email || ''}</div>
                  </td>
                  <td class="py-3 px-4">
                    <div class="text-sm" style="color: var(--ink)">${formatDate(event.event_date)}</div>
                    <div class="text-xs" style="color: var(--muted)">${event.start_time || ''} - ${event.end_time || ''}</div>
                  </td>
                  <td class="py-3 px-4 text-right">
                    <div class="font-medium" style="color: var(--ink)">₱${formatCurrency(event.total_contract_amount || event.contract_amount || 0)}</div>
                    <div class="text-xs" style="color: var(--muted)">${event.guest_count || 0} guests</div>
                  </td>
                  <td class="py-3 px-4 text-right">
                    <div class="font-medium ${parseFloat(event.balance_due || event.balance || 0) > 0 ? 'text-red-600' : 'text-green-600'}" style="color: var(--ink)">
                      ₱${formatCurrency(event.balance_due || event.balance || 0)}
                    </div>
                    <div class="text-xs" style="color: var(--muted)">
                      Paid: ₱${formatCurrency((event.total_contract_amount || event.contract_amount || 0) - (event.balance_due || event.balance || 0))}
                    </div>
                  </td>
                  <td class="py-3 px-4">
                    ${getEventStatusBadge(event.status)}
                  </td>
                  <td class="py-3 px-4">
                    <div class="flex items-center justify-center gap-1">
                      <button onclick="viewEvent(${event.id})" class="btn btn-sm btn-outline" title="View Details">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                      </button>
                      <button onclick="addEventSettlement(${event.id})" class="btn btn-sm btn-brand" title="Add Settlement">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      `;
    }

    function renderEventsSummaryCards() {
      const totalEvents = currentData.events?.length || 0;
      const confirmedEvents = currentData.events?.filter(e => e.status === 'confirmed').length || 0;
      const totalContractValue = currentData.events?.reduce((sum, e) => sum + parseFloat(e.total_contract_amount || 0), 0) || 0;
      const totalBalanceDue = currentData.events?.reduce((sum, e) => sum + parseFloat(e.balance_due || 0), 0) || 0;

      return `
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Events</div>
            <div class="text-xl md:text-2xl font-bold text-blue-600 mb-2">${totalEvents}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">All Events</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Confirmed Events</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">${confirmedEvents}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Confirmed Bookings</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Contract Value</div>
            <div class="text-xl md:text-2xl font-bold text-purple-600 mb-2">₱${formatCurrency(totalContractValue)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Contract Revenue</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Balance Due</div>
            <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">₱${formatCurrency(totalBalanceDue)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Outstanding Amount</div>
          </div>
        </div>
      `;
    }

    function getEventStatusBadge(status) {
      const badges = {
        'confirmed': '<span class="px-3 py-1.5 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-medium">Confirmed</span>',
        'tentative': '<span class="px-3 py-1.5 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-medium">Tentative</span>',
        'cancelled': '<span class="px-3 py-1.5 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm font-medium">Cancelled</span>',
        'completed': '<span class="px-3 py-1.5 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-medium">Completed</span>'
      };
      return badges[status] || `<span class="px-3 py-1.5 bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded-full text-sm font-medium">${status}</span>`;
    }

    function renderErrorState(tabId) {
      const tab = AR_TABS.find(t=>t.id===tabId) || AR_TABS[0];
      const host = qs('#contentHost');

      host.innerHTML = `
        <section class="card p-5">
          <div class="flex items-center justify-between">
            <div>
              <div class="text-xs uppercase tracking-wide text-[var(--muted)]">ACCOUNTS RECEIVABLE</div>
              <h2 class="text-xl font-bold">${tab.label}</h2>
            </div>
            <div class="flex gap-2">
              <button class="btn btn-soft" onclick="showCreateModal('${tabId}')">+ Add</button>
              <button class="btn btn-brand" onclick="exportData('${tabId}')">Export</button>
            </div>
          </div>

          <div class="mt-6 text-center py-8">
            <div class="text-4xl mb-4">⚠️</div>
            <div class="text-lg font-semibold mb-2" style="color: var(--ink)">Failed to load data</div>
            <div style="color: var(--muted)">Please check your connection and try again</div>
            <button class="btn btn-brand mt-4" onclick="renderView('${tabId}')">Retry</button>
          </div>
        </section>
      `;
    }

    // Utility functions
    function formatDate(dateString) {
      if (!dateString) return 'N/A';
      return new Date(dateString).toLocaleDateString();
    }

    function formatCurrency(amount) {
      return parseFloat(amount || 0).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    }

    function formatPaymentMethod(method) {
      const methods = {
        'cash': 'Cash',
        'check': 'Check',
        'bank_transfer': 'Bank Transfer',
        'credit_card': 'Credit Card',
        'debit_card': 'Debit Card',
        'online': 'Online',
        'other': 'Other'
      };
      return methods[method] || method;
    }

    function getStatusBadge(status) {
      const badges = {
        'draft': '<span class="px-3 py-1.5 bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded-full text-sm font-medium">Draft</span>',
        'sent': '<span class="px-3 py-1.5 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-medium">Sent</span>',
        'paid': '<span class="px-3 py-1.5 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-medium">Paid</span>',
        'partially_paid': '<span class="px-3 py-1.5 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-medium">Partial</span>',
        'overdue': '<span class="px-3 py-1.5 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm font-medium">Overdue</span>',
        'cancelled': '<span class="px-3 py-1.5 bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded-full text-sm font-medium">Cancelled</span>'
      };
      return badges[status] || `<span class="px-3 py-1.5 bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 rounded-full text-sm font-medium">${status}</span>`;
    }

    // Action functions
    function showCreateModal(tabId) {
      if (tabId === 'ar-invoices') {
        showInvoiceModal();
      } else if (tabId === 'ar-payments') {
        showPaymentModal();
      } else if (tabId === 'ar-folios') {
        showFolioModal();
      } else if (tabId === 'ar-pos') {
        showPOSTransactionModal();
      } else if (tabId === 'ar-events') {
        showEventModal();
      } else {
        Toast(`Create functionality for ${tabId} is coming soon.`);
      }
    }

    // Missing modal show functions
    function showFolioModal() {
      const modal = createFolioModal();
      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    function showPOSTransactionModal() {
      const modal = createPOSTransactionModal();
      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    function showEventModal() {
      const modal = createEventModal();
      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    function exportData(tabId) {
      // Create CSV export
      let data = [];
      let filename = '';
      let headers = [];

      switch(tabId) {
        case 'ar-folios':
          data = currentData.folios || [];
          filename = 'guest_folios.csv';
          headers = ['Folio Number', 'Guest Name', 'Room Number', 'Check-in Date', 'Check-out Date', 'Balance', 'Status'];
          break;
        case 'ar-pos':
          data = currentData.posTransactions || [];
          filename = 'pos_transactions.csv';
          headers = ['Transaction ID', 'Date', 'Type', 'Payment Method', 'Amount', 'Folio Number', 'Status'];
          break;
        case 'ar-invoices':
          data = currentData.invoices || [];
          filename = 'invoices.csv';
          headers = ['Invoice Number', 'Date', 'Customer', 'Amount', 'Balance Due', 'Status'];
          break;
        case 'ar-payments':
          data = currentData.payments || [];
          filename = 'payments.csv';
          headers = ['Payment Number', 'Date', 'Customer', 'Method', 'Amount', 'Unallocated', 'Status'];
          break;
        case 'ar-aging':
          data = currentData.aging || [];
          filename = 'aging_report.csv';
          headers = ['Customer', 'Current', '1-30 Days', '31-60 Days', '61-90 Days', '91+ Days', 'Total'];
          break;
        default:
          Toast('Export not available for this tab');
          return;
      }

      if (data && data.length > 0) {
        exportToCSV(data, filename, headers);
        Toast(`Exporting ${data.length} records to ${filename}`);
      } else {
        Toast('No data to export');
      }
    }

    function exportToCSV(data, filename, customHeaders = null) {
      if (data.length === 0) return;

      const headers = customHeaders || Object.keys(data[0]);
      const csvContent = [
        headers.join(','),
        ...data.map(row => headers.map(header => {
          const value = row[header] || '';
          // Escape quotes and wrap in quotes if contains comma or quote
          if (typeof value === 'string' && (value.includes(',') || value.includes('"'))) {
            return '"' + value.replace(/"/g, '""') + '"';
          }
          return value;
        }).join(','))
      ].join('\n');

      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      const url = URL.createObjectURL(blob);
      link.setAttribute('href', url);
      link.setAttribute('download', filename);
      link.style.visibility = 'hidden';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }

    function viewInvoice(id) {
      // Find invoice data
      const invoice = currentData.invoices.find(inv => inv.id == id);
      if (invoice) {
        showInvoiceDetailsModal(invoice);
      } else {
        Toast('Invoice not found');
      }
    }

    function editInvoice(id) {
      // Find invoice data
      const invoice = currentData.invoices.find(inv => inv.id == id);
      if (invoice) {
        showInvoiceModal(invoice);
      } else {
        Toast('Invoice not found');
      }
    }

    async function deleteInvoice(id) {
      if (confirm('Are you sure you want to delete this invoice? This action cannot be undone.')) {
        try {
          const response = await apiRequest(`invoices?id=${id}`, 'DELETE');
          if (response.success) {
            Toast('Invoice deleted successfully');
            // Refresh current view
            const { tab } = decodeHash();
            renderView(tab);
          } else {
            Toast('Failed to delete invoice: ' + response.message);
          }
        } catch (error) {
          Toast('Error deleting invoice');
        }
      }
    }

    function viewPayment(id) {
      const payment = currentData.payments.find(p => p.id == id);
      if (payment) {
        showPaymentDetailsModal(payment);
      } else {
        Toast('Payment not found');
      }
    }

    function allocatePayment(id) {
      const payment = currentData.payments.find(p => p.id == id);
      if (payment) {
        showAllocationModal(payment);
      } else {
        Toast('Payment not found');
      }
    }

    // New hotel-specific action functions
    function viewFolio(id) {
      const folio = currentData.folios.find(f => f.id == id);
      if (folio) {
        showFolioDetailsModal(folio);
      } else {
        Toast('Folio not found');
      }
    }

    function editFolio(id) {
      console.log('Edit folio:', id);
      const folio = currentData.folios.find(f => f.id == id);
      if (folio) {
        const modal = createFolioModal(folio);
        document.body.appendChild(modal);
        setTimeout(() => {
          modal.querySelector('input')?.focus();
        }, 100);
      } else {
        Toast('Folio not found');
      }
    }

    function addFolioCharge(id) {
      const folio = currentData.folios.find(f => f.id == id);
      if (folio) {
        showAddChargeModal(folio);
      } else {
        Toast('Folio not found');
      }
    }

    function viewEvent(id) {
      const event = currentData.events.find(e => e.id == id);
      if (event) {
        showEventDetailsModal(event);
      } else {
        Toast('Event not found');
      }
    }

    function addEventSettlement(id) {
      const event = currentData.events.find(e => e.id == id);
      if (event) {
        showAddEventSettlementModal(event);
      } else {
        Toast('Event not found');
      }
    }

    function viewPOSTransaction(id) {
      const transaction = currentData.posTransactions.find(t => t.id == id);
      if (transaction) {
        showPOSTransactionDetailsModal(transaction);
      } else {
        Toast('POS transaction not found');
      }
    }

    function voidPOSTransaction(id) {
      const transaction = currentData.posTransactions.find(t => t.id == id);
      if (transaction) {
        if (confirm('Are you sure you want to void this POS transaction? This action cannot be undone.')) {
          voidPOSTransactionAPI(id);
        }
      } else {
        Toast('POS transaction not found');
      }
    }

    async function voidPOSTransactionAPI(id) {
      try {
        const response = await fetch(`${POS_API}?action=void&id=${id}&bypass_auth=1`, {
          method: 'POST'
        });
        const result = await response.json();
        if (result.success) {
          Toast('POS transaction voided successfully');
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          Toast('Failed to void POS transaction: ' + result.message);
        }
      } catch (error) {
        Toast('Error voiding POS transaction');
      }
    }

    function applyFilters(tabId) {
      const customerId = qs('#customerFilter')?.value || '';
      const status = qs('#statusFilter')?.value || '';
      const fromDate = qs('#fromDateFilter')?.value || '';
      const toDate = qs('#toDateFilter')?.value || '';

      // Reload data with filters
      loadFilteredData(tabId, { customerId, status, fromDate, toDate });
    }

    function resetFilters(tabId) {
      // Clear filter inputs
      const customerFilter = qs('#customerFilter');
      const statusFilter = qs('#statusFilter');
      const fromDateFilter = qs('#fromDateFilter');
      const toDateFilter = qs('#toDateFilter');

      if (customerFilter) customerFilter.value = '';
      if (statusFilter) statusFilter.value = '';
      if (fromDateFilter) fromDateFilter.value = '';
      if (toDateFilter) toDateFilter.value = '';

      // Reload all data
      loadData().then(() => {
        renderTabContent(tabId);
      });
    }

    async function loadFilteredData(tabId, filters) {
      try {
        let params = 'bypass_auth=1';

        if (filters.customerId) params += `&customer_id=${filters.customerId}`;
        if (filters.status) params += `&status=${filters.status}`;
        if (filters.fromDate) params += `&start_date=${filters.fromDate}`;
        if (filters.toDate) params += `&end_date=${filters.toDate}`;

        if (tabId === 'ar-invoices') {
          const response = await fetch(`${AR_API}?action=invoices&${params}`);
          const result = await response.json();
          if (result.success) {
            currentData.invoices = result.data;
            renderTabContent(tabId);
          }
        } else if (tabId === 'ar-payments') {
          const response = await fetch(`${AR_API}?action=payments&${params}`);
          const result = await response.json();
          if (result.success) {
            currentData.payments = result.data;
            renderTabContent(tabId);
          }
        } else if (tabId === 'ar-aging') {
          const response = await fetch(`${AR_API}?action=aging&${params}`);
          const result = await response.json();
          if (result.success) {
            currentData.aging = result.data;
            renderTabContent(tabId);
          }
        } else if (tabId === 'ar-folios') {
          const response = await fetch(`${FOLIOS_API}?${params}`);
          const result = await response.json();
          if (result.success) {
            currentData.folios = result.data.folios || [];
            renderTabContent(tabId);
          }
        } else if (tabId === 'ar-pos') {
          const response = await fetch(`${POS_API}?${params}`);
          const result = await response.json();
          if (result.success) {
            currentData.posTransactions = result.data.transactions || [];
            renderTabContent(tabId);
          }
        } else if (tabId === 'ar-events') {
          const response = await fetch(`${API_BASE}api/v1/endpoints/events.php?${params}`);
          const result = await response.json();
          if (result.success) {
            currentData.events = result.data.events || [];
            renderTabContent(tabId);
          }
        }
      } catch (error) {
        console.error('Error loading filtered data:', error);
        Toast('Error loading filtered data');
      }
    }

    // Modal functions
    function showInvoiceModal(invoice = null) {
      const isEdit = invoice !== null;
      const modal = createInvoiceModal(isEdit, invoice);
      document.body.appendChild(modal);

      // Focus first input
      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    function createInvoiceModal(isEdit, invoice) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
              ${isEdit ? 'Edit Invoice' : 'Create New Invoice'}
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handleInvoiceSubmit(event, ${isEdit ? invoice.id : 'null'})" class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="invoiceCustomer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Customer *</label>
                <select id="invoiceCustomer" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                  <option value="">Select Customer</option>
                  ${currentData.customers.map(c => `<option value="${c.id}" ${invoice && invoice.customer_id == c.id ? 'selected' : ''}>${c.company_name}</option>`).join('')}
                </select>
              </div>

              <div>
                <label for="invoiceDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Invoice Date *</label>
                <input type="date" id="invoiceDate" value="${invoice ? invoice.invoice_date : new Date().toISOString().split('T')[0]}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="invoiceDueDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Due Date *</label>
                <input type="date" id="invoiceDueDate" value="${invoice ? invoice.due_date : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="invoiceStatus" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                <select id="invoiceStatus" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                  <option value="draft" ${(!invoice || invoice.status === 'draft') ? 'selected' : ''}>Draft</option>
                  <option value="sent" ${invoice && invoice.status === 'sent' ? 'selected' : ''}>Sent</option>
                  <option value="paid" ${invoice && invoice.status === 'paid' ? 'selected' : ''}>Paid</option>
                </select>
              </div>
            </div>

            <div>
              <label for="invoiceReference" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference Number</label>
              <input type="text" id="invoiceReference" value="${invoice ? (invoice.reference_number || '') : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional reference number">
            </div>

            <div>
              <label for="invoiceNotes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
              <textarea id="invoiceNotes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional notes">${invoice ? (invoice.notes || '') : ''}</textarea>
            </div>

            <!-- Invoice Items Section -->
            <div>
              <div class="flex items-center justify-between mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Invoice Items *</label>
                <button type="button" onclick="addInvoiceItem()" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  + Add Item
                </button>
              </div>

              <div id="invoiceItems" class="space-y-4">
                <!-- Invoice items will be added here -->
              </div>
            </div>

            <!-- Invoice Summary -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                  <span class="text-gray-600 dark:text-gray-400">Subtotal:</span>
                  <span id="invoiceSubtotal" class="font-semibold text-gray-900 dark:text-gray-100">₱0.00</span>
                </div>
                <div>
                  <span class="text-gray-600 dark:text-gray-400">Tax:</span>
                  <span id="invoiceTax" class="font-semibold text-gray-900 dark:text-gray-100">₱0.00</span>
                </div>
                <div>
                  <span class="text-gray-600 dark:text-gray-400">Total:</span>
                  <span id="invoiceTotal" class="font-semibold text-green-600 dark:text-green-400">₱0.00</span>
                </div>
              </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                ${isEdit ? 'Update Invoice' : 'Create Invoice'}
              </button>
            </div>
          </form>
        </div>
      `;

      // Add initial item if creating new invoice
      if (!isEdit) {
        setTimeout(() => addInvoiceItem(), 100);
      }

      return modal;
    }

    function addInvoiceItem(item = null) {
      const itemsContainer = qs('#invoiceItems');
      if (!itemsContainer) return;

      const itemIndex = itemsContainer.children.length;
      const itemDiv = document.createElement('div');
      itemDiv.className = 'flex items-end space-x-4 p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-md';
      itemDiv.innerHTML = `
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description *</label>
          <input type="text" name="item_description_${itemIndex}" value="${item ? item.item_description : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
        </div>
        <div class="w-24">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Qty *</label>
          <input type="number" name="item_quantity_${itemIndex}" value="${item ? item.quantity : '1'}" min="0.01" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required onchange="calculateInvoiceTotal()">
        </div>
        <div class="w-32">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit Price *</label>
          <input type="number" name="item_unit_price_${itemIndex}" value="${item ? item.unit_price : '0.00'}" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required onchange="calculateInvoiceTotal()">
        </div>
        <div class="w-24">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tax %</label>
          <input type="number" name="item_tax_percent_${itemIndex}" value="${item ? item.tax_percent : '0'}" min="0" max="100" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" onchange="calculateInvoiceTotal()">
        </div>
        <div class="w-32">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Line Total</label>
          <input type="text" name="item_line_total_${itemIndex}" value="₱0.00" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-50 dark:bg-gray-600 dark:text-gray-100" readonly>
        </div>
        <button type="button" onclick="removeInvoiceItem(this)" class="px-3 py-2 text-red-500 hover:text-red-700 focus:outline-none">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
        </button>
      `;

      itemsContainer.appendChild(itemDiv);
      calculateInvoiceTotal();
    }

    function removeInvoiceItem(button) {
      const itemDiv = button.closest('.flex');
      if (itemDiv) {
        itemDiv.remove();
        calculateInvoiceTotal();
      }
    }

    function calculateInvoiceTotal() {
      const items = qs('#invoiceItems')?.children || [];
      let subtotal = 0;
      let totalTax = 0;

      Array.from(items).forEach((item, index) => {
        const quantity = parseFloat(item.querySelector(`[name="item_quantity_${index}"]`)?.value || 0);
        const unitPrice = parseFloat(item.querySelector(`[name="item_unit_price_${index}"]`)?.value || 0);
        const taxPercent = parseFloat(item.querySelector(`[name="item_tax_percent_${index}"]`)?.value || 0);

        const lineTotal = quantity * unitPrice;
        const lineTax = lineTotal * (taxPercent / 100);

        subtotal += lineTotal;
        totalTax += lineTax;

        const lineTotalInput = item.querySelector(`[name="item_line_total_${index}"]`);
        if (lineTotalInput) {
          lineTotalInput.value = '₱' + (lineTotal + lineTax).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
      });

      const subtotalElement = qs('#invoiceSubtotal');
      const taxElement = qs('#invoiceTax');
      const totalElement = qs('#invoiceTotal');

      if (subtotalElement) subtotalElement.textContent = '₱' + subtotal.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      if (taxElement) taxElement.textContent = '₱' + totalTax.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      if (totalElement) totalElement.textContent = '₱' + (subtotal + totalTax).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    async function handleInvoiceSubmit(event, invoiceId) {
      event.preventDefault();

      const formData = new FormData(event.target);
      const customerId = qs('#invoiceCustomer')?.value;
      const invoiceDate = qs('#invoiceDate')?.value;
      const dueDate = qs('#invoiceDueDate')?.value;
      const status = qs('#invoiceStatus')?.value;
      const reference = qs('#invoiceReference')?.value;
      const notes = qs('#invoiceNotes')?.value;

      if (!customerId || !invoiceDate || !dueDate) {
        Toast('Please fill in all required fields');
        return;
      }

      // Collect invoice items
      const items = [];
      const itemsContainer = qs('#invoiceItems');
      if (itemsContainer) {
        Array.from(itemsContainer.children).forEach((item, index) => {
          const description = item.querySelector(`[name="item_description_${index}"]`)?.value;
          const quantity = parseFloat(item.querySelector(`[name="item_quantity_${index}"]`)?.value || 0);
          const unitPrice = parseFloat(item.querySelector(`[name="item_unit_price_${index}"]`)?.value || 0);
          const taxPercent = parseFloat(item.querySelector(`[name="item_tax_percent_${index}"]`)?.value || 0);

          if (description && quantity > 0 && unitPrice >= 0) {
            items.push({
              description: description,
              quantity: quantity,
              unit_price: unitPrice,
              tax_percent: taxPercent
            });
          }
        });
      }

      if (items.length === 0) {
        Toast('Please add at least one invoice item');
        return;
      }

      const invoiceData = {
        customer_id: parseInt(customerId),
        invoice_date: invoiceDate,
        due_date: dueDate,
        status: status,
        reference_number: reference,
        notes: notes,
        items: items
      };

      try {
        const method = invoiceId ? 'PUT' : 'POST';
        const url = invoiceId ? `invoices?id=${invoiceId}` : 'invoices';
        const response = await apiRequest(url, method, invoiceData);

        if (response.success) {
          Toast(`Invoice ${invoiceId ? 'updated' : 'created'} successfully`);
          closeModal();
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          Toast('Failed to save invoice: ' + response.message);
        }
      } catch (error) {
        Toast('Error saving invoice');
      }
    }

    function showPaymentModal() {
      const modal = createPaymentModal();
      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    function showFolioModal() {
      const modal = createFolioModal();
      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    function showPOSTransactionModal() {
      const modal = createPOSTransactionModal();
      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    function showEventModal() {
      const modal = createEventModal();
      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    function createFolioModal(folio = null) {
      const isEdit = folio !== null;
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
              ${isEdit ? 'Edit Guest Folio' : 'Create Guest Folio'}
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handleFolioSubmit(event, ${isEdit ? folio.id : 'null'})" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="folioGuestName" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Guest Name *</label>
                <input type="text" id="folioGuestName" value="${isEdit ? (folio.guest?.name || folio.guest_name || '') : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="folioGuestEmail" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Guest Email</label>
                <input type="email" id="folioGuestEmail" value="${isEdit ? (folio.guest?.email || folio.guest_email || '') : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="folioGuestPhone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Guest Phone</label>
                <input type="tel" id="folioGuestPhone" value="${isEdit ? (folio.guest?.phone || folio.guest_phone || '') : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="folioRoomNumber" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Room Number *</label>
                <input type="text" id="folioRoomNumber" value="${isEdit ? (folio.room?.number || folio.room_number || '') : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="folioCheckIn" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Check-in Date *</label>
                <input type="date" id="folioCheckIn" value="${isEdit ? (folio.stay?.check_in_date || folio.check_in_date || '') : new Date().toISOString().split('T')[0]}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="folioCheckOut" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Check-out Date *</label>
                <input type="date" id="folioCheckOut" value="${isEdit ? (folio.stay?.check_out_date || folio.check_out_date || '') : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="folioCustomer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Customer</label>
                <div class="flex gap-2">
                  <select id="folioCustomer" class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Select Customer (Optional)</option>
                    ${currentData.customers.map(c => `<option value="${c.id}" ${isEdit && folio.guest_id == c.id ? 'selected' : ''}>${c.company_name || c.customer_name}</option>`).join('')}
                  </select>
                  <button type="button" onclick="showCustomerModal()" class="px-3 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500" title="Add New Customer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                  </button>
                </div>
              </div>

              <div>
                <label for="folioStatus" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                <select id="folioStatus" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                  <option value="active" ${isEdit && folio.status === 'active' ? 'selected' : ''}>Active</option>
                  <option value="checked_out" ${isEdit && folio.status === 'checked_out' ? 'selected' : ''}>Checked Out</option>
                  <option value="cancelled" ${isEdit && folio.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                  <option value="no_show" ${isEdit && folio.status === 'no_show' ? 'selected' : ''}>No Show</option>
                </select>
              </div>
            </div>

            <div>
              <label for="folioNotes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Special Requests / Notes</label>
              <textarea id="folioNotes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional notes, special requests, etc.">${isEdit ? (folio.special_requests || '') : ''}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                ${isEdit ? 'Update Folio' : 'Create Folio'}
              </button>
            </div>
          </form>
        </div>
      `;

      return modal;
    }

    function createCustomerModal() {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Add New Customer</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handleCustomerSubmit(event)" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="customerName" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Customer Name *</label>
                <input type="text" id="customerName" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="customerCode" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Customer Code *</label>
                <input type="text" id="customerCode" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="customerEmail" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email *</label>
                <input type="email" id="customerEmail" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="customerPhone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone</label>
                <input type="tel" id="customerPhone" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="customerAddress" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Address</label>
                <input type="text" id="customerAddress" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="customerCity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">City</label>
                <input type="text" id="customerCity" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="customerState" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">State/Province</label>
                <input type="text" id="customerState" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="customerPostalCode" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Postal Code</label>
                <input type="text" id="customerPostalCode" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="customerCountry" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country</label>
                <input type="text" id="customerCountry" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="customerTaxId" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tax ID</label>
                <input type="text" id="customerTaxId" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="customerCreditLimit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Credit Limit</label>
                <input type="number" id="customerCreditLimit" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="customerPaymentTerms" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Terms (Days)</label>
                <input type="number" id="customerPaymentTerms" min="0" value="30" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                Create Customer
              </button>
            </div>
          </form>
        </div>
      `;

      return modal;
    }

    function createPOSTransactionModal() {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Create POS Transaction</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handlePOSTransactionSubmit(event)" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="posTransactionType" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Transaction Type *</label>
                <select id="posTransactionType" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                  <option value="restaurant">Restaurant</option>
                  <option value="bar">Bar</option>
                  <option value="room_service">Room Service</option>
                  <option value="other">Other</option>
                </select>
              </div>

              <div>
                <label for="posPaymentMethod" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Method *</label>
                <select id="posPaymentMethod" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                  <option value="cash">Cash</option>
                  <option value="credit_card">Credit Card</option>
                  <option value="debit_card">Debit Card</option>
                  <option value="room_charge">Room Charge</option>
                  <option value="other">Other</option>
                </select>
              </div>

              <div>
                <label for="posSubtotal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Subtotal *</label>
                <input type="number" id="posSubtotal" min="0.01" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required onchange="calculatePOSTotal()">
              </div>

              <div>
                <label for="posTaxAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tax Amount</label>
                <input type="number" id="posTaxAmount" min="0" step="0.01" value="0.00" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" onchange="calculatePOSTotal()">
              </div>

              <div>
                <label for="posDiscountAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Discount Amount</label>
                <input type="number" id="posDiscountAmount" min="0" step="0.01" value="0.00" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" onchange="calculatePOSTotal()">
              </div>

              <div>
                <label for="posTipAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tip Amount</label>
                <input type="number" id="posTipAmount" min="0" step="0.01" value="0.00" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" onchange="calculatePOSTotal()">
              </div>

              <div>
                <label for="posFolioNumber" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Folio Number</label>
                <input type="text" id="posFolioNumber" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional">
              </div>

              <div>
                <label for="posTotalAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Total Amount</label>
                <input type="text" id="posTotalAmount" value="₱0.00" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-50 dark:bg-gray-600 dark:text-gray-100" readonly>
              </div>
            </div>

            <div>
              <label for="posNotes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
              <textarea id="posNotes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional notes"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Create Transaction
              </button>
            </div>
          </form>
        </div>
      `;

      return modal;
    }

    function createEventModal() {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Create Event</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handleEventSubmit(event)" class="p-6 space-y-4">
          <form onsubmit="handleEventSubmit(event)" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="eventCode" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event Code *</label>
                <input type="text" id="eventCode" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required placeholder="EVT-001">
              </div>

              <div>
                <label for="eventName" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event Name *</label>
                <input type="text" id="eventName" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="eventType" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event Type *</label>
                <select id="eventType" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                  <option value="wedding">Wedding</option>
                  <option value="corporate">Corporate</option>
                  <option value="birthday">Birthday</option>
                  <option value="conference">Conference</option>
                  <option value="banquet">Banquet</option>
                  <option value="other">Other</option>
                </select>
              </div>

              <div>
                <label for="eventCustomer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Customer *</label>
                <select id="eventCustomer" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                  <option value="">Select Customer</option>
                  ${currentData.customers.map(c => `<option value="${c.id}">${c.company_name}</option>`).join('')}
                </select>
              </div>

              <div>
                <label for="eventDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event Date *</label>
                <input type="date" id="eventDate" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
              </div>

              <div>
                <label for="eventGuests" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Expected Guests</label>
                <input type="number" id="eventGuests" min="1" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="eventStartTime" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Time</label>
                <input type="time" id="eventStartTime" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="eventEndTime" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Time</label>
                <input type="time" id="eventEndTime" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="eventVenue" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Venue</label>
                <input type="text" id="eventVenue" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Ballroom, Garden, etc.">
              </div>

              <div>
                <label for="eventContractAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contract Amount *</label>
                <input type="number" id="eventContractAmount" min="0.01" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required onchange="calculateEventBalance()">
              </div>

              <div>
                <label for="eventDepositAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deposit Amount</label>
                <input type="number" id="eventDepositAmount" min="0" step="0.01" value="0.00" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" onchange="calculateEventBalance()">
              </div>

              <div>
                <label for="eventBalanceDue" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Balance Due</label>
                <input type="text" id="eventBalanceDue" value="₱0.00" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-50 dark:bg-gray-600 dark:text-gray-100" readonly>
              </div>

              <div>
                <label for="eventStatus" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                <select id="eventStatus" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                  <option value="confirmed">Confirmed</option>
                  <option value="tentative">Tentative</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="eventContactPerson" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Person</label>
                <input type="text" id="eventContactPerson" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="eventContactEmail" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Email</label>
                <input type="email" id="eventContactEmail" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="eventContactPhone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Phone</label>
                <input type="tel" id="eventContactPhone" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>
            </div>

            <div>
              <label for="eventSetupRequirements" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Setup Requirements</label>
              <textarea id="eventSetupRequirements" rows="2" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Special setup requirements"></textarea>
            </div>

            <div>
              <label for="eventCateringRequirements" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Catering Requirements</label>
              <textarea id="eventCateringRequirements" rows="2" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Food and beverage requirements"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Create Event
              </button>
            </div>
          </form>
        </div>
      `;

      return modal;
    }

    // Helper functions for calculations
    function calculatePOSTotal() {
      const subtotal = parseFloat(qs('#posSubtotal')?.value || 0);
      const taxAmount = parseFloat(qs('#posTaxAmount')?.value || 0);
      const discountAmount = parseFloat(qs('#posDiscountAmount')?.value || 0);
      const tipAmount = parseFloat(qs('#posTipAmount')?.value || 0);

      const total = subtotal + taxAmount - discountAmount + tipAmount;
      const totalElement = qs('#posTotalAmount');
      if (totalElement) {
        totalElement.value = '₱' + total.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      }
    }

    function calculateEventBalance() {
      const contractAmount = parseFloat(qs('#eventContractAmount')?.value || 0);
      const depositAmount = parseFloat(qs('#eventDepositAmount')?.value || 0);

      const balance = contractAmount - depositAmount;
      const balanceElement = qs('#eventBalanceDue');
      if (balanceElement) {
        balanceElement.value = '₱' + balance.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      }
    }

    // Submit handlers for hotel-specific forms
    async function handleFolioSubmit(event, folioId = null) {
      event.preventDefault();
      console.log('handleFolioSubmit called', folioId ? 'for edit' : 'for create');
      
      // Prevent double submission
      const submitButton = event.target.querySelector('button[type="submit"]');
      if (submitButton && submitButton.disabled) {
        console.log('Form already being submitted, ignoring duplicate submission');
        return;
      }
      
      // Disable submit button to prevent double submission
      if (submitButton) {
        submitButton.disabled = true;
        submitButton.textContent = folioId ? 'Updating Folio...' : 'Creating Folio...';
      }

      const guestName = qs('#folioGuestName')?.value;
      const guestEmail = qs('#folioGuestEmail')?.value;
      const guestPhone = qs('#folioGuestPhone')?.value;
      const roomNumber = qs('#folioRoomNumber')?.value;
      const checkIn = qs('#folioCheckIn')?.value;
      const checkOut = qs('#folioCheckOut')?.value;
      const customerId = qs('#folioCustomer')?.value;
      const status = qs('#folioStatus')?.value;
      const notes = qs('#folioNotes')?.value;

      console.log('Form values:', { guestName, guestEmail, guestPhone, roomNumber, checkIn, checkOut, customerId, status, notes });

      if (!guestName || !roomNumber || !checkIn || !checkOut) {
        Toast('Please fill in all required fields');
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.textContent = folioId ? 'Update Folio' : 'Create Folio';
        }
        return;
      }

      // Generate a unique folio number with better uniqueness (only for new folios)
      let folioNumber;
      if (!folioId) {
        folioNumber = 'FOL-' + Date.now() + '-' + Math.floor(Math.random() * 10000) + '-' + Math.random().toString(36).substr(2, 5);
      }

      // Convert room number to room ID (assuming room number is unique)
      let roomId = null;
      if (roomNumber) {
        // Try to find room by room number
        try {
          const roomResponse = await fetch(`${ROOMS_API}?bypass_auth=1&room_number=${encodeURIComponent(roomNumber)}`);
          const roomResult = await roomResponse.json();
          if (roomResult.success && roomResult.data && roomResult.data.length > 0) {
            roomId = roomResult.data[0].id;
          } else {
            // If room lookup fails, don't assign a room_id to avoid conflicts
            console.warn('Room not found, creating folio without room assignment');
            roomId = null;
          }
        } catch (error) {
          console.warn('Could not find room by number, creating folio without room assignment:', error);
          roomId = null;
        }
      }

      const folioData = {
        guest_name: guestName,
        guest_email: guestEmail,
        guest_phone: guestPhone,
        room_id: roomId,
        room_number: roomNumber, // Include room number for display
        check_in_date: checkIn,
        check_out_date: checkOut,
        guest_id: customerId ? parseInt(customerId) : null,
        status: status || 'active',
        special_requests: notes
      };

      // Add folio_number only for new folios
      if (!folioId) {
        folioData.folio_number = folioNumber;
        folioData.total_charges = 0;
        folioData.total_payments = 0;
        folioData.balance = 0;
      }

      try {
        const isEdit = folioId !== null;
        const url = isEdit ? `${FOLIOS_API}/${folioId}?bypass_auth=1` : `${FOLIOS_API}?bypass_auth=1`;
        const method = isEdit ? 'PUT' : 'POST';
        
        console.log('Sending folio data:', folioData);
        console.log('API URL:', url);
        console.log('Method:', method);
        
        const response = await fetch(url, {
          method: method,
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(folioData)
        });
        
        console.log('Response status:', response.status);
        const result = await response.json();
        console.log('Response result:', result);
        
        if (result.success) {
          const action = isEdit ? 'updated' : 'created';
          const folioNum = isEdit ? 'folio' : folioNumber;
          Toast(`Folio ${action} successfully${!isEdit ? ' with number: ' + folioNum : ''}`);
          closeModal();
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          // Re-enable submit button on error
          if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = folioId ? 'Update Folio' : 'Create Folio';
          }
          Toast(`Failed to ${isEdit ? 'update' : 'create'} folio: ` + (result.message || 'Unknown error'));
        }
      } catch (error) {
        console.error('Error with folio:', error);
        Toast(`Error ${folioId ? 'updating' : 'creating'} folio: ` + error.message);
        
        // Re-enable submit button on error
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.textContent = folioId ? 'Update Folio' : 'Create Folio';
        }
      }
    }

    function showCustomerModal() {
      const modal = createCustomerModal();
      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input')?.focus();
      }, 100);
    }

    async function handleCustomerSubmit(event) {
      event.preventDefault();
      console.log('handleCustomerSubmit called');
      
      // Prevent double submission
      const submitButton = event.target.querySelector('button[type="submit"]');
      if (submitButton && submitButton.disabled) {
        console.log('Form already being submitted, ignoring duplicate submission');
        return;
      }
      
      // Disable submit button to prevent double submission
      if (submitButton) {
        submitButton.disabled = true;
        submitButton.textContent = 'Creating Customer...';
      }

      const customerName = qs('#customerName')?.value;
      const customerCode = qs('#customerCode')?.value;
      const customerEmail = qs('#customerEmail')?.value;
      const customerPhone = qs('#customerPhone')?.value;
      const customerAddress = qs('#customerAddress')?.value;
      const customerCity = qs('#customerCity')?.value;
      const customerState = qs('#customerState')?.value;
      const customerPostalCode = qs('#customerPostalCode')?.value;
      const customerCountry = qs('#customerCountry')?.value;
      const customerTaxId = qs('#customerTaxId')?.value;
      const customerCreditLimit = qs('#customerCreditLimit')?.value;
      const customerPaymentTerms = qs('#customerPaymentTerms')?.value;

      console.log('Customer form values:', { customerName, customerCode, customerEmail });

      if (!customerName || !customerCode || !customerEmail) {
        Toast('Please fill in all required fields (Name, Code, Email)');
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.textContent = 'Create Customer';
        }
        return;
      }

      const customerData = {
        customer_name: customerName,
        customer_code: customerCode,
        email: customerEmail,
        phone: customerPhone || null,
        address: customerAddress || null,
        city: customerCity || null,
        state: customerState || null,
        postal_code: customerPostalCode || null,
        country: customerCountry || null,
        tax_id: customerTaxId || null,
        credit_limit: customerCreditLimit ? parseFloat(customerCreditLimit) : 0,
        payment_terms: customerPaymentTerms ? parseInt(customerPaymentTerms) : 30,
        status: 'active'
      };

      try {
        console.log('Sending customer data:', customerData);
        
        const response = await fetch(`${API_BASE}api/v1/endpoints/customers.php?path=create&bypass_auth=1`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(customerData)
        });
        
        console.log('Response status:', response.status);
        const result = await response.json();
        console.log('Response result:', result);
        
        if (result.success) {
          Toast('Customer created successfully: ' + customerName);
          closeModal();
          
          // Refresh customer data
          await loadData();
          
          // Update the customer dropdown in any open folio modal
          const folioModal = document.querySelector('.fixed.inset-0.z-50');
          if (folioModal && folioModal.querySelector('#folioCustomer')) {
            const customerSelect = folioModal.querySelector('#folioCustomer');
            const newOption = document.createElement('option');
            newOption.value = result.data.id;
            newOption.textContent = customerName;
            customerSelect.appendChild(newOption);
            customerSelect.value = result.data.id; // Auto-select the new customer
          }
        } else {
          // Re-enable submit button on error
          if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = 'Create Customer';
          }
          Toast('Failed to create customer: ' + (result.message || 'Unknown error'));
        }
      } catch (error) {
        console.error('Error creating customer:', error);
        Toast('Error creating customer: ' + error.message);
        
        // Re-enable submit button on error
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.textContent = 'Create Customer';
        }
      }
    }

    async function handlePOSTransactionSubmit(event) {
      event.preventDefault();

      const transactionType = qs('#posTransactionType')?.value;
      const paymentMethod = qs('#posPaymentMethod')?.value;
      const subtotal = qs('#posSubtotal')?.value;
      const taxAmount = qs('#posTaxAmount')?.value;
      const discountAmount = qs('#posDiscountAmount')?.value;
      const tipAmount = qs('#posTipAmount')?.value;
      const folioNumber = qs('#posFolioNumber')?.value;
      const notes = qs('#posNotes')?.value;

      if (!transactionType || !paymentMethod || !subtotal) {
        Toast('Please fill in all required fields');
        return;
      }

      const transactionData = {
        transaction_type: transactionType,
        payment_method: paymentMethod,
        subtotal: parseFloat(subtotal),
        tax_amount: parseFloat(taxAmount || 0),
        discount_amount: parseFloat(discountAmount || 0),
        tip_amount: parseFloat(tipAmount || 0),
        total_amount: parseFloat(subtotal) + parseFloat(taxAmount || 0) - parseFloat(discountAmount || 0) + parseFloat(tipAmount || 0),
        folio_number: folioNumber || null,
        notes: notes
      };

      try {
        const response = await fetch(`${POS_API}?bypass_auth=1`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(transactionData)
        });
        const result = await response.json();
        if (result.success) {
          Toast('POS transaction created successfully');
          closeModal();
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          Toast('Failed to create POS transaction: ' + result.message);
        }
      } catch (error) {
        Toast('Error creating POS transaction');
      }
    }

    async function handleEventSubmit(event) {
      event.preventDefault();

      const eventCode = qs('#eventCode')?.value;
      const eventName = qs('#eventName')?.value;
      const eventType = qs('#eventType')?.value;
      const customerId = qs('#eventCustomer')?.value;
      const eventDate = qs('#eventDate')?.value;
      const guests = qs('#eventGuests')?.value;
      const startTime = qs('#eventStartTime')?.value;
      const endTime = qs('#eventEndTime')?.value;
      const venue = qs('#eventVenue')?.value;
      const contractAmount = qs('#eventContractAmount')?.value;
      const depositAmount = qs('#eventDepositAmount')?.value;
      const status = qs('#eventStatus')?.value;
      const contactPerson = qs('#eventContactPerson')?.value;
      const contactEmail = qs('#eventContactEmail')?.value;
      const contactPhone = qs('#eventContactPhone')?.value;
      const setupRequirements = qs('#eventSetupRequirements')?.value;
      const cateringRequirements = qs('#eventCateringRequirements')?.value;

      if (!eventCode || !eventName || !eventType || !customerId || !eventDate || !contractAmount) {
        Toast('Please fill in all required fields');
        return;
      }

      const eventData = {
        event_code: eventCode,
        event_name: eventName,
        event_type: eventType,
        customer_id: parseInt(customerId),
        event_date: eventDate,
        expected_guests: parseInt(guests || 0),
        start_time: startTime || null,
        end_time: endTime || null,
        venue: venue || null,
        total_contract_amount: parseFloat(contractAmount),
        deposit_amount: parseFloat(depositAmount || 0),
        balance_due: parseFloat(contractAmount) - parseFloat(depositAmount || 0),
        status: status,
        contact_person: contactPerson || null,
        contact_email: contactEmail || null,
        contact_phone: contactPhone || null,
        setup_requirements: setupRequirements || null,
        catering_requirements: cateringRequirements || null
      };

      try {
        const response = await fetch(`${API_BASE}api/v1/endpoints/events.php?bypass_auth=1`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(eventData)
        });
        const result = await response.json();
        if (result.success) {
          Toast('Event created successfully');
          closeModal();
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          Toast('Failed to create event: ' + result.message);
        }
      } catch (error) {
        Toast('Error creating event');
      }
    }

    function createPaymentModal() {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Record Payment</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handlePaymentSubmit(event)" class="p-6 space-y-4">
            <div>
              <label for="paymentCustomer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Customer *</label>
              <select id="paymentCustomer" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                <option value="">Select Customer</option>
                ${currentData.customers.map(c => `<option value="${c.id}">${c.company_name}</option>`).join('')}
              </select>
            </div>

            <div>
              <label for="paymentDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Date *</label>
              <input type="date" id="paymentDate" value="${new Date().toISOString().split('T')[0]}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
            </div>

            <div>
              <label for="paymentAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount *</label>
              <input type="number" id="paymentAmount" min="0.01" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
            </div>

            <div>
              <label for="paymentMethod" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Method</label>
              <select id="paymentMethod" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                <option value="bank_transfer">Bank Transfer</option>
                <option value="cash">Cash</option>
                <option value="check">Check</option>
                <option value="credit_card">Credit Card</option>
                <option value="debit_card">Debit Card</option>
                <option value="online">Online</option>
                <option value="other">Other</option>
              </select>
            </div>

            <div>
              <label for="paymentReference" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference Number</label>
              <input type="text" id="paymentReference" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Check number, transaction ID, etc.">
            </div>

            <div>
              <label for="paymentNotes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
              <textarea id="paymentNotes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional notes"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Record Payment
              </button>
            </div>
          </form>
        </div>
      `;

      return modal;
    }

    async function handlePaymentSubmit(event) {
      event.preventDefault();

      const customerId = qs('#paymentCustomer')?.value;
      const paymentDate = qs('#paymentDate')?.value;
      const amount = qs('#paymentAmount')?.value;
      const paymentMethod = qs('#paymentMethod')?.value;
      const reference = qs('#paymentReference')?.value;
      const notes = qs('#paymentNotes')?.value;

      if (!customerId || !paymentDate || !amount) {
        Toast('Please fill in all required fields');
        return;
      }

      const paymentData = {
        customer_id: parseInt(customerId),
        payment_date: paymentDate,
        amount: parseFloat(amount),
        payment_method: paymentMethod,
        reference_number: reference,
        notes: notes
      };

      try {
        const response = await apiRequest('payments', 'POST', paymentData);

        if (response.success) {
          Toast('Payment recorded successfully');
          closeModal();
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          Toast('Failed to record payment: ' + response.message);
        }
      } catch (error) {
        Toast('Error recording payment');
      }
    }

    function showInvoiceDetailsModal(invoice) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Invoice Details</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Invoice Information</h4>
                <div class="space-y-2 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Invoice Number:</span> <span class="font-mono">${invoice.invoice_number}</span></div>
                  <div><span class="text-gray-600 dark:text-gray-400">Date:</span> ${formatDate(invoice.invoice_date)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Due Date:</span> ${formatDate(invoice.due_date)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Status:</span> ${getStatusBadge(invoice.status)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Customer:</span> ${invoice.customer_name || 'N/A'}</div>
                </div>
              </div>

              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Financial Summary</h4>
                <div class="space-y-2 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Total Amount:</span> ₱${formatCurrency(invoice.total_amount)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Paid Amount:</span> ₱${formatCurrency(invoice.paid_amount)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Balance Due:</span> ₱${formatCurrency(invoice.balance_due)}</div>
                </div>
              </div>
            </div>

            <div class="flex justify-end space-x-3">
              <button onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Close
              </button>
              <button onclick="editInvoice(${invoice.id})" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Edit Invoice
              </button>
            </div>
          </div>
        </div>
      `;

      document.body.appendChild(modal);
    }

    function showPaymentDetailsModal(payment) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Payment Details</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="p-6">
            <div class="space-y-4 text-sm">
              <div><span class="text-gray-600 dark:text-gray-400">Payment Number:</span> <span class="font-mono">${payment.payment_number}</span></div>
              <div><span class="text-gray-600 dark:text-gray-400">Date:</span> ${formatDate(payment.payment_date)}</div>
              <div><span class="text-gray-600 dark:text-gray-400">Customer:</span> ${payment.customer_name || 'N/A'}</div>
              <div><span class="text-gray-600 dark:text-gray-400">Amount:</span> ₱${formatCurrency(payment.amount)}</div>
              <div><span class="text-gray-600 dark:text-gray-400">Method:</span> ${formatPaymentMethod(payment.payment_method)}</div>
              <div><span class="text-gray-600 dark:text-gray-400">Unallocated:</span> ₱${formatCurrency(payment.unallocated_amount)}</div>
              ${payment.reference_number ? `<div><span class="text-gray-600 dark:text-gray-400">Reference:</span> ${payment.reference_number}</div>` : ''}
              ${payment.notes ? `<div><span class="text-gray-600 dark:text-gray-400">Notes:</span> ${payment.notes}</div>` : ''}
            </div>

            <div class="flex justify-end space-x-3 mt-6">
              <button onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Close
              </button>
              ${payment.unallocated_amount > 0 ? `<button onclick="allocatePayment(${payment.id})" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">Allocate Payment</button>` : ''}
            </div>
          </div>
        </div>
      `;

      document.body.appendChild(modal);
    }

    function showAllocationModal(payment) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Allocate Payment</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handleAllocationSubmit(event, ${payment.id})" class="p-6 space-y-4">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-md mb-4">
              <div class="text-sm text-blue-800 dark:text-blue-200">
                <strong>Payment Amount:</strong> ₱${formatCurrency(payment.amount)}<br>
                <strong>Unallocated Amount:</strong> ₱${formatCurrency(payment.unallocated_amount)}
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Invoice *</label>
              <select id="allocationInvoice" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                <option value="">Select Invoice</option>
                ${currentData.invoices.filter(inv => inv.balance_due > 0 && inv.customer_id == payment.customer_id).map(inv => `<option value="${inv.id}">INV-${inv.invoice_number} - ₱${formatCurrency(inv.balance_due)} due</option>`).join('')}
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Allocation Amount *</label>
              <input type="number" id="allocationAmount" min="0.01" max="${payment.unallocated_amount}" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
              <textarea id="allocationNotes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional notes"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                Allocate Payment
              </button>
            </div>
          </form>
        </div>
      `;

      document.body.appendChild(modal);
    }

    async function handleAllocationSubmit(event, paymentId) {
      event.preventDefault();

      const invoiceId = qs('#allocationInvoice')?.value;
      const amount = qs('#allocationAmount')?.value;
      const notes = qs('#allocationNotes')?.value;

      if (!invoiceId || !amount) {
        Toast('Please fill in all required fields');
        return;
      }

      const allocationData = {
        payment_id: parseInt(paymentId),
        invoice_id: parseInt(invoiceId),
        allocated_amount: parseFloat(amount),
        notes: notes
      };

      try {
        const response = await apiRequest('allocations', 'POST', allocationData);

        if (response.success) {
          Toast('Payment allocated successfully');
          closeModal();
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          Toast('Failed to allocate payment: ' + response.message);
        }
      } catch (error) {
        Toast('Error allocating payment');
      }
    }

    function closeModal() {
      const modal = document.querySelector('.fixed.inset-0.z-50');
      if (modal) {
        modal.remove();
      }
    }

    // New hotel-specific modal functions
    function showFolioDetailsModal(folio) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Folio Details</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Folio Information</h4>
                <div class="space-y-2 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Folio Number:</span> <span class="font-mono">${folio.folio_number}</span></div>
                  <div><span class="text-gray-600 dark:text-gray-400">Guest:</span> ${folio.guest_name || 'N/A'}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Room:</span> ${folio.room_number || 'N/A'}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Check-in:</span> ${formatDate(folio.check_in_date)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Check-out:</span> ${formatDate(folio.check_out_date)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Status:</span> ${getFolioStatusBadge(folio.status)}</div>
                </div>
              </div>

              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Financial Summary</h4>
                <div class="space-y-2 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Total Charges:</span> ₱${formatCurrency(folio.total_charges)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Total Payments:</span> ₱${formatCurrency(folio.total_payments)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Balance:</span> ₱${formatCurrency(folio.balance)}</div>
                </div>
              </div>
            </div>

            <div class="flex justify-end space-x-3">
              <button onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Close
              </button>
              <button onclick="addFolioCharge(${folio.id})" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                Add Charge
              </button>
            </div>
          </div>
        </div>
      `;

      document.body.appendChild(modal);
    }

    function showAddChargeModal(folio) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Add Folio Charge</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handleAddChargeSubmit(event, ${folio.id})" class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description *</label>
              <input type="text" id="chargeDescription" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount *</label>
              <input type="number" id="chargeAmount" min="0.01" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Charge Type</label>
              <select id="chargeType" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                <option value="room_charge">Room Charge</option>
                <option value="restaurant">Restaurant</option>
                <option value="bar">Bar</option>
                <option value="spa">Spa</option>
                <option value="other">Other</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date</label>
              <input type="date" id="chargeDate" value="${new Date().toISOString().split('T')[0]}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                Add Charge
              </button>
            </div>
          </form>
        </div>
      `;

      document.body.appendChild(modal);
    }

    function showPOSTransactionDetailsModal(transaction) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">POS Transaction Details</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Transaction Information</h4>
                <div class="space-y-2 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Transaction ID:</span> <span class="font-mono">${transaction.transaction_id}</span></div>
                  <div><span class="text-gray-600 dark:text-gray-400">Date:</span> ${formatDate(transaction.transaction_date)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Type:</span> ${transaction.transaction_type}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Payment Method:</span> ${formatPaymentMethod(transaction.payment_method)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Status:</span> ${getPOSTransactionStatusBadge(transaction.status)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Folio:</span> ${transaction.folio_number || 'N/A'}</div>
                </div>
              </div>

              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Financial Summary</h4>
                <div class="space-y-2 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Subtotal:</span> ₱${formatCurrency(transaction.subtotal)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Tax:</span> ₱${formatCurrency(transaction.tax_amount)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Discount:</span> ₱${formatCurrency(transaction.discount_amount)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Total:</span> ₱${formatCurrency(transaction.total_amount)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Tip:</span> ₱${formatCurrency(transaction.tip_amount)}</div>
                </div>
              </div>
            </div>

            <div class="flex justify-end space-x-3">
              <button onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Close
              </button>
              ${transaction.status === 'completed' ? `<button onclick="voidPOSTransaction(${transaction.id})" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500">Void Transaction</button>` : ''}
            </div>
          </div>
        </div>
      `;

      document.body.appendChild(modal);
    }

    async function handleAddChargeSubmit(event, folioId) {
      event.preventDefault();

      const description = qs('#chargeDescription')?.value;
      const amount = qs('#chargeAmount')?.value;
      const chargeType = qs('#chargeType')?.value;
      const chargeDate = qs('#chargeDate')?.value;

      if (!description || !amount) {
        Toast('Please fill in all required fields');
        return;
      }

      const chargeData = {
        folio_id: parseInt(folioId),
        description: description,
        amount: parseFloat(amount),
        charge_type: chargeType,
        charge_date: chargeDate
      };

      try {
        const response = await fetch(`${FOLIOS_API}/charges?bypass_auth=1`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(chargeData)
        });
        const result = await response.json();
        if (result.success) {
          Toast('Charge added successfully');
          closeModal();
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          Toast('Failed to add charge: ' + result.message);
        }
      } catch (error) {
        Toast('Error adding charge');
      }
    }

    // Event modal functions
    function showEventDetailsModal(event) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Event Details</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Event Information</h4>
                <div class="space-y-2 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Event Code:</span> <span class="font-mono">${event.event_code}</span></div>
                  <div><span class="text-gray-600 dark:text-gray-400">Event Name:</span> ${event.event_name}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Customer:</span> ${event.customer_name || 'N/A'}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Event Date:</span> ${formatDate(event.event_date)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Status:</span> ${getEventStatusBadge(event.status)}</div>
                </div>
              </div>

              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Financial Summary</h4>
                <div class="space-y-2 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Contract Amount:</span> ₱${formatCurrency(event.total_contract_amount)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Payments Received:</span> ₱${formatCurrency(event.total_contract_amount - event.balance_due)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Balance Due:</span> ₱${formatCurrency(event.balance_due)}</div>
                </div>
              </div>
            </div>

            <div class="flex justify-end space-x-3">
              <button onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Close
              </button>
              <button onclick="addEventSettlement(${event.id})" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                Add Settlement
              </button>
            </div>
          </div>
        </div>
      `;

      document.body.appendChild(modal);
    }

    function showAddEventSettlementModal(event) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Add Event Settlement</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handleAddEventSettlementSubmit(event, ${event.id})" class="p-6 space-y-4">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-md mb-4">
              <div class="text-sm text-blue-800 dark:text-blue-200">
                <strong>Event:</strong> ${event.event_name}<br>
                <strong>Contract Amount:</strong> ₱${formatCurrency(event.total_contract_amount)}<br>
                <strong>Balance Due:</strong> ₱${formatCurrency(event.balance_due)}
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Settlement Amount *</label>
              <input type="number" id="settlementAmount" min="0.01" max="${event.balance_due}" step="0.01" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Settlement Date *</label>
              <input type="date" id="settlementDate" value="${new Date().toISOString().split('T')[0]}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Method</label>
              <select id="settlementPaymentMethod" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                <option value="bank_transfer">Bank Transfer</option>
                <option value="cash">Cash</option>
                <option value="check">Check</option>
                <option value="credit_card">Credit Card</option>
                <option value="debit_card">Debit Card</option>
                <option value="online">Online</option>
                <option value="other">Other</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference Number</label>
              <input type="text" id="settlementReference" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Check number, transaction ID, etc.">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
              <textarea id="settlementNotes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional notes"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                Add Settlement
              </button>
            </div>
          </form>
        </div>
      `;

      document.body.appendChild(modal);
    }

    async function handleAddEventSettlementSubmit(event, eventId) {
      event.preventDefault();

      const amount = qs('#settlementAmount')?.value;
      const settlementDate = qs('#settlementDate')?.value;
      const paymentMethod = qs('#settlementPaymentMethod')?.value;
      const reference = qs('#settlementReference')?.value;
      const notes = qs('#settlementNotes')?.value;

      if (!amount || !settlementDate) {
        Toast('Please fill in all required fields');
        return;
      }

      const settlementData = {
        event_id: parseInt(eventId),
        settlement_amount: parseFloat(amount),
        settlement_date: settlementDate,
        payment_method: paymentMethod,
        reference_number: reference,
        notes: notes
      };

      try {
        const response = await fetch(`${API_BASE}api/v1/endpoints/events.php/settlements?event_id=${eventId}&bypass_auth=1`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(settlementData)
        });
        const result = await response.json();
        if (result.success) {
          Toast('Event settlement added successfully');
          closeModal();
          // Refresh current view
          const { tab } = decodeHash();
          renderView(tab);
        } else {
          Toast('Failed to add event settlement: ' + result.message);
        }
      } catch (error) {
        Toast('Error adding event settlement');
      }
    }

    /* --------- Hash change handling --------- */
    function handleHashChange(){
      const { tab } = decodeHash();
      markActiveTab(tab);
      renderView(tab);
    }

    window.addEventListener('hashchange', handleHashChange);
    window.addEventListener('load', handleHashChange);

    // Initialize loading screen
    function initLoadingScreen() {
      const loader = qs('#globalLoader');
      const progressBar = qs('#loadingProgress');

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
      const cards = document.querySelectorAll('.ar-card, .card');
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
      const buttons = document.querySelectorAll('button[onclick*="add"], button[onclick*="delete"], button[onclick*="edit"], button[onclick*="save"], button[onclick*="submit"]');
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
        { id: 'dashboard', name: 'Dashboard', url: 'index.php', icon: '🏠', description: 'Financial overview and KPIs' },
        { id: 'ledger', name: 'General Ledger', url: 'General Ledger.php', icon: '📘', description: 'Complete transaction history' },
        { id: 'ar', name: 'Accounts Receivable', url: 'Accounts Receivable.php', icon: '💳', description: 'Track money owed to you' },
        { id: 'ap', name: 'Accounts Payable', url: 'Accounts Payable.php', icon: '📄', description: 'Track money you owe' },
        { id: 'collections', name: 'Collections', url: 'Collections.php', icon: '🧾', description: 'Manage outstanding payments' },
        { id: 'disbursement', name: 'Disbursement', url: 'Disbursement.php', icon: '💸', description: 'Process payments' },
        { id: 'budget', name: 'Budget Management', url: 'Budget Management.php', icon: '📊', description: 'Financial planning and budgets' },
        { id: 'reports', name: 'Reports', url: 'Reports.php', icon: '📑', description: 'Generate financial reports' }
      ],
      actions: [
        { id: 'new-journal', name: 'New Journal Entry', url: 'General Ledger.php', icon: '✏️', description: 'Record a new transaction', category: 'Transaction' },
        { id: 'new-invoice', name: 'Create Invoice', url: 'Accounts Receivable.php', icon: '📄', description: 'Generate new invoice', category: 'AR' },
        { id: 'record-payment', name: 'Record Payment', url: 'Collections.php', icon: '💰', description: 'Record customer payment', category: 'Collections' },
        { id: 'pay-bill', name: 'Pay Bill', url: 'Disbursement.php', icon: '💳', description: 'Process vendor payment', category: 'AP' },
        { id: 'generate-report', name: 'Generate Report', url: 'Reports.php', icon: '📊', description: 'Create financial report', category: 'Reports' },
        { id: 'export-data', name: 'Export Data', url: '#', icon: '📤', description: 'Export financial data', category: 'Tools' }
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
      const searchInput = qs('#globalSearch');
      const searchDropdown = qs('#searchDropdown');
      const mobileSearchBtn = qs('#mobileSearchBtn');
      const mobileSearchOverlay = qs('#mobileSearchOverlay');
      const mobileSearchInput = qs('#mobileSearchInput');
      const mobileSearchDropdown = qs('#mobileSearchDropdown');
      const closeMobileSearch = qs('#closeMobileSearch');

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
          if (window.innerWidth < 768) {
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
      const dropdown = qs('#searchDropdown');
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
        const searchInput = qs('#globalSearch');
        const searchDropdown = qs('#searchDropdown');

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
      const dropdown = qs('#searchDropdown');

      if (results.length === 0) {
        dropdown.innerHTML = `
          <div class="p-4 text-center text-gray-500 dark:text-gray-400">
            <div class="text-2xl mb-2">🔍</div>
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
              <div class="text-2xl">📚</div>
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
      const dropdown = qs('#searchDropdown');
      dropdown.innerHTML = `
        <div class="p-4">
          <div class="text-sm text-gray-500 dark:text-gray-400 mb-3">Quick Actions</div>
          <div class="space-y-1">
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="General Ledger.php" data-name="New Journal Entry">
              <div class="text-2xl">✏️</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">New Journal Entry</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Record a new transaction</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Accounts Receivable.php" data-name="Create Invoice">
              <div class="text-2xl">📄</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Create Invoice</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Generate new invoice</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Reports.php" data-name="Generate Report">
              <div class="text-2xl">📊</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Generate Report</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Create financial report</div>
              </div>
            </div>
          </div>
          <div class="text-xs text-gray-400 dark:text-gray-500 mt-4 pt-3 border-t border-gray-200 dark:border-gray-600">
            Press Ctrl+K for quick search • Type to search anything
          </div>
        </div>
      `;
      showSearchDropdown();
    }

    // Show search dropdown
    function showSearchDropdown() {
      const dropdown = qs('#searchDropdown');
      if (dropdown) {
        dropdown.classList.remove('hidden');
        searchState.isOpen = true;
        searchState.selectedIndex = -1;
      }
    }

    // Hide search dropdown
    function hideSearchDropdown() {
      const dropdown = qs('#searchDropdown');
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
      const searchInput = qs('#globalSearch');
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
      const searchInput = qs('#globalSearch');
      if (searchInput) {
        searchInput.value = '';
      }

      // Show toast with search info
      Toast(`Searching for "${query}" across all modules...`);

      // Here you could implement a global search across all modules
      // For now, we'll just show a message
      setTimeout(() => {
        Toast('Global search feature Tip: use filters and module tabs for focused results.');
      }, 1000);
    }

    // Perform quick actions
    function performQuickAction(actionName) {
      switch (actionName) {
        case 'Export Data':
          // Trigger export functionality
          const exportBtn = qs('#exportDashboard');
          if (exportBtn) {
            exportBtn.click();
          }
          break;
        default:
          Toast(`Action "${actionName}" performed!`);
      }
    }

    // Show term definition
    function showTermDefinition(term) {
      const termData = searchData.financialTerms.find(t => t.term === term);
      if (termData) {
        Toast(`${termData.term}: ${termData.description}`, 8000);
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
      const overlay = qs('#mobileSearchOverlay');
      const input = qs('#mobileSearchInput');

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
      const overlay = qs('#mobileSearchOverlay');
      const input = qs('#mobileSearchInput');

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
      const dropdown = qs('#mobileSearchDropdown');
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
      const dropdown = qs('#mobileSearchDropdown');

      if (results.length === 0) {
        dropdown.innerHTML = `
          <div class="p-4 text-center text-gray-500 dark:text-gray-400">
            <div class="text-2xl mb-2">🔍</div>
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
              <div class="text-3xl">📚</div>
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
      const dropdown = qs('#mobileSearchDropdown');
      if (dropdown) {
        dropdown.innerHTML = `
          <div class="p-4">
            <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">Quick Actions</div>
            <div class="space-y-2">
              <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-b border-gray-100 dark:border-gray-700" data-type="action" data-url="General Ledger.php" data-name="New Journal Entry">
                <div class="text-3xl">✏️</div>
                <div class="flex-1 min-w-0">
                  <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">New Journal Entry</div>
                  <div class="text-sm text-gray-500 dark:text-gray-400">Record a new transaction</div>
                </div>
              </div>
              <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-b border-gray-100 dark:border-gray-700" data-type="action" data-url="Accounts Receivable.php" data-name="Create Invoice">
                <div class="text-3xl">📄</div>
                <div class="flex-1 min-w-0">
                  <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Create Invoice</div>
                  <div class="text-sm text-gray-500 dark:text-gray-400">Generate new invoice</div>
                </div>
              </div>
              <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Reports.php" data-name="Generate Report">
                <div class="text-3xl">📊</div>
                <div class="flex-1 min-w-0">
                  <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Generate Report</div>
                  <div class="text-sm text-gray-500 dark:text-gray-400">Create financial report</div>
                </div>
              </div>
            </div>
            <div class="text-xs text-gray-400 dark:text-gray-500 mt-6 pt-4 border-t border-gray-200 dark:border-gray-600 text-center">
              Press Ctrl+K for quick search • Type to search anything
            </div>
          </div>
        `;
        showMobileSearchDropdown();
      }
    }

    // Show mobile search dropdown
    function showMobileSearchDropdown() {
      const dropdown = qs('#mobileSearchDropdown');
      if (dropdown) {
        dropdown.classList.remove('hidden');
        searchState.isOpen = true;
        searchState.selectedIndex = -1;
      }
    }

    // Hide mobile search dropdown
    function hideMobileSearchDropdown() {
      const dropdown = qs('#mobileSearchDropdown');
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

    /* --------- Initialize --------- */
    document.addEventListener('DOMContentLoaded', () => {
      // Start loading screen
      initLoadingScreen();

      // Set initial hash if none exists
      if(!location.hash){
        location.hash = '#Accounts%20Receivable/ar-folios';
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
      setTimeout(() => { 
        if (window.NotificationCenter) { 
          window.NotificationCenter.init(); 
        } 
      }, 100); 
    });

    // Initialize sidebar functionality
    function initSidebar() {
      const sidebar = qs('#sidebar');
      const overlay = qs('#overlay');
      const openBtn = qs('#openSidebar');
      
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
      const profileBtn = qs('#profileBtn');
      const profileMenu = qs('#profileMenu');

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
      const panel = qs('#notificationPanel');
      const bell = qs('#notificationBell');

      if (panel && !panel.contains(e.target) && !bell.contains(e.target)) {
        panel.classList.add('hidden');
      }
    });
  </script>

  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script src="includes/notify-compat.js"></script>
</body>
</html>

    });
  </script>

  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script src="includes/notify-compat.js"></script>
</body>
</html>
