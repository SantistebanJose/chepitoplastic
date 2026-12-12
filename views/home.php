<?php /* Landing pública Plásticos Chepito. Los datos vienen de api_publico.php */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Plásticos Chepito | Plástico inyectado hecho en Perú</title>
<meta name="description" content="Fabricamos colgadores, pinzas y matamoscas de plástico inyectado. Mira nuestros productos, colores y sucursales.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Hanken+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
<style>
@property --glow{syntax:'<color>';inherits:true;initial-value:#3b5f98}
:root{
  --pc-navy:#123875; --pc-navy-2:#1c36b3; --pc-red:#ed1c24;
  --bg:#f4f6fb; --card:#ffffff; --ink:#14213d; --muted:#5b6785; --line:#dde3f0;
  --display:'Bricolage Grotesque',system-ui,sans-serif; --body:'Hanken Grotesk',system-ui,sans-serif;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:var(--body);background:var(--bg);color:var(--ink);line-height:1.6}
a{color:inherit}
:focus-visible{outline:3px solid var(--pc-red);outline-offset:3px}

/* Pantalla de carga */
.loader{position:fixed;inset:0;z-index:1000;display:grid;place-items:center;padding:24px;background:radial-gradient(ellipse at 50% 38%,#294b83 0%,#1c36b3 45%,#123875 100%);color:#fff;text-align:center;opacity:1;visibility:visible;transition:opacity .45s ease,visibility .45s ease}
.loader.is-hidden{opacity:0;visibility:hidden;pointer-events:none}
.loader-content{display:grid;justify-items:center;gap:8px}
.loader img{display:block;width:min(76vw,360px);max-height:42svh;object-fit:contain;border-radius:18px;filter:drop-shadow(0 20px 28px rgba(0,0,0,.25))}
.loader h1{margin-top:12px;font-family:var(--display);font-size:clamp(1.8rem,6vw,3.2rem);font-weight:800;letter-spacing:.06em;line-height:1.05}
.loader h1 span{color:#ff4149}
.loader p{color:#d5def2;font-size:clamp(1rem,3vw,1.25rem);letter-spacing:.04em}
@media (prefers-reduced-motion:reduce){.loader{transition:none}}

/* Hero */
.hero{position:relative;min-height:100svh;background:radial-gradient(ellipse at 75% 45%,#294b83 0%,var(--pc-navy-2) 36%,var(--pc-navy) 74%);color:#fff;display:flex;align-items:center;overflow:hidden;isolation:isolate}
.hero::before{content:"";position:absolute;width:min(68vw,850px);aspect-ratio:1;right:-8%;top:50%;transform:translateY(-50%);border:1px solid rgba(255,255,255,.12);border-radius:50%;box-shadow:0 0 0 44px rgba(255,255,255,.025),0 0 100px rgba(75,148,255,.12);z-index:-1}
.hero-art{position:absolute;z-index:0;right:clamp(20px,5vw,80px);top:50%;width:min(44vw,620px);transform:translateY(-50%);perspective:1100px;pointer-events:none;filter:drop-shadow(0 26px 30px rgba(0,0,0,.28))}
.hero-art img{display:block;width:100%;height:auto;transform-origin:50% 50%;animation:product-spin 20s linear infinite;will-change:transform}
.hero-art::after{content:"";position:absolute;inset:8%;border-radius:50%;background:radial-gradient(ellipse,rgba(67,166,255,.2),transparent 68%);filter:blur(28px);z-index:-1}
@keyframes product-spin{from{transform:rotateY(0deg)}to{transform:rotateY(360deg)}}
.hero::after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;background:linear-gradient(90deg,rgba(16,36,74,.97) 0%,rgba(16,36,74,.86) 34%,rgba(16,36,74,.28) 60%,transparent 82%)}
@media (max-width:700px){.hero{min-height:900px;align-items:flex-end}.hero-art{width:min(76vw,340px);right:50%;top:105px;transform:translateX(50%);filter:drop-shadow(0 18px 22px rgba(0,0,0,.25))}.hero-art img{animation-duration:20s}.hero::before{width:100vw;right:-15%;top:30%}.hero::after{background:linear-gradient(180deg,rgba(16,36,74,.04) 0%,rgba(16,36,74,.1) 35%,rgba(16,36,74,.9) 57%,var(--pc-navy) 100%)}}
.hero-copy{position:relative;z-index:2;max-width:640px;padding:120px clamp(20px,6vw,80px) 80px;pointer-events:none}
.hero-copy *{pointer-events:auto}
.hero h1{font-family:var(--display);font-weight:800;font-size:clamp(2.6rem,7vw,5.4rem);line-height:.98;letter-spacing:-.03em}
.hero h1 em{color:#ff3841;font-style:normal;text-shadow:0 8px 32px rgba(237,28,36,.18)}
.hero p{margin-top:22px;font-size:1.15rem;max-width:46ch;color:#d5def2}
.cta{display:flex;flex-wrap:wrap;gap:14px;margin-top:34px}
.btn{display:inline-block;padding:14px 26px;border-radius:999px;font-weight:600;text-decoration:none;transition:transform .2s,background .2s}
.btn:hover{transform:translateY(-2px)}
.btn.red{background:var(--pc-red);color:#fff}
.btn.ghost{border:1.5px solid rgba(255,255,255,.68);color:#fff}
.btn.ghost:hover{background:rgba(237,28,36,.2);border-color:var(--pc-red)}
.hint{position:absolute;right:clamp(16px,4vw,48px);bottom:24px;z-index:2;font-size:.85rem;color:#b9c6e4}
.whatsapp-float{position:fixed;right:24px;bottom:calc(24px + env(safe-area-inset-bottom,0px));z-index:50;display:grid;place-items:center;width:64px;height:64px;border:3px solid #fff;border-radius:50%;background:#20c968;color:#fff;box-shadow:0 12px 32px rgba(9,40,30,.3);text-decoration:none;transition:transform .2s ease,box-shadow .2s ease}
.whatsapp-float:hover{transform:translateY(-3px) scale(1.04);box-shadow:0 16px 38px rgba(9,40,30,.4)}
.whatsapp-float svg{width:34px;height:34px;fill:currentColor}
.whatsapp-float span{position:absolute;right:74px;padding:7px 12px;border-radius:8px;background:var(--pc-navy);color:#fff;font-size:.82rem;font-weight:600;white-space:nowrap;opacity:0;visibility:hidden;transition:opacity .2s}
.whatsapp-float:hover span,.whatsapp-float:focus-visible span{opacity:1;visibility:visible}

/* Secciones */
section{padding:clamp(64px,10vw,120px) clamp(20px,6vw,80px)}
h2{font-family:var(--display);font-weight:800;font-size:clamp(1.9rem,4vw,3rem);letter-spacing:-.02em;line-height:1.05}
.lead{margin-top:12px;color:var(--muted);max-width:56ch}

/* Banner publicitario */
#productos{padding:clamp(32px,5vw,64px) clamp(16px,4vw,48px);background:var(--bg)}
.promo-carousel{position:relative;max-width:1440px;margin:0 auto;overflow:hidden;border-radius:30px;background:#153777;box-shadow:0 26px 70px -38px rgba(10,26,64,.6)}
.promo-track{display:grid;min-height:clamp(390px,46vw,570px);touch-action:pan-y}
.promo-slide{grid-area:1/1;position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(300px,.9fr);align-items:center;min-width:0;overflow:hidden;padding:clamp(36px,6vw,88px);opacity:0;visibility:hidden;transform:translateX(28px);pointer-events:none;transition:opacity .55s ease,transform .65s cubic-bezier(.2,.8,.2,1),visibility .55s;isolation:isolate}
.promo-slide::before{content:"";position:absolute;z-index:-2;inset:0;background:radial-gradient(ellipse at 75% 45%,var(--promo-light,#3f65ca),transparent 48%),linear-gradient(115deg,var(--promo-dark,#102c68),var(--promo-main,#1c45a3) 62%,#173775)}
.promo-slide::after{content:"";position:absolute;z-index:-1;width:56%;aspect-ratio:1;right:10%;top:50%;transform:translateY(-50%);border:1px solid rgba(255,255,255,.16);border-radius:50%;box-shadow:0 0 0 28px rgba(255,255,255,.035),0 0 0 70px rgba(255,255,255,.025)}
.promo-slide.is-active{opacity:1;visibility:visible;transform:translateX(0);pointer-events:auto;z-index:1}
.promo-copy{max-width:620px;color:#fff}
.promo-kicker{display:inline-flex;align-items:center;gap:9px;color:#ff555c;font-size:.82rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
.promo-kicker::before{content:"";width:26px;height:3px;border-radius:2px;background:var(--pc-red)}
.promo-copy h2{margin-top:17px;font-size:clamp(2.2rem,5vw,5rem);line-height:.98;letter-spacing:-.06em;text-wrap:balance}
.promo-copy p{max-width:46ch;margin-top:22px;color:rgba(240,245,255,.84);font-size:clamp(1rem,1.5vw,1.25rem);line-height:1.65}
.promo-product{display:inline-flex;margin-top:24px;padding:8px 13px;border:1px solid rgba(255,255,255,.24);border-radius:999px;background:rgba(255,255,255,.1);color:#fff;font-size:.9rem;font-weight:600}
.promo-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
.promo-actions a{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 22px;border-radius:999px;text-decoration:none;font-weight:700;transition:transform .2s,background .2s}
.promo-actions a:hover{transform:translateY(-2px)}
.promo-cta{background:#ed1c24;color:#fff;box-shadow:0 10px 24px rgba(0,0,0,.18)}
.promo-cta-secondary{border:1px solid rgba(255,255,255,.5);color:#fff}
.promo-art{position:relative;z-index:0;display:grid;place-items:center;min-width:0;min-height:290px}
.promo-art.is-empty::before{content:"CHEPITO\A PLASTIC";white-space:pre;text-align:center;color:rgba(255,255,255,.12);font:800 clamp(3rem,8vw,7rem)/.9 var(--display);letter-spacing:-.07em}
.promo-art img{position:relative;z-index:1;display:block;width:min(100%,520px);height:clamp(260px,32vw,420px);object-fit:contain;filter:drop-shadow(0 28px 28px rgba(0,0,0,.3));animation:promo-float 5s ease-in-out infinite}
@keyframes promo-float{50%{transform:translateY(-9px) rotate(1deg)}}
.promo-product-stamp{position:absolute;right:3%;bottom:4%;z-index:2;display:grid;place-items:center;width:92px;height:92px;border:2px solid rgba(255,255,255,.8);border-radius:50%;background:#ed1c24;color:#fff;text-align:center;font-size:.72rem;font-weight:800;line-height:1.1;transform:rotate(8deg)}
.promo-arrow{position:absolute;top:50%;z-index:4;display:grid;place-items:center;width:46px;height:46px;margin-top:-23px;border:1px solid rgba(255,255,255,.5);border-radius:50%;background:rgba(9,28,69,.28);color:#fff;font:700 1.7rem/1 var(--display);cursor:pointer;backdrop-filter:blur(8px);transition:background .2s,transform .2s}
.promo-arrow:hover{background:rgba(9,28,69,.62);transform:scale(1.06)}
.promo-arrow.prev{left:16px}.promo-arrow.next{right:16px}
.promo-dots{position:absolute;left:50%;bottom:20px;z-index:4;display:flex;gap:9px;transform:translateX(-50%)}
.promo-dots button{width:9px;height:9px;padding:0;border:0;border-radius:50%;background:rgba(255,255,255,.48);cursor:pointer;transition:width .2s,background .2s}
.promo-dots button[aria-pressed=true]{width:27px;border-radius:999px;background:#fff}
.viewer .detail-btn{display:inline-block;margin-top:16px;padding:8px 16px;text-decoration:none;line-height:1.4;border:0;border-radius:999px;background:#edf2ff;color:var(--pc-navy);font:600 .82rem var(--body);cursor:pointer}
.viewer .detail-btn:hover{background:#dce6ff}
@media(max-width:760px){
  #productos{padding:22px 14px 42px}
  .promo-carousel{border-radius:24px}
  .promo-track{min-height:610px}
  .promo-slide{grid-template-columns:minmax(0,1fr);grid-template-rows:auto minmax(210px,1fr);align-content:stretch;gap:4px;padding:34px 28px 48px}
  .promo-copy h2{max-width:14ch;font-size:clamp(2.25rem,10vw,3.6rem)}
  .promo-copy p{margin-top:14px;font-size:.98rem}
  .promo-product{margin-top:16px}
  .promo-actions{margin-top:19px}
  .promo-actions a{min-height:43px;padding:0 17px;font-size:.88rem}
  .promo-art{min-height:210px}
  .promo-art img{width:min(92%,360px);height:250px}
  .promo-product-stamp{right:1%;bottom:0;width:72px;height:72px;font-size:.62rem}
  .promo-arrow{width:38px;height:38px;margin-top:0;top:auto;bottom:14px}
  .promo-arrow.prev{left:16px}.promo-arrow.next{right:16px}
  .promo-dots{bottom:29px}
}
@media(prefers-reduced-motion:reduce){.promo-slide,.promo-art img,.promo-actions a,.promo-arrow{transition:none;animation:none}}
/* Lo que fabricamos: productos de la BD, cada uno cambia de color solo */
#fabricamos{background:#fff;scroll-margin-top:78px}
.show-head{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:20px}
.track{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px;margin-top:30px;padding:10px 4px 30px}
@media(max-width:1120px){.track{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:820px){.track{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.track{grid-template-columns:minmax(0,1fr);gap:18px}}
.viewer{margin:0;background:var(--card);border:1px solid rgba(207,217,235,.72);border-top:3px solid var(--pc-red);border-radius:28px;overflow:hidden;box-shadow:0 14px 42px -28px rgba(16,36,74,.35);transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s,border-color .35s}
.viewer:hover{transform:translateY(-7px);border-color:rgba(112,151,211,.5);box-shadow:0 28px 58px -32px rgba(16,36,74,.5)}
.viewer .stagebox{position:relative;height:340px;display:grid;place-items:center;background:radial-gradient(ellipse at 82% 18%,rgba(237,28,36,.2) 0%,transparent 34%),radial-gradient(ellipse at 50% 36%,#3b62c4 0%,#20469f 56%,#12316f 100%);perspective:900px;overflow:hidden;touch-action:pan-y;transition:--glow .9s ease}
.viewer.is-bicolor .stagebox{background:radial-gradient(ellipse at 82% 16%,rgba(237,28,36,.22) 0%,transparent 38%),radial-gradient(ellipse at 50% 42%,#244ba6 0%,#12316f 72%,#0a245c 100%)}
.viewer.is-bicolor .tilt img{mix-blend-mode:screen;filter:none}
.viewer .stagebox::before{content:"";position:absolute;inset:0;background:radial-gradient(circle at 50% 58%,var(--glow) 0%,transparent 62%);opacity:.5;mix-blend-mode:screen;pointer-events:none}
.viewer .obj{position:relative;width:min(80%,290px);height:290px;animation:bob 5s ease-in-out infinite;transform-style:preserve-3d}
@keyframes bob{50%{transform:translateY(-8px)}}
.viewer .tilt{position:absolute;inset:0;transform:rotateY(var(--ry,0deg)) rotateX(var(--rx,0deg));transition:transform .25s ease-out;transform-style:preserve-3d}
.viewer .tilt img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;opacity:0;transition:opacity .6s ease;filter:drop-shadow(0 22px 22px rgba(0,0,0,.38));pointer-events:none;user-select:none}
.viewer .tilt img.is-on{opacity:1}
.viewer figcaption{padding:22px 24px 26px}
.viewer figcaption b{display:block;font-family:var(--display);letter-spacing:-.035em;font-size:1.4rem;line-height:1.15}
.viewer figcaption>span{display:block;margin-top:4px;color:var(--muted);font-size:.9rem}
.vcolor{display:flex;align-items:center;gap:9px;margin-top:14px;min-height:22px;color:var(--ink);font-size:.95rem;font-weight:600}
.vcolor i{width:16px;height:16px;border-radius:50%;box-shadow:0 0 0 1px var(--line),inset 0 -2px 4px rgba(0,0,0,.2);transition:background .5s ease}
.vcolor em{font-style:normal}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
.chips button{width:28px;height:28px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 1px var(--line);cursor:pointer;transition:transform .2s ease,box-shadow .2s ease}
.chips button:hover{transform:scale(1.14)}
.chips button[aria-pressed=true]{box-shadow:0 0 0 3px var(--pc-red)}
.viewer .detail-btn{margin-top:16px;padding:8px 16px;font-size:.82rem}

/* Colores */
#colores{background:var(--pc-navy);color:#fff}
#colores .lead{color:#c3cee9}
.swatches{display:flex;flex-wrap:wrap;gap:14px;margin-top:34px}
.sw{display:flex;align-items:center;gap:10px;padding:8px 18px 8px 8px;border-radius:999px;background:rgba(255,255,255,.08);font-size:.92rem}
.sw i{width:30px;height:30px;border-radius:50%;box-shadow:inset 0 -4px 8px rgba(0,0,0,.25),inset 0 3px 6px rgba(255,255,255,.4)}

/* Sucursales */
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;margin-top:34px}
.sede{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:24px;transition:transform .25s ease,box-shadow .25s ease;transform-style:preserve-3d}
.sede h3{font-family:var(--display);font-size:1.25rem}
.sede p{color:var(--muted);margin-top:6px}

.msg{margin-top:28px;color:var(--muted)}

@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}.btn,.sede{transition:none}}

/* Acabado premium: vidrio, luz ambiental y microinteracciones */
.hero{background:radial-gradient(ellipse at 76% 42%,#3a59d0 0%,#1c36b3 38%,#123875 82%)}
.hero::before{border-color:rgba(255,255,255,.16);box-shadow:0 0 0 1px rgba(255,255,255,.025),0 0 0 52px rgba(255,255,255,.025),0 0 120px rgba(75,148,255,.18)}
.hero h1{max-width:11ch;font-size:clamp(3rem,7.6vw,6.7rem);letter-spacing:-.065em;text-wrap:balance}
.hero p{color:rgba(232,239,252,.78);font-size:clamp(1rem,1.25vw,1.2rem);line-height:1.7}
.btn{padding:15px 27px;box-shadow:0 8px 24px rgba(0,0,0,.12);transition:transform .25s cubic-bezier(.2,.8,.2,1),box-shadow .25s,background .25s}
.btn:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(0,0,0,.2)}
.btn.red{background:linear-gradient(135deg,#ff3942,#d90818);box-shadow:0 12px 28px rgba(237,28,36,.3)}
section{padding-block:clamp(76px,10vw,132px)}
section h2{letter-spacing:-.055em;font-size:clamp(2.25rem,4.5vw,4rem);text-wrap:balance}
.lead{font-size:1.08rem;line-height:1.75}
#productos{background:radial-gradient(ellipse at 50% 0%,#fff 0%,#f3f6fc 68%)}
#colores{background:radial-gradient(ellipse at 80% 0%,#294bc4 0%,#1c36b3 62%);}
.sw{border:1px solid rgba(255,255,255,.1);backdrop-filter:blur(10px);transition:transform .25s ease,background .25s ease}
.sw:hover{transform:translateY(-3px);background:rgba(255,255,255,.14)}
.sw i{width:34px;height:34px}
.sede{border-radius:24px;box-shadow:0 12px 32px -26px rgba(16,36,74,.45)}
.sede:hover{border-color:rgba(112,151,211,.45)}
.show-head h2::after,#colores>h2::after,#sucursales>h2::after{content:"";display:block;width:58px;height:5px;margin-top:14px;border-radius:5px;background:var(--pc-red)}
#colores{background:radial-gradient(ellipse at 80% 0%,#294bc4 0%,#1c36b3 62%);border-top:4px solid var(--pc-red)}
@media (max-width:700px){.hero h1{font-size:clamp(2.75rem,12vw,4.1rem)}.hero::after{background:linear-gradient(180deg,rgba(16,36,74,.02) 0%,rgba(16,36,74,.12) 36%,rgba(16,36,74,.9) 58%,var(--pc-navy) 100%)}.viewer:hover{transform:none}}
@media(max-width:700px){.hero-art{width:min(88vw,370px);top:clamp(112px,17vh,145px)}.whatsapp-float{right:17px;bottom:calc(18px + env(safe-area-inset-bottom,0px));width:58px;height:58px}.whatsapp-float svg{width:31px;height:31px}}
@media (prefers-reduced-motion:reduce){.top nav a,.btn,.viewer,.chips button,.sw,.rbtn{transition:none}.viewer:hover,.sw:hover,.chips button:hover{transform:none}.viewer .obj,.hero-art img{animation:none}.viewer .tilt{transition:none}}
</style>
<link rel="stylesheet" href="assets/site-chrome.css">
</head>
<body>

<div class="loader" id="pageLoader" role="status" aria-live="polite" aria-label="Cargando Plásticos Chepito">
  <div class="loader-content">
    <img src="img/chepito-camion.gif" alt="Camión de Chepito en camino">
    <h1>CHEPITO <span>PLASTIC</span></h1>
    <p>Productos de plástico para el hogar, directo de fábrica a tu negocio.</p>
  </div>
</div>

<?php $esProducto = false; require __DIR__ . '/../assets/header.php'; ?>

<main id="inicio">
  <div class="hero">
    <div class="hero-art" id="heroArt" aria-hidden="true"><img src="img/pinzas.png" alt="" fetchpriority="high"></div>
    <div class="hero-copy">
      <h1>Plástico inyectado, <em>hecho en Perú.</em></h1>
      <p>Fabricamos colgadores, pinzas y matamoscas en todos los colores. Mira el catálogo y escríbenos para tu pedido.</p>
      <div class="cta">
        <a class="btn red" href="#fabricamos">Ver productos</a>
        <a class="btn ghost" href="catalogo.php">Descargar catálogo PDF</a>
        <a class="btn ghost" id="wsp" href="#" target="_blank" rel="noopener">Escribir por WhatsApp</a>
      </div>
    </div>
    <div class="hint">Pinzas resistentes, en varios colores</div>
  </div>

  <section id="productos">
    <div class="promo-carousel" id="promoCarousel" role="region" aria-roledescription="carrusel" aria-label="Anuncios de Plásticos Chepito">
      <div class="promo-track" id="promoTrack" aria-live="polite"></div>
      <button class="promo-arrow prev" id="promoPrev" type="button" aria-label="Anuncio anterior">&#8249;</button>
      <button class="promo-arrow next" id="promoNext" type="button" aria-label="Anuncio siguiente">&#8250;</button>
      <div class="promo-dots" id="promoDots" aria-label="Seleccionar anuncio"></div>
    </div>
  </section>

  <section id="fabricamos">
    <div class="show-head">
      <div>
        <h2>Lo que fabricamos</h2>
        <p class="lead">Cada producto cambia de color solo. Elige el que quieras ver o mueve el cursor sobre la pieza para inclinarla.</p>
      </div>
    </div>
    <div class="track" id="showTrack"></div>
    <p class="msg" id="msgShow"></p>
  </section>

  <section id="colores">
    <h2>Colores disponibles</h2>
    <p class="lead">Elige entre una variedad de colores para tus productos.</p>
    <div class="swatches" id="swatches"></div>
  </section>

  <section id="sucursales">
    <h2>Dónde encontrarnos</h2>
    <div class="grid" id="sedes"></div>
    <p class="msg" id="msgSedes"></p>
  </section>
</main>

<?php require __DIR__ . '/../assets/footer.php'; ?>

<a class="whatsapp-float" data-whatsapp href="#" target="_blank" rel="noopener noreferrer" aria-label="Escribir a Plásticos Chepito por WhatsApp">
  <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 2.8A12.9 12.9 0 0 0 4.9 22.3L3.2 29l6.9-1.8A12.9 12.9 0 1 0 16 2.8Zm0 23.4c-1.9 0-3.8-.5-5.4-1.5l-.4-.2-4.1 1.1 1.1-4-.3-.4a10.5 10.5 0 1 1 9.1 5Zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.6 8.6 0 0 1-2.6-1.6 9.8 9.8 0 0 1-1.8-2.2c-.2-.3 0-.5.1-.6l.5-.6.3-.5c.1-.2 0-.4 0-.6s-.7-1.8-1-2.5c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4s-1.2 1.2-1.2 2.8 1.2 3.2 1.4 3.4a14 14 0 0 0 5.4 4.8c.8.4 1.4.6 1.9.7.8.3 1.5.2 2.1.1.7-.1 1.9-.8 2.2-1.5.3-.7.3-1.3.2-1.5-.1-.2-.3-.3-.6-.5Z"/></svg>
  <span>Escríbenos</span>
</a>

<script>
/* Oculta la portada cuando el navegador termina de cargar la página. */
(() => {
  const loader = document.getElementById('pageLoader');
  const startedAt = performance.now();
  const hideLoader = () => {
    const visibleFor = performance.now() - startedAt;
    window.setTimeout(() => loader.classList.add('is-hidden'), Math.max(0, 3000 - visibleFor));
  };
  if (document.readyState === 'complete') hideLoader();
  else window.addEventListener('load', hideLoader, {once:true});
})();

const WHATSAPP = '51929441260';
const CONIC = 'conic-gradient(#ed1c24,#f5b700,#1fa971,#1b6ef3,#7a3ff2,#ed1c24)';
const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
const $ = s => document.querySelector(s);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

function jsonField(object, names){
  if (!object || typeof object !== 'object' || Array.isArray(object)) return undefined;
  const wanted = new Set(names.map(name => name.toLowerCase()));
  const entry = Object.entries(object).find(([key]) => wanted.has(key.toLowerCase()));
  return entry?.[1];
}

function imagenesProducto(product){
  const list = [];
  if (product.imagen_url) list.push({url:product.imagen_url, label:'Imagen principal'});
  const raw = jsonField(product.caracteristicas, ['imagenes','images','fotos']);
  const entries = Array.isArray(raw) ? raw : raw && typeof raw === 'object'
    ? (jsonField(raw, ['url','imagen_url','img_ruta']) ? [raw] : Object.values(raw))
    : typeof raw === 'string' ? [raw] : [];
  entries.forEach((item, index) => {
    const url = typeof item === 'string' ? item : jsonField(item, ['url','imagen_url','img_ruta','src']);
    if (typeof url === 'string' && url.trim() && !list.some(image => image.url === url.trim())) {
      list.push({url:url.trim(), label:`Imagen ${index + 1}`});
    }
  });
  return list;
}


const whatsappUrl = 'https://wa.me/' + WHATSAPP + '?text=' + encodeURIComponent('Hola, quisiera información sobre sus productos.');
$('#wsp').href = whatsappUrl;
document.querySelectorAll('[data-whatsapp]').forEach(link => { link.href = whatsappUrl; });

/* ---------- Datos desde la BD ---------- */
fetch('api_publico.php').then(r => r.json()).then(d => {
  if (!d.ok) throw new Error('api');
  paint(d);
}).catch(() => {
  paint({productos:[], colores:[], sucursales:[]});
  $('#msgShow').textContent = 'No pudimos cargar el catálogo ahora. Intenta de nuevo en unos minutos.';
});

function paint(d){
  const colors = (d.colores || []).map(c => ({nombre:c.nombre, rgb:normColor(c.rgb)})).filter(c => c.rgb);
  anuncios(d.productos || []);
  fabricamos(d.productos || []);
  $('#swatches').innerHTML = colors.map(c => `<div class="sw"><i style="background:${esc(c.rgb)}"></i>${esc(c.nombre)}</div>`).join('')
    || '<p class="lead">Consulta por nuestra gama de colores.</p>';
  $('#sedes').innerHTML = (d.sucursales || []).map(s => `<article class="sede"><h3>${esc(s.nombre)}</h3><p>${esc(s.direccion || '')}</p></article>`).join('');
  if (!(d.sucursales || []).length) $('#msgSedes').textContent = 'Escríbenos por WhatsApp y te indicamos dónde recoger tu pedido.';
  tilt();
}

function normColor(v){
  if (!v) return null;
  v = String(v).trim();
  if (/^[0-9a-f]{6}$/i.test(v)) return '#' + v;
  return v;
}

const imagePixelCache = new Map();
const recoloredImageCache = new Map();

function colorToRgb(value){
  const canvas = document.createElement('canvas'); canvas.width = canvas.height = 1;
  const ctx = canvas.getContext('2d'); ctx.fillStyle = '#000'; ctx.fillStyle = normColor(value) || '#000'; ctx.fillRect(0,0,1,1);
  return [...ctx.getImageData(0,0,1,1).data].slice(0,3);
}

function rgbToHsl(r,g,b){
  r/=255; g/=255; b/=255;
  const max=Math.max(r,g,b), min=Math.min(r,g,b), delta=max-min, l=(max+min)/2;
  let h=0, s=0;
  if(delta){
    s=delta/(1-Math.abs(2*l-1));
    if(max===r) h=((g-b)/delta)%6;
    else if(max===g) h=(b-r)/delta+2;
    else h=(r-g)/delta+4;
    h=(h*60+360)%360;
  }
  return [h,s,l];
}

function hslToRgb(h,s,l){
  const c=(1-Math.abs(2*l-1))*s, x=c*(1-Math.abs((h/60)%2-1)), m=l-c/2;
  let v;
  if(h<60) v=[c,x,0]; else if(h<120) v=[x,c,0]; else if(h<180) v=[0,c,x];
  else if(h<240) v=[0,x,c]; else if(h<300) v=[x,0,c]; else v=[c,0,x];
  return v.map(n=>Math.round((n+m)*255));
}

async function imagenProductoEnColor(src, color){
  const targetRgb=colorToRgb(color), target=rgbToHsl(...targetRgb);
  const key=`${src}|${targetRgb.join(',')}`;
  if(recoloredImageCache.has(key)) return recoloredImageCache.get(key);
  try{
    let pixelsPromise=imagePixelCache.get(src);
    if(!pixelsPromise){
      pixelsPromise=new Promise((resolve,reject)=>{
        const original=new Image(); original.crossOrigin='anonymous';
        original.onload=()=>{
          try{
            const scale=Math.min(1,800/Math.max(original.naturalWidth,original.naturalHeight));
            const width=Math.max(1,Math.round(original.naturalWidth*scale));
            const height=Math.max(1,Math.round(original.naturalHeight*scale));
            const canvas=document.createElement('canvas'); canvas.width=width; canvas.height=height;
            const ctx=canvas.getContext('2d',{willReadFrequently:true});
            ctx.drawImage(original,0,0,width,height);
            resolve({width,height,data:ctx.getImageData(0,0,width,height).data});
          }catch(error){reject(error);}
        };
        original.onerror=()=>reject(new Error('No se pudo leer la imagen del producto.'));
        original.src=src;
      });
      imagePixelCache.set(src,pixelsPromise);
      pixelsPromise.catch(()=>imagePixelCache.delete(src));
    }
    const original=await pixelsPromise;
    const canvas=document.createElement('canvas'); canvas.width=original.width; canvas.height=original.height;
    const ctx=canvas.getContext('2d'), result=ctx.createImageData(original.width,original.height);
    result.data.set(original.data);
    const whiteTarget=target[1]<.08 && target[2]>.82;
    const pastelTarget=!whiteTarget && target[2]>.7;
    const pastelSaturation=pastelTarget ? Math.max(.12,Math.min(1,(1-target[2])*3.3)) : 1;
    for(let i=0;i<result.data.length;i+=4){
      if(result.data[i+3]<18) continue;
      const [h,s,l]=rgbToHsl(result.data[i],result.data[i+1],result.data[i+2]);
      if(whiteTarget){
        if(l<.035) continue;
        const lightness=Math.min(1,target[2]-(1-l)*.22);
        const [r,g,b]=hslToRgb(target[0],0,lightness);
        result.data[i]=r; result.data[i+1]=g; result.data[i+2]=b;
        continue;
      }
      if(s<.1 || l>.97 || l<.035) continue;
      const outputSaturation=target[1]*pastelSaturation;
      const outputLightness=pastelTarget ? Math.min(1,target[2]-(1-l)*.26) : l;
      const [r,g,b]=hslToRgb(target[0],outputSaturation,outputLightness);
      result.data[i]=r; result.data[i+1]=g; result.data[i+2]=b;
    }
    ctx.putImageData(result,0,0);
    const colored=canvas.toDataURL('image/png');
    recoloredImageCache.set(key,colored);
    return colored;
  }catch(error){
    return src;
  }
}

/* ---------- Lo que fabricamos: productos de la BD que cambian de color solos ---------- */
function fabricamos(items){
  const track = $('#showTrack'), msg = $('#msgShow');
  const list = items.map(p => {
    const isBicolor = esMatamoscaMano(p);
    const cover = isBicolor ? 'img/matamosca-mano-combinaciones.png' : (imagenesProducto(p)[0]?.url || '');
    const colors = isBicolor ? combinacionesMatamoscaMano().map(c => ({name:c.name, rgb:c.gradient, img:cover, base:cover, explicit:true})) : (p.colores || []).map(c => {
      const explicit = Boolean(c.imagen_url && c.imagen_url !== cover);
      return {name:c.nombre || '', rgb:normColor(c.rgb), img:explicit ? c.imagen_url : cover, base:cover, explicit};
    }).filter(c => c.img);
    if (!colors.length && cover) colors.push({name:'', rgb:null, img:cover, base:cover, explicit:false});
    return {p, colors, isBicolor};
  }).filter(x => x.colors.length);

  if (!list.length){
    track.style.display = 'none';
    msg.textContent = 'Pronto verás aquí nuestros productos en todos sus colores.';
    return;
  }

  track.style.display = '';
  track.innerHTML = list.map(({p, colors, isBicolor}) => {
    const chips = colors.length > 1
      ? `<div class="chips" aria-label="${isBicolor ? 'Combinaciones de color' : 'Colores de ' + esc(p.descripcion)}">${colors.map((c, j) => `<button type="button" data-c="${j}" style="background:${esc(c.rgb || CONIC)}" aria-label="${esc(c.name || 'Color ' + (j + 1))}" title="${esc(c.name)}" aria-pressed="false"></button>`).join('')}</div>`
      : '';
    return `<figure class="viewer${isBicolor ? ' is-bicolor' : ''}">
      <div class="stagebox"><div class="obj"><div class="tilt"><img alt="${esc(p.descripcion)}" decoding="async"><img alt="" aria-hidden="true" decoding="async"></div></div></div>
      <figcaption>
        <b>${esc(p.descripcion)}</b>
        <span>${esc(p.codigo ? 'Código ' + p.codigo : '')}</span>
        <div class="vcolor" aria-live="off"><i></i><em></em></div>
        ${chips}
        <a class="detail-btn" href="${esc(urlFicha(p))}">Ver ficha</a>
      </figcaption></figure>`;
  }).join('');

  const viewers = [...track.querySelectorAll('.viewer')].map((fig, i) => {
    const {p, colors, isBicolor} = list[i];
    const imgs = [...fig.querySelectorAll('.tilt img')];
    const chips = [...fig.querySelectorAll('.chips button')];
    const sb = fig.querySelector('.stagebox');
    const nameEl = fig.querySelector('.vcolor em'), dot = fig.querySelector('.vcolor i');
    let cur = -1, layer = 0, token = 0, pausedUntil = 0, hover = false, seen = false;

    function show(j){
      j = (j + colors.length) % colors.length;
      if (j === cur) return;
      cur = j;
      const c = colors[j], t = ++token, next = imgs[1 - layer];
      const source = c.explicit || !c.rgb ? Promise.resolve(c.img) : imagenProductoEnColor(c.base, c.rgb);
      source.then(src => {
        if (t !== token) return;
        next.src = src;
        return next.decode ? next.decode().catch(() => {}) : Promise.resolve();
      }).then(() => {
        if (t !== token) return;
        next.classList.add('is-on');
        imgs[layer].classList.remove('is-on');
        layer = 1 - layer;
      });
      sb.style.setProperty('--glow', isBicolor ? '#16a9ca' : (c.rgb || '#3b5f98'));
      nameEl.textContent = c.name;
      dot.style.background = c.rgb || CONIC;
      dot.hidden = !c.name;
      chips.forEach((b, k) => b.setAttribute('aria-pressed', String(k === j)));
    }

    chips.forEach((b, k) => b.addEventListener('click', () => { pausedUntil = performance.now() + 6000; show(k); }));

    if (!reduce){
      const setTilt = e => {
        const r = sb.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        fig.querySelector('.tilt').style.setProperty('--ry', (x * 44).toFixed(1) + 'deg');
        fig.querySelector('.tilt').style.setProperty('--rx', (-y * 22).toFixed(1) + 'deg');
      };
      sb.addEventListener('pointerenter', () => { hover = true; });
      sb.addEventListener('pointermove', setTilt);
      sb.addEventListener('pointerleave', () => {
        hover = false;
        const t = fig.querySelector('.tilt'); t.style.setProperty('--ry', '0deg'); t.style.setProperty('--rx', '0deg');
      });
    }

    return {
      fig, colors,
      setSeen(v){
        if (v && !seen) {
          colors.forEach(c => { const im = new Image(); im.crossOrigin='anonymous'; im.src = c.explicit ? c.img : c.base; });
          if (cur < 0) show(0);
        }
        seen = v;
      },
      step(){ if (!seen || hover || colors.length < 2 || document.hidden || performance.now() < pausedUntil) return; show(cur + 1); }
    };
  });

  const io = new IntersectionObserver(entries => entries.forEach(e => {
    const v = viewers.find(x => x.fig === e.target); if (v) v.setSeen(e.isIntersecting);
  }), {threshold:.35});
  viewers.forEach(v => io.observe(v.fig));

  if (!reduce) viewers.forEach((v, i) => { if (v.colors.length > 1) setTimeout(() => setInterval(v.step, 2800), (i * 450) % 2800); });

}

/* Enlace a la página de detalle del producto (producto.php) */
function urlFicha(p){
  return 'producto.php?' + (p.id !== undefined && p.id !== null
    ? 'id=' + encodeURIComponent(p.id)
    : 'codigo=' + encodeURIComponent(p.codigo || ''));
}

function esMatamoscaMano(product){
  return String(product.codigo || '').trim().toUpperCase() === 'MMA'
    || /matamosca\s+mano/i.test(String(product.descripcion || ''));
}

function combinacionesMatamoscaMano(){
  return [
    {name:'Cabeza naranja · Mango celeste', gradient:'linear-gradient(135deg,#ff6500 0 50%,#16d4e5 50% 100%)'},
    {name:'Cabeza azul · Mango naranja', gradient:'linear-gradient(135deg,#064de7 0 50%,#ff6500 50% 100%)'},
    {name:'Cabeza fucsia · Mango verde', gradient:'linear-gradient(135deg,#f00079 0 50%,#10c93b 50% 100%)'},
    {name:'Cabeza amarilla · Mango rojo', gradient:'linear-gradient(135deg,#ffe400 0 50%,#ed1c24 50% 100%)'}
  ];
}

/* ---------- Carrusel de anuncios publicitarios ---------- */
function anuncios(items){
  const track = $('#promoTrack'), dots = $('#promoDots');
  const destacados = items.filter(product => {
    const flag = jsonField(product.caracteristicas, ['destacado']);
    return flag === true || flag === 1 || String(flag).trim().toLowerCase() === 'true';
  });

  const messages = [
    {kicker:'Fabricación peruana', title:'De todo para el hogar', text:'Pinzas, colgadores, matamoscas y mucho más para acompañar cada día.', tone:'#244db4'},
    {kicker:'Atención mayorista', title:'Abastece tu negocio', text:'Productos de plástico de uso diario, directo de fábrica y listos para vender.', tone:'#183d8e'},
    {kicker:'Plásticos Chepito', title:'Calidad que mueve tu negocio', text:'Variedad, color y soluciones prácticas para hogares y comercios.', tone:'#2548a6'}
  ];
  const slidesData = destacados.length ? destacados : [null];
  const slides = slidesData.map((product, i) => {
    const message = product ? messages[i % messages.length] : {
      kicker:'Plásticos Chepito',
      title:'Productos para cada día',
      text:'Fabricamos productos plásticos prácticos para el hogar y tu negocio.',
      tone:'#244db4'
    };
    const image = product ? (imagenesProducto(product)[0]?.url || '') : '';
    const productName = product?.descripcion || '';
    return `<article class="promo-slide ${i === 0 ? 'is-active' : ''}" style="--promo-main:${message.tone}" aria-hidden="${i !== 0}" ${i !== 0 ? 'inert' : ''}>
      <div class="promo-copy">
        <span class="promo-kicker">${esc(message.kicker)}</span>
        <h2>${esc(message.title)}</h2>
        <p>${esc(message.text)}</p>
        ${productName ? `<span class="promo-product">Destacado: ${esc(productName)}</span>` : ''}
        <div class="promo-actions">
          <a class="promo-cta" href="#fabricamos">Ver catálogo</a>
          <a class="promo-cta-secondary" href="${esc($('#wsp').href)}" target="_blank" rel="noopener">Pedir por mayor</a>
        </div>
      </div>
      <div class="promo-art${image ? '' : ' is-empty'}">
        ${image ? `<img src="${esc(image)}" alt="${esc(productName)}" ${i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'}><span class="promo-product-stamp">VENTA<br>MAYORISTA</span>` : ''}
      </div>
    </article>`;
  });
  track.innerHTML = slides.join('');
  const slideEls = [...track.querySelectorAll('.promo-slide')];
  dots.innerHTML = slideEls.map((_, i) => `<button type="button" aria-label="Mostrar anuncio ${i + 1}" aria-pressed="${i === 0}"></button>`).join('');
  const dotEls = [...dots.querySelectorAll('button')];
  const tieneVarios = slideEls.length > 1;
  $('#promoPrev').hidden = !tieneVarios;
  $('#promoNext').hidden = !tieneVarios;
  dots.hidden = !tieneVarios;
  let active = 0, hovering = false, focusWithin = false, touchStart = null;
  function show(index){
    active = (index + slideEls.length) % slideEls.length;
    slideEls.forEach((slide, i) => { slide.classList.toggle('is-active', i === active); slide.setAttribute('aria-hidden', String(i !== active)); slide.inert = i !== active; });
    dotEls.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === active)));
  }
  if (tieneVarios) {
    $('#promoPrev').onclick = () => show(active - 1);
    $('#promoNext').onclick = () => show(active + 1);
  }
  dotEls.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
  const carousel = $('#promoCarousel');
  carousel.addEventListener('pointerenter', () => hovering = true);
  carousel.addEventListener('pointerleave', () => hovering = false);
  carousel.addEventListener('focusin', () => focusWithin = true);
  carousel.addEventListener('focusout', e => { if (!carousel.contains(e.relatedTarget)) focusWithin = false; });
  carousel.addEventListener('pointerdown', e => { if (e.pointerType === 'touch') touchStart = e.clientX; });
  carousel.addEventListener('pointerup', e => {
    if (touchStart === null) return;
    const delta = e.clientX - touchStart;
    if (Math.abs(delta) > 45) show(active + (delta < 0 ? 1 : -1));
    touchStart = null;
  });
  if (!reduce && tieneVarios) setInterval(() => {
    if (!document.hidden && !hovering && !focusWithin) show(active + 1);
  }, 6500);
}

/* ---------- Inclinación 3D de tarjetas de sucursal ---------- */
function tilt(){
  if (reduce) return;
  document.querySelectorAll('.sede').forEach(c => {
    c.addEventListener('pointermove', e => {
      const b = c.getBoundingClientRect();
      const x = (e.clientX - b.left)/b.width - .5, y = (e.clientY - b.top)/b.height - .5;
      c.style.transform = `perspective(700px) rotateX(${-y*10}deg) rotateY(${x*12}deg)`;
      c.style.boxShadow = '0 20px 40px -20px rgba(16,36,74,.4)';
    });
    c.addEventListener('pointerleave', () => { c.style.transform = ''; c.style.boxShadow = ''; });
  });
}
</script>
</body>
</html>
