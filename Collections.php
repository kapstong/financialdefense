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
  <title>Financial - Collections</title>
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
    
    /* Dark Mode Enhanced Styles */
    html.dark .navbar {
      background: linear-gradient(135deg, rgba(15, 28, 73, 0.95) 0%, rgba(12, 23, 60, 0.95) 100%);
      border-bottom-color: rgba(255, 255, 255, 0.1);
    }
    body{ background:#fff; color: var(--ink); }
    html.dark body{ 
      background: linear-gradient(140deg, rgba(7,12,38,1) 50%, rgba(11,21,56,1) 50%);
      color: var(--ink);
    }
    .bg-soft{
      background:
        radial-gradient(70% 70% at 0% 0%, var(--brand-100) 0%, transparent 60%),
        radial-gradient(60% 60% at 100% 0%, #ffe7cc 0%, transparent 55%),
        linear-gradient(#fff,#fff);
    }
    html.dark .bg-soft{
      background:
        radial-gradient(70% 60% at 8% 10%, rgba(212,175,55,.08) 0, transparent 60%),
        radial-gradient(40% 40% at 100% 0%, rgba(212,175,55,.12) 0, transparent 40%),
        linear-gradient(140deg, rgba(7,12,38,1) 50%, rgba(11,21,56,1) 50%);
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
    
    .toast-card{ background:var(--card-bg); border:1px solid var(--card-border); border-radius:.75rem; padding:.6rem .9rem; box-shadow:0 10px 30px rgba(0,0,0,.08); color:var(--ink) }
    
    /* Modal Styles */
    .modal{ display:none; position:fixed; inset:0; z-index:60; }
    .modal.active{ display:flex; align-items:center; justify-content:center; padding:2rem; }
    .modal-backdrop{ position:absolute; inset:0; background:rgba(0,0,0,.5); }
    .modal-panel{ position:relative; margin:auto; width:min(600px,90vw); max-height:85vh; overflow-y:auto; outline: none; }
    
    /* Dark mode specific styles */
    html.dark .btn{ color:var(--ink); }
    html.dark .toast-card{ background:var(--card); border-color:var(--border); color:var(--ink); }
    
    /* Dark mode text colors */
    html.dark .text-slate-700 {
      color: var(--muted);
    }
    
    /* Dark mode for context bar and sidebar */
    html.dark #contextBar {
      background: rgba(17,24,39,.92);
      border-color: var(--border);
    }
    
    html.dark #sidebar {
      background: var(--card);
      border-color: var(--border);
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
     
     /* Dark Mode Enhanced Sidebar */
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
    
    html.dark .text-slate-800 {
      color: var(--ink);
    }
    
    html.dark .text-slate-500 {
      color: var(--muted);
    }
    
    /* Dark mode for tables */
    html.dark thead tr {
      /* background unified in responsive.css */
    }

    /* table row hover (dark mode) unified in responsive.css */
    
    html.dark .bg-green-50 {
      background: rgba(6,78,59,.2);
    }
    
    html.dark .text-green-800 {
      color: #10b981;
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
    
    html.dark .bg-red-50 {
      background: rgba(239,68,68,.2);
      border-color: rgba(248,113,113,.3);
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
    
    html.dark .text-red-800 {
      color: #fca5a5;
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
    
    html.dark .text-red-600 {
      color: #f87171;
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
    
    html.dark .text-slate-600 {
      color: var(--muted);
    }
    
    html.dark .text-red-600 {
      color: #f87171;
    }
    
    /* Dark mode for status badges */
    html.dark .bg-green-100 {
      background: rgba(6,78,59,.3);
    }
    
    html.dark .bg-red-100 {
      background: rgba(153,27,27,.3);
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
    .collections-card {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .collections-card:hover {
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
    
    @media (max-width: 1023px) {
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
      
      /* Ensure main content takes full width on mobile/tablet */
      main {
        width: 100% !important;
        grid-column: 1 / -1;
      }
    }
    
    @media (min-width: 1024px) {
      .sidebar {
        position: static;
        transform: none;
        width: 240px;
        height: auto;
      }
      
      .overlay {
        display: none !important;
      }
      
      /* Ensure main content takes remaining width on desktop */
      main {
        width: 100%;
        grid-column: 2;
      }
    }
    
    /* Additional responsive improvements for content */
    @media (min-width: 1024px) {
      .card {
        width: 100%;
        max-width: none;
      }
      
      #contentHost {
        width: 100%;
        max-width: none;
      }
      
      /* Ensure filters use full width on desktop */
      .filter-section {
        width: 100%;
      }
      
      .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        width: 100%;
      }
    }
    
    @media (max-width: 1023px) {
      /* Mobile/tablet optimizations */
      .card {
        margin: 0 -0.5rem;
        border-radius: 0;
        border-left: none;
        border-right: none;
      }
      
      .filter-section {
        padding: 1rem;
      }
      
      .filter-grid {
        display: flex;
        flex-direction: column;
        gap: 1rem;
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
      
      .stats-grid {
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
      
      .stats-grid {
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
          <h2 class="text-2xl font-bold text-white mb-2">Loading Collections</h2>
          <p class="text-slate-300 text-sm">Preparing your collections data...</p>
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


  <div id="globalLoader" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/20">
    <div class="flex flex-col items-center gap-3">
      <svg class="animate-spin h-10 w-10" viewBox="0 0 24 24" style="color:var(--brand)">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
      </svg>
      <p class="text-sm text-slate-700">Loading…</p>
    </div>
  </div>

  <!-- TOAST -->
  <div id="toast" class="fixed top-4 right-4 z-[120] hidden"></div>

  <!-- AI Assistant Component -->
  <?php include 'includes/ai-assistant.php'; ?>

  <!-- HEADER -->
  <header class="sticky top-0 z-50 border-b border-[var(--ring)] navbar backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-14 flex items-center gap-3">
             <button id="openSidebar" class="lg:hidden p-2 rounded hover:bg-white/20 transition-all duration-300 hover:scale-105" aria-label="Open menu">
         <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/></svg>
       </button>

      <!-- Brand -->
      <a href="index.php" class="flex items-center gap-3">
        <img src="logo2.png" alt="ATIÉRA" class="h-8 w-auto sm:h-10" draggable="false">
        <span class="font-extrabold tracking-wide text-lg">ATIERA</span>
      </a>

      <!-- Search (global) -->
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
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

      <!-- Live date/time -->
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
      <!-- Notification Bell -->
      <div class="relative">
        <button id="notificationBell" class="p-2 rounded hover:bg-white/10 text-white relative" title="Notifications" onclick="toggleNotificationPanel()">
          <img src="uploads/notif-bell.png" alt="Notifications" class="w-5 h-5 object-contain">
          <!-- Notification Badge -->
          <span id="notificationBadge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 min-w-[1.25rem] px-1 flex items-center justify-center hidden">0</span>
        </button>
        
        <!-- Notification Panel -->
        <div id="notificationPanel" class="hidden absolute right-0 mt-2 w-80 bg-white dark:bg-gray-900 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden z-[60]">
          <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
            <div class="flex items-center justify-between">
              <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Notifications</h3>
              <button onclick="clearAllNotifications()" class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 transition-colors">Clear All</button>
            </div>
          </div>
          <div id="notificationList" class="max-h-64 overflow-y-auto">
            <div class="p-4 text-center text-gray-500 dark:text-gray-400 text-sm">
              No new notifications
            </div>
          </div>
        </div>
      </div>

      <!-- Profile -->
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
            <div class="text-sm font-medium"><?php echo htmlspecialchars($user['username']); ?></div>
            <div class="text-xs text-[var(--muted)]"><?php echo htmlspecialchars($user['role_name']); ?></div>
          </div>
          <a href="settings.php" class="block px-4 py-2 text-[var(--ink)] hover:bg-[var(--card-bg)]">Settings</a>
          <a href="profile.php" class="block px-4 py-2 text-[var(--ink)] hover:bg-[var(--card-bg)]">Profile</a>
          <a href="logout.php" class="block px-4 py-2 text-[var(--ink)] hover:bg-[var(--card-bg)]">Logout</a>
        </div>
      </div>
    </div>
  </header>

  <!-- NAVBAR SUB-MODULE TABS -->
  <div id="contextBar" class="sticky top-14 z-40 border-b border-[var(--ring)] bg-white/80 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-12 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <span class="font-semibold" style="color: var(--ink)">Collections</span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2">
        <a class="tab-pill" href="#Collections/col-pending">Pending Collections</a>
        <a class="tab-pill" href="#Collections/col-history">Collection History</a>
      </nav>
    </div>
  </div>

  <div id="contextBar" class="sticky top-14 z-20 hidden border-b border-[var(--ring)] bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-12 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <span id="contextTitle" class="font-semibold" style="color: var(--ink)">Collections</span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2">
        <a class="tab-pill" href="#Collections/collections-list">Collections</a>
        <a class="tab-pill" href="#Collections/overdue-invoices">Overdue Invoices</a>
        <a class="tab-pill" href="#Collections/collection-actions">Actions</a>
        <a class="tab-pill" href="#Collections/payments">Payments</a>
        <a class="tab-pill" href="#Collections/reports">Reports</a>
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
        <a class="sidebar-item" href="Accounts Receivable.php"><span>Accounts Receivable</span></a>
        <a class="sidebar-item active" href="Collections.php"><span>Collections</span></a>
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
               <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Collections</h2>
             </div>
           </div>
         </div>
      </section>
      </main>
    </div>
  </div>

  <script>
    const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>Array.from(r.querySelectorAll(s));

    /* loader */
    const Loader=(()=>{const el=$('#globalLoader');let on=false,t0=0;const MIN=350;
      function show(){if(on) return; on=true;t0=performance.now();el.classList.remove('hidden');el.classList.add('flex');}
      function hide(){if(!on) return;const d=Math.max(0,MIN-(performance.now()-t0));setTimeout(()=>{el.classList.add('hidden');el.classList.remove('flex');on=false;},d);}
      async function wrap(job){show();try{return typeof job==='function'?await job():await job;}finally{hide();}}
      return{show,hide,wrap};
    })();

    /* header interactions */
    const overlay=$('#overlay'), sidebar=$('#sidebar');
    $('#openSidebar')?.addEventListener('click', ()=>{sidebar.classList.remove('-translate-x-full'); overlay.classList.add('active');});
    overlay?.addEventListener('click', ()=>{sidebar.classList.add('-translate-x-full'); overlay.classList.remove('active');});
    const pBtn=$('#profileBtn'), pMenu=$('#profileMenu');
    pBtn?.addEventListener('click', ()=>pMenu.classList.toggle('hidden'));
    document.addEventListener('click', (e)=>{ if(pBtn && pMenu && !pBtn.contains(e.target) && !pMenu.contains(e.target)) pMenu.classList.add('hidden'); });
    $('#darkModeToggle')?.addEventListener('click', ()=>{ 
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
      const t=$('#liveTime'), d=$('#liveDate'), tm=$('#liveTimeMobile'), dm=$('#liveTimeMobile'); let is24=localStorage.getItem('fmt24')==='1';
      const fD=n=>new Intl.DateTimeFormat(undefined,{year:'numeric',month:'short',day:'2-digit',weekday:'short'}).format(n);
      const fT=n=>new Intl.DateTimeFormat(undefined,{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:!is24}).format(n);
      function tick(){const n=new Date(); if(d) d.textContent=fD(n); if(t) t.textContent=fT(n); if(dm) dm.textContent=fD(n); if(tm) tm.textContent=fT(n);}
      t?.addEventListener('click',()=>{is24=!is24; localStorage.setItem('fmt24',is24?'1':'0'); tick();});
      tick(); setInterval(tick,1000); $('#clockWrap')?.classList.remove('hidden');
    })();

    /* --------- Collections tabs + view --------- */
    const COL_TABS = [
      { id:'col-pending',  label:'Pending Collections' },
      { id:'col-history',  label:'Collection History' }
    ];

    function decodeHash(){
      const h=(location.hash||'#Collections/col-pending').slice(1);
      const [mod, tab]=h.split('/');
      return { module: decodeURIComponent(mod||'Collections'), tab: decodeURIComponent(tab||'col-pending') };
    }

    function markActiveTab(tabId){
      $$('#contextTabs .tab-pill').forEach(a=>{
        a.classList.toggle('active', a.getAttribute('href') === `#Collections/${tabId}`);
      });
    }

    // Global variables for collections data
    let currentCollections = [];
    let currentFilters = {};
    let currentPage = 1;
    let totalPages = 1;

    function renderView(tabId){
      const tab = COL_TABS.find(t=>t.id===tabId) || COL_TABS[0];
      const host = $('#contentHost');
      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">COLLECTIONS</div>
              <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h2>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button id="newCollectionBtn" class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                New Collection
              </button>
              <button id="autoGenerateBtn" class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Auto Generate
              </button>
              <button id="exportBtn" class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Export
              </button>
            </div>
          </div>

          <div class="mt-6 space-y-6 w-full">
            <!-- Enhanced Filter Section -->
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 w-full">
              <div class="filter-grid">
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--muted)">Customer</label>
                  <select id="customerFilter" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" style="background: var(--card); border-color: var(--border); color: var(--ink)">
                    <option value="">All Customers</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--muted)">Status</label>
                  <select id="statusFilter" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" style="background: var(--card); border-color: var(--border); color: var(--ink)">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="failed">Failed</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--muted)">Priority</label>
                  <select id="priorityFilter" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" style="background: var(--card); border-color: var(--border); color: var(--ink)">
                    <option value="">All Priorities</option>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium mb-2" style="color: var(--muted)">Search</label>
                  <input type="text" id="searchFilter" placeholder="Search collections..." class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" style="background: var(--card); border-color: var(--border); color: var(--ink)">
                </div>
                <div class="flex gap-2">
                  <button id="applyFiltersBtn" class="btn btn-brand px-6 flex-1">Apply Filters</button>
                  <button id="resetFiltersBtn" class="btn btn-soft px-6 flex-1">Reset</button>
                </div>
              </div>
            </div>

            <!-- Loading indicator -->
            <div id="loadingIndicator" class="hidden text-center py-4">
              <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
              <p class="mt-2 text-sm" style="color: var(--muted)">Loading collections...</p>
            </div>

            <!-- Enhanced Table Section -->
            <div id="collectionsTableContainer" class="table-responsive">
              <table class="w-full text-base">
                <thead class="bg-slate-50 dark:bg-gray-700">
                  <tr>
                    <th class="text-left p-4 font-semibold" style="color: var(--ink)">Collection #</th>
                    <th class="text-left p-4 font-semibold" style="color: var(--ink)">Customer</th>
                    <th class="text-left p-4 font-semibold" style="color: var(--ink)">Invoice</th>
                    <th class="text-right p-4 font-semibold" style="color: var(--ink)">Amount Due</th>
                    <th class="text-center p-4 font-semibold" style="color: var(--ink)">Days Overdue</th>
                    <th class="text-center p-4 font-semibold" style="color: var(--ink)">Priority</th>
                    <th class="text-center p-4 font-semibold" style="color: var(--ink)">Status</th>
                    <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
                  </tr>
                </thead>
                <tbody id="collectionsTableBody">
                  <!-- Data will be loaded here -->
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div id="paginationContainer" class="flex items-center justify-between">
              <div class="text-sm" style="color: var(--muted)">
                <span id="paginationInfo">No collections found</span>
              </div>
              <div class="flex gap-2">
                <button id="prevPageBtn" class="btn btn-soft px-3 py-1 text-sm" disabled>Previous</button>
                <button id="nextPageBtn" class="btn btn-soft px-3 py-1 text-sm" disabled>Next</button>
              </div>
            </div>

            <!-- Enhanced Summary Section -->
            <div id="summaryContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">
              <!-- Summary cards will be loaded here -->
            </div>

            <div class="text-sm text-center py-2" style="color: var(--muted)">
              ${tab.label} • Last updated: <span id="lastUpdated">${new Date().toLocaleString()}</span>
            </div>
          </div>
        </section>
      `;

      // Initialize the view
      initializeCollectionsView(tabId);
    }

    // Initialize collections view
    function initializeCollectionsView(tabId) {
      // Set default filters based on tab
      currentFilters = {};
      
      if (tabId === 'col-pending') {
        // Pending collections: Show only pending status
        currentFilters.status = 'pending';
      } else if (tabId === 'col-history') {
        // Collection history: Show completed, cancelled, failed
        currentFilters.status = 'completed,cancelled,failed';
      }
      
      // Load customers for filter dropdown
      loadCustomers();

      // Load collections data with tab-specific filters
      loadCollections();

      // Load summary data
      loadCollectionsSummary();

      // Set up event listeners
      setupEventListeners();
    }

    // Load customers for filter dropdown
    async function loadCustomers() {
      try {
        const response = await fetch('api/v1/endpoints/collections.php/customers?bypass_auth=1&limit=1000');
        const data = await response.json();

        if (data.status === 'success') {
          const customerSelect = $('#customerFilter');
          customerSelect.innerHTML = '<option value="">All Customers</option>';

          data.data.forEach(customer => {
            const option = document.createElement('option');
            option.value = customer.id;
            option.textContent = customer.company_name;
            customerSelect.appendChild(option);
          });
        }
      } catch (error) {
        console.error('Failed to load customers:', error);
      }
    }

    // Load collections data
    async function loadCollections(page = 1) {
      const loadingIndicator = $('#loadingIndicator');
      const tableContainer = $('#collectionsTableContainer');

      loadingIndicator.classList.remove('hidden');
      tableContainer.classList.add('opacity-50');

      try {
        const params = new URLSearchParams({
          page: page,
          limit: 50,
          ...currentFilters
        });

        const response = await fetch(`api/v1/endpoints/collections.php/collections?bypass_auth=1&${params}`);
        const data = await response.json();

        if (data.status === 'success') {
          currentCollections = data.data;
          currentPage = data.pagination.current_page;
          totalPages = data.pagination.total_pages;

          renderCollectionsTable(data.data);
          renderPagination(data);
        } else {
          showToast('Failed to load collections: ' + (data.message || 'Unknown error'), 'error');
        }
      } catch (error) {
        console.error('Failed to load collections:', error);
        showToast('Failed to load collections', 'error');
      } finally {
        loadingIndicator.classList.add('hidden');
        tableContainer.classList.remove('opacity-50');
      }
    }

    // Load collections summary
    async function loadCollectionsSummary() {
      try {
        const response = await fetch('api/v1/endpoints/collections.php/summary?bypass_auth=1');
        const data = await response.json();

        if (data.status === 'success') {
          renderCollectionsSummary(data.data);
        }
      } catch (error) {
        console.error('Failed to load collections summary:', error);
      }
    }

    // Render collections table
    function renderCollectionsTable(collections) {
      const tbody = $('#collectionsTableBody');

      if (collections.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="8" class="p-6 text-center text-lg" style="color: var(--muted)">
              No collections found matching your criteria
            </td>
          </tr>
        `;
        return;
      }

      tbody.innerHTML = collections.map(collection => `
        <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
          <td class="p-4 font-mono font-medium" style="color: var(--ink)">${collection.collection_number}</td>
          <td class="p-4" style="color: var(--ink)">
            <div class="font-medium">${collection.customer_name}</div>
            <div class="text-sm" style="color: var(--muted)">${collection.contact_person || ''}</div>
          </td>
          <td class="p-4 font-mono font-medium" style="color: var(--ink)">${collection.invoice_number}</td>
          <td class="p-4 text-right font-bold text-lg">
            <span class="text-red-600">₱${parseFloat(collection.amount_due).toLocaleString('en-PH', {minimumFractionDigits: 2})}</span>
          </td>
          <td class="p-4 text-center">
            <span class="px-3 py-1.5 rounded-full text-sm font-medium ${getDaysOverdueClass(collection.days_overdue)}">
              ${collection.days_overdue}
            </span>
          </td>
          <td class="p-4 text-center">
            <span class="px-3 py-1.5 rounded-full text-sm font-medium ${getPriorityClass(collection.priority)}">
              ${collection.priority.charAt(0).toUpperCase() + collection.priority.slice(1)}
            </span>
          </td>
          <td class="p-4 text-center">
            <span class="px-3 py-1.5 rounded-full text-sm font-medium ${getStatusClass(collection.status)}">
              ${getStatusLabel(collection.status)}
            </span>
          </td>
          <td class="p-4 text-center">
            <div class="flex items-center justify-center gap-2">
              <button class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" onclick="viewCollection(${collection.id})">View</button>
              <button class="text-slate-600 hover:text-slate-800 text-sm font-medium px-2 py-1 rounded hover:bg-slate-50" onclick="editCollection(${collection.id})">Edit</button>
              <button class="text-green-600 hover:text-green-800 text-sm font-medium px-2 py-1 rounded hover:bg-green-50" onclick="addAction(${collection.id})">Action</button>
            </div>
          </td>
        </tr>
      `).join('');
    }

    // Render pagination
    function renderPagination(data) {
      const paginationInfo = $('#paginationInfo');
      const prevBtn = $('#prevPageBtn');
      const nextBtn = $('#nextPageBtn');

      const total = data.total || 0;
      const start = ((currentPage - 1) * 50) + 1;
      const end = Math.min(currentPage * 50, total);

      paginationInfo.textContent = total > 0 ? `Showing ${start}-${end} of ${total} collections` : 'No collections found';

      prevBtn.disabled = currentPage <= 1;
      nextBtn.disabled = currentPage >= totalPages;

      prevBtn.onclick = () => loadCollections(currentPage - 1);
      nextBtn.onclick = () => loadCollections(currentPage + 1);
    }

    // Render collections summary
    function renderCollectionsSummary(summary) {
      const container = $('#summaryContainer');

      // Calculate totals from status summary
      const totalCollected = summary.status_summary?.find(s => s.status === 'completed')?.total_amount || 0;
      const totalPending = summary.status_summary?.find(s => s.status === 'pending')?.total_amount || 0;
      const totalFailed = summary.status_summary?.find(s => s.status === 'failed')?.total_amount || 0;
      const collectionRate = summary.total_summary?.total_collections > 0
        ? ((summary.status_summary?.find(s => s.status === 'completed')?.count || 0) / summary.total_summary.total_collections * 100).toFixed(1)
        : 0;

      container.innerHTML = `
        <div class="bg-green-50 border border-green-200 rounded-lg p-4" style="background: rgba(6,78,59,.2); border-color: rgba(16,185,129,.3)">
          <div class="text-xs uppercase tracking-wide text-green-600 font-semibold" style="color: #6ee7b7">Total Completed</div>
          <div class="text-2xl font-bold text-green-800 mt-1" style="color: #10b981">₱${parseFloat(totalCollected).toLocaleString('en-PH', {minimumFractionDigits: 2})}</div>
          <div class="text-xs text-green-600 mt-1" style="color: #34d399">This period</div>
        </div>
        <div class="bg-orange-50 border border-orange-200 rounded-lg p-4" style="background: rgba(194,65,12,.2); border-color: rgba(251,146,60,.3)">
          <div class="text-xs uppercase tracking-wide text-orange-600 font-semibold" style="color: #fb923c">Pending</div>
          <div class="text-2xl font-bold text-orange-800 mt-1" style="color: #f97316">₱${parseFloat(totalPending).toLocaleString('en-PH', {minimumFractionDigits: 2})}</div>
          <div class="text-xs text-orange-600 mt-1" style="color: #f97316">Awaiting collection</div>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4" style="background: rgba(239,68,68,.2); border-color: rgba(248,113,113,.3)">
          <div class="text-xs uppercase tracking-wide text-red-600 font-semibold" style="color: #fca5a5">Failed</div>
          <div class="text-2xl font-bold text-red-800 mt-1" style="color: #f87171">₱${parseFloat(totalFailed).toLocaleString('en-PH', {minimumFractionDigits: 2})}</div>
          <div class="text-xs text-red-600 mt-1" style="color: #f87171">Failed collections</div>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4" style="background: rgba(51,65,85,.2); border-color: rgba(100,116,139,.3)">
          <div class="text-xs uppercase tracking-wide text-slate-600 font-semibold" style="color: #94a3b8">Collection Rate</div>
          <div class="text-2xl font-bold text-slate-800 mt-1" style="color: #e2e8f0">${collectionRate}%</div>
          <div class="text-xs text-slate-600 mt-1" style="color: #94a3b8">Success rate</div>
        </div>
      `;
    }

    // Set up event listeners
    function setupEventListeners() {
      // Filter buttons
      $('#applyFiltersBtn').addEventListener('click', applyFilters);
      $('#resetFiltersBtn').addEventListener('click', resetFilters);

      // Search input
      $('#searchFilter').addEventListener('input', debounce(applyFilters, 500));

      // New collection button
      $('#newCollectionBtn').addEventListener('click', () => showNewCollectionModal());

      // Auto generate button
      $('#autoGenerateBtn').addEventListener('click', () => showAutoGenerateModal());

      // Export button
      $('#exportBtn').addEventListener('click', exportCollections);
    }

    // Apply filters
    function applyFilters() {
      const customerId = $('#customerFilter').value;
      const status = $('#statusFilter').value;
      const priority = $('#priorityFilter').value;
      const search = $('#searchFilter').value.trim();

      currentFilters = {};
      if (customerId) currentFilters.customer_id = customerId;
      if (status) currentFilters.status = status;
      if (priority) currentFilters.priority = priority;
      if (search) currentFilters.search = search;

      loadCollections(1);
    }

    // Reset filters
    function resetFilters() {
      $('#customerFilter').value = '';
      $('#statusFilter').value = '';
      $('#priorityFilter').value = '';
      $('#searchFilter').value = '';
      currentFilters = {};
      loadCollections(1);
    }

    // Utility functions for styling
    function getDaysOverdueClass(days) {
      if (days <= 30) return 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200';
      if (days <= 60) return 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200';
      if (days <= 90) return 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200';
      return 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200';
    }

    function getPriorityClass(priority) {
      switch (priority) {
        case 'low': return 'bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200';
        case 'medium': return 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200';
        case 'high': return 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200';
        case 'critical': return 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200';
        default: return 'bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200';
      }
    }

    function getStatusClass(status) {
      switch (status) {
        case 'pending': return 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200';
        case 'completed': return 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200';
        case 'cancelled': return 'bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200';
        case 'failed': return 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200';
        default: return 'bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200';
      }
    }

    function getStatusLabel(status) {
      const labels = {
        'pending': 'Pending',
        'completed': 'Completed',
        'cancelled': 'Cancelled',
        'failed': 'Failed'
      };
      return labels[status] || status;
    }

    // Modal functions (placeholders for now)
    function showNewCollectionModal() {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">New Collection</h3>
            <button onclick="closeCollectionModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form onsubmit="handleCollectionSubmit(event)" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="collectionCustomer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Customer *</label>
                <select id="collectionCustomer" name="customer_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                  <option value="">Select Customer</option>
                  <option value="1">John Doe</option>
                  <option value="2">Jane Smith</option>
                  <option value="3">Acme Corporation</option>
                </select>
              </div>

              <div>
                <label for="collectionInvoice" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Invoice *</label>
                <select id="collectionInvoice" name="invoice_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                  <option value="">Select Invoice</option>
                  <option value="1">INV-2023-001 - ₱62,500.00</option>
                  <option value="2">INV-2023-002 - ₱42,500.00</option>
                  <option value="3">INV-2023-003 - ₱105,000.00</option>
                </select>
              </div>

              <div>
                <label for="collectionAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount Due *</label>
                <input type="number" id="collectionAmount" name="amount_due" step="0.01" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="0.00">
              </div>

              <div>
                <label for="collectionPriority" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Priority</label>
                <select id="collectionPriority" name="priority" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                  <option value="low">Low</option>
                  <option value="medium" selected>Medium</option>
                  <option value="high">High</option>
                  <option value="critical">Critical</option>
                </select>
              </div>

              <div>
                <label for="collectionDueDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Due Date</label>
                <input type="date" id="collectionDueDate" name="due_date" value="${new Date().toISOString().split('T')[0]}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <div>
                <label for="collectionFollowupDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Follow-up Date</label>
                <input type="date" id="collectionFollowupDate" name="next_followup_date" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>
            </div>

            <div>
              <label for="collectionNotes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Collection Notes</label>
              <textarea id="collectionNotes" name="collection_notes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Add any relevant notes about this collection..."></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" onclick="closeCollectionModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Create Collection
              </button>
            </div>
          </form>
        </div>
      `;

      document.body.appendChild(modal);

      setTimeout(() => {
        modal.querySelector('input, select')?.focus();
      }, 100);
    }

    function closeCollectionModal() {
      const modal = document.querySelector('.fixed.inset-0.z-50');
      if (modal) {
        modal.remove();
      }
    }

    async function handleCollectionSubmit(event) {
      event.preventDefault();
      
      const formData = new FormData(event.target);
      const payload = {
        customer_id: parseInt(formData.get('customer_id'), 10),
        invoice_id: parseInt(formData.get('invoice_id'), 10),
        amount_due: parseFloat(formData.get('amount_due')),
        priority: formData.get('priority') || 'medium',
        next_followup_date: formData.get('next_followup_date') || null,
        collection_notes: formData.get('collection_notes') || null
      };
      
      try {
        const res = await fetch('api/v1/endpoints/collections.php/collections?bypass_auth=1', {
          method: 'POST',
          credentials: 'include',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify(payload)
        });
        
        const json = await res.json();
        
        if (res.ok && (json.success || json.status === 'success')) {
          showToast('Collection created successfully', 'success');
          closeCollectionModal();
          if (typeof loadCollections === 'function') loadCollections();
        } else {
          showToast(json.message || 'Failed to create collection', 'error');
        }
      } catch (err) {
        console.error(err);
        showToast('Network error occurred', 'error');
      }
    }

    function showAutoGenerateModal() {
      const id='mAutoGen';
      const wrap=`
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-4 outline-none" tabindex="-1">
          <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-bold">Auto-generate Collections</h3>
            <button class="btn btn-soft" type="button" onclick="(function(i){const m=document.getElementById(i); if(m) m.classList.remove('active');})('${id}')">Close</button>
          </div>
          <form id="frmAutoGen" class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <label class="text-sm">Min Days Overdue<input name="days_overdue" type="number" min="1" value="30" class="w-full mt-1 border rounded px-2 py-1" required></label>
            <label class="text-sm">Min Amount<input name="min_amount" type="number" step="0.01" min="0" value="1000" class="w-full mt-1 border rounded px-2 py-1" required></label>
            <div class="md:col-span-2 flex justify-end gap-2 mt-2">
              <button type="button" class="btn btn-soft" onclick="(function(i){const m=document.getElementById(i); if(m) m.classList.remove('active');})('${id}')">Cancel</button>
              <button type="submit" class="btn btn-brand">Generate</button>
            </div>
          </form>
        </div>`;
      let m=document.getElementById(id); if(!m){ m=document.createElement('div'); m.id=id; m.className='modal'; m.innerHTML=wrap; document.body.appendChild(m);} m.classList.add('active');
      m.querySelector('#frmAutoGen').onsubmit = async (ev)=>{
        ev.preventDefault(); const fd=new FormData(ev.target);
        const payload={ days_overdue: parseInt(fd.get('days_overdue'),10), min_amount: parseFloat(fd.get('min_amount')) };
        try{
          const res=await fetch('api/v1/endpoints/collections.php/auto-generate?bypass_auth=1', { method:'POST', credentials:'include', headers:{'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify(payload) });
          const j=await res.json();
          if(res.ok && (j.success||j.status==='success')){ showToast('Generated collections: '+(j.data?.length||0), 'success'); m.classList.remove('active'); if(typeof loadCollections==='function') loadCollections(); }
          else { showToast(j.message||'Failed to auto-generate','error'); }
        }catch(e){ console.error(e); showToast('Network error','error'); }
      };
    }

    function viewCollection(id) {
      const collection = currentCollections.find(c => c.id == id);
      if (!collection) {
        showToast('Collection not found', 'error');
        return;
      }
      showViewCollectionModal(collection);
    }

    function editCollection(id) {
      const collection = currentCollections.find(c => c.id == id);
      if (!collection) {
        showToast('Collection not found', 'error');
        return;
      }
      showEditCollectionModal(collection);
    }

    function addAction(id) {
      const collection = currentCollections.find(c => c.id == id);
      if (!collection) {
        showToast('Collection not found', 'error');
        return;
      }
      showAddActionModal(collection);
    }

    // View Collection Modal
    function showViewCollectionModal(collection) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Collection Details</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-4">Collection Information</h4>
                <div class="space-y-3 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Collection Number:</span> <span class="font-mono font-medium">${collection.collection_number}</span></div>
                  <div><span class="text-gray-600 dark:text-gray-400">Customer:</span> ${collection.customer_name}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Contact Person:</span> ${collection.contact_person || 'N/A'}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Invoice:</span> ${collection.invoice_number}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Amount Due:</span> <span class="font-mono font-medium">₱${parseFloat(collection.amount_due).toLocaleString('en-PH', {minimumFractionDigits: 2})}</span></div>
                  <div><span class="text-gray-600 dark:text-gray-400">Days Overdue:</span> <span class="font-medium ${getDaysOverdueClass(collection.days_overdue)}">${collection.days_overdue} days</span></div>
                </div>
              </div>

              <div>
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-4">Status & Priority</h4>
                <div class="space-y-3 text-sm">
                  <div><span class="text-gray-600 dark:text-gray-400">Priority:</span> <span class="px-2 py-1 rounded text-xs font-medium ${getPriorityClass(collection.priority)}">${collection.priority.charAt(0).toUpperCase() + collection.priority.slice(1)}</span></div>
                  <div><span class="text-gray-600 dark:text-gray-400">Status:</span> <span class="px-2 py-1 rounded text-xs font-medium ${getStatusClass(collection.status)}">${getStatusLabel(collection.status)}</span></div>
                  <div><span class="text-gray-600 dark:text-gray-400">Created:</span> ${formatDate(collection.created_at)}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Last Contact:</span> ${collection.last_contact_date ? formatDate(collection.last_contact_date) : 'Never'}</div>
                  <div><span class="text-gray-600 dark:text-gray-400">Next Follow-up:</span> ${collection.next_followup_date ? formatDate(collection.next_followup_date) : 'Not scheduled'}</div>
                </div>
              </div>
            </div>

            ${collection.collection_notes ? `
            <div class="mb-6">
              <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Notes</h4>
              <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg text-sm text-gray-700 dark:text-gray-300">
                ${collection.collection_notes}
              </div>
            </div>
            ` : ''}

            <div class="flex justify-end space-x-3">
              <button onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Close
              </button>
              <button onclick="closeModal(); editCollection(${collection.id})" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Edit Collection
              </button>
              <button onclick="closeModal(); addAction(${collection.id})" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                Add Action
              </button>
            </div>
          </div>
        </div>
      `;

      document.body.appendChild(modal);
    }

    // Load users for assignment dropdown
    async function loadUsersForAssignment() {
      try {
        const res = await fetch('api/v1/endpoints/collections.php/users?bypass_auth=1');
        const json = await res.json();
        
        if (res.ok && (json.success || json.status === 'success')) {
          return json.data || [];
        } else {
          throw new Error(json.message || 'Failed to load users');
        }
      } catch (err) {
        console.error('Error loading users:', err);
        throw err;
      }
    }

    // Edit Collection Modal
    function showEditCollectionModal(collection) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      
      // Load users for assignment dropdown
      loadUsersForAssignment().then(users => {
        modal.innerHTML = `
          <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Edit Collection</h3>
              <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <form onsubmit="handleEditCollectionSubmit(event, ${collection.id})" class="p-6 space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="editPriority" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Priority</label>
                  <select id="editPriority" name="priority" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="low" ${collection.priority === 'low' ? 'selected' : ''}>Low</option>
                    <option value="medium" ${collection.priority === 'medium' ? 'selected' : ''}>Medium</option>
                    <option value="high" ${collection.priority === 'high' ? 'selected' : ''}>High</option>
                    <option value="critical" ${collection.priority === 'critical' ? 'selected' : ''}>Critical</option>
                  </select>
                </div>

                <div>
                  <label for="editStatus" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                  <select id="editStatus" name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="pending" ${collection.status === 'pending' ? 'selected' : ''}>Pending</option>
                    <option value="completed" ${collection.status === 'completed' ? 'selected' : ''}>Completed</option>
                    <option value="cancelled" ${collection.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                    <option value="failed" ${collection.status === 'failed' ? 'selected' : ''}>Failed</option>
                  </select>
                </div>

                <div>
                  <label for="editAssignedTo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assigned To</label>
                  <select id="editAssignedTo" name="assigned_to" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Unassigned</option>
                    ${users.map(user => `<option value="${user.id}" ${collection.assigned_to == user.id ? 'selected' : ''}>${user.username} (${user.email})</option>`).join('')}
                  </select>
                </div>

                <div>
                  <label for="editFollowupDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Next Follow-up Date</label>
                  <input type="date" id="editFollowupDate" name="next_followup_date" value="${collection.next_followup_date ? collection.next_followup_date.split('T')[0] : ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
              </div>

              <div>
                <label for="editNotes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Collection Notes</label>
                <textarea id="editNotes" name="collection_notes" rows="4" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Update collection notes...">${collection.collection_notes || ''}</textarea>
              </div>

              <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                  Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  Update Collection
                </button>
              </div>
            </form>
          </div>
        `;
      }).catch(error => {
        console.error('Failed to load users:', error);
        showToast('Failed to load users for assignment', 'error');
      });

      document.body.appendChild(modal);
    }

    // Add Action Modal
    function showAddActionModal(collection) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50';
      modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
          <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Add Collection Action</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="p-6">
            <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
              <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-2">Collection: ${collection.collection_number}</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Customer: ${collection.customer_name} | Amount: ₱${parseFloat(collection.amount_due).toLocaleString('en-PH', {minimumFractionDigits: 2})}</p>
            </div>

            <form onsubmit="handleAddActionSubmit(event, ${collection.id})" class="space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="actionType" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Action Type *</label>
                  <select id="actionType" name="action_type" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Select Action Type</option>
                    <option value="phone_call">Phone Call</option>
                    <option value="email">Email</option>
                    <option value="letter">Letter</option>
                    <option value="visit">Site Visit</option>
                    <option value="payment">Payment Received</option>
                    <option value="promise_to_pay">Promise to Pay</option>
                    <option value="dispute">Dispute Logged</option>
                    <option value="legal_notice">Legal Notice</option>
                    <option value="other">Other</option>
                  </select>
                </div>

                <div>
                  <label for="actionDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Action Date *</label>
                  <input type="date" id="actionDate" name="action_date" value="${new Date().toISOString().split('T')[0]}" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>

                <div>
                  <label for="contactPerson" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Person</label>
                  <input type="text" id="contactPerson" name="contact_person" value="${collection.contact_person || ''}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Person contacted">
                </div>

                <div>
                  <label for="contactMethod" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Method</label>
                  <select id="contactMethod" name="contact_method" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Select Method</option>
                    <option value="phone">Phone</option>
                    <option value="email">Email</option>
                    <option value="letter">Letter</option>
                    <option value="in_person">In Person</option>
                    <option value="fax">Fax</option>
                    <option value="sms">SMS</option>
                  </select>
                </div>

                <div>
                  <label for="amountCollected" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount Collected</label>
                  <input type="number" id="amountCollected" name="amount_collected" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="0.00">
                </div>

                <div>
                  <label for="followupDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Follow-up Date</label>
                  <input type="date" id="followupDate" name="followup_date" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
              </div>

              <div>
                <label for="actionNotes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Action Notes *</label>
                <textarea id="actionNotes" name="action_notes" rows="4" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Describe the action taken, customer response, and any important details..."></textarea>
              </div>

              <div class="flex items-center">
                <input type="checkbox" id="followupRequired" name="followup_required" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <label for="followupRequired" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">Follow-up required</label>
              </div>

              <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                  Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                  Add Action
                </button>
              </div>
            </form>
          </div>
        </div>
      `;

      document.body.appendChild(modal);
    }

    // Close modal function
    function closeModal() {
      const modal = document.querySelector('.fixed.inset-0.z-50');
      if (modal) {
        modal.remove();
      }
    }

    // Handle edit collection form submission
    async function handleEditCollectionSubmit(event, collectionId) {
      event.preventDefault();
      
      const formData = new FormData(event.target);
      const payload = {
        priority: formData.get('priority'),
        status: formData.get('status'),
        assigned_to: formData.get('assigned_to') || null, // Convert empty string to null
        next_followup_date: formData.get('next_followup_date') || null,
        collection_notes: formData.get('collection_notes')
      };
      
      // Convert assigned_to to integer if it's not null
      if (payload.assigned_to && payload.assigned_to !== '') {
        payload.assigned_to = parseInt(payload.assigned_to, 10);
        if (isNaN(payload.assigned_to)) {
          showToast('Invalid user assignment. Please select a valid user.', 'error');
          return;
        }
      }
      
      // Client-side validation
      if (!payload.priority || !payload.status) {
        showToast('Priority and Status are required fields', 'error');
        return;
      }
      
      // Validate priority values
      const validPriorities = ['low', 'medium', 'high', 'critical'];
      if (!validPriorities.includes(payload.priority)) {
        showToast('Invalid priority value. Please select a valid priority.', 'error');
        return;
      }
      
      // Validate status values
      const validStatuses = ['pending', 'completed', 'cancelled', 'failed'];
      if (!validStatuses.includes(payload.status)) {
        showToast('Invalid status value. Please select a valid status.', 'error');
        return;
      }
      
      console.log('Updating collection:', collectionId, 'with payload:', payload);
      
      try {
        const res = await fetch(`api/v1/endpoints/collections.php/collections?bypass_auth=1&id=${collectionId}`, {
          method: 'PUT',
          credentials: 'include',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify(payload)
        });
        
        console.log('Response status:', res.status);
        
        if (!res.ok) {
          const errorText = await res.text();
          console.error('API Error Response:', errorText);
          throw new Error(`HTTP ${res.status}: ${errorText}`);
        }
        
        const json = await res.json();
        console.log('API Response:', json);
        
        if (json.success || json.status === 'success') {
          showToast('Collection updated successfully', 'success');
          closeModal();
          loadCollections(currentPage);
        } else {
          showToast(json.message || 'Failed to update collection', 'error');
        }
      } catch (err) {
        console.error('Update collection error:', err);
        showToast(`Network error: ${err.message}`, 'error');
      }
    }

    // Handle add action form submission
    async function handleAddActionSubmit(event, collectionId) {
      event.preventDefault();
      
      const formData = new FormData(event.target);
      const payload = {
        collection_id: collectionId,
        action_type: formData.get('action_type'),
        action_date: formData.get('action_date'),
        contact_person: formData.get('contact_person'),
        contact_method: formData.get('contact_method'),
        action_notes: formData.get('action_notes'),
        amount_collected: parseFloat(formData.get('amount_collected')) || 0,
        followup_required: formData.get('followup_required') === 'on',
        followup_date: formData.get('followup_date') || null
      };
      
      try {
        const res = await fetch('api/v1/endpoints/collections.php/actions?bypass_auth=1', {
          method: 'POST',
          credentials: 'include',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify(payload)
        });
        
        const json = await res.json();
        
        if (res.ok && (json.success || json.status === 'success')) {
          showToast('Collection action added successfully', 'success');
          closeModal();
          loadCollections(currentPage);
        } else {
          showToast(json.message || 'Failed to add collection action', 'error');
        }
      } catch (err) {
        console.error(err);
        showToast('Network error occurred', 'error');
      }
    }

    // Helper function to format dates
    function formatDate(dateString) {
      if (!dateString) return 'N/A';
      return new Date(dateString).toLocaleDateString('en-PH', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      });
    }

    // Helper function to format currency
    function formatCurrency(amount) {
      return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      }).format(amount);
    }

    function exportCollections() {
      if (currentCollections.length === 0) {
        showToast('No collections to export', 'warning');
        return;
      }

      try {
        // Create CSV content
        const headers = [
          'Collection Number',
          'Customer Name',
          'Contact Person',
          'Invoice Number',
          'Amount Due',
          'Days Overdue',
          'Priority',
          'Status',
          'Created Date',
          'Last Contact Date',
          'Next Follow-up Date',
          'Notes'
        ];

        const csvContent = [
          headers.join(','),
          ...currentCollections.map(collection => [
            `"${collection.collection_number}"`,
            `"${collection.customer_name}"`,
            `"${collection.contact_person || ''}"`,
            `"${collection.invoice_number}"`,
            collection.amount_due,
            collection.days_overdue,
            `"${collection.priority}"`,
            `"${getStatusLabel(collection.status)}"`,
            `"${formatDate(collection.created_at)}"`,
            `"${formatDate(collection.last_contact_date)}"`,
            `"${formatDate(collection.next_followup_date)}"`,
            `"${(collection.collection_notes || '').replace(/"/g, '""')}"`
          ].join(','))
        ].join('\n');

        // Create and download file
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `collections_export_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        showToast('Collections exported successfully', 'success');
      } catch (error) {
        console.error('Export failed:', error);
        showToast('Failed to export collections', 'error');
      }
    }

    // Utility function for debouncing
    function debounce(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    }

    // Toast notification function
    function showToast(message, type = 'info') {
      const toast = $('#toast');
      const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
      };

      toast.innerHTML = `
        <div class="toast-card ${colors[type] || colors.info} text-white p-4 rounded-lg shadow-lg">
          <div class="flex items-center gap-2">
            <span>${message}</span>
          </div>
        </div>
      `;
      toast.classList.remove('hidden');

      setTimeout(() => {
        toast.classList.add('hidden');
      }, 3000);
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
      const cards = document.querySelectorAll('.collections-card, .card');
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
        { id: 'collections', name: 'Collections', url: 'Collections.php', icon: '🧾', description: 'Manage outstanding payments' },
        { id: 'ap', name: 'Accounts Payable', url: 'Accounts Payable.php', icon: '📄', description: 'Track money you owe' },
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
        { term: 'Collections', description: 'Process of obtaining payments', category: 'Collections' },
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
      const searchInput = $('#globalSearch');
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
        const searchInput = $('#globalSearch');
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
      const dropdown = $('#searchDropdown');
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
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Collections.php" data-name="Record Payment">
              <div class="text-2xl">💰</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Record Payment</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Record customer payment</div>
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
      const searchInput = $('#globalSearch');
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
      const searchInput = $('#globalSearch');
      if (searchInput) {
        searchInput.value = '';
      }

      // Show toast with search info
      Toast(`Searching for "${query}" across all modules...`);

      // Here you could implement a global search across all modules
      // For now, we'll just show a message
      setTimeout(() => {
        Toast('Global search feature available via table actions Try searching for specific modules or actions.');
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
      const dropdown = $('#mobileSearchDropdown');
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
            <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Collections.php" data-name="Record Payment">
              <div class="text-3xl">💰</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Record Payment</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Record customer payment</div>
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

    /* --------- Initialize --------- */
    document.addEventListener('DOMContentLoaded', () => {
      // Start loading screen
      initLoadingScreen();

      // Set initial hash if none exists
      if(!location.hash){
        location.hash = '#Collections/collections-list';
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

    // ===== NOTIFICATION SYSTEM =====
    
    // Notification types and their configurations
    const notificationTypes = {
      system: {
        icon: '🔔',
        color: 'blue',
        title: 'System Alert',
        duration: 5000
      },
      financial: {
        icon: '📊',
        color: 'green',
        title: 'Financial Report',
        duration: 6000
      },
      security: {
        icon: '🔒',
        color: 'red',
        title: 'Security Alert',
        duration: 8000
      },
      email: {
        icon: '📧',
        color: 'purple',
        title: 'Email Notification',
        duration: 4000
      }
    };

    let notificationCount = 0;
    let notifications = [];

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

    // Toggle notification panel (centralized)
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
    }

    // Update notification badge
    function updateNotificationBadge() {
      const badge = $('#notificationBadge');
      if (notificationCount > 0) {
        badge.textContent = notificationCount > 99 ? '99+' : notificationCount;
        badge.classList.remove('hidden');
      } else {
        badge.classList.add('hidden');
      }
    }

    // Update notification list
    function updateNotificationList() {
      const list = $('#notificationList');
      if (notifications.length === 0) {
        list.innerHTML = '<div class="p-4 text-center text-gray-500 text-sm">No new notifications</div>';
        return;
      }

      list.innerHTML = notifications.map(notification => `
        <div class="p-3 border-b border-gray-100 hover:bg-gray-50 transition-colors">
          <div class="flex items-start gap-3">
            <span class="text-lg">${notification.icon}</span>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900">${notificationTypes[notification.type].title}</p>
              <p class="text-sm text-gray-600 mt-1">${notification.message}</p>
              <p class="text-xs text-gray-400 mt-1">${notification.time}</p>
            </div>
            <button onclick="removeNotification(${notification.id})" class="text-gray-400 hover:text-gray-600">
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

    // Simulate Collections-specific notifications
    function simulateCollectionsNotifications() {
      // Collection notifications (every 2 minutes)
      setInterval(() => {
        if (Math.random() < 0.25) { // 25% chance
          const collections = [
            'New collection assigned: Customer A - ₱' + Math.floor(Math.random() * 50000 + 10000).toLocaleString('en-PH') + ' overdue',
            'Collection call completed: Customer B - Payment promise for next week',
            'Payment received: ₱' + Math.floor(Math.random() * 30000 + 5000).toLocaleString('en-PH') + ' from Customer C',
            'Collection report generated: ₱' + Math.floor(Math.random() * 200000 + 100000).toLocaleString('en-PH') + ' total outstanding'
          ];
          const randomCollection = collections[Math.floor(Math.random() * collections.length)];
          addNotificationToPanel('financial', randomCollection);
        }
      }, 120000);

      // System notifications (every 3 minutes)
      setInterval(() => {
        if (Math.random() < 0.2) { // 20% chance
          const systems = [
            'Collection reminder sent: 5 customers with overdue invoices',
            'Collection team performance: 85% success rate this month',
            'New collection strategy implemented: Early payment discounts',
            'Collection software updated: Enhanced customer tracking features'
          ];
          const randomSystem = systems[Math.floor(Math.random() * systems.length)];
          addNotificationToPanel('system', randomSystem);
        }
      }, 180000);
    }

    // Close notification panel when clicking outside
    document.addEventListener('click', function(e) {
      const panel = $('#notificationPanel');
      const bell = $('#notificationBell');
      
      if (panel && !panel.contains(e.target) && !bell.contains(e.target)) {
        panel.classList.add('hidden');
      }
    });

    // Initialize notification system on page load
    document.addEventListener('DOMContentLoaded', () => {
      // Initialize notification system after a short delay to avoid conflicts
      setTimeout(() => {
        initNotificationSystem();
      }, 100);
    });
  </script>

  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script src="includes/notify-compat.js"></script>
</body>
</html>
