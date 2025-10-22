<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Code de réinitialisation</title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500&family=Poppins:wght@500&display=swap" rel="stylesheet">
  <style>
    body,table,td,div,p,a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
    table { border-collapse:collapse !important; }
    img { border:0; outline:none; text-decoration:none; display:block; line-height:100%; height:auto; }
    a { text-decoration:none; }
    .wrapper { width:100%; background:#f6f9fc; padding:24px 0; }
    .logo { width:305px; height:auto; max-width:80%; margin:100px auto 46px auto; position: relative; z-index: 1; }
    .blob-top    { position:absolute; top:0px;  left:0;          width:393px; z-index:0; }
    .blob-left   { position:absolute; top:70%;   left:0px;      width: 77px; transform:translateY(-50%); z-index:0; }
    .blob-bottom { position:absolute; bottom:0px; right:0px;  width:240px; z-index:0; }
    .card { width:100%; max-width:600px; margin:0 auto; background:#ffffff; height:735px; position:relative; border-radius:12px; overflow:hidden; z-index:1; }
    .txt-primary { color:#282773; }
    .txt-body { color:#395379; }
    .txt-muted { color:#67788F; }
    .txt-foot { color:#858687; }
    .outfit { font-family:'Outfit', Arial, sans-serif; }
    .poppins { font-family:'Poppins', Arial, sans-serif; }
    .title { font-size:24px; line-height:32px; font-weight:500; text-align:center; margin:16px 24px 28px 24px; }
    .lead { font-size:18px; line-height:28px; font-weight:400; text-align:center; margin:12px 40px 40px 40px; }
    .code-wrap { margin: 0 auto 34px auto; padding: 14px 18px; border:2px solid #84b6dc; border-radius:12px; width: 320px; max-width: 80%; }
    .code { text-align:center; letter-spacing: 16px; font-size:28px; line-height:34px; font-weight:500; color:#000; font-family:'Poppins', Arial, sans-serif; }
    .foot { position: relative; font-size:14px; line-height:22px; text-align:center; margin:100px 0 0 0; z-index: 2; }
    .small { position: relative; z-index: 2; font-size:16px; line-height:24px; text-align:center; max-width:430px; margin:8px auto 0 auto; padding:0 10px; color:#67788F; font-family:'Outfit',Arial,sans-serif; word-wrap:break-word; }
    .mobile { display: none !important; }
    @media screen { .outfit { font-family:'Outfit', Arial, sans-serif !important; } .poppins { font-family:'Poppins', Arial, sans-serif !important; } }
    @media only screen and (max-width: 600px) {
      .logo { display: none; max-width:70% !important; margin:40px auto 24px auto !important; }
      .mobile { display: block !important; margin:40px auto 24px auto !important; max-width:70% !important; }
      .title { font-size:20px !important; line-height:28px !important; margin:12px 16px 20px 16px !important; }
      .lead  { font-size:16px !important; line-height:24px !important; margin:8px 16px 20px 16px !important; }
      .small { font-size:14px !important; line-height:21px !important; margin:8px 16px 0 16px !important; max-width:none !important; }
      .foot { margin:60px 0 0 0 !important; }
      .blob-top, .blob-left, .blob-bottom { display:none !important; height:0 !important; width:0 !important; }
      .code-wrap { margin: 0 auto 34px auto; padding: 10px 0px; border:2px solid #84b6dc; border-radius:12px; width: 320px; max-width: 80%; }
      .code { text-align:center; letter-spacing: 14px; font-size:24px; line-height:34px; font-weight:500; color:#000; font-family:'Poppins', Arial, sans-serif; }
      .card { width:100%; max-width:600px; margin:0 auto; background:#ffffff; height:auto; position:relative; border-radius:12px; overflow:hidden; z-index:1; }
    }
  </style>
  <!--[if mso]>
  <style>
    .code { letter-spacing: 8px !important; }
  </style>
  <![endif]-->
</head>
<body style="margin:0; padding:0; background:#f6f9fc;">
  <center class="wrapper">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
      <tr>
        <td align="center">
          <div class="card">
            @if(!empty($topBlob))
            <img src="{{ $topBlob }}" alt="" class="blob-top">
            @endif
            @if(!empty($leftBlob))
            <img src="{{ $leftBlob }}" alt="" class="blob-left">
            @endif
            @if(!empty($bottomBlob))
            <img src="{{ $bottomBlob }}" alt="" class="blob-bottom">
            @endif

            @if(!empty($logoSrc))
              <img src="{{ $logoSrc }}" alt="LibriGo" class="logo" width="305">
              @endif
              
              @if(!empty($logoSrcBase64))
                <img src="{{ $logoSrcBase64 }}" alt="LibriGo" class="logo mobile" width="280">
                @endif
            <div class="title outfit txt-primary">
              Bonjour {{ $firstName ?? 'Nourredine' }},
            </div>

            <div class="lead outfit txt-body">
              Nous avons reçu une demande de réinitialisation du mot de passe
              associé à votre compte LibriGo. Pour finaliser le processus,
              veuillez entrer le code de vérification ci‑dessous sur le site :
            </div>

            <div class="code-wrap">
              <div class="code poppins">
                @php($digits = str_split($code ?? '000000'))
                {{implode($digits)}}
              </div>
            </div>

            <div class="small outfit txt-muted">
              Ce code est valable pendant 30 minutes. Si vous n’êtes pas à l’origine de
              cette demande, vous pouvez ignorer ce message en toute sécurité.
            </div>

            <div class="foot outfit txt-foot">
              © {{ $year ?? date('Y') }} LibriGo. Tous droits réservés.
            </div>
          </div>
        </td>
      </tr>
    </table>
  </center>
</body>
</html>

