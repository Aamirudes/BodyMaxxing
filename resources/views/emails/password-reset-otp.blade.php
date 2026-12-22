<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Password Reset OTP</title></head>
<body style="font-family: Arial, sans-serif; background:#0D0D12; color:#ffffff; padding:24px;">
  <div style="max-width:480px; margin:0 auto; background:#1A1A24; border:1px solid #2A2A35; border-radius:16px; padding:28px;">
    <h2 style="margin-top:0; color:#E2F040;">BodyMaxxing Password Reset</h2>
    <p style="color:#C8C8D0;">You requested to reset your BodyMaxxing account password. Use the one-time password below:</p>
    <div style="background:#0D0D12; border:1px solid #E2F040; border-radius:12px; padding:16px; text-align:center; margin:20px 0;">
      <span style="font-size:32px; letter-spacing:6px; font-weight:bold; color:#E2F040;">{{ $otp }}</span>
    </div>
    <p style="color:#C8C8D0; font-size:13px;">This OTP is valid for 10 minutes. If you did not request this, you can safely ignore this email.</p>
    <p style="color:#C8C8D0; font-size:13px; margin-bottom:0;">Best regards,<br>The BodyMaxxing Team</p>
  </div>
</body>
</html>
