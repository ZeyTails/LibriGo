@php
/*
  Variables attendues:
  - $confirmUrl (string) : URL du bouton
  - $topBlob (string)    : cid de l'image "Haut.svg"
  - $leftBlob (string)   : cid de l'image "Gauche.svg"
  - $bottomBlob (string) : cid de l'image "Bas.svg"
  - $firstName (string)  : ex. "Nourredine"
  - $year (string|int)   : ex. "2025"
*/

@endphp
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Confirmer mon compte</title>
  <!-- Polices (attention : certains clients ne chargeront pas les webfonts) -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500&family=Poppins:wght@500&display=swap" rel="stylesheet">
  <style>
    /* Reset email très léger */
    body,table,td,div,p,a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
    table { border-collapse:collapse !important; }
    img { border:0; outline:none; text-decoration:none; display:block; line-height:100%; }
    a { text-decoration:none; }
    /* Conteneur */
    .wrapper { width:100%; background:#f6f9fc; padding:24px 0; }
    .container { width:600px; margin:0 auto; background:#ffffff; height:735px; position:relative; border-radius:12px; overflow:hidden; }
    /* Couleurs & Polices */
    .txt-primary { color:#282773; } /* titre */
    .txt-body { color:#395379; }
    .txt-muted { color:#67788F; }
    .txt-foot { color:#858687; }
    .outfit { font-family:'Outfit', Arial, sans-serif; }
    .poppins { font-family:'Poppins', Arial, sans-serif; }
    /* Blobs décor */
    .blob-top { position:absolute; top:-5px; right:-5px; width:240px; max-width:45%; }
    .blob-left { position:absolute; left:-30px; top:180px; width:180px; max-width:35%; }
    .blob-bottom { position:absolute; right:-10px; bottom:-20px; width:230px; max-width:40%; }
    /* Logo placeholder */
    .logo-box { width:305px; height:74px; margin:36px auto 8px auto; display:flex; align-items:center; justify-content:center; }
    /* Titre / texte */
    .title { font-size:24px; line-height:32px; font-weight:500; text-align:center; margin:16px 24px 12px 24px; }
    .lead { font-size:18px; line-height:28px; font-weight:400; text-align:center; margin:12px 40px 28px 40px; }
    /* Bouton */
    .btn { display:inline-block; padding:18px 28px; border-radius:12px; background:#4a97d1; /* bleu maquette */
          font-size:18px; line-height:1; font-weight:500; color:#ffffff; }
    .btn-wrap { text-align:center; margin:8px 0 28px 0; }
    /* Disclaimer + footer */
    .small { font-size:16px; line-height:24px; text-align:center; margin:8px 40px 0 40px; }
    .foot { font-size:14px; line-height:22px; text-align:center; margin:28px 0 0 0; }
    /* Fallback si webfonts bloquées */
    @media screen {
      .outfit { font-family:'Outfit', Arial, sans-serif !important; }
      .poppins { font-family:'Poppins', Arial, sans-serif !important; }
    }
  </style>
</head>
<body style="margin:0; padding:0; background:#f6f9fc;">
  <center class="wrapper">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
      <tr>
        <td align="center">
          <div class="container">
            {{-- Décors --}}
            @if(!empty($topBlob))
              <img src="C:\Users\ASUS\Desktop\LibriGo\storage\app\public\img\Haut.svgg" alt="" class="blob-top">
            @endif
            @if(!empty($leftBlob))
              <img src="{{ $leftBlob }}" alt="" class="blob-left">
            @endif
            @if(!empty($bottomBlob))
              <img src="{{ $bottomBlob }}" alt="" class="blob-bottom">
            @endif

            {{-- Logo (placeholder 305×74) --}}
            <div class="logo-box">
              {{-- Tu mettras ton <img> de 305×74 ici ; placeholder temporaire : --}}
              <div style="width:305px;height:74px;border:1px dashed #cfd8e3;border-radius:8px;color:#94a3b8;font:14px/74px Arial;text-align:center;">
                LOGO 305×74
              </div>
            </div>

            {{-- Titre --}}
            <div class="title outfit txt-primary">
              Bonjour {{ $firstName ?? 'Nourredine' }},
            </div>

            {{-- Texte principal --}}
            <div class="lead outfit txt-body">
              Merci de vous être inscrit sur LibriGo !<br>
              Pour activer votre compte et commencer à profiter de notre<br>
              bibliothèque, cliquez sur le bouton ci-dessous :
            </div>

            {{-- Bouton --}}
            <div class="btn-wrap">
              <a href="{{ $confirmUrl ?? '#' }}" class="btn poppins" target="_blank">Confirmer mon compte</a>
            </div>

            {{-- Disclaimer --}}
            <div class="small outfit txt-muted">
              Si vous n’avez pas créé ce compte, ignorez simplement<br>
              ce message.
            </div>

            {{-- Footer --}}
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
