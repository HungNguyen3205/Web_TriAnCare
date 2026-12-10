<!DOCTYPE html>
<html lang="vi">
<body style="margin:0;background:#FAF6F3;font-family:Arial,Helvetica,sans-serif;color:#211C23">
<div style="max-width:480px;margin:0 auto;padding:32px 20px">
    <p style="font-size:20px;font-weight:bold;color:#D9103E;margin:0 0 20px">{{ brand('product_name') }}</p>
    <div style="background:#fff;border-radius:16px;padding:28px;border:1px solid #E9E1E5">
        <p style="margin:0 0 12px;font-size:16px">Mã xác thực của bạn:</p>
        <p style="margin:0 0 16px;font-size:34px;font-weight:bold;letter-spacing:8px">{{ $code }}</p>
        <p style="margin:0;font-size:15px;color:#635B65">Mã có hiệu lực trong {{ $minutes }} phút. Không chia sẻ mã này cho bất kỳ ai, kể cả người tự xưng là nhân viên hỗ trợ.</p>
    </div>
    <p style="font-size:13px;color:#635B65;margin:20px 0 0">Nếu bạn không yêu cầu mã, hãy bỏ qua email này. Hỗ trợ: {{ brand('support_email') }}</p>
</div>
</body>
</html>
