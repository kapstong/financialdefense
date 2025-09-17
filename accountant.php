<?php
require_once 'includes/auth.php';
$auth = new Auth();
$auth->requireRole(['accountant','admin']);
if (!headers_sent()) { header('Content-Type: text/html; charset=UTF-8'); }
$user = $auth->getCurrentUser();
// Reuse dashboard data for summary KPIs on accountant page
$dashboard = $auth->getDashboardData();
$data = $dashboard['data'] ?? [
  'cash_balance'=>0,'ar_outstanding'=>0,'ap_outstanding'=>0,'revenue_mtd'=>0,
  'monthly_summary'=>['total_revenue'=>0,'total_expenses'=>0,'net_income'=>0]
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Financial - Accountant</title>
  <link rel="icon" type="image/png" href="logo2.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="responsive.css">
</head>
<body class="bg-soft">

  <!-- HEADER (reuse admin styling) -->
  <header class="sticky top-0 z-50 border-b border-[var(--ring)] navbar backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-14 flex items-center gap-3">
      <button id="openSidebar" class="lg:hidden p-2 rounded hover:bg-white/20 transition-all duration-300 hover:scale-105" aria-label="Open menu">☰</button>
      <a href="index.php" class="flex items-center gap-3">
        <img src="logo2.png" alt="ATIÉRA" class="h-8 w-auto sm:h-10" draggable="false">
        <span class="font-extrabold tracking-wide text-lg">ATIERA</span>
      </a>
      <div class="ml-auto flex items-center gap-2">
        <a class="rounded px-3 py-1 bg-white/10" href="profile.php">Hi, <?php echo htmlspecialchars($user['username'] ?? ''); ?></a>
        <a class="rounded px-3 py-1 bg-white/10" href="logout.php">Logout</a>
      </div>
    </div>
  </header>

  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row gap-6 py-6">
      <div id="overlay" class="overlay"></div>

      <!-- Sidebar (mirror admin) -->
      <aside id="sidebar" class="fixed lg:static left-0 top-14 lg:top-auto w-64 lg:w-60 h-[calc(100vh-56px)] lg:h-auto bg-white dark:bg-gray-800 border-r border-[var(--card-border)] sidebar-transition -translate-x-full lg:translate-x-0 z-0 overflow-y-auto lg:flex-shrink-0">
        <nav id="sidebarNav" class="p-3 space-y-1">
          <div class="text-[11px] uppercase tracking-widest px-2 pt-2 pb-1" style="color: var(--muted)">Navigation</div>
          <a class="sidebar-item" href="index.php"><span>🏠</span><span>Dashboard</span></a>
          <a class="sidebar-item" href="General Ledger.php"><span>📘</span><span>General Ledger</span></a>
          <a class="sidebar-item" href="Accounts Receivable.php"><span>💳</span><span>Accounts Receivable</span></a>
          <a class="sidebar-item" href="Collections.php"><span>🧾</span><span>Collections</span></a>
          <a class="sidebar-item" href="Accounts Payable.php"><span>📄</span><span>Accounts Payable</span></a>
          <a class="sidebar-item" href="Disbursement.php"><span>💸</span><span>Disbursement</span></a>
          <a class="sidebar-item" href="Budget Management.php"><span>📊</span><span>Budget Management</span></a>
          <a class="sidebar-item" href="Reports.php"><span>📑</span><span>Reports</span></a>
        </nav>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 space-y-6 overflow-y-auto min-h-[calc(100vh-8rem)] lg:pr-2">
        <section class="space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="card p-4">
              <div class="text-sm text-slate-500">Cash Balance</div>
              <div class="text-2xl font-bold">₱<?php echo number_format((float)($data['cash_balance'] ?? 0),2); ?></div>
            </div>
            <div class="card p-4">
              <div class="text-sm text-slate-500">A/R Outstanding</div>
              <div class="text-2xl font-bold">₱<?php echo number_format((float)($data['ar_outstanding'] ?? 0),2); ?></div>
            </div>
            <div class="card p-4">
              <div class="text-sm text-slate-500">A/P Outstanding</div>
              <div class="text-2xl font-bold">₱<?php echo number_format((float)($data['ap_outstanding'] ?? 0),2); ?></div>
            </div>
            <div class="card p-4">
              <div class="text-sm text-slate-500">Revenue MTD</div>
              <div class="text-2xl font-bold">₱<?php echo number_format((float)($data['revenue_mtd'] ?? 0),2); ?></div>
            </div>
          </div>

          <div class="card p-6">
            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
              <a class="btn-secondary" href="General Ledger.php">Post Journal</a>
              <a class="btn-secondary" href="Accounts Receivable.php">Create Invoice</a>
              <a class="btn-secondary" href="Collections.php">Record Collection</a>
              <a class="btn-secondary" href="Disbursement.php">Record Disbursement</a>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <?php include 'includes/ai-assistant.php'; ?>

  <style>
    .card{ background:var(--card-bg); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px); border:1px solid var(--card-border); border-radius:18px; box-shadow:0 16px 48px rgba(2,6,23,.08); }
    .btn-secondary{ display:inline-flex; align-items:center; justify-content:center; padding:.75rem 1rem; border:1px solid var(--card-border); border-radius:12px; background:#fff; color:#0f172a; font-weight:600; }
    html.dark .btn-secondary{ background:#0b1220; color:#e5e7eb; border-color:#243041; }
  </style>

</body>
</html>


