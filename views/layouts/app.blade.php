<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Stock Pro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: #e5e7eb;
            font-family: Arial, sans-serif;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #7f1d1d, #1e293b);
        }

        .brand-title {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #f1f5f9;
        }

        .card-custom {
            background: #1f2937;
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .btn-custom {
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
        }

        .btn-success {
            background: #7f1d1d;
            border: none;
        }

        .btn-success:hover {
            background: #991b1b;
        }

        .btn-primary {
            background: #1e3a8a;
            border: none;
        }

        .btn-primary:hover {
            background: #1e40af;
        }

        .table {
            color: #e5e7eb;
        }

        .table thead th {
            background: #7f1d1d;
            color: white;
            border: none;
        }

        .table tbody tr:hover {
            background: #374151;
            transition: 0.2s;
        }

        .badge-stock-ok {
            background: #1e3a8a;
            color: white;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-stock-low {
            background: #991b1b;
            color: white;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .form-card {
            max-width: 700px;
            margin: auto;
        }

        .form-control {
            background: #374151;
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control:focus {
            background: #4b5563;
            color: white;
            box-shadow: none;
        }

        .stats-card {
            border-radius: 18px;
            color: white;
            padding: 22px;
            box-shadow: 0 8px 22px rgba(0,0,0,0.08);
        }

        .bg-stat-1 { background: linear-gradient(135deg, #1e3a8a, #1d4ed8); }
        .bg-stat-2 { background: linear-gradient(135deg, #334155, #475569); }
        .bg-stat-3 { background: linear-gradient(135deg, #7f1d1d, #991b1b); }

        .small-muted {
            color: #94a3b8;
            font-size: 0.92rem;
        }

        .action-btn {
            min-width: 90px;
        }

        .search-box {
            max-width: 380px;
        }

        .icon-circle {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.15);
            font-size: 1.2rem;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
    <div class="container">
        <a class="navbar-brand brand-title" href="/produits">
            <i class="bi bi-box-seam me-2"></i>Gestion Stock
        </a>
        <div class="d-flex gap-2">
            <a href="/produits" class="btn btn-outline-light btn-sm">
                <i class="bi bi-grid me-1"></i>Produits
            </a>
            <a href="/produits/create" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Ajouter
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>