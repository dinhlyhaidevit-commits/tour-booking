<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mã xác nhận đăng ký VN-Travel</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, Helvetica, sans-serif; color:#333;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 30px 0;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background:#0d6efd; padding:20px 24px; color:#ffffff; text-align:center;">
                            <h2 style="margin:0; font-size:20px;">VN-TRAVEL</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 24px; text-align:center;">
                            <p style="font-size:15px; margin-top:0;">Xin chào <strong>{{ $userName }}</strong>,</p>
                            <p style="font-size:14px; color:#555;">Vui lòng nhập mã xác nhận gồm 6 chữ số bên dưới để hoàn tất đăng ký tài khoản trên website:</p>

                            <div style="margin:24px auto; padding:14px 28px; background:#f0f6ff; border:2px dashed #0d6efd; border-radius:10px; display:inline-block;">
                                <span style="font-size:30px; font-weight:bold; letter-spacing:8px; color:#0d6efd;">{{ $otp }}</span>
                            </div>

                            <p style="font-size:13px; color:#888; margin-bottom:0;">Mã xác nhận có hiệu lực trong vòng <strong>5 phút</strong>. Tuyệt đối không chia sẻ mã này cho người khác.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>