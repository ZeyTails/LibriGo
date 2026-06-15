<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Livre disponible</title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500&family=Poppins:wght@500&display=swap" rel="stylesheet">
  <style>
    body,table,td,div,p,a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
    table { border-collapse:collapse !important; }
    img { border:0; outline:none; text-decoration:none; display:block; line-height:100%; }
    a { text-decoration:none; }
    .wrapper { width:100%; background:#f6f9fc; padding:24px 0; }
    .logo { width:305px; height:auto; max-width:80%; margin:100px auto 46px auto; position: relative; z-index: 1; }
    .blob-top { position:absolute; top:0; left:0; width:393px; z-index:0; }
    .blob-left { position:absolute; top:70%; left:0; width:77px; transform:translateY(-50%); z-index:0; }
    .blob-bottom { position:absolute; bottom:0; right:0; width:240px; z-index:0; }
    .card { width:100%; max-width:600px; margin:0 auto; background:#ffffff; height:735px; position:relative; border-radius:12px; overflow:hidden; z-index:1; }
    .txt-primary { color:#282773; }
    .txt-body { color:#395379; }
    .txt-muted { color:#67788F; }
    .txt-foot { color:#858687; }
    .outfit { font-family:'Outfit', Arial, sans-serif; }
    .poppins { font-family:'Poppins', Arial, sans-serif; }
    .title { font-size:24px; line-height:32px; font-weight:500; text-align:center; margin:16px 24px 28px 24px; }
    .lead { font-size:18px; line-height:28px; font-weight:400; text-align:center; margin:12px 40px 32px 40px; }
    .btn { display:inline-block; padding:18px 28px; border-radius:12px; background:#4a97d1; font-size:18px; line-height:1; font-weight:500; color:#ffffff; }
    .btn-wrap { text-align:center; margin:8px 0 28px 0; }
    .small { font-size:16px; line-height:24px; text-align:center; max-width:430px; margin:8px auto 0 auto; padding:0 10px; color:#67788F; font-family:'Outfit',Arial,sans-serif; word-wrap:break-word; }
    .foot { position:relative; font-size:14px; line-height:22px; text-align:center; margin:120px 0 0 0; z-index:2; }
    .mobile { display: none !important; }

    @media screen {
      .outfit { font-family:'Outfit', Arial, sans-serif !important; }
      .poppins { font-family:'Poppins', Arial, sans-serif !important; }
    }

    @media only screen and (max-width: 600px) {
      .mobile { display:block !important; margin:40px auto 24px auto !important; max-width:70% !important; }
      .logo { display:none; max-width:70% !important; margin:40px auto 24px auto !important; }
      .title { font-size:20px !important; line-height:28px !important; margin:12px 16px 20px 16px !important; }
      .lead { font-size:16px !important; line-height:24px !important; margin:8px 16px 24px 16px !important; }
      .btn { font-size:16px !important; padding:16px 20px !important; display:inline-block !important; }
      .btn-wrap { margin:8px 0 20px 0 !important; }
      .small { font-size:14px !important; line-height:21px !important; margin:8px 16px 0 16px !important; max-width:none !important; }
      .foot { margin:60px 0 0 0 !important; }
      .blob-top, .blob-left, .blob-bottom { display:none !important; height:0 !important; width:0 !important; }
      .card { border-radius:0 !important; height:auto; min-height:100%; }
    }
  </style>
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
              Le livre <strong>{{ $bookTitle }}</strong> est de nouveau disponible sur LibriGo.<br>
              Vous pouvez revenir sur sa page pour l’ajouter à votre panier tant qu’un exemplaire papier est en stock.
            </div>

            <div class="btn-wrap">
              <a href="{{ $bookUrl ?? '#' }}" class="btn poppins" target="_blank">Voir le livre</a>
            </div>

            <div class="small outfit txt-muted z-50">
              Exemplaires actuellement disponibles : {{ $availableCopies }}.<br>
              Vous recevez ce message parce que vous avez demandé à être informé du retour en stock de ce livre.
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
