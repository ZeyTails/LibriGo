<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Confirmer mon compte</title>
  <!-- Webfonts (certains clients peuvent ne pas les charger) -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500&family=Poppins:wght@500&display=swap" rel="stylesheet">
  <style>
    /* Reset minimal email */
    body,table,td,div,p,a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
    table { border-collapse:collapse !important; }
    img { border:0; outline:none; text-decoration:none; display:block; line-height:100%; }
    a { text-decoration:none; }
    /* Wrapper */
    .wrapper { width:100%; background:#f6f9fc; padding:24px 0; }
    /* Decorative shapes */
    .logo { width:305px; height:auto; max-width:80%; margin:100px auto 46px auto; position: relative; z-index: 1; }
    .blob-top    { position:absolute; top:0px;  left:0;          width:393px; z-index:0; }
    .blob-left   { position:absolute; top:70%;   left:0px;      width: 77px; transform:translateY(-50%); z-index:0; }
    .blob-bottom { position:absolute; bottom:0px; right:0px;  width:240px; z-index:0; }
    .card { width:100%; max-width:600px; margin:0 auto; background:#ffffff; height:735px; position:relative; border-radius:12px; overflow:hidden; z-index:1; }
    /* Colors & fonts */
    .txt-primary { color:#282773; }
    .txt-body { color:#395379; }
    .txt-muted { color:#67788F; }
    .txt-foot { color:#858687; }
    .outfit { font-family:'Outfit', Arial, sans-serif; }
    .poppins { font-family:'Poppins', Arial, sans-serif; }
    /* Logo */
    /* Text blocks */
    .title { font-size:24px; line-height:32px; font-weight:500; text-align:center; margin:16px 24px 28px 24px; }
    .lead { font-size:18px; line-height:28px; font-weight:400; text-align:center; margin:12px 40px 40px 40px; }
    /* Button */
    .btn { display:inline-block; padding:18px 28px; border-radius:12px; background:#4a97d1; font-size:18px; line-height:1; font-weight:500; color:#ffffff; }
    .btn-wrap { text-align:center; margin:8px 0 28px 0; }
    /* Small text */
    /* .small { font-size:16px; line-height:24px; text-align:center; margin:8px 40px 0 40px; } */
    .foot { position: relative; font-size:14px; line-height:22px; text-align:center; margin:150px 0 0 0; z-index: 2; }
    .small { font-size:16px; line-height:24px; text-align:center; max-width:430px; margin:8px auto 0 auto; /* centré horizontalement */ padding:0 10px;         /* petit padding pour ne jamais coller les bords */ color:#67788F; font-family:'Outfit',Arial,sans-serif; word-wrap:break-word;   /* sécurité supplémentaire si mot très long */}
    @media screen { .outfit { font-family:'Outfit', Arial, sans-serif !important; } .poppins { font-family:'Poppins', Arial, sans-serif !important; } }
    .mobile { display: none !important; }

    @media only screen and (max-width: 600px) {
      .mobile { display: block !important; margin:40px auto 24px auto !important; max-width:70% !important; }
      .logo { display: none; max-width:70% !important; margin:40px auto 24px auto !important; }
      .title { font-size:20px !important; line-height:28px !important; margin:12px 16px 20px 16px !important; }
      .lead  { font-size:16px !important; line-height:24px !important; margin:8px 16px 24px 16px !important; }
      .btn   { font-size:16px !important; padding:16px 20px !important; display:inline-block !important; }
      .btn-wrap { margin:8px 0 20px 0 !important; }
      .small { font-size:14px !important; line-height:21px !important; margin:8px 16px 0 16px !important; max-width:none !important; }
      .foot { margin:60px 0 0 0 !important; }
      .blob-top, .blob-left, .blob-bottom { display:none !important; height:0 !important; width:0 !important; }
      .card { border-radius:0 !important; height: calc(100% + 20px); }
    }
  </style>
</head>
<body style="margin:0; padding:0; background:#f6f9fc;">
  <center class="wrapper">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
      <tr>
        <td align="center">
          <div class="card">
            <!-- Decorative shapes -->
            
            @if(!empty($topBlob)) 
            <img src="{{ $topBlob }}" alt="" class="blob-top"> 
            @endif 
            
            @if(!empty($leftBlob)) 
            <img src="{{ $leftBlob }}" alt="" class="blob-left"> 
            @endif 
            
            @if(!empty($bottomBlob)) 
            <img src="{{ $bottomBlob }}" alt="" class="blob-bottom"> 
            @endif
            
            <!-- Logo -->
            
            @if(!empty($logoSrc))
              <img src="{{ $logoSrc }}" alt="LibriGo" class="logo" width="305">
            @endif

            @if(!empty($logoSrcBase64))
                <img src="{{ $logoSrcBase64 }}" alt="LibriGo" class="logo mobile" width="280">
            @endif
            <!-- Title -->
            <div class="title outfit txt-primary">
              Bonjour {{ $firstName ?? 'Nourredine' }},
            </div>

            <!-- Body -->
            <div class="lead outfit txt-body">
              Merci de vous être inscrit sur LibriGo !<br>
              Pour activer votre compte et commencer à profiter de notre
              bibliothèque, cliquez sur le bouton ci-dessous :
            </div>

            <!-- CTA -->
            <div class="btn-wrap">
              <a href="{{ $confirmUrl ?? '#' }}" class="btn poppins" target="_blank">Confirmer mon compte</a>
            </div>

            <!-- Disclaimer -->
            <div class="small outfit txt-muted">
              Si vous n’avez pas créé ce compte, ignorez simplement ce message.
            </div>

            <!-- Footer -->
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

