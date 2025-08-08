<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= isset($title) ? $title : 'Aplikasi KPI'; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f1f5f9;
    }
    .sidebar {
      width: 250px;
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      background-color: #343a40;
      padding-top: 20px;
      color: white;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 12px 20px;
      display: block;
    }
    .sidebar a:hover,
    .sidebar .active {
      background-color: #dc3545;
      color: white;
    }
    .main-content {
      margin-left: 250px;
      padding: 20px;
    }
    .topbar {
      background-color: #dc3545;
      color: white;
      padding: 12px 20px;
      position: fixed;
      top: 0;
      left: 250px;
      right: 0;
      z-index: 1000;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h4 class="text-center">HRD Trusmi</h4>
    <a href="<?= base_url('/') ?>" class="<?= uri_string() == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="<?= base_url('/kpi') ?>" class="<?= uri_string() == 'kpi' ? 'active' : '' ?>"><i class="fas fa-user me-2"></i> KPI</a>

  <div class="topbar d-flex justify-content-between align-items-center">
    <span>Home / <?= ucfirst(uri_string()) ?></span>
        <div class="d-flex align-items-center">
            <i class="fas fa-user-circle fa-2x me-2"></i>
            </div>
    </div>
</div>
</body>
</html>