<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Bạn không có quyền truy cập · DANAVA Care</title>
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#FAF6F3;color:#211C23;font-family:'Be Vietnam Pro',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;padding:24px}
        .box{max-width:460px;text-align:center}
        .code{font-size:15px;font-weight:700;color:#B90D34;letter-spacing:.12em}
        h1{font-size:28px;margin:12px 0}
        p{color:#635B65;font-size:17px;line-height:1.6}
        a{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 28px;border-radius:999px;background:#D9103E;color:#fff;font-weight:600;text-decoration:none;margin-top:16px}
        small{display:block;margin-top:20px;color:#635B65}
    </style>
</head>
<body>
<div class="box">
    <div class="code">LỖI 403</div>
    <h1>Bạn không có quyền truy cập</h1>
    <p>{{ isset($exception) && 403 === 403 && $exception->getMessage() ? $exception->getMessage() : 'Tài khoản của bạn không có quyền với nội dung này, hoặc quyền đã được thu hồi.' }}</p>
    <a href="{{ url('/') }}">Về trang chủ</a>
    <small>Mã yêu cầu: {{ request()->attributes->get('request_id', '—') }}</small>
</div>
</body>
</html>
