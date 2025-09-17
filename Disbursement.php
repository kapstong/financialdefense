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
  <title>Financial - Disbursement</title>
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

    /* Header / Navbar */
    .navbar{ background:var(--brand); color:#fff; height: 3.5rem; }
    .navbar *{ color:#fff !important; }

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
      background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.35);
      padding:.35rem .6rem; border-radius:.6rem; color:#fff !important;
    }
    .nav-input::placeholder{ color:#f1f5f9; }

    /* Cards / Buttons / Tabs */
    .card{ background:var(--card-bg); border-radius:14px; border:1px solid var(--card-border); box-shadow:0 6px 18px rgba(2,6,23,.04) }
    .btn{ display:inline-flex; align-items:center; justify-content:center; gap:.5rem; padding:0.75rem 1.5rem; border-radius:8px; font-weight:600; font-size:0.875rem; text-decoration:none; transition:all 0.2s; border:none; cursor:pointer; min-height:44px; color:var(--ink) }
    .btn-brand{ background:var(--brand); color:#fff !important } .btn-brand:hover{ background:var(--brand-600); transform:translateY(-1px); }
    .btn-soft{ background:var(--card-bg); border:1px solid var(--card-border); color:var(--ink) } .btn-soft:hover{ background:rgba(31,41,55,.92); transform:translateY(-1px); }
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
    
    /* Dark mode variables */
    html.dark {
      --ink: #e5e7eb;
      --muted: #9ca3af;
      --card-bg: rgba(17,24,39,.92);
      --card-border: rgba(71,85,105,.55);
    }
    
    html.dark .card { box-shadow:0 16px 48px rgba(0,0,0,.5); }
    html.dark .btn{ color:var(--ink); }
    html.dark .btn-soft{ background:var(--card-bg); border-color:var(--card-border); color:var(--ink); }
    html.dark .btn-soft:hover{ background:rgba(31,41,55,.92); }
    html.dark .tab-pill { color: var(--ink); border-color: var(--card-border); }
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
     
    /* Disbursement Option Buttons */
    .disbursement-option-btn {
      min-height: 120px;
      padding: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 12px;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }
    
    .disbursement-option-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .disbursement-option-btn .flex {
      width: 100%;
      height: 100%;
    }
    
    .disbursement-option-btn .text-3xl {
      margin-bottom: 0.5rem;
    }
    
    .disbursement-option-btn .font-semibold {
      margin-bottom: 0.25rem;
      line-height: 1.2;
    }
    
    .disbursement-option-btn .text-xs {
      line-height: 1.3;
      max-width: 100%;
      word-wrap: break-word;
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

     /* ===== MODAL STYLES ===== */
     .modal {
       position: fixed;
       inset: 0;
       z-index: 60;
       display: none;
       align-items: center;
       justify-content: center;
       padding: 1rem;
     }

     .modal.active {
       display: flex;
     }

     .modal-backdrop {
       position: absolute;
       inset: 0;
       background: rgba(0, 0, 0, 0.5);
       backdrop-filter: blur(4px);
     }

     .modal-panel {
       position: relative;
       background: var(--card-bg);
       border-radius: 12px;
       box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
       border: 1px solid var(--card-border);
       max-width: 90vw;
       max-height: 90vh;
       overflow-y: auto;
       z-index: 61;
     }

     /* Dark mode modal styles */
     html.dark .modal-panel {
       background: rgba(15, 23, 42, 0.95);
       border-color: rgba(51, 65, 85, 0.55);
     }

     /* Button styles for modals */
     .btn-blue {
       background: #3b82f6;
       color: white;
       border: none;
     }

     .btn-blue:hover {
       background: #2563eb;
     }

     .btn-green {
       background: #10b981;
       color: white;
       border: none;
     }

     .btn-green:hover {
       background: #059669;
     }

     .btn-yellow {
       background: #f59e0b;
       color: white;
       border: none;
     }

     .btn-yellow:hover {
       background: #d97706;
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
        <h2 class="text-2xl font-bold text-white mb-2">Loading Disbursement</h2>
        <p class="text-slate-300 text-sm">Preparing your disbursement overview...</p>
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
        <span class="font-semibold" style="color: var(--ink)">Disbursement</span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2">
        <!-- href format: #Module/tabId -->
        <a class="tab-pill" href="#Disbursement/disb-rec">Records</a>
        <a class="tab-pill" href="#Disbursement/disb-fund">Fund Transfers</a>
        <a class="tab-pill" href="#Disbursement/disb-vendor">Vendor Payments</a>
        <a class="tab-pill" href="#Disbursement/disb-payroll">Payroll</a>
        <a class="tab-pill" href="#Disbursement/disb-refunds">Refunds</a>
        <a class="tab-pill" href="#Disbursement/disb-advances">Advances</a>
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
        <a class="sidebar-item" href="Collections.php"><span>Collections</span></a>
        <a class="sidebar-item" href="Accounts Payable.php"><span>Accounts Payable</span></a>
        <a class="sidebar-item active" href="Disbursement.php"><span>Disbursement</span></a>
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
               <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Disbursement</h2>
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

    /* live clock */
    (function(){
      const t=$('#liveTime'), d=$('#liveDate'), tm=$('#liveTimeMobile'), dm=$('#liveDateMobile'); let is24=localStorage.getItem('fmt24')==='1';
      const fD=n=>new Intl.DateTimeFormat(undefined,{year:'numeric',month:'short',day:'2-digit',weekday:'short'}).format(n);
      const fT=n=>new Intl.DateTimeFormat(undefined,{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:!is24}).format(n);
      function tick(){const n=new Date(); if(d) d.textContent=fD(n); if(t) t.textContent=fT(n); if(dm) dm.textContent=fD(n); if(tm) tm.textContent=fT(n);}
      t?.addEventListener('click',()=>{is24=!is24; localStorage.setItem('fmt24',is24?'1':'0'); tick();});
      tick(); setInterval(tick,1000); $('#clockWrap')?.classList.remove('hidden');
    })();

    /* --------- Disbursement tabs + view --------- */
    const DISB_TABS = [
      { id:'disb-rec',  label:'Disbursement Records' },
      { id:'disb-fund', label:'Fund Transfers' },
      { id:'disb-vendor', label:'Vendor Payments' },
      { id:'disb-payroll', label:'Payroll Disbursements' },
      { id:'disb-refunds', label:'Refunds & Returns' },
      { id:'disb-advances', label:'Employee Advances' },
    ];

    function decodeHash(){
      const h=(location.hash||'#Disbursement/disb-rec').slice(1);
      const [mod, tab]=h.split('/');
      return { module: decodeURIComponent(mod||'Disbursement'), tab: decodeURIComponent(tab||'disb-rec') };
    }

    function markActiveTab(tabId){
      $$('#contextTabs .tab-pill').forEach(a=>{
        a.classList.toggle('active', a.getAttribute('href') === `#Disbursement/${tabId}`);
      });
    }

    async function renderView(tabId){
      const tab = DISB_TABS.find(t=>t.id===tabId) || DISB_TABS[0];
      const host = $('#contentHost');

      // Show loading state
      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">DISBURSEMENT</div>
              <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h2>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="showAddDisbursementModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Disbursement
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportData()">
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
        let data = [];
        let summary = { total_disbursements: 0, pending_count: 0, month_total: 0, avg_amount: 0 };

        switch(tabId) {
          case 'disb-rec':
            data = await fetchDisbursements('');
            summary = await fetchDisbursementSummary();
            break;
          case 'disb-fund':
            data = await fetchDisbursements('type=fund_transfer');
            summary = await fetchDisbursementSummary();
            break;
          case 'disb-vendor':
            data = await fetchDisbursements('type=vendor_payment');
            summary = await fetchDisbursementSummary();
            break;
          case 'disb-payroll':
            data = await fetchDisbursements('type=payroll');
            summary = await fetchDisbursementSummary();
            break;
          case 'disb-refunds':
            data = await fetchDisbursements('type=refund');
            summary = await fetchDisbursementSummary();
            break;
          case 'disb-advances':
            data = await fetchDisbursements('type=advance');
            summary = await fetchDisbursementSummary();
            break;
          default:
            data = await fetchDisbursements('');
            summary = await fetchDisbursementSummary();
        }

        // Ensure data is an array
        if (!Array.isArray(data)) {
          console.warn('API returned non-array data:', data);
          data = [];
        }

        renderDisbursementsTable(data, summary, tab);

      } catch (error) {
        console.error('Error loading data:', error);
        host.innerHTML = `
          <section class="card p-5">
            <div class="flex items-center justify-between">
              <div>
                <div class="text-xs uppercase tracking-wide text-[var(--muted)]">DISBURSEMENT</div>
                <h2 class="text-xl font-bold">${tab.label}</h2>
              </div>
              <div class="flex gap-2">
                <button class="btn btn-soft" onclick="showAddDisbursementModal()">+ Add Disbursement</button>
                <button class="btn btn-brand" onclick="exportData()">Export</button>
              </div>
            </div>
            <div class="mt-4 text-center py-12">
              <div class="text-red-500 mb-4">⚠️ Error loading data</div>
              <p class="text-[var(--muted)] text-sm">Please try refreshing the page</p>
              <button class="btn btn-brand mt-4" onclick="handleHashChange()">Retry</button>
            </div>
          </section>
        `;
      }
    }

    function renderDisbursementsTable(disbursements, summary, tab) {
      const host = $('#contentHost');

      // Enhanced filters section
      const filtersHTML = `
        <div class="mb-6 p-4 border border-[var(--card-border)] rounded-lg">
          <h3 class="text-sm font-semibold mb-3" style="color: var(--ink)">Filters & Search</h3>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
              <label class="block text-xs text-[var(--muted)] mb-1">Date Range</label>
              <select id="dateFilter" class="w-full text-sm border rounded px-2 py-1">
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month" selected>This Month</option>
                <option value="quarter">This Quarter</option>
                <option value="year">This Year</option>
                <option value="custom">Custom Range</option>
              </select>
            </div>
            <div>
              <label class="block text-xs text-[var(--muted)] mb-1">Payment Method</label>
              <select id="methodFilter" class="w-full text-sm border rounded px-2 py-1">
                <option value="">All Methods</option>
                <option value="cash">Cash</option>
                <option value="check">Check</option>
                <option value="bank_transfer">Bank Transfer</option>
                <option value="online">Online Payment</option>
              </select>
            </div>
            <div>
              <label class="block text-xs text-[var(--muted)] mb-1">Status</label>
              <select id="statusFilter" class="w-full text-sm border rounded px-2 py-1">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </div>
            <div>
              <label class="block text-xs text-[var(--muted)] mb-1">Search</label>
              <input id="searchFilter" type="text" placeholder="Reference, vendor, description..." class="w-full text-sm border rounded px-2 py-1">
            </div>
          </div>
          <div class="flex gap-2 mt-3">
            <button onclick="applyFilters()" class="btn btn-brand text-sm">Apply Filters</button>
            <button onclick="clearFilters()" class="btn btn-soft text-sm">Clear</button>
            <button onclick="exportFiltered()" class="btn btn-soft text-sm">📊 Export Filtered</button>
          </div>
        </div>
      `;

      const tableRows = disbursements.length > 0 ? disbursements.map(disbursement => `
        <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
          <td class="p-4" style="color: var(--ink)">
            <div class="font-medium">${formatDate(disbursement.payment_date || disbursement.disbursement_date)}</div>
            <div class="text-sm text-[var(--muted)]">${disbursement.disbursement_number}</div>
          </td>
          <td class="p-4" style="color: var(--ink)">
            <div class="font-medium">${disbursement.vendor_name || 'N/A'}</div>
            <div class="text-sm text-[var(--muted)]">${disbursement.payment_method || ''}</div>
          </td>
          <td class="p-4 text-right font-bold text-lg">
            <span class="text-red-600">₱${formatCurrency(disbursement.amount)}</span>
            <div class="text-sm text-[var(--muted)] text-right">${disbursement.reference_number || ''}</div>
          </td>
          <td class="p-4 text-center">
            <span class="px-3 py-1.5 rounded-full text-sm font-medium ${
              disbursement.status === 'completed' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' :
              disbursement.status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' :
              disbursement.status === 'approved' ? 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200' :
              disbursement.status === 'cancelled' ? 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' :
              'bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200'
            }">${disbursement.status}</span>
          </td>
          <td class="p-4 text-center">
            <div class="flex items-center justify-center gap-2">
              <button onclick="viewDisbursement(${disbursement.id})" class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50" title="View Details">View</button>
              ${disbursement.status !== 'completed' ? `
                <button onclick="editDisbursement(${disbursement.id})" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium px-2 py-1 rounded hover:bg-yellow-50" title="Edit">Edit</button>
                <button onclick="deleteDisbursement(${disbursement.id})" class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50" title="Delete">Delete</button>
              ` : ''}
              <button onclick="printDisbursement(${disbursement.id})" class="text-gray-600 hover:text-gray-800 text-sm font-medium px-2 py-1 rounded hover:bg-gray-50" title="Print">Print</button>
            </div>
          </td>
        </tr>
      `).join('') : `
        <tr>
          <td colspan="5" class="p-6 text-center text-lg" style="color: var(--muted)">
            <div class="text-4xl mb-2">💸</div>
            <div class="font-medium">No disbursements found</div>
            <div class="text-sm">Start by creating a new disbursement</div>
          </td>
        </tr>
      `;

      // Enhanced summary cards
      const summaryCards = `
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 mb-6">
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Amount</div>
            <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">₱${formatCurrency(summary.total_disbursements || 0)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">All Disbursements</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Pending</div>
            <div class="text-xl md:text-2xl font-bold text-yellow-600 mb-2">${summary.pending_count || 0}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Awaiting Approval</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">This Month</div>
            <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">₱${formatCurrency(summary.month_total || 0)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Month to Date</div>
          </div>
          <div class="card p-4 text-center">
            <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Avg Amount</div>
            <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">₱${formatCurrency(summary.avg_amount || 0)}</div>
            <div class="text-sm font-medium" style="color: var(--muted)">Average Payment</div>
          </div>
        </div>
      `;

      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">DISBURSEMENT</div>
              <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h2>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="showAddDisbursementModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Disbursement
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="showBulkActionsModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Bulk Actions
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportData()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Export
              </button>
            </div>
          </div>

          ${summaryCards}
          ${filtersHTML}

          <div class="table-responsive">
            <table class="w-full text-base">
              <thead class="bg-slate-50 dark:bg-gray-700">
                <tr>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Date & Reference</th>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Payee & Method</th>
                  <th class="text-right p-4 font-semibold" style="color: var(--ink)">Amount & Ref #</th>
                  <th class="text-center p-4 font-semibold" style="color: var(--ink)">Status</th>
                  <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
                </tr>
              </thead>
              <tbody>
                ${tableRows}
              </tbody>
            </table>
          </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
              <div class="card p-4">
                <div class="font-semibold mb-2" style="color: var(--ink)">Quick Actions</div>
                <div class="space-y-2">
                  <button class="btn btn-soft w-full text-left text-sm" onclick="showPayBillModal()">💰 Pay Vendor Bill</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="showPayrollDisbursementModal()">👥 Payroll Disbursement</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="showEmployeeAdvanceModal()">🏦 Employee Advance</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="showRefundModal()">↩️ Process Refund</button>
                </div>
              </div>
              <div class="card p-4">
                <div class="font-semibold mb-2" style="color: var(--ink)">Department Integration</div>
                <div class="space-y-2">
                  <button class="btn btn-soft w-full text-left text-sm" onclick="showHRIntegration()">👥 HR Payroll</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="showProcurementPayments()">📦 Procurement</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="showFleetExpenses()">🚗 Fleet & Transport</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="showFacilitiesPayments()">🏢 Facilities</button>
                </div>
              </div>
              <div class="card p-4">
                <div class="font-semibold mb-2" style="color: var(--ink)">Reports & Analytics</div>
                <div class="space-y-2">
                  <button class="btn btn-soft w-full text-left text-sm" onclick="generateCashFlowReport()">📊 Cash Flow Report</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="generateVendorPaymentReport()">🏪 Vendor Payment Report</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="generateTaxWithholdingReport()">🧾 Tax Withholding</button>
                  <button class="btn btn-soft w-full text-left text-sm" onclick="generateComplianceReport()">📋 PH Compliance</button>
                </div>
              </div>
            </div>
          </div>
        </section>
      `;
    }

    async function route(){
      const {module, tab} = decodeHash();
      if(module !== 'Disbursement'){ location.hash = '#Disbursement/disb-rec'; return; }
      await Loader.wrap(new Promise(r=>setTimeout(r,180)));
      markActiveTab(tab);
      renderView(tab);
    }

    window.addEventListener('hashchange', route);
    window.addEventListener('DOMContentLoaded', ()=>{
      if(!location.hash) location.hash = '#Disbursement/disb-rec';
      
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
        { id: 'budget', name: 'Budget Management', url: 'Budget Management.php', icon: '📊', description: 'Financial planning and budgets' },
        { id: 'reports', name: 'Reports', url: 'Reports.php', icon: '📑', description: 'Generate financial reports' }
      ],
      actions: [
        { id: 'new-journal', name: 'New Journal Entry', url: 'General Ledger.php', icon: '✏️', description: 'Record a new transaction', category: 'Transaction' },
        { id: 'new-invoice', name: 'Create Invoice', url: 'Accounts Receivable.php', icon: '📄', description: 'Generate new invoice', category: 'AR' },
        { id: 'record-payment', name: 'Record Payment', url: 'Collections.php', icon: '💰', description: 'Record customer payment', category: 'Collections' },
        { id: 'pay-bill', name: 'Pay Bill', url: 'Accounts Payable.php', icon: '💳', description: 'Process vendor payment', category: 'AP' },
        { id: 'process-disbursement', name: 'Process Disbursement', url: 'Disbursement.php', icon: '💸', description: 'Process payment disbursement', category: 'Disbursement' },
        { id: 'generate-report', name: 'Generate Report', url: 'Reports.php', icon: '📊', description: 'Create financial report', category: 'Reports' },
        { id: 'export-data', name: 'Export Data', url: '#', icon: '📤', description: 'Export financial data', category: 'Tools' }
      ],
      financialTerms: [
        { term: 'Cash Balance', description: 'Current available cash', category: 'KPI' },
        { term: 'Accounts Receivable', description: 'Money owed by customers', category: 'AR' },
        { term: 'Accounts Payable', description: 'Money owed to vendors', category: 'AP' },
        { term: 'Collections', description: 'Process of obtaining payments', category: 'Collections' },
        { term: 'Disbursement', description: 'Process of making payments', category: 'Disbursement' },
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
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Disbursement.php" data-name="Process Disbursement">
              <div class="text-2xl">💸</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Process Disbursement</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Process payment disbursement</div>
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
      Toast(`Searching for "${query}" across all modules...`);

      // Here you could implement a global search across all modules
      // For now, we'll just show a message
      setTimeout(() => {
        Toast('Global search feature coming soon! Try searching for specific modules or actions.');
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
            <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Disbursement.php" data-name="Process Disbursement">
              <div class="text-3xl">💸</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Process Disbursement</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Process payment disbursement</div>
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

    // ===== MODAL UTILITY FUNCTIONS =====

    // Mount modal helper function
    function d_mount(id, html) {
      let m = document.getElementById(id);
      if (!m) {
        m = document.createElement('div');
        m.id = id;
        m.className = 'modal';
        document.body.appendChild(m);
      }
      m.innerHTML = html;
      return m;
    }

    // Open modal helper function
    function d_open(id) {
      const m = document.getElementById(id);
      if (m) {
        m.classList.add('active');
        m.querySelector('.modal-panel')?.focus();
      }
    }

    // Close modal helper function
    function d_close(id) {
      const m = document.getElementById(id);
      if (m) {
        m.classList.remove('active');
      }
    }

    // ===== API FUNCTIONS =====

    // Fetch disbursements from API
    async function fetchDisbursements(params = '') {
      try {
        const url = params ? `api/v1/disbursements?${params}` : 'api/v1/disbursements';
        const response = await fetch(url, {credentials: 'include'});
        const data = await response.json();
        if (data.status === 'success') {
          return data.data || [];
        } else {
          throw new Error(data.message || 'Failed to fetch disbursements');
        }
      } catch (error) {
        console.error('Error fetching disbursements:', error);
        return []; // Return empty array on error
      }
    }

    // Fetch disbursement summary
    async function fetchDisbursementSummary() {
      try {
        const response = await fetch('api/v1/disbursements?summary=true', {credentials: 'include'});
        const data = await response.json();
        if (data.status === 'success') {
          return data.summary || { total_disbursements: 0, pending_count: 0, month_total: 0, avg_amount: 0 };
        } else {
          return { total_disbursements: 0, pending_count: 0, month_total: 0, avg_amount: 0 };
        }
      } catch (error) {
        console.error('Error fetching disbursement summary:', error);
        return { total_disbursements: 0, pending_count: 0, month_total: 0, avg_amount: 0 };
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

    // ===== ACTION FUNCTIONS =====

    // View disbursement details
    async function viewDisbursement(disbursementId) {
      try{
        const res=await fetch(`api/v1/disbursements?id=${disbursementId}`, { credentials:'include' });
        const j=await res.json();
        if(!(res.ok) || !(j.data&&j.data.length)) { Toast(j.message||'Not found','error'); return; }
        const d=j.data[0];
        const id='mViewDisb';
        const html = `
          <div class="modal-backdrop"></div>
          <div class="modal-panel card p-6 md:p-6 outline-none" tabindex="-1" style="width:min(560px,92vw);max-height:85vh;overflow:auto;">
            <div class="flex items-center justify-between mb-3">
              <h3 class="text-lg font-bold">Disbursement Details</h3>
              <button class="btn btn-soft js-close" type="button">Close</button>
            </div>
            <div class="grid md:grid-cols-2 gap-3 text-sm">
              <div><div class="text-slate-500">Number</div><div>${d.disbursement_number||('#'+d.id)}</div></div>
              <div><div class="text-slate-500">Vendor</div><div>${d.vendor_name||d.vendor_id||''}</div></div>
              <div><div class="text-slate-500">Date</div><div>${formatDate?formatDate(d.payment_date || d.disbursement_date):(d.payment_date || d.disbursement_date)}</div></div>
              <div><div class="text-slate-500">Method</div><div>${d.payment_method||''}</div></div>
              <div><div class="text-slate-500">Reference #</div><div>${d.reference_number||''}</div></div>
              <div><div class="text-slate-500">Status</div><div>${d.status||''}</div></div>
              <div class="md:col-span-2"><div class="text-slate-500">Description</div><div>${d.description||''}</div></div>
              <div><div class="text-slate-500">Amount</div><div>${formatCurrency?formatCurrency(d.amount):d.amount}</div></div>
            </div>
          </div>`;
        const m=d_mount(id, html); m.querySelectorAll('.js-close').forEach(b=>b.addEventListener('click', ()=>d_close(id))); d_open(id);
      }catch(e){ console.error(e); Toast('Failed to load disbursement','error'); }
    }

    // Edit disbursement
    async function editDisbursement(disbursementId) {
      try{
        const res=await fetch(`api/v1/disbursements?id=${disbursementId}`, { credentials:'include' });
        const j=await res.json();
        if(!(res.ok) || !(j.data&&j.data.length)) { Toast(j.message||'Not found','error'); return; }
        const d=j.data[0];
        const id='mEditDisb';
        const html = `
          <div class="modal-backdrop"></div>
          <div class="modal-panel card p-6 md:p-6 outline-none" tabindex="-1" style="width:min(760px,95vw);max-height:85vh;overflow:auto;">
            <div class="flex items-center justify-between mb-3">
              <h3 class="text-lg font-bold">Edit Disbursement</h3>
              <button class="btn btn-soft js-close" type="button">Close</button>
            </div>
            <form id="frmEditDisb" class="grid md:grid-cols-2 gap-3">
              <label class="text-sm">Date<input name="disbursement_date" type="date" value="${((d.payment_date || d.disbursement_date)||'').slice(0,10)}" class="w-full mt-1 border rounded px-2 py-1" required></label>
              <label class="text-sm">Method<select name="payment_method" class="w-full mt-1 border rounded px-2 py-1">
                ${['cash','check','bank_transfer'].map(m=>`<option value="${m}" ${d.payment_method===m?'selected':''}>${m}</option>`).join('')}
              </select></label>
              <label class="text-sm">Check #<input name="check_number" value="${d.check_number||''}" class="w-full mt-1 border rounded px-2 py-1"></label>
              <label class="text-sm">Bank Account<input name="bank_account" value="${d.bank_account||''}" class="w-full mt-1 border rounded px-2 py-1"></label>
              <label class="text-sm">Status<select name="status" class="w-full mt-1 border rounded px-2 py-1">
                ${['draft','completed','cancelled'].map(s=>`<option value="${s}" ${d.status===s?'selected':''}>${s}</option>`).join('')}
              </select></label>
              <label class="text-sm md:col-span-2">Notes<textarea name="notes" class="w-full mt-1 border rounded px-2 py-1">${d.notes||''}</textarea></label>
              <div class="md:col-span-2 flex items-center justify-end gap-2 mt-2">
                <button type="button" class="btn btn-soft js-close">Cancel</button>
                <button type="submit" class="btn btn-brand">Save Changes</button>
              </div>
            </form>
          </div>`;
        const m=d_mount(id, html);
        m.querySelectorAll('.js-close').forEach(b=>b.addEventListener('click', ()=>d_close(id)));
        m.querySelector('#frmEditDisb').onsubmit = async (ev)=>{
          ev.preventDefault(); const fd=new FormData(ev.target);
          const payload={
            payment_date: fd.get('disbursement_date'),
            payment_method: fd.get('payment_method'),
            check_number: fd.get('check_number')||null,
            bank_account: fd.get('bank_account')||null,
            status: fd.get('status'),
            notes: fd.get('notes')||null
          };
          try{ const res2=await fetch(`api/v1/disbursements?id=${disbursementId}`, { method:'PUT', credentials:'include', headers:{'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify(payload) }); const j2=await res2.json();
            if(res2.ok && (j2.success||j2.status==='success')){ Toast('Disbursement updated','success'); d_close(id); route?.(); }
            else { Toast(j2.message||'Failed to update disbursement','error'); }
          }catch(e){ console.error(e); Toast('Network error updating disbursement','error'); }
        };
        d_open(id);
      }catch(e){ console.error(e); Toast('Failed to load disbursement','error'); }
    }

    // Delete disbursement
    async function deleteDisbursement(disbursementId) {
      if (!confirm('Are you sure you want to delete this disbursement?')) {
        return;
      }

      try {
        const response = await fetch(`api/v1/disbursements?id=${disbursementId}`, {
          method: 'DELETE'
        });
        const data = await response.json();

        if (data.status === 'success') {
          Toast('Disbursement deleted successfully', 3000);
          route(); // Refresh the view
        } else {
          Toast(data.message || 'Failed to delete disbursement', 5000);
        }
      } catch (error) {
        console.error('Error deleting disbursement:', error);
        Toast('Error deleting disbursement', 5000);
      }
    }

    // ===== NEW ENHANCED MODAL FUNCTIONS =====

    // Filter and search functionality
    function applyFilters() {
      const dateFilter = $('#dateFilter')?.value || 'month';
      const methodFilter = $('#methodFilter')?.value || '';
      const statusFilter = $('#statusFilter')?.value || '';
      const searchFilter = $('#searchFilter')?.value || '';

      let params = [];
      if (methodFilter) params.push(`payment_method=${methodFilter}`);
      if (statusFilter) params.push(`status=${statusFilter}`);
      if (searchFilter) params.push(`search=${encodeURIComponent(searchFilter)}`);
      
      // Date range logic
      const now = new Date();
      let startDate, endDate;
      switch(dateFilter) {
        case 'today':
          startDate = endDate = now.toISOString().split('T')[0];
          break;
        case 'week':
          const weekStart = new Date(now.setDate(now.getDate() - now.getDay()));
          startDate = weekStart.toISOString().split('T')[0];
          endDate = new Date().toISOString().split('T')[0];
          break;
        case 'quarter':
          const quarter = Math.floor(now.getMonth() / 3);
          startDate = new Date(now.getFullYear(), quarter * 3, 1).toISOString().split('T')[0];
          endDate = new Date(now.getFullYear(), quarter * 3 + 3, 0).toISOString().split('T')[0];
          break;
        case 'year':
          startDate = `${now.getFullYear()}-01-01`;
          endDate = `${now.getFullYear()}-12-31`;
          break;
        default: // month
          startDate = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
          endDate = new Date(now.getFullYear(), now.getMonth() + 1, 0).toISOString().split('T')[0];
      }
      
      if (startDate && endDate) {
        params.push(`start_date=${startDate}`);
        params.push(`end_date=${endDate}`);
      }

      // Reload current tab with filters
      const {tab} = decodeHash();
      const currentType = getCurrentTabType(tab);
      if (currentType) params.push(`type=${currentType}`);
      
      Toast('Applying filters...', 1000);
      fetchDisbursements(params.join('&')).then(data => {
        fetchDisbursementSummary().then(summary => {
          const tabObj = DISB_TABS.find(t => t.id === tab) || DISB_TABS[0];
          renderDisbursementsTable(data, summary, tabObj);
        });
      }).catch(err => {
        Toast('Error applying filters', 3000);
        console.error(err);
      });
    }

    function clearFilters() {
      $('#dateFilter').value = 'month';
      $('#methodFilter').value = '';
      $('#statusFilter').value = '';
      $('#searchFilter').value = '';
      applyFilters();
    }

    function getCurrentTabType(tabId) {
      const typeMap = {
        'disb-rec': '',
        'disb-fund': 'fund_transfer',
        'disb-vendor': 'vendor_payment',
        'disb-payroll': 'payroll',
        'disb-refunds': 'refund',
        'disb-advances': 'advance'
      };
      return typeMap[tabId] || '';
    }

    // Payroll Disbursement Modal
    async function showPayrollDisbursementModal() {
      const id = 'mPayrollDisb';
      const html = `
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-6 outline-none" tabindex="-1" style="width:min(800px,95vw);max-height:85vh;overflow:auto;">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold">🧑‍💼 Payroll Disbursement</h3>
            <button class="btn btn-soft js-close" type="button">Close</button>
          </div>
          <form id="formPayroll" class="space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
              <label class="text-sm">Payroll Period
                <select name="payroll_period" class="w-full mt-1 border rounded px-3 py-2" required>
                  <option value="">Select Period</option>
                  <option value="2024-01-01_2024-01-15">Jan 1-15, 2024</option>
                  <option value="2024-01-16_2024-01-31">Jan 16-31, 2024</option>
                  <option value="2024-02-01_2024-02-15">Feb 1-15, 2024</option>
                  <option value="2024-02-16_2024-02-29">Feb 16-29, 2024</option>
                </select>
              </label>
              <label class="text-sm">Department
                <select name="department" class="w-full mt-1 border rounded px-3 py-2">
                  <option value="">All Departments</option>
                  <option value="front_office">Front Office</option>
                  <option value="housekeeping">Housekeeping</option>
                  <option value="f_b">Food & Beverage</option>
                  <option value="kitchen">Kitchen</option>
                  <option value="maintenance">Maintenance</option>
                  <option value="admin">Administration</option>
                </select>
              </label>
              <label class="text-sm">Total Gross Amount
                <input name="gross_amount" type="number" step="0.01" class="w-full mt-1 border rounded px-3 py-2" required>
              </label>
              <label class="text-sm">Total Deductions
                <input name="total_deductions" type="number" step="0.01" class="w-full mt-1 border rounded px-3 py-2" required>
              </label>
              <label class="text-sm">Net Pay Amount
                <input name="net_amount" type="number" step="0.01" class="w-full mt-1 border rounded px-3 py-2" required readonly>
              </label>
              <label class="text-sm">Payment Date
                <input name="payment_date" type="date" class="w-full mt-1 border rounded px-3 py-2" value="${new Date().toISOString().slice(0,10)}" required>
              </label>
              <label class="text-sm">Payment Method
                <select name="payment_method" class="w-full mt-1 border rounded px-3 py-2" required>
                  <option value="bank_transfer">Bank Transfer</option>
                  <option value="cash">Cash</option>
                  <option value="check">Check</option>
                </select>
              </label>
              <label class="text-sm">Bank Account
                <input name="bank_account" class="w-full mt-1 border rounded px-3 py-2" placeholder="Account for payroll disbursement">
              </label>
            </div>
            <div class="border-t pt-4">
              <h4 class="font-semibold mb-2">📋 Tax Withholding (Philippines)</h4>
              <div class="grid md:grid-cols-3 gap-3">
                <label class="text-sm">Withholding Tax
                  <input name="withholding_tax" type="number" step="0.01" class="w-full mt-1 border rounded px-3 py-2">
                </label>
                <label class="text-sm">SSS Contribution
                  <input name="sss_contribution" type="number" step="0.01" class="w-full mt-1 border rounded px-3 py-2">
                </label>
                <label class="text-sm">PhilHealth
                  <input name="philhealth" type="number" step="0.01" class="w-full mt-1 border rounded px-3 py-2">
                </label>
                <label class="text-sm">Pag-IBIG
                  <input name="pagibig" type="number" step="0.01" class="w-full mt-1 border rounded px-3 py-2">
                </label>
              </div>
            </div>
            <label class="text-sm">Notes & Memo
              <textarea name="notes" class="w-full mt-1 border rounded px-3 py-2" rows="3" placeholder="Payroll details, special instructions..."></textarea>
            </label>
            <div class="flex gap-2 pt-4">
              <button type="button" class="btn btn-soft js-close">Cancel</button>
              <button type="submit" class="btn btn-brand">💼 Process Payroll</button>
            </div>
          </form>
        </div>
      `;
      
      const m = d_mount(id, html);
      m.querySelectorAll('.js-close').forEach(b => b.addEventListener('click', () => d_close(id)));
      
      // Auto-calculate net pay
      const grossInput = m.querySelector('[name="gross_amount"]');
      const deductionsInput = m.querySelector('[name="total_deductions"]');
      const netInput = m.querySelector('[name="net_amount"]');
      
      const updateNet = () => {
        const gross = parseFloat(grossInput.value) || 0;
        const deductions = parseFloat(deductionsInput.value) || 0;
        netInput.value = (gross - deductions).toFixed(2);
      };
      
      grossInput.addEventListener('input', updateNet);
      deductionsInput.addEventListener('input', updateNet);
      
      m.querySelector('#formPayroll').onsubmit = async (ev) => {
        ev.preventDefault();
        const fd = new FormData(ev.target);
        const payload = {
          disbursement_type: 'payroll',
          amount: parseFloat(fd.get('net_amount')),
          payment_date: fd.get('payment_date'),
          payment_method: fd.get('payment_method'),
          bank_account: fd.get('bank_account'),
          description: `Payroll disbursement for ${fd.get('payroll_period')} - ${fd.get('department') || 'All Departments'}`,
          notes: fd.get('notes'),
          payroll_data: {
            period: fd.get('payroll_period'),
            department: fd.get('department'),
            gross_amount: parseFloat(fd.get('gross_amount')),
            total_deductions: parseFloat(fd.get('total_deductions')),
            withholding_tax: parseFloat(fd.get('withholding_tax')) || 0,
            sss_contribution: parseFloat(fd.get('sss_contribution')) || 0,
            philhealth: parseFloat(fd.get('philhealth')) || 0,
            pagibig: parseFloat(fd.get('pagibig')) || 0
          }
        };
        
        try {
          const res = await fetch('api/v1/disbursements', {
            method: 'POST',
            credentials: 'include',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify(payload)
          });
          const data = await res.json();
          
          if (res.ok && (data.success || data.status === 'success')) {
            Toast('Payroll disbursement processed successfully', 'success');
            d_close(id);
            route();
          } else {
            Toast(data.message || 'Failed to process payroll disbursement', 'error');
          }
        } catch (e) {
          console.error(e);
          Toast('Network error processing payroll', 'error');
        }
      };
      
      d_open(id);
    }

    // Employee Advance Modal
    async function showEmployeeAdvanceModal() {
      let employees = [];
      try {
        // In a real implementation, this would fetch from HR system
        employees = [
          {id: 1, name: 'Juan Cruz', department: 'Front Office', position: 'Receptionist'},
          {id: 2, name: 'Maria Santos', department: 'Housekeeping', position: 'Supervisor'},
          {id: 3, name: 'Jose Reyes', department: 'Kitchen', position: 'Chef'}
        ];
      } catch (_) {
        employees = [];
      }
      
      const empOptions = employees.map(e => `<option value="${e.id}">${e.name} - ${e.department} (${e.position})</option>`).join('');
      
      const id = 'mEmpAdvance';
      const html = `
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-6 outline-none" tabindex="-1">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold">💰 Employee Advance</h3>
            <button class="btn btn-soft js-close" type="button">Close</button>
          </div>
          <form id="formAdvance" class="space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
              <label class="text-sm">Employee
                <select name="employee_id" class="w-full mt-1 border rounded px-3 py-2" required>
                  <option value="">Select Employee</option>
                  ${empOptions}
                </select>
              </label>
              <label class="text-sm">Advance Type
                <select name="advance_type" class="w-full mt-1 border rounded px-3 py-2" required>
                  <option value="salary">Salary Advance</option>
                  <option value="emergency">Emergency Advance</option>
                  <option value="travel">Travel Advance</option>
                  <option value="medical">Medical Advance</option>
                </select>
              </label>
              <label class="text-sm">Amount
                <input name="amount" type="number" step="0.01" min="100" max="50000" class="w-full mt-1 border rounded px-3 py-2" required>
              </label>
              <label class="text-sm">Request Date
                <input name="request_date" type="date" class="w-full mt-1 border rounded px-3 py-2" value="${new Date().toISOString().slice(0,10)}" required>
              </label>
              <label class="text-sm">Repayment Terms
                <select name="repayment_terms" class="w-full mt-1 border rounded px-3 py-2">
                  <option value="next_payroll">Next Payroll</option>
                  <option value="2_months">2 Months</option>
                  <option value="3_months">3 Months</option>
                  <option value="6_months">6 Months</option>
                </select>
              </label>
              <label class="text-sm">Payment Method
                <select name="payment_method" class="w-full mt-1 border rounded px-3 py-2" required>
                  <option value="cash">Cash</option>
                  <option value="bank_transfer">Bank Transfer</option>
                  <option value="check">Check</option>
                </select>
              </label>
            </div>
            <label class="text-sm">Purpose/Justification
              <textarea name="purpose" class="w-full mt-1 border rounded px-3 py-2" rows="3" required placeholder="Reason for advance request..."></textarea>
            </label>
            <div class="flex gap-2 pt-4">
              <button type="button" class="btn btn-soft js-close">Cancel</button>
              <button type="submit" class="btn btn-brand">💸 Process Advance</button>
            </div>
          </form>
        </div>
      `;
      
      const m = d_mount(id, html);
      m.querySelectorAll('.js-close').forEach(b => b.addEventListener('click', () => d_close(id)));
      
      m.querySelector('#formAdvance').onsubmit = async (ev) => {
        ev.preventDefault();
        const fd = new FormData(ev.target);
        const payload = {
          disbursement_type: 'advance',
          amount: parseFloat(fd.get('amount')),
          payment_date: fd.get('request_date'),
          payment_method: fd.get('payment_method'),
          description: `Employee advance - ${fd.get('advance_type')}`,
          notes: fd.get('purpose'),
          employee_data: {
            employee_id: fd.get('employee_id'),
            advance_type: fd.get('advance_type'),
            repayment_terms: fd.get('repayment_terms'),
            purpose: fd.get('purpose')
          }
        };
        
        try {
          const res = await fetch('api/v1/disbursements', {
            method: 'POST',
            credentials: 'include',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify(payload)
          });
          const data = await res.json();
          
          if (res.ok && (data.success || data.status === 'success')) {
            Toast('Employee advance processed successfully', 'success');
            d_close(id);
            route();
          } else {
            Toast(data.message || 'Failed to process advance', 'error');
          }
        } catch (e) {
          console.error(e);
          Toast('Network error processing advance', 'error');
        }
      };
      
      d_open(id);
    }

    // Refund Modal
    async function showRefundModal() {
      const id = 'mRefund';
      const html = `
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-6 outline-none" tabindex="-1">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold">↩️ Process Refund</h3>
            <button class="btn btn-soft js-close" type="button">Close</button>
          </div>
          <form id="formRefund" class="space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
              <label class="text-sm">Refund Type
                <select name="refund_type" class="w-full mt-1 border rounded px-3 py-2" required>
                  <option value="guest_refund">Guest Refund</option>
                  <option value="vendor_refund">Vendor Refund</option>
                  <option value="overpayment">Overpayment Return</option>
                  <option value="cancelled_service">Cancelled Service</option>
                  <option value="deposit_return">Deposit Return</option>
                </select>
              </label>
              <label class="text-sm">Reference Number
                <input name="reference_number" class="w-full mt-1 border rounded px-3 py-2" placeholder="Original invoice/receipt #" required>
              </label>
              <label class="text-sm">Refund Amount
                <input name="amount" type="number" step="0.01" min="0.01" class="w-full mt-1 border rounded px-3 py-2" required>
              </label>
              <label class="text-sm">Refund Date
                <input name="refund_date" type="date" class="w-full mt-1 border rounded px-3 py-2" value="${new Date().toISOString().slice(0,10)}" required>
              </label>
              <label class="text-sm">Recipient Name
                <input name="recipient_name" class="w-full mt-1 border rounded px-3 py-2" required>
              </label>
              <label class="text-sm">Payment Method
                <select name="payment_method" class="w-full mt-1 border rounded px-3 py-2" required>
                  <option value="cash">Cash</option>
                  <option value="bank_transfer">Bank Transfer</option>
                  <option value="check">Check</option>
                  <option value="credit_card_reversal">Credit Card Reversal</option>
                </select>
              </label>
            </div>
            <label class="text-sm">Reason for Refund
              <textarea name="reason" class="w-full mt-1 border rounded px-3 py-2" rows="3" required placeholder="Detailed explanation for the refund..."></textarea>
            </label>
            <div class="bg-yellow-50 border border-yellow-200 rounded p-3">
              <h4 class="font-semibold text-yellow-800 mb-2">📋 Required Documentation</h4>
              <div class="text-sm text-yellow-700">
                <p>• Copy of original receipt/invoice</p>
                <p>• Refund authorization form</p>
                <p>• Guest/vendor identification</p>
                <p>• Manager approval (if amount > ₱5,000)</p>
              </div>
            </div>
            <div class="flex gap-2 pt-4">
              <button type="button" class="btn btn-soft js-close">Cancel</button>
              <button type="submit" class="btn btn-brand">💸 Process Refund</button>
            </div>
          </form>
        </div>
      `;
      
      const m = d_mount(id, html);
      m.querySelectorAll('.js-close').forEach(b => b.addEventListener('click', () => d_close(id)));
      
      m.querySelector('#formRefund').onsubmit = async (ev) => {
        ev.preventDefault();
        const fd = new FormData(ev.target);
        const payload = {
          disbursement_type: 'refund',
          amount: parseFloat(fd.get('amount')),
          payment_date: fd.get('refund_date'),
          payment_method: fd.get('payment_method'),
          reference_number: fd.get('reference_number'),
          description: `Refund - ${fd.get('refund_type')} to ${fd.get('recipient_name')}`,
          notes: fd.get('reason'),
          refund_data: {
            refund_type: fd.get('refund_type'),
            recipient_name: fd.get('recipient_name'),
            original_reference: fd.get('reference_number'),
            reason: fd.get('reason')
          }
        };
        
        try {
          const res = await fetch('api/v1/disbursements', {
            method: 'POST',
            credentials: 'include',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify(payload)
          });
          const data = await res.json();
          
          if (res.ok && (data.success || data.status === 'success')) {
            Toast('Refund processed successfully', 'success');
            d_close(id);
            route();
          } else {
            Toast(data.message || 'Failed to process refund', 'error');
          }
        } catch (e) {
          console.error(e);
          Toast('Network error processing refund', 'error');
        }
      };
      
      d_open(id);
    }

    // ===== DEPARTMENT INTEGRATION FUNCTIONS =====

    function showHRIntegration() {
      Toast('HR Payroll Integration - Connect to PAYROLL module for automated payroll disbursements', 5000);
      // In real implementation, this would interface with ../PAYROLL/
    }

    function showProcurementPayments() {
      Toast('Procurement Integration - Automated vendor payments from PSM/SWS purchase orders', 5000);
      // In real implementation, this would pull from procurement bills
    }

    function showFleetExpenses() {
      Toast('Fleet & Transport Integration - FVM fuel, repairs, and trip expenses', 5000);
      // In real implementation, this would interface with fleet management
    }

    function showFacilitiesPayments() {
      Toast('Facilities Integration - Maintenance, utilities, and facility-related payments', 5000);
      // In real implementation, this would handle facilities expenses
    }

    // ===== REPORTING FUNCTIONS =====

    function generateCashFlowReport() {
      Toast('Generating Cash Flow Report...', 2000);
      // Implementation would call reports API
      setTimeout(() => {
        window.open('Reports.php#reports/cash-flow', '_blank');
      }, 2000);
    }

    function generateVendorPaymentReport() {
      Toast('Generating Vendor Payment Report...', 2000);
      setTimeout(() => {
        window.open('Reports.php#reports/vendor-payments', '_blank');
      }, 2000);
    }

    function generateTaxWithholdingReport() {
      Toast('Generating Tax Withholding Report (Philippines)...', 2000);
      setTimeout(() => {
        window.open('Reports.php#reports/tax-withholding', '_blank');
      }, 2000);
    }

    function generateComplianceReport() {
      Toast('Generating PH Compliance Report (EWT, 2307, VAT)...', 2000);
      setTimeout(() => {
        window.open('Reports.php#reports/ph-compliance', '_blank');
      }, 2000);
    }

    // ===== BULK ACTIONS =====

    function showBulkActionsModal() {
      const id = 'mBulkActions';
      const html = `
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-6 outline-none" tabindex="-1">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold">⚙️ Bulk Actions</h3>
            <button class="btn btn-soft js-close" type="button">Close</button>
          </div>
          <div class="space-y-4">
            <div class="bg-blue-50 border border-blue-200 rounded p-4">
              <h4 class="font-semibold text-blue-800 mb-2">💾 Batch Import</h4>
              <p class="text-sm text-blue-700 mb-3">Upload CSV file with disbursement data</p>
              <input type="file" accept=".csv" class="w-full text-sm border rounded px-3 py-2" id="csvUpload">
              <button class="btn btn-blue mt-2" onclick="processBulkImport()">Import Disbursements</button>
            </div>
            
            <div class="bg-green-50 border border-green-200 rounded p-4">
              <h4 class="font-semibold text-green-800 mb-2">✅ Batch Approval</h4>
              <p class="text-sm text-green-700 mb-3">Approve multiple pending disbursements</p>
              <button class="btn btn-green" onclick="showBatchApproval()">Review Pending</button>
            </div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
              <h4 class="font-semibold text-yellow-800 mb-2">📄 Export Selected</h4>
              <p class="text-sm text-yellow-700 mb-3">Export disbursements with filters</p>
              <div class="flex gap-2">
                <button class="btn btn-yellow" onclick="exportToCSV()">CSV Export</button>
                <button class="btn btn-yellow" onclick="exportToPDF()">PDF Export</button>
              </div>
            </div>
          </div>
          <div class="flex gap-2 pt-4">
            <button type="button" class="btn btn-soft js-close">Close</button>
          </div>
        </div>
      `;
      
      const m = d_mount(id, html);
      m.querySelectorAll('.js-close').forEach(b => b.addEventListener('click', () => d_close(id)));
      d_open(id);
    }

    function processBulkImport() {
      const fileInput = document.getElementById('csvUpload');
      if (!fileInput.files[0]) {
        Toast('Please select a CSV file', 'error');
        return;
      }
      Toast('Processing bulk import... (Feature available in full implementation)', 3000);
    }

    function showBatchApproval() {
      Toast('Loading pending disbursements for approval...', 2000);
      // Implementation would show approval interface
    }

    function exportToCSV() {
      Toast('Exporting to CSV...', 2000);
      // Implementation would generate CSV export
    }

    function exportToPDF() {
      Toast('Exporting to PDF...', 2000);
      // Implementation would generate PDF export
    }

    function exportFiltered() {
      Toast('Exporting filtered results...', 2000);
      // Implementation would export with current filters
    }

    // ===== PRINT FUNCTION =====

    function printDisbursement(disbursementId) {
      Toast('Preparing disbursement voucher for printing...', 2000);
      // Implementation would generate printable voucher
      setTimeout(() => {
        window.open(`api/v1/disbursements/${disbursementId}/print`, '_blank');
      }, 2000);
    }

    // Quick chooser for disbursement type
    function showAddDisbursementModal(){
      const id='mDisbChooser';
      const html=`
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-6 md:p-6 outline-none" tabindex="-1" style="width:min(760px,95vw);max-height:85vh;overflow:auto;">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-black">New Disbursement</h3>
            <button class="btn btn-soft js-close" type="button">Close</button>
          </div>
          <div class="space-y-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Choose what you want to do:</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <button id="btnChooserPay" class="disbursement-option-btn btn btn-brand" type="button">
                <div class="flex flex-col items-center text-center space-y-2">
                  <div class="text-3xl">💰</div>
                  <div class="font-semibold text-sm">Pay Bill</div>
                  <div class="text-xs opacity-75">Pay vendor invoices</div>
                </div>
              </button>
              <button id="btnChooserFund" class="disbursement-option-btn btn btn-soft" type="button">
                <div class="flex flex-col items-center text-center space-y-2">
                  <div class="text-3xl">🔄</div>
                  <div class="font-semibold text-sm">Fund Transfer</div>
                  <div class="text-xs opacity-75">Transfer between accounts</div>
                </div>
              </button>
              <button id="btnChooserPayroll" class="disbursement-option-btn btn btn-soft" type="button">
                <div class="flex flex-col items-center text-center space-y-2">
                  <div class="text-3xl">👥</div>
                  <div class="font-semibold text-sm">Payroll</div>
                  <div class="text-xs opacity-75">Process payroll payments</div>
                </div>
              </button>
              <button id="btnChooserAdvance" class="disbursement-option-btn btn btn-soft" type="button">
                <div class="flex flex-col items-center text-center space-y-2">
                  <div class="text-3xl">🏦</div>
                  <div class="font-semibold text-sm">Employee Advance</div>
                  <div class="text-xs opacity-75">Salary advances</div>
                </div>
              </button>
              <button id="btnChooserRefund" class="disbursement-option-btn btn btn-soft" type="button">
                <div class="flex flex-col items-center text-center space-y-2">
                  <div class="text-3xl">↩️</div>
                  <div class="font-semibold text-sm">Refund</div>
                  <div class="text-xs opacity-75">Process refunds</div>
                </div>
              </button>
              <button id="btnChooserOther" class="disbursement-option-btn btn btn-soft" type="button">
                <div class="flex flex-col items-center text-center space-y-2">
                  <div class="text-3xl">📋</div>
                  <div class="font-semibold text-sm">Other Payment</div>
                  <div class="text-xs opacity-75">General disbursements</div>
                </div>
              </button>
            </div>
          </div>
        </div>`;
      const m = d_mount(id, html);
      m.querySelector('.js-close')?.addEventListener('click',()=>d_close(id));
      m.querySelector('#btnChooserPay')?.addEventListener('click', ()=>{ d_close(id); showPayBillModal(); });
      m.querySelector('#btnChooserFund')?.addEventListener('click', ()=>{ d_close(id); showFundTransferModal(); });
      m.querySelector('#btnChooserPayroll')?.addEventListener('click', ()=>{ d_close(id); showPayrollDisbursementModal(); });
      m.querySelector('#btnChooserAdvance')?.addEventListener('click', ()=>{ d_close(id); showEmployeeAdvanceModal(); });
      m.querySelector('#btnChooserRefund')?.addEventListener('click', ()=>{ d_close(id); showRefundModal(); });
      m.querySelector('#btnChooserOther')?.addEventListener('click', ()=>{ d_close(id); showGeneralDisbursementModal(); });
      d_open(id);
    }

    // General Disbursement Modal
    async function showGeneralDisbursementModal() {
      let vendors = [];
      try {
        const r = await fetch('api/v1/vendors?status=active', {credentials: 'include'});
        const j = await r.json();
        vendors = (j.data || j) || [];
      } catch (_) {
        vendors = [];
      }
      
      const vopts = `<option value="">— Select Vendor (Optional) —</option>` + vendors.map(v => `<option value="${v.id}">${v.company_name || ('Vendor #' + v.id)} (${v.vendor_code || ''})</option>`).join('');
      
      const id = 'mGeneralDisb';
      const html = `
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-6 outline-none" tabindex="-1">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold">📋 General Disbursement</h3>
            <button class="btn btn-soft js-close" type="button">Close</button>
          </div>
          <form id="formGeneral" class="space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
              <label class="text-sm">Amount
                <input name="amount" type="number" step="0.01" min="0.01" class="w-full mt-1 border rounded px-3 py-2" required>
              </label>
              <label class="text-sm">Date
                <input name="disbursement_date" type="date" class="w-full mt-1 border rounded px-3 py-2" value="${new Date().toISOString().slice(0,10)}" required>
              </label>
              <label class="text-sm">Payment Method
                <select name="payment_method" class="w-full mt-1 border rounded px-3 py-2" required>
                  <option value="cash">Cash</option>
                  <option value="check">Check</option>
                  <option value="bank_transfer">Bank Transfer</option>
                  <option value="online">Online Payment</option>
                </select>
              </label>
              <label class="text-sm">Reference Number
                <input name="reference_number" class="w-full mt-1 border rounded px-3 py-2" placeholder="Optional reference">
              </label>
              <label class="text-sm md:col-span-2">Vendor (Optional)
                <select name="vendor_id" class="w-full mt-1 border rounded px-3 py-2">${vopts}</select>
              </label>
            </div>
            <label class="text-sm">Description
              <textarea name="description" class="w-full mt-1 border rounded px-3 py-2" rows="3" required placeholder="Purpose of this disbursement..."></textarea>
            </label>
            <div class="flex gap-2 pt-4">
              <button type="button" class="btn btn-soft js-close">Cancel</button>
              <button type="submit" class="btn btn-brand">💸 Create Disbursement</button>
            </div>
          </form>
        </div>
      `;
      
      const m = d_mount(id, html);
      m.querySelectorAll('.js-close').forEach(b => b.addEventListener('click', () => d_close(id)));
      
      m.querySelector('#formGeneral').onsubmit = async (ev) => {
        ev.preventDefault();
        const fd = new FormData(ev.target);
        const payload = {
          vendor_id: fd.get('vendor_id') || 1, // Default vendor if none selected
          payment_date: fd.get('disbursement_date'),
          amount: parseFloat(fd.get('amount')),
          payment_method: fd.get('payment_method'),
          reference_number: fd.get('reference_number') || null,
          description: fd.get('description'),
          status: 'draft'
        };
        
        try {
          const res = await fetch('api/v1/disbursements', {
            method: 'POST',
            credentials: 'include',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify(payload)
          });
          const data = await res.json();
          
          if (res.ok && (data.success || data.status === 'success')) {
            Toast('Disbursement created successfully', 'success');
            d_close(id);
            route();
          } else {
            Toast(data.message || 'Failed to create disbursement', 'error');
          }
        } catch (e) {
          console.error(e);
          Toast('Network error creating disbursement', 'error');
        }
      };
      
      d_open(id);
    }

    // Pay Bill modal (wired to /api/v1/disbursements)
    async function showPayBillModal(){
      let bills=[];
      try{ const r=await fetch('api/v1/bills?status=open',{credentials:'include'}); const j=await r.json(); bills=(j.data||j)||[]; }catch(_){ bills=[]; }
      const opts=bills.map(b=>`<option value="${b.id}" data-balance="${b.balance_due||0}">${b.bill_number||('#'+b.id)} - ${b.vendor_name||''} (Due ${b.due_date||''})</option>`).join('');
      const id='mPayBill';
      const html=`
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-4 outline-none" tabindex="-1">
          <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-bold">Pay Bill</h3>
            <button type="button" class="btn btn-soft js-close">Close</button>
          </div>
          <form id="formPayBill" class="grid gap-3">
            <label class="text-sm">Bill<select id="pbSelect" name="reference_id" class="w-full mt-1 border rounded px-2 py-1" required>${opts}</select></label>
            <div class="grid md:grid-cols-2 gap-3">
              <label class="text-sm">Amount<input id="pbAmount" name="amount" type="number" step="0.01" min="0.01" class="w-full mt-1 border rounded px-2 py-1" required></label>
              <label class="text-sm">Payment Date<input name="disbursement_date" type="date" class="w-full mt-1 border rounded px-2 py-1" value="${new Date().toISOString().slice(0,10)}" required></label>
              <label class="text-sm">Payment Method<select name="payment_method" class="w-full mt-1 border rounded px-2 py-1" required>
                <option value="cash">Cash</option>
                <option value="check">Check</option>
                <option value="bank_transfer">Bank Transfer</option>
              </select></label>
              <label class="text-sm">Reference #<input name="reference_number" class="w-full mt-1 border rounded px-2 py-1"></label>
            </div>
            <label class="text-sm">Description<textarea name="description" class="w-full mt-1 border rounded px-2 py-1"></textarea></label>
            <div class="flex items-center justify-end gap-2">
              <button type="button" class="btn btn-soft js-close">Cancel</button>
              <button type="submit" class="btn btn-brand">Submit Payment</button>
            </div>
          </form>
        </div>`;
      const m=d_mount(id, html);
      m.querySelectorAll('.js-close').forEach(b=>b.addEventListener('click', ()=>d_close(id)));
      const sel=m.querySelector('#pbSelect'); const amt=m.querySelector('#pbAmount');
      const sync=()=>{ const opt=sel.options[sel.selectedIndex]; const bal=parseFloat(opt?.getAttribute('data-balance')||'0'); amt.max=bal>0?bal:undefined; if(!amt.value || parseFloat(amt.value)>bal){ amt.value=bal||''; } };
      sel?.addEventListener('change', sync); sync();
      m.querySelector('#formPayBill').onsubmit=async(ev)=>{
        ev.preventDefault(); const fd=new FormData(ev.target);
        const payload={ 
          vendor_id: 1, // Will be updated based on selected bill
          reference_id: parseInt(fd.get('reference_id'),10), 
          amount: parseFloat(fd.get('amount')), 
          payment_date: fd.get('disbursement_date'), 
          payment_method: fd.get('payment_method'), 
          reference_number: fd.get('reference_number')||null, 
          description: fd.get('description')||null,
          status: 'draft'
        };
        try{ const res=await fetch('api/v1/disbursements', { method:'POST', credentials:'include', headers:{'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify(payload) }); const data=await res.json();
          if(res.ok && (data.success||data.status==='success')){ Toast('Payment recorded','success'); d_close(id); route(); }
          else { Toast(data.message||'Failed to record payment','error'); }
        }catch(e){ console.error(e); Toast('Network error recording payment','error'); }
      };
      d_open(id);
    }

    // Fund Transfer modal (non-bill disbursement)
    async function showFundTransferModal(){
      // Optional vendor list (for advances/refunds)
      let vendors=[]; try{ const r=await fetch('api/v1/vendors?status=active',{credentials:'include'}); const j=await r.json(); vendors=(j.data||j)||[]; }catch(_){ vendors=[]; }
      const vopts = `<option value="">— None —</option>` + vendors.map(v=>`<option value="${v.id}">${v.company_name||('Vendor #'+v.id)} (${v.vendor_code||''})</option>`).join('');
      const id='mFundXfer';
      const html=`
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-4 outline-none" tabindex="-1">
          <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-bold">Fund Transfer</h3>
            <button type="button" class="btn btn-soft js-close">Close</button>
          </div>
          <form id="formFund" class="grid gap-3">
            <div class="grid md:grid-cols-2 gap-3">
              <label class="text-sm">Amount<input name="amount" type="number" step="0.01" min="0.01" class="w-full mt-1 border rounded px-2 py-1" required></label>
              <label class="text-sm">Date<input name="disbursement_date" type="date" class="w-full mt-1 border rounded px-2 py-1" value="${new Date().toISOString().slice(0,10)}" required></label>
              <label class="text-sm">Method<select name="payment_method" class="w-full mt-1 border rounded px-2 py-1" required>
                <option value="cash">Cash</option>
                <option value="check">Check</option>
                <option value="bank_transfer">Bank Transfer</option>
              </select></label>
              <label class="text-sm">Reference #<input name="reference_number" class="w-full mt-1 border rounded px-2 py-1"></label>
              <label class="text-sm md:col-span-2">Vendor (optional)<select name="vendor_id" class="w-full mt-1 border rounded px-2 py-1">${vopts}</select></label>
            </div>
            <label class="text-sm">Description<textarea name="description" class="w-full mt-1 border rounded px-2 py-1"></textarea></label>
            <div class="flex items-center justify-end gap-2">
              <button type="button" class="btn btn-soft js-close">Cancel</button>
              <button type="submit" class="btn btn-brand">Save</button>
            </div>
          </form>
        </div>`;
      const m=d_mount(id, html);
      m.querySelectorAll('.js-close').forEach(b=>b.addEventListener('click', ()=>d_close(id)));
      m.querySelector('#formFund').onsubmit = async(ev)=>{
        ev.preventDefault(); const fd=new FormData(ev.target);
        const payload={ 
          vendor_id: 1, // Default vendor for fund transfers
          amount: parseFloat(fd.get('amount')), 
          payment_date: fd.get('disbursement_date'), 
          payment_method: fd.get('payment_method'), 
          reference_number: fd.get('reference_number')||null, 
          description: fd.get('description')||null,
          status: 'draft'
        };
        const v=fd.get('vendor_id'); if(v) payload.vendor_id=parseInt(v,10);
        try{ const res=await fetch('api/v1/disbursements', { method:'POST', credentials:'include', headers:{'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify(payload) }); const data=await res.json();
          if(res.ok && (data.success||data.status==='success')){ Toast('Disbursement created','success'); d_close(id); route(); }
          else { Toast(data.message||'Failed to create disbursement','error'); }
        }catch(e){ console.error(e); Toast('Network error creating disbursement','error'); }
      };
      d_open(id);
    }

    // ===== CRUD OPERATIONS =====

    // View Disbursement Details
    async function viewDisbursement(disbursementId) {
      try {
        const res = await fetch(`api/v1/disbursements?id=${disbursementId}`, {credentials: 'include'});
        const data = await res.json();
        const disbursement = data.data || data;
        
        const modalId = 'mViewDisb';
        const html = `
          <div class="modal-backdrop"></div>
          <div class="modal-panel card p-6 outline-none" tabindex="-1" style="width:min(800px,95vw);max-height:90vh;overflow:auto;">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-bold">📋 Disbursement Details</h3>
              <button class="btn btn-soft js-close" type="button">Close</button>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
              <div class="space-y-4">
                <div class="card p-4">
                  <h4 class="font-semibold mb-3 text-gray-900 dark:text-white">Basic Information</h4>
                  <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Reference:</span>
                      <span class="font-medium">${disbursement.disbursement_number || '#' + disbursement.id}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Date:</span>
                      <span class="font-medium">${formatDate(disbursement.payment_date || disbursement.disbursement_date)}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Type:</span>
                      <span class="font-medium capitalize">${disbursement.disbursement_type || 'N/A'}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Status:</span>
                      <span class="px-2 py-1 rounded text-xs font-medium ${
                        disbursement.status === 'completed' ? 'bg-green-100 text-green-800' :
                        disbursement.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                        disbursement.status === 'approved' ? 'bg-blue-100 text-blue-800' :
                        'bg-gray-100 text-gray-800'
                      }">${disbursement.status || 'N/A'}</span>
                    </div>
                  </div>
                </div>
                
                <div class="card p-4">
                  <h4 class="font-semibold mb-3 text-gray-900 dark:text-white">Payment Details</h4>
                  <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Amount:</span>
                      <span class="font-bold text-lg text-red-600">₱${formatCurrency(disbursement.amount || 0)}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Method:</span>
                      <span class="font-medium capitalize">${disbursement.payment_method || 'N/A'}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Reference #:</span>
                      <span class="font-medium">${disbursement.reference_number || 'N/A'}</span>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="space-y-4">
                <div class="card p-4">
                  <h4 class="font-semibold mb-3 text-gray-900 dark:text-white">Payee Information</h4>
                  <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Vendor:</span>
                      <span class="font-medium">${disbursement.vendor_name || 'N/A'}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Employee:</span>
                      <span class="font-medium">${disbursement.employee_name || 'N/A'}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Customer:</span>
                      <span class="font-medium">${disbursement.customer_name || 'N/A'}</span>
                    </div>
                  </div>
                </div>
                
                <div class="card p-4">
                  <h4 class="font-semibold mb-3 text-gray-900 dark:text-white">Description</h4>
                  <p class="text-sm text-gray-700 dark:text-gray-300">${disbursement.description || 'No description provided'}</p>
                </div>
              </div>
            </div>
            
            <div class="flex gap-2 pt-4 mt-6 border-t">
              <button class="btn btn-soft js-close">Close</button>
              ${disbursement.status !== 'completed' ? `
                <button class="btn btn-brand" onclick="editDisbursement(${disbursement.id})">Edit</button>
                <button class="btn btn-soft text-red-600" onclick="deleteDisbursement(${disbursement.id})">Delete</button>
              ` : ''}
              <button class="btn btn-soft" onclick="printDisbursement(${disbursement.id})">Print</button>
            </div>
          </div>
        `;
        
        const m = d_mount(modalId, html);
        m.querySelectorAll('.js-close').forEach(b => b.addEventListener('click', () => d_close(modalId)));
        d_open(modalId);
        
      } catch (error) {
        console.error('Error fetching disbursement:', error);
        Toast('Error loading disbursement details', 'error');
      }
    }

    // Edit Disbursement
    async function editDisbursement(disbursementId) {
      try {
        const res = await fetch(`api/v1/disbursements?id=${disbursementId}`, {credentials: 'include'});
        const data = await res.json();
        const disbursement = data.data || data;
        
        const modalId = 'mEditDisb';
        const html = `
          <div class="modal-backdrop"></div>
          <div class="modal-panel card p-6 outline-none" tabindex="-1" style="width:min(800px,95vw);max-height:90vh;overflow:auto;">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-bold">✏️ Edit Disbursement</h3>
              <button class="btn btn-soft js-close" type="button">Close</button>
            </div>
            <form id="formEditDisb" class="space-y-4">
              <div class="grid md:grid-cols-2 gap-4">
                <label class="text-sm">Amount
                  <input name="amount" type="number" step="0.01" min="0.01" class="w-full mt-1 border rounded px-3 py-2" value="${disbursement.amount || ''}" required>
                </label>
                <label class="text-sm">Date
                  <input name="disbursement_date" type="date" class="w-full mt-1 border rounded px-3 py-2" value="${disbursement.payment_date || disbursement.disbursement_date || ''}" required>
                </label>
                <label class="text-sm">Payment Method
                  <select name="payment_method" class="w-full mt-1 border rounded px-3 py-2" required>
                    <option value="cash" ${disbursement.payment_method === 'cash' ? 'selected' : ''}>Cash</option>
                    <option value="check" ${disbursement.payment_method === 'check' ? 'selected' : ''}>Check</option>
                    <option value="bank_transfer" ${disbursement.payment_method === 'bank_transfer' ? 'selected' : ''}>Bank Transfer</option>
                    <option value="online" ${disbursement.payment_method === 'online' ? 'selected' : ''}>Online Payment</option>
                  </select>
                </label>
                <label class="text-sm">Status
                  <select name="status" class="w-full mt-1 border rounded px-3 py-2" required>
                    <option value="draft" ${disbursement.status === 'draft' ? 'selected' : ''}>Draft</option>
                    <option value="pending" ${disbursement.status === 'pending' ? 'selected' : ''}>Pending</option>
                    <option value="approved" ${disbursement.status === 'approved' ? 'selected' : ''}>Approved</option>
                    <option value="completed" ${disbursement.status === 'completed' ? 'selected' : ''}>Completed</option>
                    <option value="cancelled" ${disbursement.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                  </select>
                </label>
                <label class="text-sm">Reference Number
                  <input name="reference_number" class="w-full mt-1 border rounded px-3 py-2" value="${disbursement.reference_number || ''}" placeholder="Optional reference">
                </label>
                <label class="text-sm">Vendor Name
                  <input name="vendor_name" type="text" class="w-full mt-1 border rounded px-3 py-2" value="${disbursement.vendor_name || ''}" placeholder="Vendor name">
                </label>
              </div>
              <label class="text-sm">Description
                <textarea name="description" class="w-full mt-1 border rounded px-3 py-2" rows="3" placeholder="Description...">${disbursement.description || ''}</textarea>
              </label>
              <div class="flex gap-2 pt-4">
                <button type="button" class="btn btn-soft js-close">Cancel</button>
                <button type="submit" class="btn btn-brand">💾 Update Disbursement</button>
              </div>
            </form>
          </div>
        `;
        
        const m = d_mount(modalId, html);
        m.querySelectorAll('.js-close').forEach(b => b.addEventListener('click', () => d_close(modalId)));
        
        m.querySelector('#formEditDisb').onsubmit = async (ev) => {
          ev.preventDefault();
          const fd = new FormData(ev.target);
          const payload = {
            amount: parseFloat(fd.get('amount')),
            payment_date: fd.get('disbursement_date'),
            payment_method: fd.get('payment_method'),
            status: fd.get('status'),
            reference_number: fd.get('reference_number') || null,
            description: fd.get('description')
          };
          
          try {
            const res = await fetch(`api/v1/disbursements?id=${disbursementId}`, {
              method: 'PUT',
              credentials: 'include',
              headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
              body: JSON.stringify(payload)
            });
            const data = await res.json();
            
            if (res.ok && (data.success || data.status === 'success')) {
              Toast('Disbursement updated successfully', 'success');
              d_close(modalId);
              route();
            } else {
              Toast(data.message || 'Failed to update disbursement', 'error');
            }
          } catch (e) {
            console.error(e);
            Toast('Network error updating disbursement', 'error');
          }
        };
        
        d_open(modalId);
        
      } catch (error) {
        console.error('Error fetching disbursement for edit:', error);
        Toast('Error loading disbursement for editing', 'error');
      }
    }

    // Delete Disbursement
    async function deleteDisbursement(disbursementId) {
      if (!confirm('Are you sure you want to delete this disbursement? This action cannot be undone.')) {
        return;
      }
      
      try {
        const res = await fetch(`api/v1/disbursements?id=${disbursementId}`, {
          method: 'DELETE',
          credentials: 'include',
          headers: {'Accept': 'application/json'}
        });
        const data = await res.json();
        
        if (res.ok && (data.success || data.status === 'success')) {
          Toast('Disbursement deleted successfully', 'success');
          route();
        } else {
          Toast(data.message || 'Failed to delete disbursement', 'error');
        }
      } catch (e) {
        console.error(e);
        Toast('Network error deleting disbursement', 'error');
      }
    }

    // Print Disbursement
    function printDisbursement(id) {
      Toast('Generating print preview...', 2000);
      setTimeout(() => {
        window.open(`api/v1/disbursements/${id}/print`, '_blank');
      }, 2000);
    }

    // Bulk Actions Modal
    function showBulkActionsModal() {
      const id = 'mBulkActions';
      const html = `
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-6 outline-none" tabindex="-1">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold">⚙️ Bulk Actions</h3>
            <button class="btn btn-soft js-close" type="button">Close</button>
          </div>
          <div class="space-y-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Select disbursements and choose an action:</p>
            <div class="grid gap-3">
              <button class="btn btn-soft text-left" onclick="bulkApprove()">
                <div class="flex items-center gap-3">
                  <div class="text-2xl">✅</div>
                  <div>
                    <div class="font-semibold">Approve Selected</div>
                    <div class="text-xs opacity-75">Approve pending disbursements</div>
                  </div>
                </div>
              </button>
              <button class="btn btn-soft text-left" onclick="bulkComplete()">
                <div class="flex items-center gap-3">
                  <div class="text-2xl">🏁</div>
                  <div>
                    <div class="font-semibold">Mark as Complete</div>
                    <div class="text-xs opacity-75">Mark approved disbursements as completed</div>
                  </div>
                </div>
              </button>
              <button class="btn btn-soft text-left" onclick="bulkExport()">
                <div class="flex items-center gap-3">
                  <div class="text-2xl">📊</div>
                  <div>
                    <div class="font-semibold">Export Selected</div>
                    <div class="text-xs opacity-75">Export selected disbursements to Excel</div>
                  </div>
                </div>
              </button>
              <button class="btn btn-soft text-left text-red-600" onclick="bulkDelete()">
                <div class="flex items-center gap-3">
                  <div class="text-2xl">🗑️</div>
                  <div>
                    <div class="font-semibold">Delete Selected</div>
                    <div class="text-xs opacity-75">Permanently delete selected disbursements</div>
                  </div>
                </div>
              </button>
            </div>
          </div>
        </div>
      `;
      
      const m = d_mount(id, html);
      m.querySelectorAll('.js-close').forEach(b => b.addEventListener('click', () => d_close(id)));
      d_open(id);
    }

    // Bulk action functions
    function bulkApprove() {
      Toast('Bulk approval feature coming soon', 'info');
    }

    function bulkComplete() {
      Toast('Bulk completion feature coming soon', 'info');
    }

    function bulkExport() {
      Toast('Bulk export feature coming soon', 'info');
    }

    function bulkDelete() {
      Toast('Bulk delete feature coming soon', 'info');
    }

    // ===== MODAL UTILITY FUNCTIONS =====

    // Mount modal helper function
    function d_mount(id, html) {
      let m = document.getElementById(id);
      if (!m) {
        m = document.createElement('div');
        m.id = id;
        m.className = 'modal';
        document.body.appendChild(m);
      }
      m.innerHTML = html;
      return m;
    }

    // Open modal helper function
    function d_open(id) {
      const m = document.getElementById(id);
      if (m) {
        m.classList.add('active');
        m.querySelector('.modal-panel')?.focus();
      }
    }

    // Close modal helper function
    function d_close(id) {
      const m = document.getElementById(id);
      if (m) {
        m.classList.remove('active');
      }
    }

    // ===== MISSING UTILITY FUNCTIONS =====

    // Update the route function reference
    function handleHashChange() {
      route();
    }

    // Format currency
    function formatCurrency(amount) {
      return parseFloat(amount || 0).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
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

    // Fetch disbursements
    async function fetchDisbursements(params = '') {
      try {
        const res = await fetch(`api/v1/disbursements?${params}`, {credentials: 'include'});
        const data = await res.json();
        return (data.data || data) || [];
      } catch (error) {
        console.error('Error fetching disbursements:', error);
        return [];
      }
    }

    // Fetch disbursement summary
    async function fetchDisbursementSummary() {
      try {
        const res = await fetch('api/v1/disbursements/summary', {credentials: 'include'});
        const data = await res.json();
        return data.data || data || { total_disbursements: 0, pending_count: 0, month_total: 0, avg_amount: 0 };
      } catch (error) {
        console.error('Error fetching summary:', error);
        return { total_disbursements: 0, pending_count: 0, month_total: 0, avg_amount: 0 };
      }
    }

    // Get current tab type
    function getCurrentTabType(tab) {
      const typeMap = {
        'disb-fund': 'fund_transfer',
        'disb-vendor': 'vendor_payment',
        'disb-payroll': 'payroll',
        'disb-refunds': 'refund',
        'disb-advances': 'advance'
      };
      return typeMap[tab] || '';
    }

    // Apply filters
    function applyFilters() {
      Toast('Filtering disbursements...', 'info');
      // Implementation for filtering
      route();
    }

    // Clear filters
    function clearFilters() {
      document.getElementById('dateFilter').value = 'month';
      document.getElementById('methodFilter').value = '';
      document.getElementById('statusFilter').value = '';
      document.getElementById('searchFilter').value = '';
      Toast('Filters cleared', 'info');
      route();
    }

    // Export filtered data
    function exportFiltered() {
      Toast('Exporting filtered data...', 'info');
      exportData();
    }

    // Export data function
    function exportData() {
      const {tab} = decodeHash();
      const currentType = getCurrentTabType(tab);
      let params = [];
      if (currentType) params.push(`type=${currentType}`);
      
      Toast('Exporting disbursement data...', 2000);
      
      // Simulate export
      setTimeout(() => {
        const csvContent = "data:text/csv;charset=utf-8,Date,Reference,Vendor,Amount,Status\n";
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", `disbursements_${tab}_${new Date().toISOString().split('T')[0]}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        Toast('Export completed successfully!', 3000);
      }, 2000);
    }

    // Generate report function
    function generateReport() {
      const {tab} = decodeHash();
      Toast(`Generating ${tab} report...`, 2000);
      setTimeout(() => {
        window.open('Reports.php#reports/disbursements', '_blank');
      }, 2000);
    }

    // ===== TOAST NOTIFICATION =====

    // Enhanced Toast notification system
    function Toast(message, duration = 3000, type = 'info') {
      const toast = $('#toast');
      if (!toast) return;

      const icons = {
        success: '✅',
        error: '❌',
        warning: '⚠️',
        info: 'ℹ️'
      };

      const colors = {
        success: 'bg-green-50 border-green-200 text-green-800',
        error: 'bg-red-50 border-red-200 text-red-800',
        warning: 'bg-yellow-50 border-yellow-200 text-yellow-800',
        info: 'bg-blue-50 border-blue-200 text-blue-800'
      };

      toast.innerHTML = `
        <div class="toast-card ${colors[type] || colors.info} border rounded-lg p-4 shadow-lg">
          <div class="flex items-center">
            <div class="text-lg mr-3">${icons[type] || icons.info}</div>
            <div class="flex-1">
              <p class="text-sm font-medium">${message}</p>
            </div>
            <button onclick="this.parentElement.parentElement.parentElement.remove()" class="ml-3 text-gray-400 hover:text-gray-600">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      `;

      toast.classList.remove('hidden');

      if (duration > 0) {
        setTimeout(() => {
          toast.classList.add('hidden');
        }, duration);
      }
    }
  </script>
  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script src="includes/notify-compat.js"></script>
</body>
</html>
