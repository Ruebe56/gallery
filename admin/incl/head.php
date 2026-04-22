    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' — ' : ''; ?>IqbalMedia Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        :root { --gold:#c9a84c; --dark:#111; --darker:#0a0a0a; --card:#1c1c1c; }
        body { background:#f4f6f8; font-family:'Segoe UI',sans-serif; }
        .sidebar { width:230px; min-height:100vh; background:var(--darker); position:fixed; top:0; left:0; z-index:100; }
        .sidebar .brand { padding:22px 20px; border-bottom:1px solid #222; }
        .sidebar .brand span { font-size:1.1rem; font-weight:700; color:var(--gold); }
        .sidebar nav a { display:flex; align-items:center; gap:10px; padding:11px 20px; color:#aaa; font-size:.87rem; text-decoration:none; transition:all .15s; }
        .sidebar nav a:hover, .sidebar nav a.active { background:#1a1a1a; color:#fff; border-left:3px solid var(--gold); }
        .sidebar nav a i { width:16px; text-align:center; }
        .main { margin-left:230px; padding:28px; }
        .page-header { margin-bottom:22px; }
        .page-header h4 { font-weight:700; color:#1a1a1a; margin:0; }
        .card-box { background:#fff; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,.07); padding:22px; margin-bottom:20px; }
        .btn-gold { background:var(--gold); color:#fff; border:none; }
        .btn-gold:hover { background:#b8923e; color:#fff; }
        .flash-ok  { background:#d4edda; border:1px solid #c3e6cb; color:#155724; padding:10px 14px; border-radius:6px; margin-bottom:14px; font-size:.88rem; }
        .flash-err { background:#f8d7da; border:1px solid #f5c6cb; color:#721c24; padding:10px 14px; border-radius:6px; margin-bottom:14px; font-size:.88rem; }
    </style>
