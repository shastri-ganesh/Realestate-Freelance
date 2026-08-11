<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?> | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_ROOT ?>css/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--dark); color: white; padding: 2rem 1rem; }
        .sidebar .brand { color: white; display: block; margin-bottom: 2rem; padding-left: 1rem; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu a { display: block; padding: 1rem; color: #cbd5e1; border-radius: var(--radius-md); margin-bottom: 0.5rem; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: var(--primary); color: white; }
        .main-content { flex: 1; background: #F8FAFC; padding: 2rem; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; background: white; padding: 1rem 2rem; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); }
        .admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm); }
        .admin-table th, .admin-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .admin-table th { background: #f1f5f9; font-weight: 600; }
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <a href="<?= URL_ROOT ?>admin" class="brand">RR Acres Admin</a>
        <ul class="sidebar-menu">
            <li><a href="<?= URL_ROOT ?>admin">Dashboard</a></li>
            <li><a href="<?= URL_ROOT ?>admin/properties">Properties</a></li>
            <li><a href="<?= URL_ROOT ?>admin/agents">Agents</a></li>
            <li><a href="<?= URL_ROOT ?>admin/messages">Messages</a></li>
            <li><a href="<?= URL_ROOT ?>admin/settings">Settings</a></li>
            <li><a href="<?= URL_ROOT ?>admin/logout">Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <div class="topbar">
            <h2><?= $data['title'] ?></h2>
            <div>Welcome, <?= $_SESSION['admin_name'] ?></div>
        </div>
        <?= $content ?>
    </main>
</div>
</body>
</html>
