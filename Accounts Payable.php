<?php
require_once 'includes/auth.php';
require_once 'includes/layout.php';
$auth = new Auth();
$auth->requireAuth();

$user = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Financial - Accounts Payable</title>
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

      /* Modal color palette */
      --modal-bg: rgba(255,255,255,.98);
      --modal-border: rgba(226,232,240,.8);
      --modal-header-bg: linear-gradient(135deg, var(--brand) 0%, var(--brand-600) 100%);
      --modal-section-bg: rgba(248,250,252,.8);
      --modal-accent-bg: rgba(239,246,255,.8);
      --modal-footer-bg: rgba(248,250,252,.9);
      --modal-shadow: 0 25px 50px -12px rgba(0,0,0,.15);
    }

    /* Dark mode variables */
    html.dark {
      --ink: #e5e7eb;
      --muted: #9ca3af;
      --card-bg: rgba(17,24,39,.92);
      --card-border: rgba(71,85,105,.55);

      /* Dark mode modal color palette */
      --modal-bg: rgba(17,24,39,.96);
      --modal-border: rgba(71,85,105,.6);
      --modal-header-bg: linear-gradient(135deg, var(--brand) 0%, var(--brand-600) 100%);
      --modal-section-bg: rgba(31,41,55,.6);
      --modal-accent-bg: rgba(30,58,138,.2);
      --modal-footer-bg: rgba(31,41,55,.7);
      --modal-shadow: 0 25px 50px -12px rgba(0,0,0,.4);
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
    .btn{ display:inline-flex; align-items:center; justify-content:center; gap:.5rem; padding:0.75rem 1.5rem; border-radius:8px; font-weight:600; font-size:0.875rem; text-decoration:none; transition:all 0.2s; border:none; cursor:pointer; min-height:44px; color:var(--ink) }
    .btn-brand{ background:var(--brand); color:#fff !important } .btn-brand:hover{ background:var(--brand-600); transform:translateY(-1px); }
    .btn-soft{ background:var(--card-bg); border:1px solid var(--card-border); color:var(--ink) } .btn-soft:hover{ background:rgba(31,41,55,.92); transform:translateY(-1px); }
    .top-chip{ height:3px; background:var(--brand) }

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

    .tab-pill{ padding:.4rem .8rem; border-radius:9999px; border:1px solid var(--card-border); font-weight:700; font-size:.9rem; color:var(--ink) }
    .tab-pill.active{ background:var(--brand); color:#fff; border-color:var(--brand) }

    .modal{ display:none; position:fixed; inset:0; z-index:60; }
    .modal.active{ display:flex }
    .modal-backdrop{ position:absolute; inset:0; background:rgba(0,0,0,.42) }
    .modal-panel{ position:relative; margin:auto; width:min(680px,92vw); }
    .toast-card{ background:#fff; border:1px solid var(--card-border); border-radius:.75rem; padding:.6rem .9rem; box-shadow:0 10px 30px rgba(0,0,0,.08); color:#000 }
    /* Prevent tall stretched buttons inside modals */
    .modal .btn { width: auto; height: auto; min-height: 38px; align-self: center; }
    /* AP-specific modal widths - responsive across all devices */
    #modalAddBill .modal-panel{
      width: min(900px, 96vw);
      max-height: 85vh;
      overflow: auto;
    }
    #modalPayBill .modal-panel{
      width: min(760px, 95vw);
      max-height: 85vh;
      overflow: auto;
    }
    #modalAddVendor .modal-panel{
      width: min(760px, 95vw);
      max-height: 85vh;
      overflow: auto;
    }

    /* Enhanced responsive modal widths for PC and larger screens */
    @media (min-width: 1025px) {
      #modalAddBill .modal-panel {
        width: min(80vw, 1200px);
        max-width: 1200px;
      }
      #modalPayBill .modal-panel {
        width: min(70vw, 1000px);
        max-width: 1000px;
      }
      #modalAddVendor .modal-panel {
        width: min(70vw, 1000px);
        max-width: 1000px;
      }
    }

    @media (min-width: 1440px) {
      #modalAddBill .modal-panel {
        width: min(70vw, 1400px);
        max-width: 1400px;
      }
      #modalPayBill .modal-panel {
        width: min(60vw, 1200px);
        max-width: 1200px;
      }
      #modalAddVendor .modal-panel {
        width: min(60vw, 1200px);
        max-width: 1200px;
      }
    }
    .modal .btn-soft, .modal .btn-brand { white-space: nowrap; }
    
    /* Dark mode specific styles */
    html.dark .bg-slate-50 { background: rgba(31,41,55,.95); }
    html.dark .bg-red-50 { background: rgba(153,27,27,.3); }
    html.dark .text-slate-700 { color: var(--muted); }
    html.dark .text-slate-600 { color: var(--muted); }
    html.dark .text-slate-500 { color: var(--muted); }
    html.dark .border-slate-200 { border-color: rgba(71,85,105,.55); }
    html.dark .border-slate-300 { border-color: rgba(71,85,105,.55); }
    
    /* Enhanced dark mode styles for Accounts Payable */
    html.dark .bg-white { background: var(--card-bg); }
    html.dark .bg-white\/80 { background: rgba(17,24,39,.8); }
    html.dark .bg-white\/95 { background: rgba(17,24,39,.95); }
    
    /* Dark mode for table elements */
    html.dark .bg-red-50 { background: rgba(239,68,68,.1); }
    html.dark .border-t { border-color: rgba(71,85,105,.3); }
    
    /* Dark mode for text colors */
    html.dark .text-black { color: var(--ink); }
    html.dark .text-slate-800 { color: var(--ink); }
    
    /* Dark mode for hover effects */
    html.dark .hover\:bg-slate-900:hover { background: rgba(31,41,55,.95); }
    
    /* Dark mode for context bar */
    html.dark #contextBar { 
      background: rgba(17,24,39,.8); 
      border-color: rgba(71,85,105,.55); 
    }
    
    /* Dark mode for sidebar */
    html.dark #sidebar { 
      background: var(--card-bg); 
      border-color: rgba(71,85,105,.55); 
    }
    
    /* Dark mode for overlay */
    html.dark .overlay.active { background: rgba(0,0,0,.6); }
    
    /* Dark mode for main content */
    html.dark main { background: transparent; }
    html.dark #contentHost { background: transparent; }
    
    /* Dark mode for table headers */
    html.dark thead.bg-red-50 { background: rgba(239,68,68,.1); }
    
    /* Dark mode for table rows */
    html.dark tbody tr.border-t { border-color: rgba(71,85,105,.3); }
    
    /* Dark mode for action links */
    html.dark a.text-slate-600 { color: var(--muted); }
    html.dark a.text-slate-600:hover { color: var(--ink); }
    
    /* Dark mode for summary cards */
    html.dark .card .font-semibold { color: var(--ink); }
    
    /* Dark mode for navigation elements */
    html.dark .sidebar-item { color: var(--ink); }
    html.dark .sidebar-item:hover { background: rgba(31,41,55,.92); }
    html.dark .sidebar-item.active { 
      background: rgba(15,28,73,.15); 
      color: var(--brand-100); 
    }
    
    /* Dark mode for context tabs */
    html.dark .tab-pill { 
      color: var(--ink); 
      border-color: rgba(71,85,105,.55); 
    }
    html.dark .tab-pill.active { 
      background: var(--brand); 
      color: #fff; 
      border-color: var(--brand); 
    }
    
    /* Dark mode for search input */
    html.dark .nav-input { 
      background: rgba(255,255,255,.15); 
      border-color: rgba(255,255,255,.25); 
    }
    html.dark .nav-input:focus { 
      background: rgba(255,255,255,.2); 
      border-color: rgba(255,255,255,.35); 
    }
    
    /* Loading screen styles */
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
<body class="min-h-screen text-[15px] text-[var(--ink)] bg-soft">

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
        <h2 class="text-2xl font-bold text-white mb-2">Loading Accounts Payable</h2>
        <p class="text-slate-300 text-sm">Preparing your payables data...</p>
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
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/>
        </svg>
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
        <span class="font-semibold" style="color: var(--ink)">Accounts Payable</span>
      </div>
      <nav id="contextTabs" class="flex flex-wrap gap-2">
        <a class="tab-pill" href="#Accounts%20Payable/ap-open">Open Bills</a>
        <a class="tab-pill" href="#Accounts%20Payable/ap-paid">Payment History</a>
        <a class="tab-pill" href="#Accounts%20Payable/ap-aging">Aging Report</a>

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
        <a class="sidebar-item active" href="Accounts Payable.php"><span>Accounts Payable</span></a>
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
               <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">Accounts Payable</h2>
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

    /* --------- AP tabs + view --------- */
    const AP_TABS = [
      { id:'ap-open',  label:'Open Bills' },
      { id:'ap-paid',  label:'Payment History' },
      { id:'ap-aging', label:'Aging Report' },
    ];

    // API configuration
    const API_BASE = '/financial/api/v1';
    const API_ENDPOINTS = {
      vendors: `${API_BASE}/endpoints/vendors.php`,
      bills: `${API_BASE}/endpoints/bills.php`,
      disbursements: `${API_BASE}/endpoints/disbursements.php`,
      accounts: `${API_BASE}/endpoints/accounts.php`,
      reports: `${API_BASE}/endpoints/reports.php`
    };

    function decodeHash(){
      const h=(location.hash||'#Accounts%20Payable/ap-open').slice(1);
      const [mod, tab]=h.split('/');
      return { module: decodeURIComponent(mod||'Accounts Payable'), tab: decodeURIComponent(tab||'ap-open') };
    }

    function markActiveTab(tabId){
      $$('#contextTabs .tab-pill').forEach(a=>{
        a.classList.toggle('active', a.getAttribute('href') === `#Accounts%20Payable/${tabId}`);
      });
    }

    async function renderView(tabId){
      const tab = AP_TABS.find(t=>t.id===tabId) || AP_TABS[0];
      const host = $('#contentHost');

      // Show loading state
      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">ACCOUNTS PAYABLE</div>
              <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h2>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="showAddBillModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Bill
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="showAddVendorModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Add Vendor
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
        let data, summary;
        switch(tabId){
          case 'ap-open':
            try {
              [data, summary] = await Promise.all([
                fetchBills({ status: 'draft,sent,partially_paid,overdue' }),
                fetchAPSummary()
              ]);
            } catch (error) {
              console.error('Error fetching open bills:', error);
              data = [];
              summary = { total_outstanding: 0, overdue: 0, total_bills: 0 };
              Toast('Failed to load bills data. Showing empty view.', 'warning');
            }
            break;
          case 'ap-paid':
            try {
              data = await fetchBills({ status: 'paid' });
            } catch (error) {
              console.error('Error fetching paid bills:', error);
              data = [];
              Toast('Failed to load paid bills. Showing empty view.', 'warning');
            }
            break;
          case 'ap-aging':
            try {
              const agingData = await fetchAgingReport();
              renderAgingView(agingData, tab);
              return;
            } catch (error) {
              console.error('Error fetching aging report:', error);
              showErrorState(host, tab, 'Failed to load aging report');
              return;
            }
        }

        renderBillsTable(data, summary, tab);

      } catch (error) {
        console.error('Error loading data:', error);
        showErrorState(host, tab, error.message || 'Failed to load data');
      }
    }

    // ===== API Functions =====
    async function fetchBills(filters = {}) {
      try {
        console.log('fetchBills called with filters:', filters);
        
        let params = new URLSearchParams({ bypass_auth: '1' });
        
        if (filters.status) {
          // Handle multiple statuses
          if (filters.status.includes(',')) {
            console.log('Fetching bills with multiple statuses:', filters.status);
            
            // For multiple statuses, we'll need to make multiple API calls and combine results
            const statuses = filters.status.split(',');
            let allBills = [];
            
            for (const status of statuses) {
              try {
                const statusParams = new URLSearchParams({ bypass_auth: '1', status: status.trim() });
                const url = `${API_ENDPOINTS.bills}?${statusParams}`;
                console.log(`Fetching bills for status ${status}:`, url);
                
                const response = await fetch(url);
                
                if (!response.ok) {
                  console.warn(`Failed to fetch bills for status ${status}: HTTP ${response.status}`);
                  continue;
                }
                
                const result = await response.json();
                console.log(`Result for status ${status}:`, result);
                
                if (result.status === 'success' && result.data) {
                  allBills = allBills.concat(result.data);
                } else if (result.status === 'success' && !result.data) {
                  // API returned success but no data - this is fine
                  console.log(`No bills found for status ${status}`);
                } else {
                  console.warn(`API returned error for status ${status}:`, result.message || 'Unknown error');
                }
              } catch (statusError) {
                console.warn(`Error fetching bills for status ${status}:`, statusError.message);
                // Continue with other statuses
              }
            }
            
            // Remove duplicates by id
            const uniqueBills = allBills.filter((bill, index, self) => 
              index === self.findIndex(b => b.id === bill.id)
            );
            
            console.log('Fetched bills total:', uniqueBills.length);
            return uniqueBills;
          } else {
            params.append('status', filters.status);
          }
        }
        if (filters.vendor_id) {
          params.append('vendor_id', filters.vendor_id);
        }
        if (filters.start_date) {
          params.append('start_date', filters.start_date);
        }
        if (filters.end_date) {
          params.append('end_date', filters.end_date);
        }

        const url = `${API_ENDPOINTS.bills}?${params}`;
        console.log('Fetching bills from:', url);
        
        const response = await fetch(url);
        
        if (!response.ok) {
          console.error('Response not ok:', response.status, response.statusText);
          throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const result = await response.json();
        console.log('API result:', result);
        
        if (result.status === 'success') {
          return result.data || [];
        } else {
          console.warn('API returned error:', result);
          throw new Error(result.message || 'Failed to fetch bills');
        }
      } catch (error) {
        console.error('Fetch bills error:', error);
        console.error('Error type:', typeof error);
        console.error('Error message:', error.message);
        console.error('Error stack:', error.stack);
        
        // Return empty array for graceful degradation
        return [];
      }
    }

    async function fetchVendors(filters = {}) {
      try {
        let params = new URLSearchParams({ bypass_auth: '1' });
        
        if (filters.status) {
          params.append('status', filters.status);
        }
        if (filters.search) {
          params.append('search', filters.search);
        }

        const response = await fetch(`${API_ENDPOINTS.vendors}?${params}`);
        const result = await response.json();
        
        if (result.status === 'success') {
          return result.data || [];
        } else {
          throw new Error(result.message || 'Failed to fetch vendors');
        }
      } catch (error) {
        console.error('Fetch vendors error:', error);
        throw error;
      }
    }

    async function fetchAPSummary() {
      try {
        const bills = await fetchBills({ status: 'draft,sent,partially_paid,overdue' });
        const today = new Date();
        
        let totalOutstanding = 0;
        let overdue = 0;
        
        if (Array.isArray(bills)) {
          bills.forEach(bill => {
            const balance = parseFloat(bill.balance_due || bill.total_amount || 0);
            totalOutstanding += balance;
            
            const dueDate = new Date(bill.due_date);
            if (dueDate < today) {
              overdue += balance;
            }
          });
        }
        
        return {
          total_outstanding: totalOutstanding,
          overdue: overdue,
          total_bills: Array.isArray(bills) ? bills.length : 0
        };
      } catch (error) {
        console.error('Fetch AP summary error:', error);
        return { total_outstanding: 0, overdue: 0, total_bills: 0 };
      }
    }

    async function fetchAgingReport() {
      try {
        const bills = await fetchBills({ status: 'draft,sent,partially_paid,overdue' });
        const today = new Date();
        
        if (!Array.isArray(bills)) {
          return {
            aging_details: [],
            aging_summary: {
              current: 0,
              past_due_1_30: 0,
              past_due_31_60: 0,
              past_due_61_90: 0,
              past_due_over_90: 0
            },
            total_outstanding: 0
          };
        }
        
        const agingDetails = bills.map(bill => {
          const dueDate = new Date(bill.due_date);
          const daysDiff = Math.floor((today - dueDate) / (1000 * 60 * 60 * 24));
          
          let agingCategory = 'current';
          if (daysDiff > 90) agingCategory = '90_plus_days';
          else if (daysDiff > 60) agingCategory = '61-90_days';
          else if (daysDiff > 30) agingCategory = '31-60_days';
          else if (daysDiff > 0) agingCategory = '1-30_days';
          
          return {
            ...bill,
            days_overdue: Math.max(0, daysDiff),
            aging_category: agingCategory,
            balance_due: parseFloat(bill.balance_due || bill.total_amount || 0)
          };
        });
        
        // Calculate aging summary
        const agingSummary = {
          current: 0,
          past_due_1_30: 0,
          past_due_31_60: 0,
          past_due_61_90: 0,
          past_due_over_90: 0
        };
        
        agingDetails.forEach(item => {
          switch(item.aging_category) {
            case 'current':
              agingSummary.current += item.balance_due;
              break;
            case '1-30_days':
              agingSummary.past_due_1_30 += item.balance_due;
              break;
            case '31-60_days':
              agingSummary.past_due_31_60 += item.balance_due;
              break;
            case '61-90_days':
              agingSummary.past_due_61_90 += item.balance_due;
              break;
            case '90_plus_days':
              agingSummary.past_due_over_90 += item.balance_due;
              break;
          }
        });
        
        return {
          aging_details: agingDetails,
          aging_summary: agingSummary,
          total_outstanding: agingDetails.reduce((sum, item) => sum + item.balance_due, 0)
        };
      } catch (error) {
        console.error('Fetch aging report error:', error);
        throw error;
      }
    }

    async function createBill(billData) {
      try {
        const response = await fetch(API_ENDPOINTS.bills, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify(billData)
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
          return result.data;
        } else {
          throw new Error(result.message || 'Failed to create bill');
        }
      } catch (error) {
        console.error('Create bill error:', error);
        throw error;
      }
    }

    async function createVendor(vendorData) {
      try {
        const response = await fetch(API_ENDPOINTS.vendors, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify(vendorData)
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
          return result.data;
        } else {
          throw new Error(result.message || 'Failed to create vendor');
        }
      } catch (error) {
        console.error('Create vendor error:', error);
        throw error;
      }
    }

    async function updateBill(billId, billData) {
      try {
        const response = await fetch(`${API_ENDPOINTS.bills}?id=${billId}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify(billData)
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
          return result.data;
        } else {
          throw new Error(result.message || 'Failed to update bill');
        }
      } catch (error) {
        console.error('Update bill error:', error);
        throw error;
      }
    }

    async function deleteBill(billId) {
      try {
        const response = await fetch(`${API_ENDPOINTS.bills}?id=${billId}`, {
          method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
          return result.data;
        } else {
          throw new Error(result.message || 'Failed to delete bill');
        }
      } catch (error) {
        console.error('Delete bill error:', error);
        throw error;
      }
    }

    async function payBill(paymentData) {
      try {
        const response = await fetch(API_ENDPOINTS.disbursements, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify(paymentData)
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
          return result.data;
        } else {
          throw new Error(result.message || 'Failed to process payment');
        }
      } catch (error) {
        console.error('Pay bill error:', error);
        throw error;
      }
    }

    // ===== Utility Functions =====
    function showErrorState(host, tab, message) {
      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">ACCOUNTS PAYABLE</div>
              <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h2>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="showAddBillModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Bill
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="showAddVendorModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Add Vendor
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportData()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Export
              </button>
            </div>
          </div>
          <div class="mt-4 text-center py-12">
            <div class="text-red-500 mb-4 text-2xl">⚠️ Error loading data</div>
            <p class="text-[var(--muted)] text-lg">${message || 'Please try refreshing the page'}</p>
            <button class="btn btn-brand mt-4 flex items-center gap-2 mx-auto" onclick="handleHashChange()">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
              </svg>
              Retry
            </button>
          </div>
        </section>
      `;
    }

    function renderBillsTable(bills, summary, tab) {
      const host = $('#contentHost');

      const tableRows = bills.length > 0 ? bills.map(bill => `
        <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
          <td class="p-4" style="color: var(--muted)">${formatDate(bill.bill_date)}</td>
          <td class="p-4 font-mono font-medium" style="color: var(--ink)">${bill.bill_number || ('BILL-' + bill.id)}</td>
          <td class="p-4 font-medium" style="color: var(--ink)">${bill.vendor_name || 'N/A'}</td>
          <td class="p-4 text-right font-bold text-lg">
            <span class="text-red-600">₱${formatCurrency(bill.total_amount || 0)}</span>
          </td>
          <td class="p-4" style="color: var(--muted)">${formatDate(bill.due_date)}</td>
          <td class="p-4 text-center">
            <div class="flex items-center justify-center gap-2">
              <button onclick="viewBill(${bill.id})" class="text-blue-600 hover:text-blue-800 text-sm font-medium px-2 py-1 rounded hover:bg-blue-50">View</button>
              ${(bill.status !== 'paid' && bill.status !== 'cancelled') ? `
                <button onclick="editBill(${bill.id})" class="text-slate-600 hover:text-slate-800 text-sm font-medium px-2 py-1 rounded hover:bg-slate-50">Edit</button>
                <button onclick="confirmDeleteBill(${bill.id})" class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50">Delete</button>
              ` : ''}
            </div>
          </td>
        </tr>
      `).join('') : `
        <tr>
          <td colspan="6" class="p-6 text-center text-lg" style="color: var(--muted)">
            No bills found for ${tab.label.toLowerCase()}
          </td>
        </tr>
      `;

      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">ACCOUNTS PAYABLE</div>
              <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h2>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button class="btn btn-brand flex items-center gap-2 transition-all duration-300 hover:scale-105 px-4 py-2 min-h-[44px]" onclick="showAddBillModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Bill
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="showAddVendorModal()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Add Vendor
              </button>
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportData()">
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
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Date</th>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Reference</th>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Vendor</th>
                  <th class="text-right p-4 font-semibold" style="color: var(--ink)">Amount</th>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Due Date</th>
                  <th class="text-center p-4 font-semibold" style="color: var(--ink)">Actions</th>
                </tr>
              </thead>
              <tbody>
                ${tableRows}
              </tbody>
            </table>
          </div>

            ${summary ? `
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 lg:gap-6">
              <div class="card p-4 text-center">
                <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Outstanding</div>
                <div class="text-xl md:text-2xl font-bold text-red-600 mb-2">₱${formatCurrency(summary.total_outstanding || 0)}</div>
                <div class="text-sm font-medium" style="color: var(--muted)">Amount Due</div>
              </div>
              <div class="card p-4 text-center">
                <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Overdue</div>
                <div class="text-xl md:text-2xl font-bold text-red-700 mb-2">₱${formatCurrency(summary.overdue || 0)}</div>
                <div class="text-sm font-medium" style="color: var(--muted)">Past Due</div>
              </div>
              <div class="card p-4 text-center">
                <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Total Bills</div>
                <div class="text-xl md:text-2xl font-bold mb-2" style="color: var(--ink)">${summary.total_bills || 0}</div>
                <div class="text-sm font-medium" style="color: var(--muted)">Active Bills</div>
              </div>
            </div>
            ` : ''}
          </div>
        </section>
      `;
    }

    function renderAgingView(agingData, tab) {
      const host = $('#contentHost');

      const agingRows = agingData.aging_details.length > 0 ? agingData.aging_details.map(item => `
        <tr class="border-b border-slate-100 dark:border-gray-600 hover:bg-slate-50 dark:hover:bg-white-700 transition-colors">
          <td class="p-4 font-mono font-medium" style="color: var(--ink)">${item.bill_number || ('#' + item.id)}</td>
          <td class="p-4 font-medium" style="color: var(--ink)">${item.vendor_name || 'N/A'}</td>
          <td class="p-4" style="color: var(--muted)">${formatDate(item.bill_date)}</td>
          <td class="p-4" style="color: var(--muted)">${formatDate(item.due_date)}</td>
          <td class="p-4 text-right font-bold text-lg">
            <span class="text-red-600">₱${formatCurrency(item.balance_due)}</span>
          </td>
          <td class="p-4 text-center">
            <span class="px-3 py-1.5 rounded-full text-sm font-medium ${
              item.days_overdue <= 0 ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' :
              item.days_overdue <= 30 ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' :
              item.days_overdue <= 60 ? 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200' :
              item.days_overdue <= 90 ? 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' :
              'bg-red-200 dark:bg-red-800 text-red-900 dark:text-red-100'
            }">${item.days_overdue} days</span>
          </td>
          <td class="p-4 text-center">
            <span class="px-3 py-1.5 rounded-full text-sm font-medium ${
              item.aging_category === 'current' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' :
              item.aging_category === '1-30_days' ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' :
              item.aging_category === '31-60_days' ? 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200' :
              item.aging_category === '61-90_days' ? 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' :
              'bg-red-200 dark:bg-red-800 text-red-900 dark:text-red-100'
            }">${item.aging_category.replace(/_/g, ' ').replace('days', 'days')}</span>
          </td>
        </tr>
      `).join('') : `
        <tr>
          <td colspan="7" class="p-6 text-center text-lg" style="color: var(--muted)">
            No aging data found
          </td>
        </tr>
      `;

      host.innerHTML = `
        <section class="card p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <div class="text-sm md:text-base font-medium mb-1" style="color: var(--muted)">ACCOUNTS PAYABLE</div>
              <h2 class="text-2xl md:text-3xl font-bold" style="color: var(--ink)">${tab.label}</h2>
            </div>
            <div class="btn-group flex flex-col sm:flex-row gap-3">
              <button class="btn btn-soft flex items-center gap-2 px-4 py-2 min-h-[44px]" onclick="exportData()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2zm0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Export
              </button>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 lg:gap-6 mb-6">
            <div class="card p-4 text-center">
              <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Current</div>
              <div class="text-xl md:text-2xl font-bold text-green-600 mb-2">₱${formatCurrency(agingData.aging_summary?.current || 0)}</div>
              <div class="text-sm font-medium" style="color: var(--muted)">Not Overdue</div>
            </div>
            <div class="card p-4 text-center">
              <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">1-30 Days</div>
              <div class="text-xl md:text-2xl font-bold text-yellow-600 mb-2">₱${formatCurrency(agingData.aging_summary?.past_due_1_30 || 0)}</div>
              <div class="text-sm font-medium" style="color: var(--muted)">Recently Due</div>
            </div>
            <div class="card p-4 text-center">
              <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">31-60 Days</div>
              <div class="text-xl md:text-2xl font-bold text-orange-600 mb-2">₱${formatCurrency(agingData.aging_summary?.past_due_31_60 || 0)}</div>
              <div class="text-sm font-medium" style="color: var(--muted)">Moderately Overdue</div>
            </div>
            <div class="card p-4 text-center">
              <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">61-90 Days</div>
              <div class="text-xl md:text-2xl font-bold text-red-500 mb-2">₱${formatCurrency(agingData.aging_summary?.past_due_61_90 || 0)}</div>
              <div class="text-sm font-medium" style="color: var(--muted)">Seriously Overdue</div>
            </div>
            <div class="card p-4 text-center">
              <div class="text-sm uppercase tracking-wider font-semibold mb-2" style="color: var(--muted)">Over 90 Days</div>
              <div class="text-xl md:text-2xl font-bold text-red-700 mb-2">₱${formatCurrency(agingData.aging_summary?.past_due_over_90 || 0)}</div>
              <div class="text-sm font-medium" style="color: var(--muted)">Critically Overdue</div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="w-full text-base">
              <thead class="bg-slate-50 dark:bg-gray-700">
                <tr>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Bill #</th>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Vendor</th>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Bill Date</th>
                  <th class="text-left p-4 font-semibold" style="color: var(--ink)">Due Date</th>
                  <th class="text-right p-4 font-semibold" style="color: var(--ink)">Balance Due</th>
                  <th class="text-center p-4 font-semibold" style="color: var(--ink)">Days Overdue</th>
                  <th class="text-center p-4 font-semibold" style="color: var(--ink)">Status</th>
                </tr>
              </thead>
              <tbody>
                ${agingRows}
              </tbody>
            </table>
          </div>
        </section>
      `;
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
            }, 300);
          }, 200);
        }
        progressBar.style.width = progress + '%';
      }, 100);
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
        { id: 'pay-bill', name: 'Pay Bill', url: 'Accounts Payable.php', icon: '💳', description: 'Process vendor payment', category: 'AP' },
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
            <div class="search-result-item flex items-center gap-3 p-3 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Accounts Payable.php" data-name="Pay Bill">
              <div class="text-2xl">💳</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100">Pay Bill</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Process vendor payment</div>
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
            <div class="search-result-item flex items-center gap-4 p-4 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" data-type="action" data-url="Accounts Payable.php" data-name="Pay Bill">
              <div class="text-3xl">💳</div>
              <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-gray-100 text-lg">Pay Bill</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Process vendor payment</div>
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
        location.hash = '#Accounts%20Payable/ap-open';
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

    // Initialize notification system
    function initNotificationSystem() {
      loadNotifications();
      simulateModuleNotifications();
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
    function addNotificationToPanel(type, message, data = {}) {
      const config = notificationTypes[type] || notificationTypes.system;
      const notification = {
        id: Date.now() + Math.random(),
        type: type,
        title: config.title,
        message: message,
        icon: config.icon,
        color: config.color,
        timestamp: new Date().toISOString(),
        data: data
      };
      
      notifications.unshift(notification);
      notificationCount++;
      
      // Keep only the last 50 notifications
      if (notifications.length > 50) {
        notifications = notifications.slice(0, 50);
      }
      
      updateNotificationBadge();
      updateNotificationList();
      localStorage.setItem('notifications', JSON.stringify(notifications));
    }

    // Update notification badge
    function updateNotificationBadge() {
      const badge = $('#notificationBadge');
      if (badge) {
        if (notificationCount > 0) {
          badge.textContent = notificationCount > 99 ? '99+' : notificationCount;
          badge.classList.remove('hidden');
        } else {
          badge.classList.add('hidden');
        }
      }
    }

    // Update notification list
    function updateNotificationList() {
      const list = $('#notificationList');
      if (!list) return;
      
      if (notifications.length === 0) {
        list.innerHTML = `
          <div class="p-4 text-center text-gray-500 dark:text-gray-400 text-sm">
            No new notifications
          </div>
        `;
        return;
      }
      
      list.innerHTML = notifications.map(notification => `
        <div class="border-b border-gray-100 dark:border-gray-700 last:border-b-0">
          <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            <div class="flex items-start gap-3">
              <div class="text-lg">${notification.icon}</div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                  <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">${notification.title}</h4>
                  <button onclick="removeNotification('${notification.id}')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                  </button>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">${notification.message}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">${formatNotificationTime(notification.timestamp)}</p>
              </div>
            </div>
          </div>
        </div>
      `).join('');
    }
    
    // Format notification timestamp
    function formatNotificationTime(timestamp) {
      const now = new Date();
      const notificationTime = new Date(timestamp);
      const diffInSeconds = Math.floor((now - notificationTime) / 1000);
      
      if (diffInSeconds < 60) {
        return 'Just now';
      } else if (diffInSeconds < 3600) {
        const minutes = Math.floor(diffInSeconds / 60);
        return `${minutes} minute${minutes > 1 ? 's' : ''} ago`;
      } else if (diffInSeconds < 86400) {
        const hours = Math.floor(diffInSeconds / 3600);
        return `${hours} hour${hours > 1 ? 's' : ''} ago`;
      } else {
        return notificationTime.toLocaleDateString();
      }
    }
    

    // Remove individual notification (compatibility function)
    function removeNotification(id) {
      if (window.NotificationCenter && typeof window.NotificationCenter.remove === 'function') {
        window.NotificationCenter.remove(id);
        return;
      }
      notifications = notifications.filter(n => n.id !== id);
      notificationCount = Math.max(0, notificationCount - 1);
      updateNotificationBadge();
      updateNotificationList();
      localStorage.setItem('notifications', JSON.stringify(notifications));
    }

    // Clear all notifications (compatibility function)
    function clearAllNotifications() {
      if (window.NotificationCenter && typeof window.NotificationCenter.clearAll === 'function') {
        window.NotificationCenter.clearAll();
        return;
      }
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

    // Initialize notification system on page load
    document.addEventListener('DOMContentLoaded', () => {
      // Initialize notification system after a short delay to avoid conflicts
      setTimeout(() => {
        initNotificationSystem();
      }, 100);
    });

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

    // View bill details
    async function viewBill(billId) {
      try {
        const response = await fetch(`${API_ENDPOINTS.bills}?id=${billId}&include=items&bypass_auth=1`);
        const result = await response.json();
        
        if (!response.ok || result.status !== 'success' || !result.data || result.data.length === 0) {
          Toast(result.message || 'Bill not found', 'error');
          return;
        }
        
        const bill = result.data[0];
        const html = `
          <div class="modal-backdrop"></div>
          <div class="modal-panel card p-6 md:p-6 outline-none" tabindex="-1" style="width:min(760px,95vw);max-height:85vh;overflow:auto;">
            <div class="flex items-center justify-between mb-3">
              <h3 class="text-lg font-bold">Bill Details</h3>
              <button type="button" class="btn btn-soft js-close">Close</button>
            </div>
            <div class="grid md:grid-cols-2 gap-3 text-sm">
              <div><div class="text-slate-500">Bill #</div><div>${bill.bill_number || ('#' + bill.id)}</div></div>
              <div><div class="text-slate-500">Vendor</div><div>${bill.vendor_name || bill.vendor_id || ''}</div></div>
              <div><div class="text-slate-500">Bill Date</div><div>${formatDate(bill.bill_date)}</div></div>
              <div><div class="text-slate-500">Due Date</div><div>${formatDate(bill.due_date)}</div></div>
              <div><div class="text-slate-500">Status</div><div>${bill.status || ''}</div></div>
              <div><div class="text-slate-500">Reference #</div><div>${bill.reference_number || ''}</div></div>
              <div class="md:col-span-2"><div class="text-slate-500">Notes</div><div>${bill.notes || ''}</div></div>
              <div><div class="text-slate-500">Subtotal</div><div>₱${formatCurrency(bill.subtotal || 0)}</div></div>
              <div><div class="text-slate-500">Tax</div><div>₱${formatCurrency(bill.tax_amount || 0)}</div></div>
              <div><div class="text-slate-500">Discount</div><div>₱${formatCurrency(bill.discount_amount || 0)}</div></div>
              <div><div class="text-slate-500">Total</div><div>₱${formatCurrency(bill.total_amount || 0)}</div></div>
              <div><div class="text-slate-500">Paid</div><div>₱${formatCurrency(bill.paid_amount || 0)}</div></div>
              <div><div class="text-slate-500">Balance</div><div>₱${formatCurrency(bill.balance_due || 0)}</div></div>
            </div>
            ${(bill.items && bill.items.length) ? `
              <div class="mt-4">
                <div class="font-semibold mb-2">Items</div>
                <div class="overflow-x-auto">
                  <table class="min-w-full text-sm">
                    <thead class="bg-orange-50">
                      <tr>
                        <th class="text-left px-3 py-2">Description</th>
                        <th class="text-right px-3 py-2">Qty</th>
                        <th class="text-right px-3 py-2">Unit Price</th>
                        <th class="text-right px-3 py-2">Disc %</th>
                        <th class="text-right px-3 py-2">Tax %</th>
                        <th class="text-right px-3 py-2">Line Total</th>
                      </tr>
                    </thead>
                    <tbody>
                      ${bill.items.map(item => `
                        <tr class="border-t">
                          <td class="px-3 py-2">${item.item_description || ''}</td>
                          <td class="px-3 py-2 text-right">${item.quantity || 0}</td>
                          <td class="px-3 py-2 text-right">₱${formatCurrency(item.unit_price || 0)}</td>
                          <td class="px-3 py-2 text-right">${item.discount_percent || 0}</td>
                          <td class="px-3 py-2 text-right">${item.tax_percent || 0}</td>
                          <td class="px-3 py-2 text-right">₱${formatCurrency(item.line_total || 0)}</td>
                        </tr>
                      `).join('')}
                    </tbody>
                  </table>
                </div>
              </div>
            ` : ''}
          </div>`;
        
        const id = 'mViewBill';
        const modal = mountModal(id, html);
        modal.querySelectorAll('.js-close').forEach(btn => btn.addEventListener('click', () => closeModal(id)));
        openModal(id);
        
      } catch (error) {
        console.error('Error viewing bill:', error);
        Toast('Failed to load bill details', 'error');
      }
    }

    // Edit bill
    async function editBill(billId) {
      try {
        const response = await fetch(`${API_ENDPOINTS.bills}?id=${billId}&bypass_auth=1`);
        const result = await response.json();
        
        if (!response.ok || result.status !== 'success' || !result.data || result.data.length === 0) {
          Toast(result.message || 'Bill not found', 'error');
          return;
        }
        
        const bill = result.data[0];
        const id = 'mEditBill';
        const html = `
          <div class="modal-backdrop"></div>
          <div class="modal-panel card p-6 md:p-6 outline-none" tabindex="-1" style="width:min(900px,96vw);max-height:85vh;overflow:auto;">
            <div class="flex items-center justify-between mb-3">
              <h3 class="text-lg font-bold">Edit Bill</h3>
              <button type="button" class="btn btn-soft js-close">Close</button>
            </div>
            <form id="frmEditBill" class="grid md:grid-cols-2 gap-3">
              <label class="text-sm">Bill Date<input name="bill_date" type="date" value="${(bill.bill_date || '').slice(0, 10)}" class="w-full mt-1 border rounded px-2 py-1" required></label>
              <label class="text-sm">Due Date<input name="due_date" type="date" value="${(bill.due_date || '').slice(0, 10)}" class="w-full mt-1 border rounded px-2 py-1" required></label>
              <label class="text-sm">Status<select name="status" class="w-full mt-1 border rounded px-2 py-1">
                ${['draft', 'open', 'paid', 'cancelled'].map(s => `<option value="${s}" ${bill.status === s ? 'selected' : ''}>${s}</option>`).join('')}
              </select></label>
              <label class="text-sm">Reference #<input name="reference_number" value="${bill.reference_number || ''}" class="w-full mt-1 border rounded px-2 py-1"></label>
              <label class="text-sm md:col-span-2">Notes<textarea name="notes" class="w-full mt-1 border rounded px-2 py-1">${bill.notes || ''}</textarea></label>
              <div class="md:col-span-2 flex items-center justify-end gap-2 mt-2">
                <button type="button" class="btn btn-soft js-close">Cancel</button>
                <button type="submit" class="btn btn-brand">Save Changes</button>
              </div>
            </form>
          </div>`;
        
        const modal = mountModal(id, html);
        modal.querySelectorAll('.js-close').forEach(btn => btn.addEventListener('click', () => closeModal(id)));
        
        modal.querySelector('#frmEditBill').onsubmit = async (ev) => {
          ev.preventDefault();
          const fd = new FormData(ev.target);
          const payload = {
            bill_date: fd.get('bill_date'),
            due_date: fd.get('due_date'),
            status: fd.get('status'),
            reference_number: fd.get('reference_number') || null,
            notes: fd.get('notes') || null
          };
          
          try {
            const updateResponse = await fetch(`${API_ENDPOINTS.bills}?id=${billId}`, {
              method: 'PUT',
              credentials: 'include',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
              },
              body: JSON.stringify(payload)
            });
            
            const updateResult = await updateResponse.json();
            
            if (updateResponse.ok && (updateResult.status === 'success')) {
              Toast('Bill updated successfully', 'success');
              closeModal(id);
              handleHashChange();
            } else {
              Toast(updateResult.message || 'Failed to update bill', 'error');
            }
          } catch (error) {
            console.error('Error updating bill:', error);
            Toast('Network error updating bill', 'error');
          }
        };
        
        openModal(id);
        
      } catch (error) {
        console.error('Error loading bill for edit:', error);
        Toast('Failed to load bill for editing', 'error');
      }
    }

    // Delete bill with confirmation
    async function confirmDeleteBill(billId) {
      if (!confirm('Are you sure you want to delete this bill?')) {
        return;
      }

      try {
        const response = await fetch(`${API_ENDPOINTS.bills}?id=${billId}`, {
          method: 'DELETE',
          headers: {
            'Accept': 'application/json'
          }
        });
        
        const result = await response.json();

        if (response.ok && result.status === 'success') {
          Toast('Bill deleted successfully', 'success');
          handleHashChange(); // Refresh the view
        } else {
          Toast(result.message || 'Failed to delete bill', 'error');
        }
      } catch (error) {
        console.error('Error deleting bill:', error);
        Toast('Error deleting bill', 'error');
      }
    }

    // Modal helpers
    function mountModal(id, html){
      let m=document.getElementById(id);
      if(!m){
        m=document.createElement('div');
        m.id=id; m.className='modal';
        m.innerHTML=html;
        document.body.appendChild(m);
      }
      // backdrop click closes
      m.querySelector('.modal-backdrop')?.addEventListener('click', ()=>closeModal(id), { once:true });
      return m;
    }
    function openModal(id){ const m=document.getElementById(id); if(m){ m.classList.add('active'); m.querySelector('.modal-panel')?.focus(); } }
    function closeModal(id){ const m=document.getElementById(id); if(m){ m.classList.remove('active'); } }

    // Show add vendor modal (wired to /api/v1/vendors)
    async function showAddVendorModal(){
      const id='modalAddVendor';
      const html=`
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
          <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Add Vendor</h3>
              <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 js-close" type="button">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            
            <form id="formAddVendor" class="p-6 space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="vendor_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Vendor Code *</label>
                  <input name="vendor_code" id="vendor_code" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                </div>
                
                <div>
                  <label for="company_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Company Name *</label>
                  <input name="company_name" id="company_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                </div>
                
                <div>
                  <label for="contact_person" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Person</label>
                  <input name="contact_person" id="contact_person" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
                
                <div>
                  <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                  <input name="email" id="email" type="email" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
                
                <div>
                  <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone</label>
                  <input name="phone" id="phone" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
                
                <div>
                  <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">City</label>
                  <input name="city" id="city" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
                
                <div>
                  <label for="state" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">State</label>
                  <input name="state" id="state" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
                
                <div>
                  <label for="postal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Postal Code</label>
                  <input name="postal_code" id="postal_code" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
                
                <div>
                  <label for="country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country</label>
                  <input name="country" id="country" value="Philippines" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
                
                <div>
                  <label for="tax_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tax ID</label>
                  <input name="tax_id" id="tax_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
                
                <div>
                  <label for="payment_terms" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Terms (days)</label>
                  <input name="payment_terms" id="payment_terms" type="number" value="30" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                </div>
              </div>
              
              <div>
                <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Address</label>
                <textarea name="address" id="address" rows="2" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100"></textarea>
              </div>
              
              <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                <textarea name="notes" id="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional notes"></textarea>
              </div>
              
              <div class="flex justify-end space-x-3 pt-4">
                <button type="button" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 js-close">
                  Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  Save Vendor
                </button>
              </div>
            </form>
          </div>
        </div>`;
      const m = mountModal(id, html);
      m.querySelectorAll('.js-close').forEach(b=>b.addEventListener('click', ()=>closeModal(id)));
      const form = m.querySelector('#formAddVendor');
      form.onsubmit = async (ev)=>{
        ev.preventDefault();
        const fd = new FormData(form);
        const payload = Object.fromEntries(fd.entries());
        payload.payment_terms = parseInt(payload.payment_terms||'30',10);
        try{
          const res = await fetch(API_ENDPOINTS.vendors, { method:'POST', credentials:'include', headers:{ 'Content-Type':'application/json', 'Accept':'application/json' }, body: JSON.stringify(payload) });
          const data = await res.json();
          if(res.ok && (data.success||data.status==='success')){ Toast('Vendor created','success'); closeModal(id); handleHashChange?.(); }
          else { Toast(data.message||'Failed to create vendor','error'); }
        }catch(e){ console.error(e); Toast('Network error creating vendor','error'); }
      };
      openModal(id);
    }

    // Show add bill modal (wired to /api/v1/bills) - Redesigned
    async function showAddBillModal(){
      // Load vendors for select with fallback
      let vendors = [];
      let vendorLoadError = false;
      
      try {
        console.log('Attempting to fetch vendors...');
        // Use the fixed endpoint that handles PHP errors properly
        const res = await fetch(`${API_BASE}/endpoints/vendors_fixed.php?status=active&bypass_auth=1`);
        console.log('Vendors API response status:', res.status);
        
        if (!res.ok) {
          vendorLoadError = true;
          console.error('Vendors API error:', res.status, res.statusText);
          
          // Try to get response text for debugging
          try {
            const errorText = await res.text();
            console.error('Vendors API error response:', errorText);
          } catch (e) {
            console.error('Could not read error response:', e);
          }
          
          Toast('Failed to load vendors from server. You can still create bills but will need to add vendors manually.', 'warning');
        } else {
          const j = await res.json();
          console.log('Vendors API response data:', j);
          
          if (j.status === 'success' && Array.isArray(j.data)) {
            vendors = j.data;
            console.log('Successfully loaded', vendors.length, 'vendors');
          } else if (Array.isArray(j)) {
            vendors = j; // fallback for different response format
            console.log('Loaded vendors using fallback format:', vendors.length);
          } else {
            vendorLoadError = true;
            console.warn('Unexpected vendors response format:', j);
            Toast('Received unexpected data format from vendors API', 'warning');
          }
        }
      } catch(error) {
        vendorLoadError = true;
        console.error('Error fetching vendors:', error);
        Toast('Network error loading vendors. You can still create bills.', 'warning');
      }
      
      // Generate vendor options with fallback
      let vendorOptions = '';
      if (vendors.length > 0) {
        vendorOptions = vendors.map(v => {
          const name = v.company_name || `Vendor #${v.id}`;
          const code = v.vendor_code ? ` (${v.vendor_code})` : '';
          return `<option value="${v.id}">${name}${code}</option>`;
        }).join('');
      } else if (vendorLoadError) {
        vendorOptions = '<option value="">⚠️ Could not load vendors - Please add vendor first</option>';
      } else {
        vendorOptions = '<option value="">No active vendors found</option>';
      }
      const id='modalAddBill';
      const html=`
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
          <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-5xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Create New Bill</h3>
              <button type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 js-close">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>

            <form id="formAddBill" class="p-6 space-y-6">
              <!-- Bill Information Section -->
              <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">
                  <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                  </svg>
                  Bill Information
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label for="vendor_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Vendor *</label>
                    <select name="vendor_id" id="vendor_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                      <option value="">Select a vendor...</option>
                      ${vendorOptions}
                    </select>
                    ${vendorLoadError ? '<div class="mt-1 text-sm text-orange-600 dark:text-orange-400"><strong>Note:</strong> Could not load vendors from server. <button type="button" class="text-blue-600 hover:underline" onclick="showAddVendorModal()">Add a vendor first</button></div>' : ''}
                  </div>
                  
                  <div>
                    <label for="bill_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bill Date *</label>
                    <input type="date" name="bill_date" id="bill_date" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                  </div>
                  
                  <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Due Date *</label>
                    <input type="date" name="due_date" id="due_date" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                  </div>
                  
                  <div>
                    <label for="reference_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference Number</label>
                    <input name="reference_number" id="reference_number" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional reference number">
                  </div>
                </div>
              </div>

              <!-- Items Section -->
              <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                  <h4 class="font-semibold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Bill Items
                  </h4>
                  <button type="button" id="btnAddItem" class="px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Add Item
                  </button>
                </div>

                <!-- Items Header -->
                <div class="hidden md:grid grid-cols-12 gap-3 mb-3 text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wide">
                  <div class="col-span-3">Description</div>
                  <div class="text-center">Qty</div>
                  <div class="text-center">Unit Price</div>
                  <div class="text-center">Disc %</div>
                  <div class="text-center">Tax %</div>
                  <div class="text-center">Line Total</div>
                  <div class="text-center">Actions</div>
                </div>

                <!-- Items Container -->
                <div id="billItems" class="space-y-3">
                  <!-- Initial item row will be added here -->
                </div>

                <!-- Empty state -->
                <div id="emptyItemsState" class="text-center py-8 text-gray-500 dark:text-gray-400">
                  <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                  </svg>
                  <p class="text-sm">No items added yet. Click "Add Item" to get started.</p>
                </div>
              </div>

              <!-- Notes Section -->
              <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Additional Notes</label>
                <textarea name="notes" id="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Optional notes or comments"></textarea>
              </div>
            </form>
            
            <div class="flex justify-end space-x-3 p-6 border-t border-gray-200 dark:border-gray-700">
              <button type="button" class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 js-close">
                Cancel
              </button>
              <button type="submit" form="formAddBill" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Create Bill
              </button>
            </div>
          </div>
        </div>`;

      const m = mountModal(id, html);
      m.querySelectorAll('.js-close').forEach(b=>b.addEventListener('click', ()=>closeModal(id)));

      // Add initial item row
      const itemsHost = m.querySelector('#billItems');
      const emptyState = m.querySelector('#emptyItemsState');
      addItemRow(itemsHost, emptyState);

      // Add item button
      m.querySelector('#btnAddItem').onclick = ()=>{
        addItemRow(itemsHost, emptyState);
      };

      // Submit handler
      m.querySelector('#formAddBill').onsubmit = async (ev)=>{
        ev.preventDefault();
        const form = ev.target;
        const fd = new FormData(form);
        const vendor_id = parseInt(fd.get('vendor_id'),10);
        const bill_date = fd.get('bill_date');
        const due_date = fd.get('due_date');
        const reference_number = fd.get('reference_number')||null;
        const notes = fd.get('notes')||null;

        // collect items
        const items = Array.from(form.querySelectorAll('.item-row')).map(row=>{
          const get=(name)=>row.querySelector(`[name="${name}"]`)?.value||'';
          return {
            description: get('description'),
            quantity: parseFloat(get('quantity')||'0'),
            unit_price: parseFloat(get('unit_price')||'0'),
            discount_percent: parseFloat(get('discount_percent')||'0'),
            tax_percent: parseFloat(get('tax_percent')||'0')
          };
        }).filter(it=>it.description);

        if(items.length===0){
          Toast('Please add at least one item','warn');
          return;
        }

        const payload = { vendor_id, bill_date, due_date, reference_number, notes, items };

        // Show loading state
        const submitBtn = m.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div> Creating...';
        submitBtn.disabled = true;

        try{
          const res = await fetch(API_ENDPOINTS.bills, {
            method:'POST',
            credentials:'include',
            headers:{ 'Content-Type':'application/json','Accept':'application/json' },
            body: JSON.stringify(payload)
          });
          const data = await res.json();
          if(res.ok && (data.success||data.status==='success')){
            Toast('Bill created successfully!','success');
            closeModal(id);
            handleHashChange?.();
          } else {
            Toast(data.message||'Failed to create bill','error');
          }
        }catch(e){
          console.error(e);
          Toast('Network error creating bill','error');
        } finally {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }
      };

      openModal(id);
    }

    // Helper function to add item row
    function addItemRow(container, emptyState) {
      const row = document.createElement('div');
      row.className = 'item-row bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 p-4';

      row.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
          <div class="md:col-span-3">
            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1 md:hidden">Description *</label>
            <input name="description" placeholder="Item description" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1 md:hidden">Quantity *</label>
            <input name="quantity" type="number" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 text-center" required>
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1 md:hidden">Unit Price *</label>
            <input name="unit_price" type="number" step="0.01" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 text-center" required>
          </div>
          <div class="md:col-span-1">
            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1 md:hidden">Disc %</label>
            <input name="discount_percent" type="number" step="0.01" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 text-center" placeholder="0">
          </div>
          <div class="md:col-span-1">
            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1 md:hidden">Tax %</label>
            <input name="tax_percent" type="number" step="0.01" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 text-center" placeholder="0">
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1 md:hidden">Line Total</label>
            <input name="line_total" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-50 dark:bg-gray-600 dark:text-gray-100 text-center" readonly>
          </div>
          <div class="md:col-span-1 flex justify-center">
            <button type="button" class="btn-remove p-2 text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors" onclick="this.closest('.item-row').remove(); updateEmptyState();">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
              </svg>
            </button>
          </div>
        </div>
      `;

      container.appendChild(row);
      updateEmptyState();

      // Add calculation listeners
      const inputs = row.querySelectorAll('input[name="quantity"], input[name="unit_price"], input[name="discount_percent"], input[name="tax_percent"]');
      const lineTotalInput = row.querySelector('input[name="line_total"]');

      const calculateLineTotal = () => {
        const qty = parseFloat(row.querySelector('input[name="quantity"]').value) || 0;
        const price = parseFloat(row.querySelector('input[name="unit_price"]').value) || 0;
        const discount = parseFloat(row.querySelector('input[name="discount_percent"]').value) || 0;
        const tax = parseFloat(row.querySelector('input[name="tax_percent"]').value) || 0;

        const subtotal = qty * price;
        const discountAmount = subtotal * (discount / 100);
        const taxableAmount = subtotal - discountAmount;
        const taxAmount = taxableAmount * (tax / 100);
        const total = taxableAmount + taxAmount;

        lineTotalInput.value = formatCurrency(total);
      };

      inputs.forEach(input => input.addEventListener('input', calculateLineTotal));
      calculateLineTotal(); // Initial calculation
    }

    // Update empty state visibility
    function updateEmptyState() {
      const itemsContainer = document.querySelector('#billItems');
      const emptyState = document.querySelector('#emptyItemsState');
      if (itemsContainer && emptyState) {
        emptyState.style.display = itemsContainer.children.length === 0 ? 'block' : 'none';
      }
    }

    // Show pay bill modal (wired to /api/v1/disbursements)
    async function showPayBillModal(){
      // Load unpaid bills
      let bills=[];
      try{
        // Get bills with statuses that can be paid (sent, partially_paid, overdue)
        const allUnpaidBills = await fetchBills({ status: 'sent,partially_paid,overdue' });
        bills = allUnpaidBills || [];
      }catch(e){ console.error('Error loading bills:', e); }
      const options = bills.map(b=>`<option value="${b.id}" data-vendor="${b.vendor_id||''}" data-balance="${b.balance_due||0}">${b.bill_number||('#'+b.id)} - ${b.vendor_name||''} (Due ${b.due_date||''}) Bal: ${formatCurrency ? formatCurrency(b.balance_due||0) : (b.balance_due||0)}</option>`).join('');
      const id='modalPayBill';
      const html=`
        <div class="modal-backdrop"></div>
        <div class="modal-panel card p-6 md:p-6 outline-none" tabindex="-1" style="width:min(760px,95vw);max-height:85vh;overflow:auto;">  
          <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-bold">Pay Bill</h3>
            <button type="button" class="btn btn-soft js-close">Close</button>
          </div>
          <form id="formPayBill" class="grid gap-3">
            <label class="text-sm">Bill<select id="payBillSelect" name="reference_id" class="w-full mt-1 border rounded px-2 py-1" required>${options}</select></label>
            <div class="grid md:grid-cols-2 gap-3">
              <label class="text-sm">Amount<input id="payAmount" name="amount" type="number" step="0.01" min="0.01" class="w-full mt-1 border rounded px-2 py-1" required></label>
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
      const m = mountModal(id, html);
      m.querySelectorAll('.js-close').forEach(b=>b.addEventListener('click', ()=>closeModal(id)));
      const sel = m.querySelector('#payBillSelect');
      const amt = m.querySelector('#payAmount');
      const syncAmt = ()=>{
        const opt=sel.options[sel.selectedIndex];
        const bal = parseFloat(opt?.getAttribute('data-balance')||'0');
        amt.max = bal>0? bal : undefined;
        if(!amt.value || parseFloat(amt.value)>bal){ amt.value = bal||''; }
      };
      sel?.addEventListener('change', syncAmt);
      syncAmt();
      m.querySelector('#formPayBill').onsubmit = async (ev)=>{
        ev.preventDefault();
        const fd = new FormData(ev.target);
        const reference_id = parseInt(fd.get('reference_id'),10);
        const amount = parseFloat(fd.get('amount'));
        const disbursement_date = fd.get('disbursement_date');
        const payment_method = fd.get('payment_method');
        const reference_number = fd.get('reference_number')||null;
        const description = fd.get('description')||null;
        const payload = { disbursement_type:'bill_payment', reference_id, amount, disbursement_date, payment_method, reference_number, description };
        try{
          const res = await fetch(API_ENDPOINTS.disbursements, { method:'POST', credentials:'include', headers:{ 'Content-Type':'application/json','Accept':'application/json' }, body: JSON.stringify(payload) });
          const data = await res.json();
          if(res.ok && (data.success||data.status==='success')){ Toast('Payment recorded','success'); closeModal(id); handleHashChange?.(); }
          else { Toast(data.message||'Failed to record payment','error'); }
        }catch(e){ console.error(e); Toast('Network error recording payment','error'); }
      };
      openModal(id);
    }



    // ===== Report and Export Functions =====
    function generateReport() {
      const { tab } = decodeHash();
      switch(tab) {
        case 'ap-aging':
          Toast('Generating aging report...');
          exportAgingReport();
          break;
        case 'ap-open':
          Toast('Generating open bills report...');
          exportOpenBillsData();
          break;
        case 'ap-paid':
          Toast('Generating payment history report...');
          exportPaymentData();
          break;
        default:
          Toast('Generating report...');
      }
    }

    function exportData() {
      const { tab } = decodeHash();
      switch(tab) {
        case 'ap-aging':
          exportAgingData();
          break;
        case 'ap-open':
          exportOpenBillsData();
          break;
        case 'ap-paid':
          exportPaymentData();
          break;
        default:
          Toast('Exporting data...');
      }
    }

    async function exportAgingData() {
      try {
        const agingData = await fetchAgingReport();
        const csvContent = generateAgingCSV(agingData);
        downloadCSV(csvContent, 'aging-report.csv');
        Toast('Aging report exported successfully');
      } catch (error) {
        Toast('Error exporting aging report');
      }
    }

    async function exportOpenBillsData() {
      try {
        const bills = await fetchBills({ status: 'pending,partially_paid,overdue' });
        const csvContent = generateBillsCSV(bills);
        downloadCSV(csvContent, 'open-bills.csv');
        Toast('Open bills data exported successfully');
      } catch (error) {
        Toast('Error exporting open bills data');
      }
    }

    async function exportPaymentData() {
      try {
        const bills = await fetchBills({ status: 'paid' });
        const csvContent = generateBillsCSV(bills);
        downloadCSV(csvContent, 'payment-history.csv');
        Toast('Payment history exported successfully');
      } catch (error) {
        Toast('Error exporting payment data');
      }
    }

    function generateAgingCSV(agingData) {
      const headers = ['Bill Number', 'Vendor', 'Bill Date', 'Due Date', 'Balance Due', 'Days Overdue', 'Status'];
      const rows = agingData.aging_details.map(item => [
        item.bill_number || ('#' + item.id),
        item.vendor_name || 'N/A',
        formatDate(item.bill_date),
        formatDate(item.due_date),
        formatCurrency(item.balance_due),
        item.days_overdue,
        item.aging_category.replace(/_/g, ' ')
      ]);
      
      return [headers, ...rows]
        .map(row => row.map(field => `"${field}"`).join(','))
        .join('\n');
    }

    function generateBillsCSV(bills) {
      const headers = ['Bill Number', 'Vendor', 'Bill Date', 'Due Date', 'Total Amount', 'Status'];
      const rows = bills.map(bill => [
        bill.bill_number || '',
        bill.vendor_name || '',
        formatDate(bill.bill_date),
        formatDate(bill.due_date),
        formatCurrency(bill.total_amount),
        bill.status || ''
      ]);
      
      return [headers, ...rows]
        .map(row => row.map(field => `"${field}"`).join(','))
        .join('\n');
    }

    function downloadCSV(csvContent, filename) {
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
      }
    }

    // Toast notification system
    function Toast(message, type = 'info', duration = 3000) {
      const toast = $('#toast');
      if (!toast) return;

      let icon = 'ℹ️';
      let bgColor = 'bg-blue-500';
      
      switch(type) {
        case 'success':
          icon = '✅';
          bgColor = 'bg-green-500';
          break;
        case 'error':
          icon = '❌';
          bgColor = 'bg-red-500';
          break;
        case 'warning':
        case 'warn':
          icon = '⚠️';
          bgColor = 'bg-yellow-500';
          break;
        default:
          icon = 'ℹ️';
          bgColor = 'bg-blue-500';
      }

      toast.innerHTML = `
        <div class="toast-card animate-pulse ${bgColor} text-white">
          <div class="flex items-center gap-3">
            <div class="text-lg">${icon}</div>
            <div class="flex-1">
              <p class="text-sm font-medium">${message}</p>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-white/80 hover:text-white">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      `;

      toast.classList.remove('hidden');

      setTimeout(() => {
        toast.classList.add('hidden');
      }, duration);
    }
  </script>

  <script src="includes/moji-fix.js"></script>
  <script src="includes/sidebar-icons.js"></script>
  <script src="includes/notifications.js"></script>
  <script src="includes/notify-compat.js"></script>
</body>
</html>
