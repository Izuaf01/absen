<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Absensi SMA') }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            * { font-family: 'Inter', sans-serif; }
            body {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e3a5f 100%);
                min-height: 100vh;
            }
            .auth-card {
                border: 1px solid rgba(255,255,255,.07);
                border-radius: 16px;
                background: #fff;
                box-shadow: 0 24px 64px rgba(0,0,0,.4);
            }
        </style>
    </head>
    <body>
        <div class="min-vh-100 d-flex align-items-center justify-content-center p-3">
            <div style="width:100%;max-width:420px;">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:56px;height:56px;background:linear-gradient(135deg,#6366f1,#818cf8);border-radius:16px;">
                        <i class="bi bi-mortarboard-fill text-white fs-4"></i>
                    </div>
                    <h4 class="text-white fw-700 mb-1" style="font-weight:700;">Absensi SMA</h4>
                    <p class="text-white-50 small mb-0">Sistem Informasi Absensi Sekolah</p>
                </div>
                <div class="auth-card p-4">
                    {{ $slot }}
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
