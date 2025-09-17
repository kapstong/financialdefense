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
  <title>Financial - Budget Management</title>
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
    /* table header (dark mode) unified in responsive.css */
    /* table row hover (dark mode) unified in responsive.css */
         html.dark .nav-input { background: rgba(255,255,255,.15); border-color: rgba(255,255,255,.25); }
     html.dark .nav-input::placeholder { color: #cbd5e1; }
     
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
     
     /* Additional Dark Mode Styles for Complete UI */
     html.dark .sidebar-item.active {
       background: rgba(59,130,246,.15);
       color: #60a5fa;
     }
     
     html.dark .sidebar-item:hover {
       background: rgba(51,65,85,.92);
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
        <h2 class="text-2xl font-bold text-white mb-2">Loading Budget Management</h2>
        <p class="text-slate-300 text-sm">Preparing your budget overview...</p>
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
        <span class="font-semibold text-slate-800">Budget Management</span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2" role="tablist" aria-label="Budget submodules">
        <!-- href format: #Module/tabId -->
        <a class="tab-pill" role="tab" aria-selected="false" href="#Budget%20Management/bud-plan">Planning</a>
        <a class="tab-pill" role="tab" aria-selected="false" href="#Budget%20Management/bud-cur">Monitoring</a>
        <a class="tab-pill" role="tab" aria-selected="false" href="#Budget%20Management/bud-var">Variance</a>
        <a class="tab-pill" role="tab" aria-selected="false" href="#Budget%20Management/bud-import">Import</a>
        <a class="tab-pill" role="tab" aria-selected="false" href="#Budget%20Management/bud-guidance">Integration Guidance</a>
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
        <a class="sidebar-item active" href="Budget Management.php"><span>Budget Management</span></a>
        <a class="sidebar-item" href="Reports.php"><span>Reports</span></a>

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
               <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Budget Management</h2>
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
  <template id="tpl-addBudget">
    <form id="formAddBudget" class="grid grid-cols-1 md:grid-cols-2 gap-3">
      <label class="text-sm">Department
        <input required placeholder="e.g. Sales" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm">Period
        <input required type="month" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm">Planned Amount
        <input required type="number" step="0.01" min="0" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm md:col-span-2">Notes
        <input placeholder="Optional" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
    </form>
  </template>

  <template id="tpl-editBudget">
    <form id="formEditBudget" class="grid grid-cols-1 md:grid-cols-2 gap-3">
      <label class="text-sm">Department
        <input value="Sales" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm">Period
        <input type="month" value="2025-08" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm">Planned Amount
        <input type="number" step="0.01" min="0" value="15000" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <label class="text-sm md:col-span-2">Notes
        <input value="Adjust for campaign" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
    </form>
  </template>

  <template id="tpl-import">
    <form id="formImport" class="grid gap-3">
      <label class="text-sm">Upload CSV
        <input id="csvInput" type="file" accept=".csv" class="w-full mt-1 border rounded px-2 py-1"/>
      </label>
      <p class="text-xs text-slate-500">Columns: Department, Period (YYYY-MM), PlannedAmount, Notes</p>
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

  /* ===== Modal (with focus trap + ESC) ===== */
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

    // focus first focusable
    const f = focusables(modalRoot)[0];
    if(f) f.focus();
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

  // Global open-from-buttons
  document.addEventListener('click', (e)=>{
    const btn = e.target.closest('[data-open]');
    if(!btn) return;
    e.preventDefault();
    const key = btn.getAttribute('data-open');
    if(key==='addBudget'){
      openModal({ title:'Add Budget', bodyHTML: $('#tpl-addBudget').innerHTML, primaryText:'Save',
        onPrimary: async ()=>{
          // Simple validation example
          const form = $('#formAddBudget');
          const required = $$('input[required]', form);
          if(required.some(i=>!i.value.trim())) throw new Error('Please complete required fields.');
          await new Promise(r=>setTimeout(r,400));
        }
      });
    }else if(key==='editBudget'){
      openModal({ title:'Edit Budget', bodyHTML: $('#tpl-editBudget').innerHTML, primaryText:'Update',
        onPrimary: async ()=> new Promise(r=>setTimeout(r,400))
      });
    }else if(key==='importCSV'){
      openModal({ title:'Import Budgets (CSV)', bodyHTML: $('#tpl-import').innerHTML, primaryText:'Import',
        onPrimary: async ()=>{
          const f = $('#csvInput')?.files?.[0];
          if(!f){ throw new Error('Please choose a CSV file.'); }
          if(!/\.csv$/i.test(f.name)){ throw new Error('File must be a .csv.'); }
          await new Promise(r=>setTimeout(r,700));
          toast('CSV imported','success');
        }
      });
    }
  });

  // Handle Details button clicks separately to prevent conflicts with global modal handler
  document.addEventListener('click', (e)=>{
    const detailsLink = e.target.closest('a[href="#"]');
    if(!detailsLink || !detailsLink.textContent.includes('Details')) return;

    // Check if this is a Details link with viewVarianceDetails function
    const onclickAttr = detailsLink.getAttribute('onclick');
    if(onclickAttr && onclickAttr.includes('viewVarianceDetails(')){
      e.preventDefault();
      e.stopPropagation(); // Prevent the global modal handler from interfering

      // Extract department name and call the function directly
      const match = onclickAttr.match(/viewVarianceDetails\('([^']+)'\)/);
      if(match && match[1]){
        viewVarianceDetails(match[1]);
      }
      return;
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

  /* ===== Tabs + view (Budget Management) ===== */
  const MOD_NAME = 'Budget Management';
  const BUD_TABS = [
    { id:'bud-plan',   label:'Budget Planning' },
    { id:'bud-cur',    label:'Budget Monitoring' },
    { id:'bud-var',    label:'Budget Variance' },
    { id:'bud-import', label:'Import Budgets' },
    { id:'bud-guidance', label:'Integration Guidance' },
  ];

  function decodeHash(){
    const def = `#${encodeURIComponent(MOD_NAME)}/bud-plan`;
    const h=(location.hash||def).slice(1);
    const [mod, tab]=h.split('/');
    return { module: decodeURIComponent(mod||MOD_NAME), tab: decodeURIComponent(tab||'bud-cur') };
  }

  function markActiveTab(tabId){
    $$('#contextTabs .tab-pill').forEach(a=>{
      const active = a.getAttribute('href') === `#${encodeURIComponent(MOD_NAME)}/${tabId}`;
      a.classList.toggle('active', active);
      a.setAttribute('aria-selected', String(active));
      if(active) a.focus({preventScroll:true});
    });
  }

  // Keyboard nav for tabs (← →)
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
    const tab = BUD_TABS.find(t=>t.id===tabId) || BUD_TABS[0];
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
            <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="createBudget()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Create Budget
            </button>
            <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportBudgets()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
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
      let budgetData = null;

      switch(tabId) {
        case 'bud-plan':
          budgetData = await fetchCurrentBudgets();
          renderBudgetPlanning(budgetData, tab);
          break;
        case 'bud-cur':
          budgetData = await fetchCurrentBudgets();
          renderBudgetMonitoring(budgetData, tab);
          break;
        case 'bud-var':
          budgetData = await fetchBudgetVariance();
          renderBudgetVariance(budgetData, tab);
          break;
        case 'bud-import':
          renderImportBudgets(tab);
          break;
        case 'bud-guidance':
          renderIntegrationGuidance(tab);
          break;
      }

    } catch (error) {
      console.error('Error loading budgets:', error);
      host.innerHTML = `
        <section class="card p-5">
          <div class="flex items-center justify-between">
            <div>
              <div class="text-xs uppercase tracking-wide text-[var(--muted)]">${MOD_NAME.toUpperCase()}</div>
              <h1 class="text-xl font-bold">${tab.label}</h1>
            </div>
            <div class="flex gap-2">
              <button class="btn btn-soft" onclick="createBudget()">+ Create Budget</button>
              <button class="btn btn-brand" onclick="exportBudgets()">Export</button>
            </div>
          </div>
          <div class="mt-4 text-center py-12">
            <div class="text-red-500 mb-4">⚠️ Error loading budgets</div>
            <p class="text-[var(--muted)] text-sm">Please try refreshing the page</p>
            <button class="btn btn-brand mt-4" onclick="handleHashChange()">Retry</button>
          </div>
        </section>
      `;
    }
  }

  function renderBudgetMonitoring(data, tab) {
    const host = $('#contentHost');

    // Use the passed data or fall back to global budgetsData
    const budgets = data || budgetsData;

    // Provide default tab if not passed
    const currentTab = tab || BUD_TABS.find(t => t.id === 'bud-cur') || { label: 'Budget Monitoring' };

    const tableRows = budgets.map(budget => `
      <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-white dark:hover:bg-white-700 transition-colors">
        <td class="p-4 font-medium" style="color: var(--ink)">${budget.department}</td>
        <td class="p-4" style="color: var(--muted)">${budget.period}</td>
        <td class="p-4 text-right font-bold text-lg">
          <span class="text-green-600">₱${formatCurrency(budget.planned_amount)}</span>
        </td>
        <td class="p-4" style="color: var(--muted)">${budget.notes}</td>
        <td class="p-4 text-center">
          <div class="flex items-center justify-center gap-2">
            <button onclick="editBudget('${budget.department}')" class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50">Edit</button>
            <button onclick="deleteBudget('${budget.department}')" class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50">Delete</button>
          </div>
        </td>
      </tr>
    `).join('');

    // Calculate total from actual data
    const totalPlanned = budgets.reduce((sum, b) => sum + b.planned_amount, 0);

    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${currentTab.label}</h1>
          </div>
          <div class="btn-group flex flex-col sm:flex-row gap-3">
            <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="createBudget()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Create Budget
            </button>
            <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportBudgets()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
              Export
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Department</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Period</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Planned Amount</th>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Notes</th>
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
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Budget</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">₱${formatCurrency(totalPlanned)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">${budgets.length} Departments</div>
          </div>
          <div class="card p-4">
            <div class="text-sm uppercase tracking-wider font-semibold mb-3" style="color: var(--muted)">Quick Actions</div>
            <div class="space-y-2">
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="createBudget()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                New Budget
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="duplicateBudget()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                Duplicate
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="generateBudgetReport()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Report
              </button>
            </div>
          </div>
        </div>
      </section>
    `;
  }

  function renderBudgetVariance(data, tab) {
    const host = $('#contentHost');

    // Use the passed data or calculate from global budgetsData
    const variances = data || budgetsData.map(budget => ({
      department: budget.department,
      planned: budget.planned_amount,
      actual: budget.actual_amount,
      variance: budget.variance,
      percent: budget.variance_percent
    }));

    const tableRows = variances.map(variance => `
      <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-white dark:hover:bg-white-700 transition-colors">
        <td class="p-4 font-medium" style="color: var(--ink)">${variance.department}</td>
        <td class="p-4 text-right font-bold text-lg">
          <span class="text-green-600">₱${formatCurrency(variance.planned)}</span>
        </td>
        <td class="p-4 text-right font-bold text-lg">
          <span style="color: var(--ink)">₱${formatCurrency(variance.actual)}</span>
        </td>
        <td class="p-4 text-center">
          <span class="px-3 py-1.5 rounded-full text-sm font-medium ${variance.variance >= 0 ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200'}">
            ₱${formatCurrency(Math.abs(variance.variance))} (${variance.percent >= 0 ? '+' : ''}${variance.percent.toFixed(2)}%)
          </span>
        </td>
        <td class="p-4 text-center">
          <button onclick="viewVarianceDetails('${variance.department}')" class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50">Details</button>
        </td>
      </tr>
    `).join('');

    // Calculate overall variance summary
    const totalVariance = variances.reduce((sum, v) => sum + v.variance, 0);
    const avgVariancePercent = variances.length > 0 ?
      variances.reduce((sum, v) => sum + v.percent, 0) / variances.length : 0;

    const overBudgetCount = variances.filter(v => v.variance < 0).length;
    const underBudgetCount = variances.filter(v => v.variance > 0).length;

    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
          </div>
          <div class="btn-group flex flex-col sm:flex-row gap-3">
            <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportBudgets()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
              Export
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 lg:gap-6 mb-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Overall Variance</div>
            <div class="text-xl md:text-2xl font-bold mb-2 ${avgVariancePercent >= 0 ? 'text-green-600' : 'text-red-600'}">${avgVariancePercent >= 0 ? '+' : ''}${avgVariancePercent.toFixed(2)}%</div>
            <div class="text-sm font-medium" style="color: var(--muted)">${avgVariancePercent >= 0 ? 'Favorable' : 'Unfavorable'}</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Under Budget</div>
            <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">${underBudgetCount}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Departments</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Over Budget</div>
            <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">${overBudgetCount}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Departments</div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="w-full text-base">
            <thead class="bg-slate-50 dark:bg-gray-700">
              <tr>
                <th class="text-left p-4 font-semibold" style="color: var(--ink)">Department</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Planned</th>
                <th class="text-right p-4 font-semibold" style="color: var(--ink)">Actual</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Variance</th>
                <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${tableRows}
            </tbody>
          </table>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6">
          <div class="card p-4">
            <div class="text-sm uppercase tracking-wider font-semibold mb-3" style="color: var(--muted)">Analysis Tools</div>
            <div class="space-y-2">
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="generateVarianceReport()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Variance Report
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="forecastBudget()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364-.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                Forecast
              </button>
              <button class="btn btn-soft w-full text-left flex items-center gap-2" onclick="adjustBudgets()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Adjust Budgets
              </button>
            </div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Summary</div>
            <div class="text-lg font-medium mb-2" style="color: var(--ink)">
              ${underBudgetCount} under budget, ${overBudgetCount} over budget
            </div>
            <div class="text-sm font-medium" style="color: var(--muted)">
              Overall ${avgVariancePercent >= 0 ? 'favorable' : 'unfavorable'} variance
            </div>
          </div>
        </div>
      </section>
    `;
  }
  
  function renderBudgetPlanning(data, tab){
    const host = $('#contentHost');
    const budgets = data || budgetsData;
    const totalPlanned = budgets.reduce((sum, b) => sum + b.planned_amount, 0);
    host.innerHTML = `
      <section class=\"card p-6\">
        <div class=\"flex items-center justify-between mb-6\">
          <div>
            <div class=\"text-sm md:text-base font-medium mb-1\" style=\"color: var(--muted)\">${MOD_NAME.toUpperCase()}</div>
            <h1 class=\"text-2xl md:text-3xl font-bold\" style=\"color: var(--ink)\">${tab.label}</h1>
          </div>
          <div class=\"btn-group flex flex-col sm:flex-row gap-3\">
            <button class=\"btn btn-brand\" onclick=\"createBudget()\">Create Budget</button>
            <button class=\"btn btn-soft\" onclick=\"downloadTemplate()\">Download Template</button>
          </div>
        </div>

        <div class=\"grid grid-cols-1 lg:grid-cols-3 gap-6\">
          <div class=\"lg:col-span-2 card p-4\">
            <div class=\"font-semibold mb-3\" style=\"color: var(--ink)\">New Budget (Department/Period)</div>
            <div class=\"grid grid-cols-1 md:grid-cols-2 gap-3\">
              <label class=\"text-sm\">Department
                <input id=\"bpDept\" required placeholder=\"e.g. Sales\" class=\"w-full mt-1 border rounded px-2 py-2 form-input\" />
              </label>
              <label class=\"text-sm\">Period
                <input id=\"bpPeriod\" required type=\"month\" class=\"w-full mt-1 border rounded px-2 py-2 form-input\" />
              </label>
              <label class=\"text-sm md:col-span-2\">Planned Amount
                <input id=\"bpAmount\" required type=\"number\" step=\"0.01\" min=\"0\" class=\"w-full mt-1 border rounded px-2 py-2 form-input\" />
              </label>
              <label class=\"text-sm md:col-span-2\">Notes
                <input id=\"bpNotes\" placeholder=\"Optional\" class=\"w-full mt-1 border rounded px-2 py-2 form-input\" />
              </label>
            </div>
            <div class=\"mt-4\">
              <button class=\"btn btn-brand\" onclick=\"quickSavePlannedBudget()\">Save Plan</button>
            </div>
          </div>
          <div class=\"card p-4\">
            <div class=\"text-sm uppercase tracking-wider font-semibold mb-2\" style=\"color: var(--muted)\">Planning Summary</div>
            <div class=\"text-xl md:text-2xl font-bold text-green-600 mb-2\">₱${formatCurrency(totalPlanned)}</div>
            <div class=\"text-sm font-medium\" style=\"color: var(--muted)\">${budgets.length} Departments planned</div>
          </div>
        </div>

        <div class=\"mt-6\">
          <div class=\"text-sm uppercase tracking-wider font-semibold mb-2\" style=\"color: var(--muted)\">Planned Budgets</div>
          <div class=\"table-responsive\">
            <table class=\"w-full text-base\">
              <thead class=\"bg-slate-50 dark:bg-gray-700\">
                <tr>
                  <th class=\"text-left p-4 font-semibold\" style=\"color: var(--ink)\">Department</th>
                  <th class=\"text-left p-4 font-semibold\" style=\"color: var(--ink)\">Period</th>
                  <th class=\"text-right p-4 font-semibold\" style=\"color: var(--ink)\">Planned Amount</th>
                  <th class=\"text-left p-4 font-semibold\" style=\"color: var(--ink)\">Notes</th>
                </tr>
              </thead>
              <tbody>
                ${budgets.map(b=>`
                  <tr class=\"border-b border-slate-100 dark:border-gray-600 hover:bg-white dark:hover:bg-white-700 transition-colors\">
                    <td class=\"p-4 font-medium\" style=\"color: var(--ink)\">${b.department}</td>
                    <td class=\"p-4\" style=\"color: var(--muted)\">${b.period}</td>
                    <td class=\"p-4 text-right font-bold text-lg\"><span class=\"text-green-600\">₱${formatCurrency(b.planned_amount)}</span></td>
                    <td class=\"p-4\" style=\"color: var(--muted)\">${b.notes||''}</td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        </div>
      </section>
    `;
  }

  function quickSavePlannedBudget(){
    const department = document.getElementById('bpDept')?.value?.trim();
    const period = document.getElementById('bpPeriod')?.value;
    const plannedAmount = parseFloat(document.getElementById('bpAmount')?.value);
    const notes = document.getElementById('bpNotes')?.value || '';
    if(!department || !period || isNaN(plannedAmount)){
      toast('Please complete required fields','error');
      return;
    }
    if (budgetsData.some(b => b.department.toLowerCase() === department.toLowerCase())){
      toast('A budget for this department already exists','error');
      return;
    }
    const newBudget = {
      id: Math.max(...budgetsData.map(b => b.id)) + 1,
      department, period,
      planned_amount: plannedAmount,
      actual_amount: 0,
      variance: plannedAmount,
      variance_percent: 100,
      notes,
      status: 'active'
    };
    budgetsData.push(newBudget);
    toast('Plan saved','success');
    renderView('bud-plan');
  }

  function renderIntegrationGuidance(tab){
    const host = $('#contentHost');
    host.innerHTML = `
      <section class=\"card p-6\">
        <div class=\"flex items-center justify-between mb-6\">
          <div>
            <div class=\"text-sm md:text-base font-medium mb-1\" style=\"color: var(--muted)\">${MOD_NAME.toUpperCase()}</div>
            <h1 class=\"text-2xl md:text-3xl font-bold\" style=\"color: var(--ink)\">${tab.label}</h1>
          </div>
        </div>
        <div class=\"grid grid-cols-1 lg:grid-cols-2 gap-6\">
          <div class=\"card p-4\">
            <div class=\"font-semibold mb-2\" style=\"color: var(--ink)\">Where this module fits</div>
            <div class=\"text-sm\" style=\"color: var(--muted)\">
              Budget Management supports planning and monitoring, with variance analysis. Upstream systems gate spending and post actuals.
            </div>
            <div class=\"mt-4 text-sm\" style=\"color: var(--muted)\">
              Endpoints:
              <ul class=\"list-disc pl-6 mt-2 space-y-1\">
                <li><code>GET/POST/PUT/DELETE /api/v1/budgets</code></li>
                <li><code>GET /api/v1/reports?type=budget-variance</code></li>
                <li><code>POST /api/v1/journal</code> for actual postings</li>
              </ul>
            </div>
          </div>
          <div class=\"card p-4\">
            <div class=\"font-semibold mb-2\" style=\"color: var(--ink)\">Department Connections</div>
            <div class=\"text-sm space-y-3\" style=\"color: var(--muted)\">
              <div>
                <div class=\"font-medium\" style=\"color: var(--ink)\">HR</div>
                <div>Payroll and remittances post via journals/bills; budgets check availability.</div>
              </div>
              <div>
                <div class=\"font-medium\" style=\"color: var(--ink)\">Logistics 1 (Procurement & Warehousing)</div>
                <div>PR/PO gating against budgets; invoices/bills and GR/IR impact actuals.</div>
              </div>
              <div>
                <div class=\"font-medium\" style=\"color: var(--ink)\">Logistics 2 (Fleet & Transport)</div>
                <div>Fuel/maintenance bills consume budgets; trip allocations via journals.</div>
              </div>
            </div>
          </div>
        </div>
        <div class=\"mt-6 card p-4\">
          <div class=\"font-semibold mb-2\" style=\"color: var(--ink)\">Posting Rules</div>
          <div class=\"text-sm\" style=\"color: var(--muted)\">
            Include dimensions like <code>department</code>, <code>cost_center</code>, and <code>project_id</code> in all postings. Use <code>vat_code</code>/<code>ewt_code</code> where applicable. Accruals auto-reverse on match.
          </div>
        </div>
      </section>
    `;
  }

  function renderImportBudgets(tab) {
    const host = $('#contentHost');

    host.innerHTML = `
      <section class="card p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">${MOD_NAME.toUpperCase()}</div>
            <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h1>
          </div>
          <div class="btn-group flex flex-col sm:flex-row gap-3">
            <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="importBudgets()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
              </svg>
              Import CSV
            </button>
            <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="downloadTemplate()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Download Template
            </button>
          </div>
        </div>

        <div class="mt-4 border-t border-[var(--ring)] pt-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="card p-4">
              <div class="font-semibold mb-3" style="color: var(--ink)">Import Instructions</div>
              <div class="space-y-2 text-sm" style="color: var(--muted)">
                <p>• Download the CSV template first</p>
                <p>• Fill in department, period, and planned amounts</p>
                <p>• Upload the completed CSV file</p>
                <p>• Review and confirm the import</p>
              </div>
            </div>
            <div class="card p-4">
              <div class="font-semibold mb-3" style="color: var(--ink)">CSV Format</div>
              <div class="text-sm" style="color: var(--muted)">
                <p><strong>Columns required:</strong></p>
                <ul class="mt-2 space-y-1">
                  <li>• Department (text)</li>
                  <li>• Period (YYYY-MM format)</li>
                  <li>• PlannedAmount (number)</li>
                  <li>• Notes (optional text)</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="mt-6">
            <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center">
              <div class="text-4xl mb-4">📁</div>
              <p class="text-lg font-medium mb-2" style="color: var(--ink)">Drop CSV file here or click to browse</p>
              <p class="text-sm" style="color: var(--muted)">Supports CSV files up to 10MB</p>
              <input type="file" accept=".csv" class="hidden" id="csvFileInput" onchange="handleFileSelect(this)">
              <button class="btn btn-brand mt-4" onclick="document.getElementById('csvFileInput').click()">Choose File</button>
            </div>
          </div>
        </div>
      </section>
    `;
  }

  async function route(){
    const {module, tab} = decodeHash();
    if(module !== MOD_NAME){ location.hash = `#${encodeURIComponent(MOD_NAME)}/bud-plan`; return; }
    // persist selected tab
    localStorage.setItem('budget_active_tab', tab);
    await Loader.wrap(new Promise(r=>setTimeout(r,180)));
    markActiveTab(tab);
    renderView(tab);
    // move focus to content for accessibility when navigating
    $('#contentHost')?.focus({preventScroll:true});
  }

  window.addEventListener('hashchange', route);
  window.addEventListener('DOMContentLoaded', ()=>{
    // restore last tab if no hash
    if(!location.hash){
      const last = localStorage.getItem('budget_active_tab') || 'bud-plan';
      location.hash = `#${encodeURIComponent(MOD_NAME)}/${last}`;
    }

    // Initialize all functionality
    initSidebar();
    initProfileMenu();

    // Initialize notification system
    setTimeout(() => {
      if (window.NotificationCenter) {
        window.NotificationCenter.init();
      }
    }, 100);

    route();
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
    
    // Initialize on load
    initDarkModeOnLoad();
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
        { term: 'Budget Planning', description: 'Strategic financial allocation', category: 'Budget' }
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
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-white-700 transition-colors" data-type="action" data-url="General Ledger.php" data-name="New Journal Entry">
              <div class="text-2xl">✏️</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">New Journal Entry</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Record a new transaction</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-white-700 transition-colors" data-type="action" data-url="Accounts Receivable.php" data-name="Create Invoice">
              <div class="text-2xl">📄</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Create Invoice</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Generate new invoice</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-white-700 transition-colors" data-type="action" data-url="Budget Management.php" data-name="Create Budget">
              <div class="text-2xl">📊</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Create Budget</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Set up department budget</div>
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
      const baseClasses = `search-result-item ${selectedClass} flex items-center gap-3 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-white-700 transition-colors border-b border-gray-100 dark:border-gray-700 last:border-b-0`;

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
            <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-white-700 transition-colors border-b border-gray-100 dark:border-gray-700" data-type="action" data-url="Accounts Receivable.php" data-name="Create Invoice">
              <div class="text-3xl">📄</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Create Invoice</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Generate new invoice</div>
              </div>
            </div>
            <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-white-700 transition-colors" data-type="action" data-url="Budget Management.php" data-name="Create Budget">
              <div class="text-3xl">📊</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Create Budget</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Set up department budget</div>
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

    // Initialize loading screen on page load
    document.addEventListener('DOMContentLoaded', () => {
      // Start loading screen immediately (same as Accounts Payable)
      initLoadingScreen();

      // Initialize dark mode
      initDarkMode();
      initSearch();
    });

  // Notification system (centralized)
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

  function clearAllNotifications() {
    if (window.NotificationCenter && typeof window.NotificationCenter.clearAll === 'function') {
      window.NotificationCenter.clearAll();
      return;
    }
    const list = document.getElementById('notificationList');
    if (list) {
      list.innerHTML = '<div class="p-4 text-center text-gray-500 text-sm">No new notifications</div>';
    }
    const badge = document.getElementById('notificationBadge');
    if (badge) {
      badge.classList.add('hidden');
    }
  }

  // ===== API FUNCTIONS =====

  // Fetch current budgets with silent fallback
  async function fetchCurrentBudgets() {
    try {
      const response = await fetch('api/v1/budgets.php?action=list&type=current', {
        method: 'GET',
        credentials: 'include',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }

      const contentType = response.headers.get('content-type');
      if (contentType && contentType.includes('text/html')) {
        throw new Error('Authentication required');
      }

      const data = await response.json();
      if (data.success) {
        // Update global data with API response
        budgetsData = data.data;
        return data.data;
      } else {
        throw new Error(data.message || 'API returned error');
      }
    } catch (error) {
      // Silent fallback - return current global data
      return budgetsData;
    }
  }

  // Fetch budget variance with silent fallback
  async function fetchBudgetVariance() {
    try {
      const response = await fetch('api/v1/budgets.php?action=variance', {
        method: 'GET',
        credentials: 'include',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }

      const contentType = response.headers.get('content-type');
      if (contentType && contentType.includes('text/html')) {
        throw new Error('Authentication required');
      }

      const data = await response.json();
      if (data.success) {
        return data.data;
      } else {
        throw new Error(data.message || 'API returned error');
      }
    } catch (error) {
      // Silent fallback - calculate variance from current global data
      return budgetsData.map(budget => ({
        department: budget.department,
        planned: budget.planned_amount,
        actual: budget.actual_amount,
        variance: budget.variance,
        percent: budget.variance_percent
      }));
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

  // ===== GLOBAL BUDGET DATA =====
  let budgetsData = [
    {
      id: 1,
      department: 'Sales',
      period: '2025-08',
      planned_amount: 15000,
      actual_amount: 14200,
      variance: 800,
      variance_percent: 5.3,
      notes: 'Campaign Q3',
      status: 'active'
    },
    {
      id: 2,
      department: 'Marketing',
      period: '2025-08',
      planned_amount: 8500,
      actual_amount: 9200,
      variance: -700,
      variance_percent: -8.2,
      notes: 'Digital ads',
      status: 'active'
    },
    {
      id: 3,
      department: 'Operations',
      period: '2025-08',
      planned_amount: 12000,
      actual_amount: 11800,
      variance: 200,
      variance_percent: 1.7,
      notes: 'Office supplies',
      status: 'active'
    },
    {
      id: 4,
      department: 'HR',
      period: '2025-08',
      planned_amount: 6500,
      actual_amount: 6300,
      variance: 200,
      variance_percent: 3.1,
      notes: 'Training programs',
      status: 'active'
    }
  ];

  // ===== ACTION FUNCTIONS =====

  // Create budget
  function createBudget() {
    openModal({
      title: 'Create New Budget',
      bodyHTML: $('#tpl-addBudget').innerHTML,
      primaryText: 'Create Budget',
      onPrimary: async () => {
        const form = document.getElementById('formAddBudget');
        if (!form) return;

        const department = form.querySelector('input[placeholder*="Sales"]')?.value;
        const period = form.querySelector('input[type="month"]')?.value;
        const plannedAmount = parseFloat(form.querySelector('input[type="number"]')?.value);
        const notes = form.querySelector('input[placeholder*="Optional"]')?.value;

        if (!department || !period || isNaN(plannedAmount)) {
          throw new Error('Please fill in all required fields');
        }

        // Check if department already exists
        if (budgetsData.some(b => b.department.toLowerCase() === department.toLowerCase())) {
          throw new Error('A budget for this department already exists');
        }

        // Add new budget
        const newBudget = {
          id: Math.max(...budgetsData.map(b => b.id)) + 1,
          department: department,
          period: period,
          planned_amount: plannedAmount,
          actual_amount: 0,
          variance: plannedAmount,
          variance_percent: 100,
          notes: notes || '',
          status: 'active'
        };

        budgetsData.push(newBudget);

        // Refresh the current view
        const currentTab = decodeHash().tab;
        if (currentTab === 'bud-cur') {
          renderBudgetMonitoring(budgetsData);
        }

        toast('Budget created successfully!', 'success');
      }
    });
  }

  // Edit budget
  function editBudget(department) {
    const budget = budgetsData.find(b => b.department === department);
    if (!budget) {
      toast('Budget not found', 'error');
      return;
    }

    openModal({
      title: 'Edit Budget',
      bodyHTML: $('#tpl-editBudget').innerHTML,
      primaryText: 'Update Budget',
      onPrimary: async () => {
        const form = document.getElementById('formEditBudget');
        if (!form) return;

        const newDepartment = form.querySelector('input[value*="Sales"]')?.value || budget.department;
        const period = form.querySelector('input[type="month"]')?.value || budget.period;
        const plannedAmount = parseFloat(form.querySelector('input[type="number"]')?.value || budget.planned_amount);
        const notes = form.querySelector('input[value*="Adjust"]')?.value || budget.notes;

        if (!newDepartment || !period || isNaN(plannedAmount)) {
          throw new Error('Please fill in all required fields');
        }

        // Check if new department name conflicts with existing (excluding current)
        if (budgetsData.some(b => b.id !== budget.id && b.department.toLowerCase() === newDepartment.toLowerCase())) {
          throw new Error('A budget for this department already exists');
        }

        // Update budget
        budget.department = newDepartment;
        budget.period = period;
        budget.planned_amount = plannedAmount;
        budget.variance = plannedAmount - budget.actual_amount;
        budget.variance_percent = budget.actual_amount > 0 ? ((budget.variance / budget.actual_amount) * 100) : 100;
        budget.notes = notes;

        // Refresh the current view
        const currentTab = decodeHash().tab;
        if (currentTab === 'bud-cur') {
          renderBudgetMonitoring(budgetsData);
        } else if (currentTab === 'bud-var') {
          renderBudgetVariance(budgetsData);
        }

        toast('Budget updated successfully!', 'success');
      }
    });
  }

  // Delete budget
  function deleteBudget(department) {
    if (!confirm(`Are you sure you want to delete the budget for ${department}?\n\nThis action cannot be undone.`)) {
      return;
    }

    // Remove budget from data
    const index = budgetsData.findIndex(b => b.department === department);
    if (index === -1) {
      toast('Budget not found', 'error');
      return;
    }

    budgetsData.splice(index, 1);

    // Refresh the current view
    const currentTab = decodeHash().tab;
    if (currentTab === 'bud-cur') {
      renderBudgetMonitoring(budgetsData, BUD_TABS.find(t => t.id === currentTab));
    } else if (currentTab === 'bud-var') {
      renderBudgetVariance(budgetsData, BUD_TABS.find(t => t.id === currentTab));
    }

    toast(`Budget for ${department} deleted successfully!`, 'success');
  }

  // Export budgets
  function exportBudgets() {
    try {
      // Create CSV content
      const headers = ['Department', 'Period', 'Planned Amount', 'Actual Amount', 'Variance', 'Variance %', 'Notes', 'Status'];
      const csvContent = [
        headers.join(','),
        ...budgetsData.map(budget => [
          `"${budget.department}"`,
          budget.period,
          budget.planned_amount,
          budget.actual_amount,
          budget.variance,
          budget.variance_percent.toFixed(2),
          `"${budget.notes}"`,
          budget.status
        ].join(','))
      ].join('\n');

      // Create and download file
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      const url = URL.createObjectURL(blob);
      link.setAttribute('href', url);
      link.setAttribute('download', `budgets_${new Date().toISOString().split('T')[0]}.csv`);
      link.style.visibility = 'hidden';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);

      toast('Budgets exported successfully!', 'success');
    } catch (error) {
      console.error('Export failed:', error);
      toast('Failed to export budgets', 'error');
    }
  }

  // Duplicate budget
  function duplicateBudget() {
    if (budgetsData.length === 0) {
      toast('No budgets to duplicate', 'error');
      return;
    }

    const lastBudget = budgetsData[budgetsData.length - 1];
    const duplicatedBudget = {
      ...lastBudget,
      id: Math.max(...budgetsData.map(b => b.id)) + 1,
      department: `${lastBudget.department} (Copy)`,
      status: 'active'
    };

    budgetsData.push(duplicatedBudget);

    // Refresh the current view
    const currentTab = decodeHash().tab;
    if (currentTab === 'bud-cur') {
      renderBudgetMonitoring(budgetsData);
    }

    toast('Budget duplicated successfully!', 'success');
  }

  // Generate budget report
  function generateBudgetReport() {
    const totalPlanned = budgetsData.reduce((sum, b) => sum + b.planned_amount, 0);
    const totalActual = budgetsData.reduce((sum, b) => sum + b.actual_amount, 0);
    const totalVariance = totalPlanned - totalActual;
    const avgVariancePercent = budgetsData.length > 0 ?
      budgetsData.reduce((sum, b) => sum + b.variance_percent, 0) / budgetsData.length : 0;

    const report = `
Budget Report - ${new Date().toLocaleDateString()}

SUMMARY:
- Total Departments: ${budgetsData.length}
- Total Planned: ₱${formatCurrency(totalPlanned)}
- Total Actual: ₱${formatCurrency(totalActual)}
- Total Variance: ₱${formatCurrency(totalVariance)}
- Average Variance: ${avgVariancePercent.toFixed(2)}%

DEPARTMENT BREAKDOWN:
${budgetsData.map(b => `${b.department}: ₱${formatCurrency(b.planned_amount)} planned, ₱${formatCurrency(b.actual_amount)} actual (${b.variance_percent >= 0 ? '+' : ''}${b.variance_percent.toFixed(2)}%)`).join('\n')}
    `.trim();

    // Copy to clipboard
    navigator.clipboard.writeText(report).then(() => {
      toast('Budget report copied to clipboard!', 'success');
    }).catch(() => {
      toast('Report generated (copy manually)', 'success');
      console.log('Budget Report:\n', report);
    });
  }

  // View variance details
  function viewVarianceDetails(department) {
    const budget = budgetsData.find(b => b.department === department);
    if (!budget) {
      toast('Budget not found', 'error');
      return;
    }

    const details = `
Variance Details for ${department}

Period: ${budget.period}
Planned Amount: ₱${formatCurrency(budget.planned_amount)}
Actual Amount: ₱${formatCurrency(budget.actual_amount)}
Variance: ₱${formatCurrency(budget.variance)} (${budget.variance_percent >= 0 ? '+' : ''}${budget.variance_percent.toFixed(2)}%)
Status: ${budget.status}

Notes: ${budget.notes || 'No notes'}
    `.trim();

    openModal({
      title: `Variance Details - ${department}`,
      bodyHTML: `<pre style="white-space: pre-wrap; font-family: inherit; color: var(--ink);">${details}</pre>`,
      primaryText: 'Close'
    });
  }

  // Generate variance report
  function generateVarianceReport() {
    const overBudget = budgetsData.filter(b => b.variance < 0);
    const underBudget = budgetsData.filter(b => b.variance > 0);
    const onBudget = budgetsData.filter(b => b.variance === 0);

    const report = `
Variance Analysis Report - ${new Date().toLocaleDateString()}

OVER BUDGET (${overBudget.length} departments):
${overBudget.map(b => `${b.department}: ₱${formatCurrency(Math.abs(b.variance))} over (${b.variance_percent.toFixed(2)}%)`).join('\n')}

UNDER BUDGET (${underBudget.length} departments):
${underBudget.map(b => `${b.department}: ₱${formatCurrency(b.variance)} under (${b.variance_percent.toFixed(2)}%)`).join('\n')}

ON BUDGET (${onBudget.length} departments):
${onBudget.map(b => b.department).join('\n')}

RECOMMENDATIONS:
${overBudget.length > 0 ? '- Review spending in over-budget departments\n' : ''}${underBudget.length > 0 ? '- Consider reallocating under-budget amounts\n' : ''}${onBudget.length > 0 ? '- Maintain current spending levels for on-budget departments\n' : ''}
    `.trim();

    navigator.clipboard.writeText(report).then(() => {
      toast('Variance report copied to clipboard!', 'success');
    }).catch(() => {
      toast('Report generated (copy manually)', 'success');
      console.log('Variance Report:\n', report);
    });
  }

  // Forecast budget
  function forecastBudget() {
    const avgGrowth = 8.5; // 8.5% average growth
    const forecastData = budgetsData.map(budget => ({
      department: budget.department,
      current: budget.planned_amount,
      forecast: budget.planned_amount * (1 + avgGrowth / 100),
      growth: avgGrowth
    }));

    const forecastText = forecastData.map(f =>
      `${f.department}: ₱${formatCurrency(f.current)} → ₱${formatCurrency(f.forecast)} (+${f.growth}%)`
    ).join('\n');

    openModal({
      title: 'Budget Forecast (Next Period)',
      bodyHTML: `<pre style="white-space: pre-wrap; font-family: inherit; color: var(--ink);">${forecastText}</pre>`,
      primaryText: 'Close'
    });
  }

  // Adjust budgets
  function adjustBudgets() {
    const adjustmentOptions = `
Choose adjustment type:

1. Percentage Increase/Decrease
2. Fixed Amount Adjustment
3. Reset to Zero
4. Balance Across Departments

Note: This is a demo feature. In a real system, this would apply to all selected budgets.
    `.trim();

    openModal({
      title: 'Budget Adjustment Tools',
      bodyHTML: `<pre style="white-space: pre-wrap; font-family: inherit; color: var(--ink);">${adjustmentOptions}</pre>`,
      primaryText: 'Close'
    });
  }

  // Import budgets
  function importBudgets() {
    openModal({
      title: 'Import Budgets (CSV)',
      bodyHTML: $('#tpl-import').innerHTML,
      primaryText: 'Import',
      onPrimary: async () => {
        const fileInput = document.getElementById('csvInput');
        const file = fileInput?.files?.[0];

        if (!file) {
          throw new Error('Please select a CSV file');
        }

        if (!file.name.toLowerCase().endsWith('.csv')) {
          throw new Error('File must be a CSV file');
        }

        // Simulate file processing
        await new Promise(resolve => setTimeout(resolve, 1000));

        toast('CSV import completed successfully!', 'success');
      }
    });
  }

  // Download template
  function downloadTemplate() {
    const template = `Department,Period,PlannedAmount,Notes
Sales,2025-09,15000,Campaign Q4
Marketing,2025-09,8500,Digital marketing
Operations,2025-09,12000,Office expenses
HR,2025-09,6500,Training and development`;

    const blob = new Blob([template], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'budget_template.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    toast('Template downloaded successfully!', 'success');
  }

  // Handle file select
  function handleFileSelect(input) {
    const file = input.files[0];
    if (file) {
      toast(`Selected file: ${file.name}`);
      // File processing would happen here in a real implementation
    }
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
  </script>
  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script src="includes/notify-compat.js"></script>
</body>
</html>
