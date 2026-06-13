<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? 'Isekai Boutique' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #f0f2f5; }
    .sidebar {
      position: fixed; top: 0; left: 0;
      width: 240px; height: 100vh;
      background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
      color: white; z-index: 1000; overflow-y: auto;
    }
    .sidebar-brand {
      padding: 24px 20px 16px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      text-align: center;
    }
    .sidebar-brand .brand-icon { font-size: 36px; }
    .sidebar-brand h5 { font-size: 16px; font-weight: 700; margin: 8px 0 2px; color: white; }
    .sidebar-brand p { font-size: 11px; color: rgba(255,255,255,0.45); margin: 0; }
    .sidebar-menu { padding: 16px 12px; }
    .menu-label { font-size: 10px; letter-spacing: 1.2px; text-transform: uppercase; color: rgba(255,255,255,0.3); padding: 8px 12px 4px; font-weight: 600; }
    .sidebar-menu a {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 14px; border-radius: 8px;
      color: rgba(255,255,255,0.6); text-decoration: none;
      font-size: 13.5px; font-weight: 500; margin-bottom: 2px;
      transition: all 0.2s;
    }
    .sidebar-menu a:hover { background: rgba(255,255,255,0.08); color: white; }
    .sidebar-menu a.active { background: #0794d5; color: white; }
    .sidebar-menu a i { font-size: 16px; width: 20px; text-align: center; }
    .sidebar-footer {
      position: absolute; bottom: 0; left: 0; right: 0;
      padding: 14px 20px;
      border-top: 1px solid rgba(255,255,255,0.08);
      font-size: 11px; color: rgba(255,255,255,0.25); text-align: center;
    }
    .main-content { margin-left: 240px; min-height: 100vh; }
    .topbar {
      background: white; border-bottom: 1px solid #e5e7eb;
      padding: 0 24px; height: 60px;
      display: flex; align-items: center; justify-content: space-between;
      position: sticky; top: 0; z-index: 100;
      box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .topbar-title { font-size: 17px; font-weight: 700; color: #1a1a2e; }
    .content-area { padding: 24px; }
    .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
    .card-header { border-radius: 12px 12px 0 0 !important; padding: 14px 20px; }
    .table thead th { background: #f8f9fa; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; border-bottom: 2px solid #e5e7eb; }
    .table td { vertical-align: middle; font-size: 13.5px; }
    .stok-ok    { background: #d1fae5; color: #065f46; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .stok-low   { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .stok-habis { background: #fee2e2; color: #991b1b; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
  </style>
</head>
<body>

<div class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"></div>
    <h5>Isekai Boutique</h5>
    <p>Sistem Manajemen Toko Pakaian</p>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">Menu Utama</div>
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
      <i class="bi bi-box-seam"></i> Produk
    </a>
    <a href="transaksi.php" class="<?= basename($_SERVER['PHP_SELF']) === 'transaksi.php' ? 'active' : '' ?>">
      <i class="bi bi-bag-check"></i> Transaksi
    </a>
    <a href="pantau stok.php" class="<?= basename($_SERVER['PHP_SELF']) === 'pantau stok.php' ? 'active' : '' ?>">
      <i class="bi bi-exclamation-triangle"></i> Stok Menipis
    </a>
    <div class="menu-label" style="margin-top:8px">Akun</div>
    <a href="profil.php" class="<?= basename($_SERVER['PHP_SELF']) === 'profil.php' ? 'active' : '' ?>">
      <i class="bi bi-person-circle"></i> Profil
    </a>
    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
      <i class="bi bi-box-arrow-left"></i> Logout
    </a>
  </div>
  <div class="sidebar-footer">v1.0 · Isekai Boutique</div>
</div>

<div class="main-content">
  <div class="topbar">
    <div class="topbar-title"><?= $title ?? 'Dashboard' ?></div>
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-primary"><i class="bi bi-person me-1"></i><?= $_SESSION['user'] ?></span>
    </div>
  </div>
  <div class="content-area">
