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
  <title>Financial - Reports</title>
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
    
    .tab-pill{ padding:.4rem .8rem; border-radius:9999px; border:1px solid var(--card-border); font-weight:700; font-size:.9rem; color:var(--ink); transition: all 0.2s; }
    .tab-pill.active{ background:var(--brand); color:#fff; border-color:var(--brand) }
    .tab-pill:hover{ background: rgba(15,28,73,.05); }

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
    
    .sidebar-transition{ transition:transform .28s ease }
    .overlay{ display:none } .overlay.active{ display:block; position:fixed; inset:0; background:rgba(0,0,0,.35); z-index:40 }

    /* Table */
    th,td{ white-space:nowrap; }
    thead tr{ background:#f8fafc; }
    /* table row hover unified in responsive.css */
    .empty-state{ border:2px dashed var(--card-border); border-radius:12px; padding:20px; text-align:center; color:#475569; }

    .toast-card{ background:#fff; border:1px solid var(--card-border); border-radius:.75rem; padding:.6rem .9rem; box-shadow:0 10px 30px rgba(0,0,0,.08) }
    
    /* Modal */
    .modal{ display:none; position:fixed; inset:0; z-index:60; }
    .modal.active{ display:flex }
    .modal-backdrop{ position:absolute; inset:0; background:rgba(0,0,0,.42) }
    .modal-panel{ position:relative; margin:auto; width:min(680px,92vw); outline: none; }
    
    /* Utilities */
    .sr-only{ position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
    
    /* Dark mode variables */
    html.dark {
      --ink: #e5e7eb;
      --muted: #9ca3af;
      --card-bg: rgba(17,24,39,.92);
      --card-border: rgba(71,85,105,.55);
    }
    
    html.dark .btn{ color:var(--ink); }
    html.dark .btn-soft{ background:var(--card-bg); border-color:var(--card-border); color:var(--ink); }
    html.dark .btn-soft:hover{ background:rgba(31,41,55,.92); }
    html.dark .tab-pill { color: var(--ink); border-color: var(--card-border); }
    
    .toast-card{ background:var(--card-bg); border:1px solid var(--card-border); border-radius:.75rem; padding:.6rem .9rem; box-shadow:0 10px 30px rgba(0,0,0,.08); color:var(--ink) }
    html.dark .toast-card{ background:var(--card-bg); border-color:var(--card-border); color:var(--ink); }
    
    html.dark body { background: #0f172a; }
    html.dark .bg-soft {
      background:
        radial-gradient(70% 70% at 0% 0%, rgba(59,130,246,.08) 0%, transparent 60%),
        radial-gradient(60% 60% at 100% 0%, rgba(59,130,246,.12) 0%, transparent 55%),
        linear-gradient(#0f172a,#0f172a);
    }
    
    html.dark .navbar {
      background: linear-gradient(135deg, rgba(15, 28, 73, 0.95) 0%, rgba(12, 23, 60, 0.95) 100%);
      border-bottom-color: rgba(255, 255, 255, 0.1);
    }
    html.dark .card { background: var(--card-bg); border-color: var(--card-border); }
    html.dark .btn-soft { background: var(--card-bg); border-color: var(--card-border); color: var(--ink); }
    html.dark .btn-soft:hover { background: rgba(51,65,85,.92); }
    html.dark .sidebar-item { color: var(--ink); }
    html.dark .sidebar-item:hover { background: rgba(51,65,85,.92); }
    html.dark .tab-pill { color: var(--ink); border-color: var(--card-border); }
    /* table header (dark mode) unified in responsive.css */
    /* table row hover (dark mode) unified in responsive.css */
         html.dark .nav-input { background: rgba(255,255,255,.15); border-color: rgba(255,255,255,.25); }
     html.dark .nav-input::placeholder { color: #cbd5e1; }
     
     /* Notification System Styles */
     #notificationPanel {
       transition: all 0.3s ease-in-out;
       transform-origin: top right;
     }
     
     #notificationPanel:not(.hidden) {
       animation: slideInDown 0.3s ease-out;
     }
     
     #notificationBadge {
       animation: pulse 2s infinite;
     }
     
     #notificationBadge.has-notifications {
       animation: badgeBounce 0.6s ease-in-out;
     }
     
     #notificationBell.has-notifications {
       animation: bellShake 0.5s ease-in-out;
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
     
     /* Notification Badge */
     #notificationBadge {
       background-color: #ef4444;
       color: white;
     }
     
     /* Notification Bell */
     #notificationBell {
       position: relative;
     }
     
     #notificationBell::after {
       content: '';
       position: absolute;
       top: 50%;
       left: 50%;
       width: 100%;
       height: 100%;
       background: rgba(255, 255, 255, 0.1);
       border-radius: 50%;
       transform: translate(-50%, -50%) scale(0);
       transition: transform 0.3s ease;
     }
     
     #notificationBell:active::after {
       transform: translate(-50%, -50%) scale(1);
     }
     
     /* Toast Animations */
     .toast-card {
       animation: slideInRight 0.3s ease-out;
     }
     
     /* Keyframe Animations */
     @keyframes slideInDown {
       from {
         opacity: 0;
         transform: translateY(-10px) scale(0.95);
       }
       to {
         opacity: 1;
         transform: translateY(0) scale(1);
       }
     }
     
     @keyframes pulse {
       0%, 100% {
         opacity: 1;
       }
       50% {
         opacity: 0.5;
       }
     }
     
     @keyframes badgeBounce {
       0%, 20%, 53%, 80%, 100% {
         transform: translate3d(0, 0, 0);
       }
       40%, 43% {
         transform: translate3d(0, -8px, 0);
       }
       70% {
         transform: translate3d(0, -4px, 0);
       }
       90% {
         transform: translate3d(0, -2px, 0);
       }
     }
     
     @keyframes bellShake {
       0%, 100% {
         transform: rotate(0deg);
       }
       25% {
         transform: rotate(5deg);
       }
       75% {
         transform: rotate(-5deg);
       }
     }
     
     @keyframes slideInRight {
       from {
         opacity: 0;
         transform: translateX(100%);
       }
       to {
         opacity: 1;
         transform: translateX(0);
       }
     }
     
     /* Additional Dark Mode Styles for Complete UI */
     html.dark .sidebar-item.active {
       background: rgba(59,130,246,.15);
       color: #60a5fa;
     }
     
     html.dark #contextBar {
       background: rgba(15,23,42,.95);
       border-color: rgba(51,65,85,.55);
     }
     
     html.dark #contextBar .text-slate-800 {
       color: #f1f5f9;
     }
     
     html.dark .tab-pill.active {
       background: #3b82f6;
       color: white;
       border-color: #3b82f6;
     }
     
     html.dark .tab-pill:hover {
       background: rgba(51,65,85,.92);
     }
     
     html.dark .card {
       background: rgba(15,23,42,.95);
       border-color: rgba(51,65,85,.55);
     }
     
     html.dark .btn-soft {
       background: rgba(15,23,42,.95);
       border-color: rgba(51,65,85,.55);
       color: #f1f5f9;
     }
     
     html.dark .btn-soft:hover {
       background: rgba(51,65,85,.92);
     }
     
     html.dark .text-slate-600 {
       color: #cbd5e1;
     }
     
     html.dark .text-slate-800 {
       color: #f1f5f9;
     }
     
     html.dark .border-slate-200 {
       border-color: rgba(51,65,85,.55);
     }
     
     html.dark .bg-white {
       background-color: rgba(15,23,42,.95);
     }
     
     html.dark .bg-white\/80 {
       background-color: rgba(15,23,42,.8);
     }
     
     /* Comprehensive Responsive Design - Mobile First */
     @media (max-width: 640px) {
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
       
       .modal-panel {
         width: calc(100vw - 2rem);
         margin: 1rem;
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
     
     @media (max-width: 768px) {
       .sidebar {
         position: fixed;
         left: 0;
         top: 3.5rem;
         width: 100%;
         height: calc(100vh - 3.5rem);
         transform: translateX(-100%);
         z-index: 50;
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
<body class="min-h-screen text-[15px] text-[var(--ink)] bg-soft">
  <a href="#contentHost" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:bg-white focus:border focus:px-3 focus:py-1 rounded">Skip to content</a>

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
        <h2 class="text-2xl font-bold text-white mb-2">Loading Reports</h2>
        <p class="text-slate-300 text-sm">Preparing your reports overview...</p>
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

  <!-- HEADER -->
  <header class="sticky top-0 z-50 border-b border-[var(--ring)] navbar backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-14 flex items-center gap-3">
      <button id="openSidebar" class="md:hidden p-2 rounded hover:bg-white/10" aria-label="Open menu">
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
        <div class="relative hidden md:block">
          <input id="globalSearch" placeholder="Search anything in your financial system…" class="nav-input text-sm w-72 outline-none" autocomplete="off"/>
          <div id="searchDropdown" class="hidden absolute top-full left-0 right-0 mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-xl z-50 max-h-96 overflow-y-auto">
            <!-- Search results will be populated here -->
          </div>
        </div>

        <!-- Mobile Search Button -->
        <button id="mobileSearchBtn" class="md:hidden p-2 rounded hover:bg-white/20 transition-all duration-300 hover:scale-105" title="Search" aria-label="Open search">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </button>

        <!-- Mobile Search Overlay -->
        <div id="mobileSearchOverlay" class="fixed inset-0 z-[60] bg-black/50 backdrop-blur-sm hidden md:hidden">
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
      <div id="clockWrap" class="hidden md:flex items-center gap-2 mr-1 select-none">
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
          <span id="notificationBadge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center hidden">0</span>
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
        <button id="profileBtn" class="p-2 rounded hover:bg-white/10 flex items-center gap-2" title="Account">
          <img src="<?php echo htmlspecialchars(!empty($user['profile_image']) ? 'uploads/' . $user['profile_image'] : 'uploads/admindefault.png'); ?>"
               alt="Profile" class="w-8 h-8 rounded-full object-cover border border-white/30">
        </button>
        <div id="profileMenu" class="hidden absolute right-0 mt-2 w-56 bg-[var(--card-bg)] rounded-lg shadow-xl border border-[var(--card-border)] overflow-hidden text-[var(--ink)]">
          <div class="px-4 py-2 text-xs text-[var(--muted)] border-b border-[var(--card-border)] md:hidden">
            <span id="liveDateMobile"></span> • <span id="liveTimeMobile" class="font-mono"></span>
          </div>
          <div class="px-4 py-2 border-b border-[var(--card-border)]">
            <div class="text-sm font-medium" style="color: var(--ink) !important;"><?php echo htmlspecialchars($user['username']); ?></div>
            <div class="text-xs text-[var(--muted)]" style="color: var(--muted) !important;"><?php echo htmlspecialchars($user['role_name']); ?></div>
          </div>
          <a href="settings.php" class="block px-4 py-2 hover:bg-[var(--card-bg)]" style="color: var(--ink) !important;">Settings</a>
          <a href="profile.php" class="block px-4 py-2 hover:bg-[var(--card-bg)]" style="color: var(--ink) !important;">Profile</a>
          <a href="logout.php" class="block px-4 py-2 hover:bg-[var(--card-bg)]" style="color: var(--ink) !important;">Logout</a>
        </div>
      </div>
    </div>
  </header>

  <!-- NAVBAR SUB-MODULE TABS -->
  <div id="contextBar" class="sticky top-14 z-40 border-b border-[var(--ring)] bg-white/80 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-12 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <span class="font-semibold text-slate-800">Reports</span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2" role="tablist" aria-label="Report submodules">
        <!-- href format: #Module/tabId -->
        <a class="tab-pill" role="tab" aria-selected="false" href="#Reports/rpt-fs">Financial Statements</a>
        <a class="tab-pill" role="tab" aria-selected="false" href="#Reports/rpt-custom">Custom Reports</a>
        <a class="tab-pill" role="tab" aria-selected="false" href="#Reports/rpt-schedule">Schedules</a>
        <a class="tab-pill" role="tab" aria-selected="false" href="#Reports/rpt-budget">Budget & KPIs</a>
        <a class="tab-pill" role="tab" aria-selected="false" href="#Reports/rpt-guidance">Integration Guidance</a>

      </nav>
    </div>
  </div>

  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row gap-6 py-6">
      <div id="overlay" class="overlay" aria-hidden="true"></div>

      <!-- Sidebar -->
      <aside id="sidebar" class="fixed lg:static left-0 top-14 lg:top-auto w-64 lg:w-60 h-[calc(100vh-56px)] lg:h-auto bg-white dark:bg-gray-800 border-r border-[var(--card-border)] sidebar-transition -translate-x-full lg:translate-x-0 z-0 overflow-y-auto lg:flex-shrink-0" aria-label="Sidebar">
      <nav id="sidebarNav" class="p-3 space-y-1">
        <div class="text-[11px] uppercase tracking-widest px-2 pt-2 pb-1" style="color: var(--muted)">Navigation</div>

        <a class="sidebar-item" href="index.php"><span>Dashboard</span></a>
        <a class="sidebar-item" href="General Ledger.php"><span>General Ledger</span></a>
        <a class="sidebar-item" href="Accounts Receivable.php"><span>Accounts Receivable</span></a>
        <a class="sidebar-item" href="Collections.php"><span>Collections</span></a>
        <a class="sidebar-item" href="Accounts Payable.php"><span>Accounts Payable</span></a>
        <a class="sidebar-item" href="Disbursement.php"><span>Disbursement</span></a>
        <a class="sidebar-item" href="Budget Management.php"><span>Budget Management</span></a>
        <a class="sidebar-item active" href="Reports.php"><span>Reports</span></a>

        </nav>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 space-y-6 overflow-y-auto min-h-[calc(100vh-8rem)] lg:pr-2">
      <section id="contentHost" class="space-y-6" tabindex="-1">
         <!-- Main Content Header -->
         <div class="mb-6">
           <div class="flex flex-col md:flex-row md:items-center justify-between mb-4 gap-4">
             <div>
               <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">FINANCIAL SYSTEM</div>
               <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Reports</h2>
             </div>
           </div>
         </div>
      </section>
      </main>
    </div>
  </div>

  <!-- MODAL ROOT (REUSABLE) -->
  <div id="modalRoot" class="modal" aria-hidden="true">
    <div class="modal-backdrop" data-close></div>
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <div class="card p-0 overflow-hidden">
        <div class="px-5 py-3 flex items-center justify-between border-b border-[var(--ring)]">
          <h3 id="modalTitle" class="font-bold">Modal</h3>
          <button class="px-2 py-1 rounded hover:bg-orange-50" data-close aria-label="Close">&times;</button>
        </div>
        <div id="modalBody" class="p-5 text-sm"></div>
        <div class="px-5 py-3 border-t border-[var(--ring)] flex items-center end gap-2">
          <button class="btn btn-soft" data-close>Close</button>
          <button id="modalPrimary" class="btn btn-brand">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL TEMPLATES -->
  <template id="tpl-generate">
    <form id="formGenerate" class="grid grid-cols-1 md:grid-cols-2 gap-3">
      <label class="text-sm">Report Type
        <select class="w-full mt-1 border rounded px-2 py-1">
          <option>Income Statement</option>
          <option>Balance Sheet</option>
          <option>Cash Flow</option>
          <option>Trial Balance</option>
        </select>
      </label>
      <label class="text-sm">Period
        <input required type="month" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm">Format
        <select class="w-full mt-1 border rounded px-2 py-1">
          <option>PDF</option>
          <option>Excel</option>
          <option>CSV</option>
        </select>
      </label>
      <label class="text-sm md:col-span-2">Notes
        <input placeholder="Optional" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
    </form>
  </template>

  <template id="tpl-share">
    <form id="formShare" class="grid gap-3">
      <label class="text-sm">Recipients
        <input required type="email" multiple placeholder="email@company.com" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm">Message
        <textarea rows="3" class="w-full mt-1 border rounded px-2 py-1" placeholder="Optional message"></textarea>
      </label>
    </form>
  </template>

  <template id="tpl-schedule">
    <form id="formSchedule" class="grid grid-cols-1 md:grid-cols-2 gap-3">
      <label class="text-sm">Report
        <select class="w-full mt-1 border rounded px-2 py-1">
          <option>Income Statement</option>
          <option>Balance Sheet</option>
          <option>Cash Flow</option>
        </select>
      </label>
      <label class="text-sm">Frequency
        <select class="w-full mt-1 border rounded px-2 py-1">
          <option>Daily</option>
          <option selected>Monthly</option>
          <option>Quarterly</option>
        </select>
      </label>
      <label class="text-sm">Start Date
        <input type="date" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm">Send To
        <input placeholder="email@company.com" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
    </form>
  </template>

  <script>
  "use strict";
  // Helpers
  const $=(s,r=document)=>r.querySelector(s);
  const $$=(s,r=document)=>Array.from(r.querySelectorAll(s));

  /* ===== Loader ===== */
  const Loader=(()=>{const el=$('#globalLoader');let on=false,t0=0;const MIN=350;
    function show(){ if(on) return; on=true; t0=performance.now(); el.classList.remove('hidden'); el.classList.add('flex'); }
    function hide(){ if(!on) return; const d=Math.max(0,MIN-(performance.now()-t0)); setTimeout(()=>{ el.classList.add('hidden'); el.classList.remove('flex'); on=false; }, d); }
    async function wrap(job){ show(); try{ return typeof job==='function'?await job():await job; } finally{ hide(); } }
    return {show,hide,wrap};
  })();

  /* ===== Toast ===== */
  function toast(msg,type='info'){
    const t=$('#toast');
    const color = type==='error' ? 'text-red-700 border-red-200 bg-red-50'
                : type==='success' ? 'text-green-700 border-green-200 bg-green-50'
                : 'text-slate-700';
    t.innerHTML = `<div class="toast-card ${color}">${msg}</div>`;
    t.classList.remove('hidden');
    clearTimeout(t._timer);
    t._timer = setTimeout(()=>t.classList.add('hidden'), 1800);
  }

  /* ===== Modal (focus trap + ESC) ===== */
  const modalRoot = $('#modalRoot'), mBody = $('#modalBody'), mTitle = $('#modalTitle'), mPrimary = $('#modalPrimary');
  let modalOkHandler = null, lastFocus = null;

  function focusables(root){
    return $$('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])', root)
      .filter(el=>!el.hasAttribute('disabled') && !el.getAttribute('aria-hidden'));
  }

  function openModal({title, bodyHTML, primaryText='Save', onPrimary=null}){
    lastFocus = document.activeElement;
    mTitle.textContent = title || 'Modal';
    mBody.innerHTML = bodyHTML || '';
    mPrimary.textContent = primaryText;
    modalOkHandler = onPrimary;
    modalRoot.classList.add('active');
    modalRoot.setAttribute('aria-hidden','false');
    document.body.style.overflow = 'hidden';
    const f = focusables(modalRoot)[0]; if(f) f.focus();
  }
  function closeModal(){
    modalRoot.classList.remove('active');
    modalRoot.setAttribute('aria-hidden','true');
    modalOkHandler=null;
    document.body.style.overflow = '';
    if(lastFocus) lastFocus.focus();
  }
  modalRoot.addEventListener('click', (e)=>{ if(e.target===modalRoot || e.target.hasAttribute('data-close')) closeModal(); });
  document.addEventListener('keydown', (e)=>{
    if(!modalRoot.classList.contains('active')) return;
    if(e.key==='Escape'){ e.preventDefault(); closeModal(); }
    if(e.key==='Tab'){
      const fs = focusables(modalRoot);
      if(fs.length===0) return;
      const first=fs[0], last=fs[fs.length-1];
      if(e.shiftKey && document.activeElement===first){ e.preventDefault(); last.focus(); }
      else if(!e.shiftKey && document.activeElement===last){ e.preventDefault(); first.focus(); }
    }
  });
  mPrimary.addEventListener('click', async ()=>{
    if(typeof modalOkHandler==='function'){
      try{ await Loader.wrap(modalOkHandler); toast('Saved','success'); }
      catch(err){ console.error(err); toast('Action failed','error'); return; }
    }
    closeModal();
  });

  // Buttons that open modals
  document.addEventListener('click', (e)=>{
    const btn = e.target.closest('[data-open]');
    if(!btn) return;
    e.preventDefault();
    const key = btn.getAttribute('data-open');
    if(key==='generate'){
      openModal({ title:'Generate Report', bodyHTML: $('#tpl-generate').innerHTML, primaryText:'Generate',
        onPrimary: async ()=> new Promise(r=>setTimeout(r,500))
      });
    }else if(key==='share'){
      openModal({ title:'Share Report', bodyHTML: $('#tpl-share').innerHTML, primaryText:'Send',
        onPrimary: async ()=> new Promise(r=>setTimeout(r,500))
      });
    }else if(key==='schedule'){
      openModal({ title:'Schedule Report', bodyHTML: $('#tpl-schedule').innerHTML, primaryText:'Schedule',
        onPrimary: async ()=> new Promise(r=>setTimeout(r,600))
      });
    }
  });

  /* ===== Header interactions ===== */
  const overlay=$('#overlay'), sidebar=$('#sidebar');
  $('#openSidebar')?.addEventListener('click', ()=>{ sidebar.classList.remove('-translate-x-full'); overlay.classList.add('active'); });
  overlay?.addEventListener('click', ()=>{ sidebar.classList.add('-translate-x-full'); overlay.classList.remove('active'); });
  const pBtn=$('#profileBtn'), pMenu=$('#profileMenu');
  pBtn?.addEventListener('click', ()=>{ const open = pMenu.classList.toggle('hidden'); pBtn.setAttribute('aria-expanded', String(!open)); });
  document.addEventListener('click', (e)=>{ if(pBtn && pMenu && !pBtn.contains(e.target) && !pMenu.contains(e.target)) { pMenu.classList.add('hidden'); pBtn.setAttribute('aria-expanded','false'); } });

  /* ===== Live clock ===== */
  (function(){
    const t=$('#liveTime'), d=$('#liveDate'), tm=$('#liveTimeMobile'), dm=$('#liveDateMobile'); let is24=localStorage.getItem('fmt24')==='1';
    const fD=n=>new Intl.DateTimeFormat(undefined,{year:'numeric',month:'short',day:'2-digit',weekday:'short'}).format(n);
    const fT=n=>new Intl.DateTimeFormat(undefined,{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:!is24}).format(n);
    function tick(){const n=new Date(); if(d) d.textContent=fD(n); if(t) t.textContent=fT(n); if(dm) dm.textContent=fD(n); if(tm) tm.textContent=fT(n);}
    t?.addEventListener('click',()=>{is24=!is24; localStorage.setItem('fmt24',is24?'1':'0'); tick();});
    tick(); setInterval(tick,1000); $('#clockWrap')?.classList.remove('hidden');
  })();

  /* ===== Tabs + view (Reports) ===== */
  const MOD_NAME = 'Reports';
  const RPT_TABS = [
    { id:'rpt-fs',       label:'Financial Statements' },
    { id:'rpt-custom',   label:'Custom Reports' },
    { id:'rpt-schedule', label:'Schedules' },
    { id:'rpt-budget',   label:'Budget & KPIs' },
    { id:'rpt-guidance', label:'Integration Guidance' },
  ];

  function decodeHash(){
    const def = `#${encodeURIComponent(MOD_NAME)}/rpt-fs`;
    const h=(location.hash||def).slice(1);
    const [mod, tab]=h.split('/');
    return { module: decodeURIComponent(mod||MOD_NAME), tab: decodeURIComponent(tab||'rpt-fs') };
  }

  function markActiveTab(tabId){
    $$('#contextTabs .tab-pill').forEach(a=>{
      const active = a.getAttribute('href') === `#${encodeURIComponent(MOD_NAME)}/${tabId}`;
      a.classList.toggle('active', active);
      a.setAttribute('aria-selected', String(active));
      if(active) a.focus({preventScroll:true});
    });
  }

  // Keyboard nav for tabs
  $('#contextTabs')?.addEventListener('keydown', (e)=>{
    if(e.key!=='ArrowRight' && e.key!=='ArrowLeft') return;
    const tabs = $$('#contextTabs .tab-pill');
    const i = tabs.findIndex(t => t.classList.contains('active'));
    let j = i;
    if(e.key==='ArrowRight') j = (i+1) % tabs.length;
    if(e.key==='ArrowLeft')  j = (i-1+tabs.length) % tabs.length;
    tabs[j].click();
    e.preventDefault();
  });

  async function renderView(tabId){
    const tab = RPT_TABS.find(t=>t.id===tabId) || RPT_TABS[0];
    const host = $('#contentHost');

    // Show loading state
    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
          </div>
          <div class="btn-group flex flex-col sm:flex-row gap-3">
            <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="generateReport('${tabId}')">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
              Generate Report
            </button>
            <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportReport('${tabId}')">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Export
            </button>
          </div>
        </div>
        <div class="mt-4 flex items-center justify-center py-12">
          <div class="text-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-[var(--brand)] mx-auto mb-4"></div>
            <p class="text-[var(--muted)]">Loading ${tab.label}...</p>
          </div>
        </div>
      </section>
    `;

    try {
      let reportData = null;

      switch(tabId) {
        case 'rpt-fs':
          reportData = await fetchFinancialStatements();
          renderFinancialStatements(reportData, tab);
          break;
        case 'rpt-custom':
          reportData = await fetchCustomReports();
          renderCustomReports(reportData, tab);
          break;
        case 'rpt-schedule':
          reportData = await fetchScheduledReports();
          await renderScheduledReports(reportData, tab);
          break;
        case 'rpt-budget':
          reportData = await fetchBudgetKpis();
          renderBudgetKpis(reportData, tab);
          break;
        case 'rpt-guidance':
          renderReportsGuidance(tab);
          break;
      }

    } catch (error) {
      console.error('Error loading reports:', error);
      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
              <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="generateReport('${tabId}')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Generate Report
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportReport('${tabId}')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export
              </button>
            </div>
          </div>
          <div class="mt-4 text-center py-12">
            <div class="text-red-500 mb-4">⚠️ Error loading reports</div>
            <p class="text-[var(--muted)] text-sm">Please try refreshing the page</p>
            <button class="btn btn-brand mt-4" onclick="handleHashChange()">Retry</button>
          </div>
        </section>
      `;
    }
  }

  function renderFinancialStatements(data, tab) {
    const host = $('#contentHost');

    const reports = [
      { name: 'Income Statement', type: 'profit_loss', period: 'Current Month', status: 'Ready' },
      { name: 'Balance Sheet', type: 'balance_sheet', period: 'Current Month', status: 'Ready' },
      { name: 'Cash Flow Statement', type: 'cash_flow', period: 'Current Month', status: 'Ready' },
      { name: 'Trial Balance', type: 'trial_balance', period: 'Current Month', status: 'Ready' }
    ];

    const tableRows = reports.map(report => `
      <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-white dark:hover:bg-white-700 transition-colors">
        <td class="p-4 font-medium" style="color: var(--ink)">${report.name}</td>
        <td class="p-4" style="color: var(--muted)">${report.period}</td>
        <td class="p-4 text-right font-bold text-lg">
          <span class="text-green-600">${report.status}</span>
        </td>
        <td class="p-4 text-center">
          <div class="flex items-center justify-center gap-2">
            <button onclick="viewReport('${report.type}')" class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50">View</button>
            <button onclick="downloadReport('${report.type}')" class="text-green-600 hover:text-green-800 text-sm font-medium px-2 py-1 rounded hover:bg-green-50">Download</button>
            <button onclick="shareReport('${report.type}')" class="text-purple-600 hover:text-purple-800 text-sm font-medium px-2 py-1 rounded hover:bg-purple-50">Share</button>
          </div>
        </td>
      </tr>
    `).join('');

    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
          </div>
          <div class="btn-group flex flex-col sm:flex-row gap-3">
            <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="generateReport('rpt-fs')">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
              Generate All
            </button>
            <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportReport('rpt-fs')">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Export All
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Report</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Period</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Status</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${tableRows}
            </tbody>
          </table>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Reports</div>
            <div class="text-xl md:text-2xl font-bold text-blue-600 mb-2">${reports.length}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Financial Statements</div>
          </div>
          <div class="card p-4">
            <div class="text-sm uppercase tracking-wider font-semibold mb-3" style="color: var(--muted)">Quick Actions</div>
            <div class="space-y-2">
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="generateReport('profit_loss')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Income Statement
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="generateReport('balance_sheet')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Balance Sheet
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="generateReport('cash_flow')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Cash Flow
              </button>
            </div>
          </div>
        </div>
      </section>
    `;
  }

  function renderCustomReports(data, tab) {
    const host = $('#contentHost');

    const reports = [
      { name: 'AR Aging Report', description: 'Accounts receivable aging analysis', lastRun: '2 days ago', status: 'Ready' },
      { name: 'AP Aging Report', description: 'Accounts payable aging analysis', lastRun: '1 day ago', status: 'Ready' },
      { name: 'Collections Summary', description: 'Collection performance and status overview', lastRun: '1 day ago', status: 'Ready' },
      { name: 'Collection Aging', description: 'Aging analysis for outstanding collections', lastRun: '1 day ago', status: 'Ready' },
      { name: 'Collection Activity Report', description: 'Detailed log of collection actions and follow-ups', lastRun: '2 days ago', status: 'Ready' },
      { name: 'Collection Effectiveness', description: 'Performance metrics and recovery rates', lastRun: '3 days ago', status: 'Ready' },
      { name: 'Vendor Summary', description: 'Vendor payment history and outstanding', lastRun: '3 days ago', status: 'Ready' },
      { name: 'Cash Position', description: 'Current cash position and forecast', lastRun: '1 day ago', status: 'Ready' }
    ];

    const tableRows = reports.map(report => `
      <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-white dark:hover:bg-white-700 transition-colors">
        <td class="p-4 font-medium" style="color: var(--ink)">${report.name}</td>
        <td class="p-4" style="color: var(--muted)">${report.description}</td>
        <td class="p-4 text-right font-bold text-lg">
          <span class="text-blue-600">${report.lastRun}</span>
        </td>
        <td class="p-4 text-center">
          <div class="flex items-center justify-center gap-2">
            <button onclick="runCustomReport('${report.name}')" class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50">Run</button>
            <button onclick="editCustomReport('${report.name}')" class="text-green-600 hover:text-green-800 text-sm font-medium px-2 py-1 rounded hover:bg-green-50">Edit</button>
            <button onclick="deleteCustomReport('${report.name}')" class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50">Delete</button>
          </div>
        </td>
      </tr>
    `).join('');

    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
          </div>
          <div class="btn-group flex flex-col sm:flex-row gap-3">
            <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="createCustomReport()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Create Report
            </button>
            <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportReport('rpt-custom')">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Export
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Name</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Description</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Last Run</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${tableRows}
            </tbody>
          </table>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Reports</div>
            <div class="text-xl md:text-2xl font-bold text-purple-600 mb-2">${reports.length}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Custom Reports</div>
          </div>
          <div class="card p-4">
            <div class="text-sm uppercase tracking-wider font-semibold mb-3" style="color: var(--muted)">Popular Templates</div>
            <div class="space-y-2">
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="createFromTemplate('aging')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                AR/AP Aging
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="createFromTemplate('collections')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Collection Reports
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="createFromTemplate('budget')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Budget vs Actual
              </button>
            </div>
          </div>
        </div>
      </section>
    `;
  }

  async function renderScheduledReports(data, tab) {
    const host = $('#contentHost');
    const schedules = await loadSchedules();

    const tableRows = schedules.map(schedule => `
      <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-white dark:hover:bg-white-700 transition-colors">
        <td class="p-4 font-medium" style="color: var(--ink)">${schedule.report}</td>
        <td class="p-4" style="color: var(--muted)">${schedule.frequency}</td>
        <td class="p-4 text-right font-bold text-lg">
          <span class="text-orange-600">${schedule.next_run || schedule.nextRun || 'N/A'}</span>
        </td>
        <td class="p-4" style="color: var(--muted)">${schedule.recipients}</td>
        <td class="p-4 text-center">
          <div class="flex items-center justify-center gap-2">
            <button onclick="editSchedule('${schedule.id}')" class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50">Edit</button>
            <button onclick="deleteSchedule('${schedule.id}')" class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50">Delete</button>
          </div>
        </td>
      </tr>
    `).join('');

    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
          </div>
          <div class="btn-group flex flex-col sm:flex-row gap-3">
            <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="createSchedule()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              New Schedule
            </button>
            <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportReport('rpt-schedule')">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Export
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Report</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Frequency</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Next Run</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Recipients</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${tableRows}
            </tbody>
          </table>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Schedules</div>
            <div class="text-xl md:text-2xl font-bold text-orange-600 mb-2">${schedules.length}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Active Schedules</div>
          </div>
          <div class="card p-4">
            <div class="text-sm uppercase tracking-wider font-semibold mb-3" style="color: var(--muted)">Schedule Types</div>
            <div class="space-y-2">
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="createScheduleType('daily')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Daily Reports
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="createScheduleType('weekly')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Weekly Reports
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="createScheduleType('monthly')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Monthly Reports
              </button>
            </div>
          </div>
        </div>
      </section>
    `;
  }

  async function route(){
    const {module, tab} = decodeHash();
    if(module !== MOD_NAME){ location.hash = `#${encodeURIComponent(MOD_NAME)}/rpt-fs`; return; }
    localStorage.setItem('reports_active_tab', tab);
    await Loader.wrap(new Promise(r=>setTimeout(r,180)));
    markActiveTab(tab);
    renderView(tab);
    $('#contentHost')?.focus({preventScroll:true});
  }

  // Tab keyboard click support and hash router
  window.addEventListener('hashchange', route);
  window.addEventListener('DOMContentLoaded', ()=>{
    if(!location.hash){
      const last = localStorage.getItem('reports_active_tab') || 'rpt-fs';
      location.hash = `#${encodeURIComponent(MOD_NAME)}/${last}`;
    }
    route();
  });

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

    // Initialize on load
    initDarkModeOnLoad();
  }

  // ===== API FUNCTIONS =====

  // Fetch financial statements
  async function fetchFinancialStatements() {
    try {
      const response = await fetch('api/v1/reports?type=summary');
      const data = await response.json();
      if (data.status === 'success') {
        return data.data;
      } else {
        throw new Error(data.message || 'Failed to fetch financial statements');
      }
    } catch (error) {
      console.error('Error fetching financial statements:', error);
      throw error;
    }
  }

  // Fetch custom reports
  async function fetchCustomReports() {
    try {
      const response = await fetch('api/v1/reports?type=custom_reports');
      const data = await response.json();
      if (data.status === 'success') {
        return data.data;
      } else {
        throw new Error(data.message || 'Failed to fetch custom reports');
      }
    } catch (error) {
      console.error('Error fetching custom reports:', error);
      throw error;
    }
  }

  // Fetch scheduled reports
  async function fetchScheduledReports() {
    try {
      const response = await fetch('api/v1/reports?type=scheduled_reports');
      const data = await response.json();
      if (data.status === 'success') {
        return data.data;
      } else {
        throw new Error(data.message || 'Failed to fetch scheduled reports');
      }
    } catch (error) {
      console.error('Error fetching scheduled reports:', error);
      throw error;
    }
  }

  // ===== UTILITY FUNCTIONS =====

  // Format currency
  function formatCurrency(amount) {
    return new Intl.NumberFormat('en-PH', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    }).format(amount);
  }

  // Fetch budget & KPI summary
  async function fetchBudgetKpis(){
    try{
      const res = await fetch('api/v1/reports?type=budget-variance');
      const data = await res.json();
      if(data.status==='success') return data.data;
      throw new Error(data.message||'Failed to load budget KPIs');
    }catch(e){ console.error(e); return []; }
  }

  // Format date
  function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-PH', {
      year: 'numeric',
      month: 'short',
      day: 'numeric'
    });
  }

  // Convert data to CSV format
  function convertToCSV(data, reportType) {
    let csv = '';

    switch(reportType) {
      case 'profit_loss':
        csv = 'Period,Revenue,Expenses,Net Income\n';
        if (data.revenue && data.revenue.monthly_breakdown) {
          data.revenue.monthly_breakdown.forEach(item => {
            csv += `${item.month},${item.revenue},0,0\n`;
          });
        }
        if (data.expenses && data.expenses.monthly_breakdown) {
          data.expenses.monthly_breakdown.forEach(item => {
            csv += `${item.month},0,${item.expense},0\n`;
          });
        }
        csv += `Total,,${data.expenses ? data.expenses.total : 0},${data.net_income || 0}\n`;
        break;

      case 'balance_sheet':
        csv = 'Category,Amount\n';
        csv += `Cash,${data.assets ? data.assets.current_assets.cash : 0}\n`;
        csv += `Accounts Receivable,${data.assets ? data.assets.current_assets.accounts_receivable : 0}\n`;
        csv += `Accounts Payable,${data.liabilities ? data.liabilities.current_liabilities.accounts_payable : 0}\n`;
        csv += `Retained Earnings,${data.equity ? data.equity.retained_earnings : 0}\n`;
        break;

      case 'cash_flow':
        csv = 'Category,Amount\n';
        csv += `Cash Inflows,${data.operating_activities ? data.operating_activities.cash_inflows : 0}\n`;
        csv += `Cash Outflows,${data.operating_activities ? data.operating_activities.cash_outflows : 0}\n`;
        csv += `Net Cash Flow,${data.net_cash_flow || 0}\n`;
        break;

      case 'aging':
        csv = 'Reference Number,Reference Date,Due Date,Balance Due,Vendor Name,Days Overdue\n';
        if (data.aging_details) {
          data.aging_details.forEach(item => {
            csv += `"${item.reference_number}","${item.reference_date}","${item.due_date}",${item.balance_due},"${item.vendor_name}",${item.days_overdue}\n`;
          });
        }
        break;

      case 'vendor_summary':
        csv = 'Vendor,Total Bills,Total Billed,Total Paid,Outstanding Balance,Avg Payment Terms\n';
        if (data.vendor_summary) {
          data.vendor_summary.forEach(item => {
            csv += `"${item.company_name}",${item.total_bills},${item.total_billed},${item.total_paid},${item.outstanding_balance},${item.avg_payment_terms}\n`;
          });
        }
        break;

      default:
        // Summary report
        csv = 'Category,Amount\n';
        csv += `Total Revenue,${data.summary ? data.summary.total_revenue : 0}\n`;
        csv += `Total Expenses,${data.summary ? data.summary.total_expenses : 0}\n`;
        csv += `Net Income,${data.summary ? data.summary.net_income : 0}\n`;
        csv += `Accounts Receivable,${data.summary ? data.summary.accounts_receivable : 0}\n`;
        csv += `Accounts Payable,${data.summary ? data.summary.accounts_payable : 0}\n`;
        csv += `Cash Balance,${data.summary ? data.summary.cash_balance : 0}\n`;
    }

    return csv;
  }

  // ===== ACTION FUNCTIONS =====

  // Generate report (opens modal with date range and type)
  function generateReport(reportTab) {
    const typeOptions = (reportTab === 'rpt-fs')
      ? [{v:'profit_loss',t:'Profit & Loss'}, {v:'balance_sheet',t:'Balance Sheet'}, {v:'cash_flow',t:'Cash Flow'}]
      : (reportTab === 'rpt-custom')
        ? [{v:'aging',t:'AP Aging'}, {v:'vendor_summary',t:'Vendor Summary'}]
        : [{v:'summary',t:'Summary'}];

    const formId = 'frmGenRpt';
    const bodyHTML = `
      <form id="${formId}" class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <label class="text-sm">Report Type
          <select name="type" class="w-full mt-1 border rounded px-2 py-1">
            ${typeOptions.map(o=>`<option value="${o.v}">${o.t}</option>`).join('')}
          </select>
        </label>
        <label class="text-sm">Start Date
          <input name="start_date" type="date" class="w-full mt-1 border rounded px-2 py-1" required>
        </label>
        <label class="text-sm">End Date
          <input name="end_date" type="date" class="w-full mt-1 border rounded px-2 py-1" required>
        </label>
        <label class="text-sm md:col-span-2">Notes
          <input name="notes" placeholder="Optional" class="w-full mt-1 border rounded px-2 py-1"/>
        </label>
      </form>`;

    openModal({
      title: 'Generate Report',
      bodyHTML,
      primaryText: 'Generate',
      onPrimary: async ()=>{
        const f = document.getElementById(formId);
        const fd = new FormData(f);
        const type = fd.get('type');
        const start = fd.get('start_date');
        const end = fd.get('end_date');
        const url = `api/v1/reports?type=${encodeURIComponent(type)}&start_date=${encodeURIComponent(start)}&end_date=${encodeURIComponent(end)}`;
        const res = await fetch(url, { credentials:'include' });
        const data = await res.json();
        if(!(res.ok) || data.status!=='success') throw new Error(data.message||'Failed to generate report');
        // Render a quick preview below the form
        const preview = document.createElement('div');
        preview.className = 'mt-3 p-3 bg-slate-50 rounded border border-slate-200 text-sm overflow-x-auto';
        preview.innerHTML = `<div class="font-semibold mb-2">Preview (${type})</div><pre class="whitespace-pre-wrap">${escapeHtml(JSON.stringify(data.data,null,2))}</pre>`;
        f.parentElement.appendChild(preview);
      }
    });

    // Prefill date inputs after modal is rendered
    setTimeout(()=>{
      const f = document.getElementById(formId);
      if(!f) return;
      const start = f.querySelector('input[name="start_date"]');
      const end = f.querySelector('input[name="end_date"]');
      const d = new Date();
      const pad = n=>String(n).padStart(2,'0');
      const today = `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
      const first = new Date(d.getFullYear(), d.getMonth(), 1);
      const firstStr = `${first.getFullYear()}-${pad(first.getMonth()+1)}-${pad(first.getDate())}`;
      if(start) start.value = firstStr;
      if(end) end.value = today;
    },0);
  }

  // View report (quick preview using current month)
  async function viewReport(reportType) {
    try{
      const start = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().slice(0,10);
      const end = new Date().toISOString().slice(0,10);
      const res = await fetch(`api/v1/reports?type=${encodeURIComponent(reportType)}&start_date=${encodeURIComponent(start)}&end_date=${encodeURIComponent(end)}`, { credentials:'include' });
      const data = await res.json();
      if(!(res.ok) || data.status!=='success') throw new Error(data.message||'Failed to fetch report');
      openModal({
        title: `Report Preview — ${reportType}`,
        bodyHTML: `<div class="text-sm overflow-x-auto"><pre class="whitespace-pre-wrap">${escapeHtml(JSON.stringify(data.data,null,2))}</pre></div>`,
        primaryText: 'Download CSV',
        onPrimary: ()=>downloadReport(reportType)
      });
    }catch(e){ console.error(e); toast('Failed to load report','error'); }
  }

  // Download report
  async function downloadReport(reportType) {
    try {
      toast(`Preparing ${reportType} report for download...`);

      // Fetch report data
      let reportData;
      let filename;

      switch(reportType) {
        case 'profit_loss':
          reportData = await fetchFinancialStatements();
          filename = 'profit_loss_report.csv';
          break;
        case 'balance_sheet':
          reportData = await fetchFinancialStatements();
          filename = 'balance_sheet_report.csv';
          break;
        case 'cash_flow':
          reportData = await fetchFinancialStatements();
          filename = 'cash_flow_report.csv';
          break;
        case 'aging':
          reportData = await fetchFinancialStatements();
          filename = 'aging_report.csv';
          break;
        case 'vendor_summary':
          reportData = await fetchFinancialStatements();
          filename = 'vendor_summary_report.csv';
          break;
        default:
          reportData = await fetchFinancialStatements();
          filename = 'financial_report.csv';
      }

      // Convert data to CSV format
      const csvContent = convertToCSV(reportData, reportType);

      // Create and trigger download
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');

      if (link.download !== undefined) {
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
      }

      toast(`✅ ${reportType} report downloaded successfully!`, 'success');

    } catch (error) {
      console.error('Error downloading report:', error);
      toast('❌ Failed to download report. Please try again.', 'error');
    }
  }

  // Share report
  function shareReport(reportType) {
    const formId='frmShareRpt';
    const bodyHTML = `
      <form id="${formId}" class="grid gap-3">
        <label class="text-sm">Recipients (comma-separated)
          <input name="recipients" required placeholder="email@company.com, team@company.com" class="w-full mt-1 border rounded px-2 py-1"/>
        </label>
        <label class="text-sm">Message
          <textarea name="message" rows="3" class="w-full mt-1 border rounded px-2 py-1" placeholder="Optional message"></textarea>
        </label>
      </form>`;
    openModal({
      title: `Share Report — ${reportType}`,
      bodyHTML,
      primaryText: 'Send',
      onPrimary: async ()=>{
        const f=document.getElementById(formId); const fd=new FormData(f);
        const recipients = fd.get('recipients'); if(!recipients) throw new Error('Recipients required');
        const message = fd.get('message')||'';
        const r = await fetch('api/v1/share', { method:'POST', credentials:'include', headers:{'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify({ type: reportType, recipients, message }) });
        const j = await r.json(); if(!(r.ok) || j.status!=='success') throw new Error(j.message||'Failed to share');
        toast(j.message||'Report shared','success');
      }
    });
  }

  // Export report (CSV)
  function exportReport(reportType) {
    // Map tabs to a default report
    const type = (reportType==='rpt-fs') ? 'profit_loss' : (reportType==='rpt-custom' ? 'vendor_summary' : 'summary');
    downloadReport(type);
  }

  // Escape HTML for safe preview
  function escapeHtml(s){ return String(s).replace(/[&<>"']/g, m=>({"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;"}[m])); }

  // Run custom report
  function runCustomReport(reportId) {
    toast(`Running custom report...`);
    
    fetch(`/api/v1/custom-reports/execute?id=${reportId}`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        displayCustomReportResults(data.data, data.metadata);
        toast('Custom report executed successfully');
      } else {
        toast(`Error: ${data.message}`, 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      toast('Failed to execute custom report', 'error');
    });
  }

  // Edit custom report
  function editCustomReport(reportId) {
    toast(`Editing custom report...`);
    
    // Fetch report details
    fetch(`/api/v1/custom-reports?id=${reportId}`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success && data.data.length > 0) {
        const report = data.data[0];
        openCustomReportEditor(report);
      } else {
        toast('Report not found', 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      toast('Failed to load report details', 'error');
    });
  }

  // Delete custom report
  function deleteCustomReport(reportId) {
    if (!confirm(`Are you sure you want to delete this custom report?`)) {
      return;
    }
    toast(`Deleting custom report...`);
    
    fetch(`/api/v1/custom-reports?id=${reportId}`, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        toast('Custom report deleted successfully');
        loadCustomReports(); // Refresh the list
      } else {
        toast(`Error: ${data.message}`, 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      toast('Failed to delete custom report', 'error');
    });
  }

  // Create custom report
  function createCustomReport() {
    toast('Opening custom report builder...');
    openCustomReportEditor();
  }
  
  // Open custom report editor modal
  function openCustomReportEditor(report = null) {
    const modal = document.getElementById('customReportModal');
    if (!modal) {
      createCustomReportModal();
    }
    
    if (report) {
      // Edit mode
      document.getElementById('reportName').value = report.name;
      document.getElementById('reportDescription').value = report.description;
      document.getElementById('reportQuery').value = report.query;
      document.getElementById('reportId').value = report.id;
      document.querySelector('#customReportModal .modal-title').textContent = 'Edit Custom Report';
    } else {
      // Create mode
      document.getElementById('reportName').value = '';
      document.getElementById('reportDescription').value = '';
      document.getElementById('reportQuery').value = '';
      document.getElementById('reportId').value = '';
      document.querySelector('#customReportModal .modal-title').textContent = 'Create Custom Report';
    }
    
    modal.classList.remove('hidden');
  }
  
  // Create custom report modal
  function createCustomReportModal() {
    const modalHTML = `
      <div id="customReportModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
          <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b">
              <h3 class="text-lg font-semibold text-gray-900 modal-title">Create Custom Report</h3>
              <button onclick="closeCustomReportModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
            <div class="p-6">
              <form id="customReportForm">
                <input type="hidden" id="reportId" name="id">
                <div class="mb-4">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Report Name</label>
                  <input type="text" id="reportName" name="name" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                  <textarea id="reportDescription" name="description" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="mb-4">
                  <label class="block text-sm font-medium text-gray-700 mb-2">SQL Query</label>
                  <textarea id="reportQuery" name="query" rows="8" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono text-sm"
                            placeholder="SELECT * FROM table_name WHERE condition = ?"></textarea>
                  <p class="text-xs text-gray-500 mt-1">Only SELECT queries are allowed. Use ? for parameters.</p>
                </div>
                <div class="flex justify-end space-x-3">
                  <button type="button" onclick="closeCustomReportModal()" 
                          class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                    Cancel
                  </button>
                  <button type="submit" 
                          class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                    Save Report
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Add form submit handler
    document.getElementById('customReportForm').addEventListener('submit', handleCustomReportSubmit);
  }
  
  // Handle custom report form submission
  function handleCustomReportSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const reportData = {
      name: formData.get('name'),
      description: formData.get('description'),
      query: formData.get('query'),
      parameters: []
    };
    
    const reportId = formData.get('id');
    const isEdit = reportId && reportId !== '';
    
    const url = isEdit ? `/api/v1/custom-reports?id=${reportId}` : '/api/v1/custom-reports';
    const method = isEdit ? 'PUT' : 'POST';
    
    fetch(url, {
      method: method,
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify(reportData)
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        toast(isEdit ? 'Custom report updated successfully' : 'Custom report created successfully');
        closeCustomReportModal();
        loadCustomReports(); // Refresh the list
      } else {
        toast(`Error: ${data.message}`, 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      toast('Failed to save custom report', 'error');
    });
  }
  
  // Close custom report modal
  function closeCustomReportModal() {
    const modal = document.getElementById('customReportModal');
    if (modal) {
      modal.classList.add('hidden');
    }
  }
  
  // Display custom report results
  function displayCustomReportResults(data, metadata) {
    // Create a new tab or modal to display results
    const resultsWindow = window.open('', '_blank', 'width=1200,height=800');
    resultsWindow.document.write(`
      <html>
        <head>
          <title>Custom Report Results</title>
          <script src="https://cdn.tailwindcss.com"></script>
        </head>
        <body class="bg-gray-100 p-6">
          <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold mb-4">Custom Report Results</h2>
            <div class="overflow-x-auto">
              <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                  <tr>
                    ${data.length > 0 ? Object.keys(data[0]).map(key => `<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">${key}</th>`).join('') : ''}
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  ${data.map(row => `
                    <tr>
                      ${Object.values(row).map(value => `<td class="px-4 py-2 text-sm text-gray-900">${value}</td>`).join('')}
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
            <div class="mt-4 text-sm text-gray-500">
              ${data.length} rows returned
            </div>
          </div>
        </body>
      </html>
    `);
  }
  
  // Load custom reports list
  function loadCustomReports() {
    fetch('/api/v1/custom-reports', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        updateCustomReportsList(data.data);
      } else {
        console.error('Failed to load custom reports:', data.message);
      }
    })
    .catch(error => {
      console.error('Error loading custom reports:', error);
    });
  }
  
  // Update custom reports list in UI
  function updateCustomReportsList(reports) {
    // This would update the custom reports section in the UI
    // Implementation depends on the specific UI structure
    console.log('Custom reports loaded:', reports);
  }
  
  // Generate Budget vs Actual Report
  function generateBudgetVsActualReport() {
    fetch('/api/v1/reports?type=budget-vs-actual', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        displayBudgetVsActualReport(data.data);
        toast('Budget vs Actual report generated successfully');
      } else {
        toast(`Error: ${data.message}`, 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      toast('Failed to generate budget report', 'error');
    });
  }
  
  // Generate Cash Forecast Report
  function generateCashForecastReport() {
    fetch('/api/v1/reports?type=cash-forecast', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        displayCashForecastReport(data.data);
        toast('Cash Forecast report generated successfully');
      } else {
        toast(`Error: ${data.message}`, 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      toast('Failed to generate cash forecast report', 'error');
    });
  }
  
  // Display Budget vs Actual Report
  function displayBudgetVsActualReport(data) {
    const resultsWindow = window.open('', '_blank', 'width=1200,height=800');
    resultsWindow.document.write(`
      <html>
        <head>
          <title>Budget vs Actual Report</title>
          <script src="https://cdn.tailwindcss.com"></script>
          <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        </head>
        <body class="bg-gray-100 p-6">
          <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold mb-4">Budget vs Actual Report</h2>
            <div class="mb-6">
              <canvas id="budgetChart" width="400" height="200"></canvas>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Budget</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actual</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Variance</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">% Variance</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  ${data.map(row => `
                    <tr>
                      <td class="px-4 py-2 text-sm text-gray-900">${row.department || 'N/A'}</td>
                      <td class="px-4 py-2 text-sm text-gray-900">₱${parseFloat(row.budget || 0).toLocaleString()}</td>
                      <td class="px-4 py-2 text-sm text-gray-900">₱${parseFloat(row.actual || 0).toLocaleString()}</td>
                      <td class="px-4 py-2 text-sm ${parseFloat(row.variance || 0) < 0 ? 'text-red-600' : 'text-green-600'}">
                        ₱${parseFloat(row.variance || 0).toLocaleString()}
                      </td>
                      <td class="px-4 py-2 text-sm ${parseFloat(row.variance_percent || 0) < 0 ? 'text-red-600' : 'text-green-600'}">
                        ${parseFloat(row.variance_percent || 0).toFixed(2)}%
                      </td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>
          <script>
            // Create budget vs actual chart
            const ctx = document.getElementById('budgetChart').getContext('2d');
            new Chart(ctx, {
              type: 'bar',
              data: {
                labels: ${JSON.stringify(data.map(row => row.department || 'N/A'))},
                datasets: [{
                  label: 'Budget',
                  data: ${JSON.stringify(data.map(row => parseFloat(row.budget || 0)))},
                  backgroundColor: 'rgba(59, 130, 246, 0.5)',
                  borderColor: 'rgba(59, 130, 246, 1)',
                  borderWidth: 1
                }, {
                  label: 'Actual',
                  data: ${JSON.stringify(data.map(row => parseFloat(row.actual || 0)))},
                  backgroundColor: 'rgba(16, 185, 129, 0.5)',
                  borderColor: 'rgba(16, 185, 129, 1)',
                  borderWidth: 1
                }]
              },
              options: {
                responsive: true,
                scales: {
                  y: {
                    beginAtZero: true,
                    ticks: {
                      callback: function(value) {
                        return '₱' + value.toLocaleString();
                      }
                    }
                  }
                }
              }
            });
          </script>
        </body>
      </html>
    `);
  }
  
  // Display Cash Forecast Report
  function displayCashForecastReport(data) {
    const resultsWindow = window.open('', '_blank', 'width=1200,height=800');
    resultsWindow.document.write(`
      <html>
        <head>
          <title>Cash Forecast Report</title>
          <script src="https://cdn.tailwindcss.com"></script>
          <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        </head>
        <body class="bg-gray-100 p-6">
          <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold mb-4">Cash Forecast Report</h2>
            <div class="mb-6">
              <canvas id="forecastChart" width="400" height="200"></canvas>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Opening Balance</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Inflows</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Outflows</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Closing Balance</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  ${data.map(row => `
                    <tr>
                      <td class="px-4 py-2 text-sm text-gray-900">${row.period || 'N/A'}</td>
                      <td class="px-4 py-2 text-sm text-gray-900">₱${parseFloat(row.opening_balance || 0).toLocaleString()}</td>
                      <td class="px-4 py-2 text-sm text-green-600">₱${parseFloat(row.inflows || 0).toLocaleString()}</td>
                      <td class="px-4 py-2 text-sm text-red-600">₱${parseFloat(row.outflows || 0).toLocaleString()}</td>
                      <td class="px-4 py-2 text-sm text-gray-900">₱${parseFloat(row.closing_balance || 0).toLocaleString()}</td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>
          <script>
            // Create cash forecast chart
            const ctx = document.getElementById('forecastChart').getContext('2d');
            new Chart(ctx, {
              type: 'line',
              data: {
                labels: ${JSON.stringify(data.map(row => row.period || 'N/A'))},
                datasets: [{
                  label: 'Opening Balance',
                  data: ${JSON.stringify(data.map(row => parseFloat(row.opening_balance || 0)))},
                  borderColor: 'rgba(59, 130, 246, 1)',
                  backgroundColor: 'rgba(59, 130, 246, 0.1)',
                  tension: 0.1
                }, {
                  label: 'Inflows',
                  data: ${JSON.stringify(data.map(row => parseFloat(row.inflows || 0)))},
                  borderColor: 'rgba(16, 185, 129, 1)',
                  backgroundColor: 'rgba(16, 185, 129, 0.1)',
                  tension: 0.1
                }, {
                  label: 'Outflows',
                  data: ${JSON.stringify(data.map(row => parseFloat(row.outflows || 0)))},
                  borderColor: 'rgba(239, 68, 68, 1)',
                  backgroundColor: 'rgba(239, 68, 68, 0.1)',
                  tension: 0.1
                }, {
                  label: 'Closing Balance',
                  data: ${JSON.stringify(data.map(row => parseFloat(row.closing_balance || 0)))},
                  borderColor: 'rgba(168, 85, 247, 1)',
                  backgroundColor: 'rgba(168, 85, 247, 0.1)',
                  tension: 0.1
                }]
              },
              options: {
                responsive: true,
                scales: {
                  y: {
                    beginAtZero: true,
                    ticks: {
                      callback: function(value) {
                        return '₱' + value.toLocaleString();
                      }
                    }
                  }
                }
              }
            });
          </script>
        </body>
      </html>
    `);
  }

  // Render Budget & KPIs
  function renderBudgetKpis(data, tab){
    const host = $('#contentHost');
    const kpis = Array.isArray(data) && data.length ? data : [
      { department:'Sales', budget:15000, actual:14200, variance:800, variance_percent:5.3 },
      { department:'Marketing', budget:8500, actual:9200, variance:-700, variance_percent:-8.2 },
      { department:'Operations', budget:12000, actual:11800, variance:200, variance_percent:1.7 }
    ];

    const totalBudget = kpis.reduce((s,r)=>s+Number(r.budget||0),0);
    const totalActual = kpis.reduce((s,r)=>s+Number(r.actual||0),0);
    const totalVariance = totalBudget - totalActual;
    const avgVarPct = kpis.length? (kpis.reduce((s,r)=>s+Number(r.variance_percent||0),0)/kpis.length):0;

    const rows = kpis.map(r=>`
      <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-white dark:hover:bg-white-700 transition-colors">
        <td class="p-4 font-medium" style="color: var(--ink)">${r.department}</td>
        <td class="p-4 text-right">₱${Number(r.budget||0).toLocaleString()}</td>
        <td class="p-4 text-right">₱${Number(r.actual||0).toLocaleString()}</td>
        <td class="p-4 text-center"><span class="px-3 py-1.5 rounded-full text-sm font-medium ${Number(r.variance||0) >= 0 ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200'}">₱${Math.abs(Number(r.variance||0)).toLocaleString()} (${Number(r.variance_percent||0)>=0?'+':''}${Number(r.variance_percent||0).toFixed(2)}%)</span></td>
      </tr>
    `).join('');

    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
          </div>
          <div class="btn-group flex flex-col sm:flex-row gap-3">
            <button class="btn btn-brand" onclick="generateBudgetVsActualReport()">Budget vs Actual</button>
            <button class="btn btn-soft" onclick="generateCashForecastReport()">Cash Forecast</button>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 lg:gap-6 mb-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Budget</div>
            <div class="text-xl md:text-2xl font-bold text-green-600">₱${totalBudget.toLocaleString()}</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Actual</div>
            <div class="text-xl md:text-2xl font-bold" style="color: var(--ink)">₱${totalActual.toLocaleString()}</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Avg Variance</div>
            <div class="text-xl md:text-2xl font-bold ${avgVarPct>=0?'text-green-600':'text-red-600'}">${avgVarPct>=0?'+':''}${avgVarPct.toFixed(2)}%</div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Department</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Budget</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Actual</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Variance</th>
              </tr>
            </thead>
            <tbody>
              ${rows}
            </tbody>
          </table>
        </div>
      </section>`;
  }

  // Render Integration Guidance (Reports)
  function renderReportsGuidance(tab){
    const host = $('#contentHost');
    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
          </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="card p-4">
            <div class="font-semibold mb-2" style="color: var(--ink)">What this module provides</div>
            <div class="text-sm" style="color: var(--muted)">
              Financial Statements, Custom and Scheduled Reports. Endpoints include <code>/api/v1/reports</code> with types for P&L, Balance Sheet, Cash Flow, Budget Variance, and more.
            </div>
          </div>
          <div class="card p-4">
            <div class="font-semibold mb-2" style="color: var(--ink)">Upstream Connections</div>
            <div class="text-sm space-y-2" style="color: var(--muted)">
              <div><span class="font-medium" style="color: var(--ink)">HR</span>: payroll and remittance reports, period accruals analytics.</div>
              <div><span class="font-medium" style="color: var(--ink)">Logistics 1</span>: AP aging, vendor performance, GR/IR analytics.</div>
              <div><span class="font-medium" style="color: var(--ink)">Logistics 2</span>: fleet cost allocation, fuel and maintenance spend.</div>
            </div>
          </div>
        </div>
        <div class="mt-6 card p-4">
          <div class="font-semibold mb-2" style="color: var(--ink)">Posting & Data Notes</div>
          <div class="text-sm" style="color: var(--muted)">
            Dimensions like <code>department</code>, <code>cost_center</code>, <code>project_id</code>, and <code>vehicle_id</code> enrich reports. Use <code>vat_code</code>/<code>ewt_code</code> for PH compliance. Attach source docs to uploads.
          </div>
        </div>
      </section>`;
  }

  // Create from template
  function createFromTemplate(templateType) {
    switch(templateType) {
      case 'collections':
        toast('Opening Collection Reports template...');
        openCollectionReportsModal();
        break;
      case 'aging':
        toast('Creating AR/AP Aging report...');
        generateReport('rpt-custom');
        break;
      case 'budget':
        toast('Creating Budget vs Actual report...');
        generateBudgetVsActualReport();
        break;
      case 'forecast':
        toast('Creating Cash Forecast report...');
        generateCashForecastReport();
        break;
      default:
        toast(`Creating report from ${templateType} template...`);
    }
  }

  // Collection reports modal
  function openCollectionReportsModal() {
    const formId = 'frmCollectionReport';
    const bodyHTML = `
      <form id="${formId}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <label class="text-sm">
            Report Type
            <select name="reportType" class="w-full mt-1 border rounded px-3 py-2">
              <option value="collections_summary">Collections Summary</option>
              <option value="collection_aging">Collection Aging Analysis</option>
              <option value="collection_activity">Collection Activity Report</option>
              <option value="collection_effectiveness">Collection Effectiveness</option>
            </select>
          </label>
          <label class="text-sm">
            Date Range
            <select name="dateRange" class="w-full mt-1 border rounded px-3 py-2">
              <option value="current_month">Current Month</option>
              <option value="last_month">Last Month</option>
              <option value="current_quarter">Current Quarter</option>
              <option value="custom">Custom Range</option>
            </select>
          </label>
          <label class="text-sm">
            Start Date
            <input name="startDate" type="date" class="w-full mt-1 border rounded px-3 py-2">
          </label>
          <label class="text-sm">
            End Date
            <input name="endDate" type="date" class="w-full mt-1 border rounded px-3 py-2">
          </label>
        </div>
        <div class="border-t pt-4">
          <label class="text-sm">
            Filters
            <div class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-3">
              <select name="status" class="border rounded px-3 py-2">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
              </select>
              <select name="priority" class="border rounded px-3 py-2">
                <option value="">All Priorities</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
              </select>
              <input name="customerFilter" placeholder="Filter by customer..." class="border rounded px-3 py-2">
            </div>
          </label>
        </div>
      </form>
    `;
    
    openModal({
      title: 'Generate Collection Report',
      bodyHTML,
      primaryText: 'Generate Report',
      onPrimary: async () => {
        const form = document.getElementById(formId);
        const formData = new FormData(form);
        await generateCollectionReport(formData);
      }
    });

    // Prefill dates
    setTimeout(()=>{
      const form = document.getElementById(formId);
      if(!form) return;
      const start = form.querySelector('input[name="startDate"]');
      const end = form.querySelector('input[name="endDate"]');
      const d = new Date();
      const pad = n=>String(n).padStart(2,'0');
      const today = `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
      const first = new Date(d.getFullYear(), d.getMonth(), 1);
      const firstStr = `${first.getFullYear()}-${pad(first.getMonth()+1)}-${pad(first.getDate())}`;
      if(start) start.value = firstStr;
      if(end) end.value = today;
    },0);
  }

  // Generate collection report
  async function generateCollectionReport(formData) {
    try {
      const reportType = formData.get('reportType');
      const startDate = formData.get('startDate');
      const endDate = formData.get('endDate');
      const status = formData.get('status');
      const priority = formData.get('priority');
      const customerFilter = formData.get('customerFilter');
      
      toast(`Generating ${reportType} report...`);
      
      // Build query parameters
      const params = new URLSearchParams({
        type: reportType,
        start_date: startDate,
        end_date: endDate
      });
      
      if (status) params.append('status', status);
      if (priority) params.append('priority', priority);
      if (customerFilter) params.append('customer_filter', customerFilter);
      
      // Make API call to collection reports endpoint
      const response = await fetch(`api/v1/endpoints/collections.php/summary?bypass_auth=1&${params}`);
      const data = await response.json();
      
      if (response.ok && data.status === 'success') {
        // Display report results
        displayCollectionReportResults(data.data, reportType);
        toast('Collection report generated successfully', 'success');
      } else {
        throw new Error(data.message || 'Failed to generate collection report');
      }
    } catch (error) {
      console.error('Collection report generation failed:', error);
      toast('Failed to generate collection report', 'error');
    }
  }

  // Display collection report results
  function displayCollectionReportResults(data, reportType) {
    const title = reportType.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    const bodyHTML = `
      <div class="space-y-4">
        <div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="font-semibold text-gray-900 mb-2">${title}</h3>
          <div class="text-sm text-gray-600">
            Generated: ${new Date().toLocaleString()}
          </div>
        </div>
        <div class="max-h-96 overflow-y-auto">
          <pre class="text-sm bg-white border rounded p-4">${JSON.stringify(data, null, 2)}</pre>
        </div>
      </div>
    `;
    
    openModal({
      title: `${title} - Results`,
      bodyHTML,
      primaryText: 'Download CSV',
      onPrimary: () => downloadCollectionReportCSV(data, reportType)
    });
  }

  // Download collection report as CSV
  function downloadCollectionReportCSV(data, reportType) {
    try {
      let csv = '';
      const filename = `${reportType}_${new Date().toISOString().slice(0,10)}.csv`;
      
      // Generate CSV based on report type
      switch(reportType) {
        case 'collections_summary':
          csv = 'Status,Count,Total Amount\n';
          if (data.status_summary) {
            data.status_summary.forEach(item => {
              csv += `"${item.status}",${item.count},${item.total_amount}\n`;
            });
          }
          break;
        default:
          csv = 'Data\n';
          csv += JSON.stringify(data);
      }
      
      // Download CSV
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      const url = URL.createObjectURL(blob);
      link.setAttribute('href', url);
      link.setAttribute('download', filename);
      link.style.visibility = 'hidden';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      
      toast('Report downloaded successfully', 'success');
    } catch (error) {
      console.error('Download failed:', error);
      toast('Failed to download report', 'error');
    }
  }

  // Schedules (local persistence)
  async function loadSchedules(){
    const r = await fetch('api/v1/schedules', { credentials:'include' });
    const j = await r.json();
    if (!(r.ok) || j.status!=='success') throw new Error(j.message||'Failed to load schedules');
    return j.data || [];
  }
  async function saveSchedule(entry){
    const r = await fetch('api/v1/schedules', { method:'POST', credentials:'include', headers:{'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify(entry) });
    const j = await r.json(); if(!(r.ok) || j.status!=='success') throw new Error(j.message||'Failed to create schedule');
    return j.data;
  }

  async function editSchedule(id){
    const list = await loadSchedules();
    const s = list.find(x=>String(x.id)===String(id)); if(!s){ toast('Schedule not found','error'); return; }
    const formId='frmEditSched';
    const bodyHTML = `
      <form id="${formId}" class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <label class="text-sm">Report
          <input value="${s.report}" class="w-full mt-1 border rounded px-2 py-1" disabled>
        </label>
        <label class="text-sm">Frequency
          <select name="frequency" class="w-full mt-1 border rounded px-2 py-1">
            ${['daily','weekly','monthly','quarterly'].map(f=>`<option value="${f}" ${s.frequency===f?'selected':''}>${f}</option>`).join('')}
          </select>
        </label>
        <label class="text-sm">Next Run
          <input name="nextRun" type="date" class="w-full mt-1 border rounded px-2 py-1" required>
        </label>
        <label class="text-sm md:col-span-2">Recipients
          <input name="recipients" value="${s.recipients}" class="w-full mt-1 border rounded px-2 py-1" required>
        </label>
      </form>`;
    openModal({ title:'Edit Schedule', bodyHTML, primaryText:'Save', onPrimary: async ()=>{
      const f=document.getElementById(formId); const fd=new FormData(f);
      const payload={ frequency: fd.get('frequency'), next_run: fd.get('nextRun'), recipients: fd.get('recipients') };
      const r = await fetch(`api/v1/schedules?id=${id}`, { method:'PUT', credentials:'include', headers:{'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify(payload) });
      const j = await r.json(); if(!(r.ok) || j.status!=='success'){ toast(j.message||'Failed to update schedule','error'); return; }
      toast('Schedule updated','success'); handleHashChange();
    }});

    // Prefill nextRun with s.nextRun if parseable, else today
    setTimeout(()=>{
      const f=document.getElementById(formId);
      if(!f) return;
      const input=f.querySelector('input[name="nextRun"]');
      const pad=n=>String(n).padStart(2,'0');
      let d = s.nextRun ? new Date(s.nextRun) : new Date();
      if(isNaN(d.getTime())) d=new Date();
      const val=`${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
      if(input) input.value=val;
    },0);
  }

  async function deleteSchedule(id){
    const r = await fetch(`api/v1/schedules?id=${id}`, { method:'DELETE', credentials:'include' });
    const j = await r.json(); if(!(r.ok) || j.status!=='success') { toast(j.message||'Failed to delete schedule','error'); return; }
    toast('Schedule deleted','success'); handleHashChange();
  }

  function createSchedule(){
    const formId='frmSched';
    const bodyHTML = `
      <form id="${formId}" class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <label class="text-sm">Report
          <select name="report" class="w-full mt-1 border rounded px-2 py-1">
            <option value="profit_loss">Profit & Loss</option>
            <option value="balance_sheet">Balance Sheet</option>
            <option value="cash_flow">Cash Flow</option>
            <option value="aging">AP Aging</option>
            <option value="vendor_summary">Vendor Summary</option>
            <option value="collections_summary">Collections Summary</option>
            <option value="collection_aging">Collection Aging</option>
          </select>
        </label>
        <label class="text-sm">Frequency
          <select name="frequency" class="w-full mt-1 border rounded px-2 py-1">
            <option value="daily">Daily</option>
            <option value="weekly">Weekly</option>
            <option value="monthly" selected>Monthly</option>
            <option value="quarterly">Quarterly</option>
          </select>
        </label>
        <label class="text-sm">Next Run
          <input name="nextRun" type="date" class="w-full mt-1 border rounded px-2 py-1" required>
        </label>
        <label class="text-sm md:col-span-2">Recipients
          <input name="recipients" placeholder="email@company.com" class="w-full mt-1 border rounded px-2 py-1" required>
        </label>
      </form>`;
    openModal({ title:'New Schedule', bodyHTML, primaryText:'Save', onPrimary: async ()=>{
      const f=document.getElementById(formId); const fd=new FormData(f);
      const entry={ report: fd.get('report'), frequency: fd.get('frequency'), next_run: fd.get('nextRun'), recipients: fd.get('recipients') };
      await saveSchedule(entry); toast('Schedule created','success'); handleHashChange();
    }});

    // Prefill nextRun with today
    setTimeout(()=>{
      const f=document.getElementById(formId);
      if(!f) return;
      const input=f.querySelector('input[name="nextRun"]');
      const d=new Date(); const pad=n=>String(n).padStart(2,'0');
      const today=`${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
      if(input) input.value=today;
    },0);
  }

  function createScheduleType(scheduleType){
    const formId='frmSchedType';
    const bodyHTML = `
      <form id="${formId}" class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <label class="text-sm">Report
          <select name="report" class="w-full mt-1 border rounded px-2 py-1">
            <option value="profit_loss">Profit & Loss</option>
            <option value="balance_sheet">Balance Sheet</option>
            <option value="cash_flow">Cash Flow</option>
            <option value="aging">AP Aging</option>
            <option value="collections_summary">Collections Summary</option>
            <option value="collection_aging">Collection Aging</option>
          </select>
        </label>
        <label class="text-sm">Frequency
          <input value="${scheduleType}" class="w-full mt-1 border rounded px-2 py-1" disabled>
        </label>
        <label class="text-sm">Next Run
          <input name="nextRun" type="date" class="w-full mt-1 border rounded px-2 py-1" required>
        </label>
        <label class="text-sm md:col-span-2">Recipients
          <input name="recipients" placeholder="email@company.com" class="w-full mt-1 border rounded px-2 py-1" required>
        </label>
      </form>`;
    openModal({ title:`Create ${scheduleType} schedule`, bodyHTML, primaryText:'Save', onPrimary: async ()=>{
      const f=document.getElementById(formId); const fd=new FormData(f);
      const entry={ report: fd.get('report'), frequency: scheduleType, next_run: fd.get('nextRun'), recipients: fd.get('recipients') };
      await saveSchedule(entry); toast('Schedule created','success'); handleHashChange();
    }});

    setTimeout(()=>{
      const f=document.getElementById(formId);
      if(!f) return;
      const input=f.querySelector('input[name="nextRun"]');
      const d=new Date(); const pad=n=>String(n).padStart(2,'0');
      const today=`${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
      if(input) input.value=today;
    },0);
  }

  // ===== TOAST NOTIFICATION =====

  // Toast notification system
  function toast(msg, type = 'info') {
    const t = $('#toast');
    const color = type === 'error' ? 'text-red-700 border-red-200 bg-red-50'
                : type === 'success' ? 'text-green-700 border-green-200 bg-green-50'
                : 'text-slate-700';
    t.innerHTML = `<div class="toast-card ${color}">${msg}</div>`;
    t.classList.remove('hidden');
    clearTimeout(t._timer);
    t._timer = setTimeout(() => t.classList.add('hidden'), 1800);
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
            // Add smooth content reveal animation
            animateContentReveal();
          }, 300);
        }, 200);
      }
      progressBar.style.width = progress + '%';
    }, 100);
  }

  // Animate content reveal with smooth transitions
  function animateContentReveal() {
    const contentElements = document.querySelectorAll('main .card, main .space-y-6 > *');

    contentElements.forEach((element, index) => {
      setTimeout(() => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';

        // Trigger animation
        setTimeout(() => {
          element.style.opacity = '1';
          element.style.transform = 'translateY(0)';
        }, 50);
      }, index * 150); // Stagger the animations
    });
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

  // Initialize notification system
  function initNotificationSystem() {
    // Load existing notifications
    loadNotifications();

    // Simulate real-time notifications for this module
    simulateModuleNotifications();
  }

  // Toggle notification panel
  function toggleNotificationPanel() {
    const panel = document.getElementById('notificationPanel');
    if (panel) {
      panel.classList.toggle('hidden');
      // Force style recalculation for theme changes
      if (!panel.classList.contains('hidden')) {
        panel.offsetHeight; // Force reflow
      }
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

  // Simulate module-specific notifications
  function simulateModuleNotifications() {
    // Generic notifications (every 3 minutes)
    setInterval(() => {
      if (Math.random() < 0.2) { // 20% chance
        const messages = [
          'System update completed successfully',
          'New data synchronization in progress',
          'Module performance: All systems operational',
          'Database backup completed'
        ];
        const randomMessage = messages[Math.floor(Math.random() * messages.length)];
        addNotificationToPanel('system', randomMessage);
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
        { id: 'disbursement', name: 'Disbursement', url: 'Disbursement.php', icon: '💸', description: 'Process payments and disbursements' },
        { id: 'budget', name: 'Budget Management', url: 'Budget Management.php', icon: '📊', description: 'Financial planning and budget tracking' },
        { id: 'reports', name: 'Reports', url: 'Reports.php', icon: '📑', description: 'Generate financial reports' }
      ],
      actions: [
        { id: 'new-journal', name: 'New Journal Entry', url: 'General Ledger.php', icon: '✏️', description: 'Record a new transaction', category: 'Transaction' },
        { id: 'new-invoice', name: 'Create Invoice', url: 'Accounts Receivable.php', icon: '📄', description: 'Generate new invoice', category: 'AR' },
        { id: 'record-payment', name: 'Record Payment', url: 'Collections.php', icon: '💰', description: 'Record customer payment', category: 'Collections' },
        { id: 'pay-bill', name: 'Pay Bill', url: 'Accounts Payable.php', icon: '💳', description: 'Process vendor payment', category: 'AP' },
        { id: 'process-disbursement', name: 'Process Disbursement', url: 'Disbursement.php', icon: '💸', description: 'Process payment disbursement', category: 'Disbursement' },
        { id: 'create-budget', name: 'Create Budget', url: 'Budget Management.php', icon: '📊', description: 'Set up department budget', category: 'Budget' },
        { id: 'generate-report', name: 'Generate Report', url: 'Reports.php', icon: '📊', description: 'Create financial report', category: 'Reports' },
        { id: 'export-data', name: 'Export Data', url: '#', icon: '📤', description: 'Export financial data', category: 'Tools' }
      ],
      financialTerms: [
        { term: 'Cash Balance', description: 'Current available cash', category: 'KPI' },
        { term: 'Accounts Receivable', description: 'Money owed by customers', category: 'AR' },
        { term: 'Accounts Payable', description: 'Money owed to vendors', category: 'AP' },
        { term: 'Collections', description: 'Process of obtaining payments', category: 'Collections' },
        { term: 'Disbursement', description: 'Process of making payments', category: 'Disbursement' },
        { term: 'Budget Variance', description: 'Difference from budgeted amounts', category: 'Budget' },
        { term: 'Net Income', description: 'Profit after expenses', category: 'Profit' },
        { term: 'Budget Planning', description: 'Strategic financial allocation', category: 'Budget' },
        { term: 'Financial Statements', description: 'Income statement, balance sheet, cash flow', category: 'Reports' },
        { term: 'Trial Balance', description: 'Verification of accounting records', category: 'Reports' }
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

      // Close dropdown when clicking outside (compat: avoid arrow function)
      document.addEventListener('click', function(e) {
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
      toast(`Searching for "${query}" across all modules...`);

      // Here you could implement a global search across all modules
      // For now, we'll just show a message
      setTimeout(() => {
        toast('Global search feature coming soon! Try searching for specific modules or actions.');
      }, 1000);
    }

    // Perform quick actions
    function performQuickAction(actionName) {
      switch (actionName) {
        case 'Export Data':
          // Trigger export functionality
          const exportBtn = $('#btnExport');
          if (exportBtn) {
            exportBtn.click();
          }
          break;
        case 'Generate Report':
          // Trigger generate report modal
          const generateBtn = $('[data-open="generate"]');
          if (generateBtn) {
            generateBtn.click();
          }
          break;
        default:
          toast(`Action "${actionName}" performed!`);
      }
    }

    // Show term definition
    function showTermDefinition(term) {
      const termData = searchData.financialTerms.find(t => t.term === term);
      if (termData) {
        toast(`${termData.term}: ${termData.description}`, 8000);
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
      location.hash = '#Reports/rpt-fs';
    }

  // Initialize notification system
  initNotificationSystem();
  initSearch();

  // Initialize dark mode
  initDarkMode();
  });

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

    // Initialize on load
    initDarkModeOnLoad();
  }


  </script>
  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script src="includes/notify-compat.js"></script>
</body>
</html>
