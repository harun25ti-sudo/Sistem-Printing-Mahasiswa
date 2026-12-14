<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem;
        }
        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            max-width: 440px;
            width: 100%;
            text-align: center;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }
        .code {
            font-size: 3rem;
            font-weight: 700;
            color: #dc2626;
            margin: 0 0 0.5rem;
        }
        .message {
            font-size: 1rem;
            color: #475569;
            margin: 0 0 1.5rem;
            line-height: 1.5;
        }
        .actions {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 0.625rem 1.25rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
        }
        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="code">403</div>
        <p class="message">{{ $exception->getMessage() ?: 'Akses ditolak. Anda tidak memiliki hak akses untuk halaman ini.' }}</p>
        <div class="actions">
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            <a href="{{ url('/') }}" class="btn btn-secondary">Beranda</a>
        </div>
    </div>
</body>
</html>
