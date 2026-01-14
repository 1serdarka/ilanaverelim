<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoş Geldiniz</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="color: white; margin: 0; font-size: 28px;">Hoş Geldiniz!</h1>
    </div>
    
    <div style="background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px;">
        <p style="font-size: 16px; margin-bottom: 20px;">Merhaba <strong>{{ $user->name }}</strong>,</p>
        
        <p style="font-size: 16px; margin-bottom: 20px;">
            <strong>ilanaverelim.com</strong> platformumuza kaydolduğunuz için teşekkür ederiz!
        </p>
        
        <p style="font-size: 16px; margin-bottom: 20px;">
            Hesabınız başarıyla oluşturuldu. Artık işletmenizi tanıtmak için ilan verebilir, 
            müşterilerinize ulaşabilir ve işletmenizi büyütebilirsiniz.
        </p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 30px 0; border-left: 4px solid #667eea;">
            <h3 style="margin-top: 0; color: #667eea;">Hesap Bilgileriniz:</h3>
            <p style="margin: 5px 0;"><strong>E-Posta:</strong> {{ $user->email }}</p>
            <p style="margin: 5px 0;"><strong>Ad Soyad:</strong> {{ $user->name }}</p>
        </div>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('dashboard') }}" 
               style="display: inline-block; background: #667eea; color: white; padding: 15px 40px; 
                      text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;">
                Panele Git
            </a>
        </div>
        
        <p style="font-size: 14px; color: #666; margin-top: 30px;">
            Sorularınız için bizimle <a href="{{ route('contact') }}" style="color: #667eea;">iletişime geçebilirsiniz</a>.
        </p>
        
        <p style="font-size: 14px; color: #666; margin-top: 20px;">
            Saygılarımızla,<br>
            <strong>ilanaverelim.com</strong> Ekibi
        </p>
    </div>
    
    <div style="text-align: center; margin-top: 20px; padding: 20px; color: #999; font-size: 12px;">
        <p>Bu e-posta otomatik olarak gönderilmiştir. Lütfen yanıtlamayın.</p>
        <p>&copy; {{ date('Y') }} ilanaverelim.com - Tüm hakları saklıdır.</p>
    </div>
</body>
</html>
