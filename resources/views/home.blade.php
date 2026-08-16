<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Octomake — أنظمة التصنيع الرقمي المصنوعة في السعودية</title>
<meta name="description" content="أوكتوميك تصمّم وتصنّع آلات القطع بالليزر داخل المملكة، وتشغّلها بمنصة Laserburn السحابية العربية. دعم ميداني خلال 24 ساعة ومخزون قطع غيار محلي.">
<link rel="canonical" href="https://octomakes.com/">
<link rel="alternate" hreflang="ar" href="https://octomakes.com/?lang=ar">
<link rel="alternate" hreflang="en" href="https://octomakes.com/?lang=en">
<link rel="alternate" hreflang="x-default" href="https://octomakes.com/">
<meta name="theme-color" content="#1E40AF" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#0A101E" media="(prefers-color-scheme: dark)">
<meta name="color-scheme" content="light dark">

<!-- Open Graph / Twitter -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="Octomake">
<meta property="og:title" content="Octomake — أنظمة التصنيع الرقمي المصنوعة في السعودية">
<meta property="og:description" content="آلة ليزر وطنية ومنصة تحكم سحابية عربية، بدعم ميداني خلال 24 ساعة.">
<meta property="og:url" content="https://octomakes.com/">
<meta property="og:locale" content="ar_SA">
<meta property="og:locale:alternate" content="en_US">
<meta property="og:image" content="{{ url('/assets/og-image.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="{{ url('/assets/og-image.jpg') }}">

<link rel="icon" href="{{ asset('assets/octomake-mark.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('assets/images/logo-icon.png') }}" type="image/png" sizes="512x512">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap&subset=arabic,latin" rel="stylesheet">

<!-- JSON-LD -->
<script type="application/ld+json">
{"@@context":"https://schema.org","@@type":"Organization","name":"Octomake","alternateName":"أوكتوميك",
"url":"https://octomakes.com/","email":"info@octomakes.com",
"logo":"{{ url('/assets/octomake-mark.svg') }}",
"description":"Saudi manufacturer of laser cutting machines and the Laserburn cloud control platform.",
"address":{"@@type":"PostalAddress","addressLocality":"Riyadh","addressCountry":"SA"}}
</script>

<style>
/* ═══════════════════════════════════════════════════════════════
   1. DESIGN TOKENS  —  every colour lives here, nowhere else
   Palette lifted from the Octomake deck (see brand sheet).
   ═══════════════════════════════════════════════════════════════ */
:root{
  /* brand */
  --navy:#1E40AF;          /* headings, OCTO wordmark            */
  --blue:#2563EB;          /* sub-heads, links                   */
  --navy-deep:#16307A;     /* dark band backgrounds              */
  --orange:#F97316;        /* accent, MAKE wordmark              */
  --orange-text:#C2410C;   /* orange on light surfaces (WCAG)    */
  --orange-btn:#EA580C;    /* primary buttons                    */
  --orange-soft:#FFF2E7;   /* accent tint                        */
  --purple:#9333EA;
  --green:#16A34A;
  --red:#DC2626;

  /* surfaces + text */
  --bg:#FFFFFF;
  --surface:#F7F9FC;
  --surface-2:#EEF3FA;
  --border:#E2E8F0;
  --ink:#0F172A;
  --muted:#51617A;
  --dim:#5F6E85;
  --on-brand:#FFFFFF;

  /* effects */
  --hdr-bg:rgba(255,255,255,.88);
  --border-hover:#A9C2F5;
  --tint-blue:#EAF1FE;  --tint-green:#E9F8EF;
  --tint-purple:#F4ECFD; --tint-red:#FDECEC;
  --hero-glow-1:rgba(37,99,235,.09);
  --hero-glow-2:rgba(249,115,22,.09);
  --halo:rgba(249,115,22,.22);
  --sweep:rgba(249,115,22,.40);

  --shadow-sm:0 1px 2px rgba(15,23,42,.06), 0 2px 8px rgba(15,23,42,.05);
  --shadow-md:0 4px 12px rgba(20,40,90,.09), 0 12px 32px rgba(20,40,90,.07);
  --ring:0 0 0 3px rgba(37,99,235,.35);

  /* type + rhythm */
  --font-latin:'Poppins',system-ui,-apple-system,'Segoe UI',sans-serif;
  --font-ar:'Tajawal','Poppins',system-ui,sans-serif;
  --lh-ar:1.9;
  --lh-en:1.65;
  --radius:14px;
  --radius-sm:10px;
  --maxw:1180px;
  --gutter:clamp(1rem, 4vw, 2.5rem);
  --section-y:clamp(3.5rem, 8vw, 6.5rem);
}

[data-theme="dark"]{
  /* brand tones re-mixed for dark surfaces — not inverted */
  --navy:#7FA0F7;
  --blue:#8FB2FF;
  --navy-deep:#101A33;
  --orange:#FF9B52;
  --orange-text:#FF9B52;
  --orange-btn:#FF9B52;
  --orange-soft:#2A1B10;
  --purple:#C08BF5;
  --green:#4ADE80;
  --red:#F87171;

  --bg:#0A101E;
  --surface:#111A2C;
  --surface-2:#16223A;
  --border:#25324D;
  --ink:#E9EFF8;
  --muted:#A3B3CA;
  --dim:#7B8CA6;
  --on-brand:#0A101E;

  --hdr-bg:rgba(10,16,30,.88);
  --border-hover:#3D5686;
  --tint-blue:#16233D;  --tint-green:#10281C;
  --tint-purple:#221733; --tint-red:#2A1618;
  --hero-glow-1:rgba(143,178,255,.10);
  --hero-glow-2:rgba(255,155,82,.10);
  --halo:rgba(255,155,82,.24);
  --sweep:rgba(255,155,82,.35);

  --shadow-sm:0 1px 2px rgba(0,0,0,.4);
  --shadow-md:0 6px 22px rgba(0,0,0,.45);
  --ring:0 0 0 3px rgba(143,178,255,.45);
}

/* ═══════════════════════════════════════════════════════════════
   2. BASE
   ═══════════════════════════════════════════════════════════════ */
*,*::before,*::after{box-sizing:border-box;}
*{margin:0;}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%;}
html[data-theme="light"]{color-scheme:light;}
html[data-theme="dark"]{color-scheme:dark;}
body{
  background:var(--bg);color:var(--ink);
  font-family:var(--font-ar);
  line-height:var(--lh-ar);
  -webkit-font-smoothing:antialiased;
  overflow-x:hidden;
  transition:background .25s ease,color .25s ease;
  -webkit-tap-highlight-color:transparent;
}
html[lang="en"] body{font-family:var(--font-latin);line-height:var(--lh-en);}
img,svg{display:block;max-width:100%;}
a{color:inherit;text-decoration:none;}
button{font:inherit;color:inherit;cursor:pointer;border:0;background:none;touch-action:manipulation;}
:focus-visible{outline:none;box-shadow:var(--ring);border-radius:6px;}

/* Arabic typography rules: no tracking, no caps */
html[lang="ar"] *{letter-spacing:0 !important;text-transform:none !important;}

.wrap{max-width:var(--maxw);margin-inline:auto;padding-inline:var(--gutter);}
.sr-only{position:absolute;width:1px;height:1px;padding:0;overflow:hidden;
  clip:rect(0,0,0,0);white-space:nowrap;border:0;}
.skip{position:absolute;inset-block-start:-100px;inset-inline-start:1rem;z-index:200;
  background:var(--navy);color:#fff;padding:.6rem 1rem;border-radius:8px;}
.skip:focus{inset-block-start:1rem;}

/* ═══════════════════════════════════════════════════════════════
   3. SIGNATURE ELEMENT — the blade mark + two-tone heading split
   ═══════════════════════════════════════════════════════════════ */
.mark{width:100%;height:auto;}
.mark .blade-a{fill:var(--orange);}
.mark .blade-b{fill:var(--navy);}
[data-theme="dark"] .mark .blade-b{fill:#B9CBF7;}

/* every section title splits: first half ink, second half orange */
.split em{font-style:normal;color:var(--orange-text);}

/* ═══════════════════════════════════════════════════════════════
   4. HEADER
   ═══════════════════════════════════════════════════════════════ */
.hdr{position:sticky;inset-block-start:0;z-index:100;
  background:var(--hdr-bg);
  -webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);border-block-end:1px solid var(--border);
  box-shadow:0 0 0 rgba(15,23,42,0);transition:box-shadow .25s ease;
  padding-block-start:env(safe-area-inset-top);}
.hdr.scrolled{box-shadow:0 4px 20px rgba(15,23,42,.08);}
[data-theme="dark"] .hdr.scrolled{box-shadow:0 4px 20px rgba(0,0,0,.35);}
/* logo on the start edge, actions on the end — even when .nav is display:none */
.hdr-in{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:.75rem;height:64px;}
.brand{display:flex;align-items:center;gap:.55rem;min-width:0;justify-self:start;}
.brand-mark{width:34px;height:34px;flex:0 0 auto;object-fit:contain;display:block;}
.brand-mark.dark,.mark-hero.dark{display:none;}
[data-theme="dark"] .brand-mark.light,[data-theme="dark"] .mark-hero.light{display:none;}
[data-theme="dark"] .brand-mark.dark,[data-theme="dark"] .mark-hero.dark{display:block;}
.brand .wm{font-family:var(--font-latin);font-weight:800;font-size:clamp(.95rem,3.8vw,1.15rem);
  letter-spacing:.2px;line-height:1;white-space:nowrap;
  direction:ltr;unicode-bidi:isolate;} /* keep OCTO|MAKE in Latin order inside RTL */
.brand .wm .o{color:var(--navy);} .brand .wm .m{color:var(--orange-text);}
[data-theme="dark"] .brand .wm .o{color:#B9CBF7;}

.nav{display:none;gap:.15rem;justify-self:center;}
.nav a{padding:.5rem .8rem;border-radius:8px;font-size:.9rem;font-weight:500;color:var(--muted);
  position:relative;transition:color .15s ease;}
.nav a:hover{color:var(--ink);background:var(--surface);}
.nav a.active{color:var(--navy);}
[data-theme="dark"] .nav a.active{color:var(--blue);}
.nav a.active::after{content:"";position:absolute;inset-inline:.8rem;block-size:2px;
  inset-block-end:2px;background:var(--orange);border-radius:2px;}
.hdr-actions{display:flex;align-items:center;gap:.4rem;justify-self:end;flex:0 0 auto;}

.icon-btn{width:42px;height:42px;min-width:42px;flex:0 0 auto;display:grid;place-items:center;
  border-radius:11px;border:1px solid var(--border);background:var(--bg);color:var(--muted);
  transition:background .15s ease,color .15s ease,border-color .15s ease;}
.icon-btn:hover{color:var(--ink);background:var(--surface);border-color:var(--border-hover);}
.lang-btn{width:auto;padding-inline:.75rem;font-weight:700;font-size:.82rem;color:var(--navy);}
[data-theme="dark"] .lang-btn{color:var(--blue);}

@@media(max-width:380px){
  .hdr-in{gap:.5rem;}
  .icon-btn{width:38px;height:38px;min-width:38px;}
  .lang-btn{padding-inline:.55rem;}
  .brand-mark{width:28px;height:28px;}
}

.btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;
  padding:.72rem 1.3rem;border-radius:999px;font-weight:700;font-size:.92rem;
  min-height:44px;touch-action:manipulation;
  transition:transform .15s ease, box-shadow .15s ease, background .2s ease;}
.btn-primary{background:var(--orange-btn);color:#fff;box-shadow:0 4px 14px rgba(194,84,11,.30);}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 22px rgba(249,115,22,.4);}
[data-theme="dark"] .btn-primary{color:#1A0F05;}
.btn-ghost{border:1px solid var(--border);color:var(--ink);background:var(--bg);}
.btn-ghost:hover{background:var(--surface);}
.btn-onbrand{background:#fff;color:var(--navy-deep);}
.hdr .btn{display:none;}

.burger{display:grid;flex:0 0 auto;}
.burger svg{transition:transform .2s ease;}
.burger[aria-expanded="true"] svg{transform:rotate(90deg);}
.mobile{max-height:0;border-block-start:0 solid var(--border);
  background:var(--bg);overflow:hidden;transition:max-height .3s ease,border-color .3s ease;}
.mobile.open{max-height:420px;border-block-start:1px solid var(--border);}
.mobile a{display:block;padding:.9rem var(--gutter);border-block-end:1px solid var(--border);
  font-weight:500;color:var(--muted);}
.mobile a.active{color:var(--navy);}
[data-theme="dark"] .mobile a.active{color:var(--blue);}
.mobile a.mob-cta{margin:.85rem var(--gutter) 1.1rem;padding:.85rem 1.2rem;border:0;
  text-align:center;border-radius:999px;background:var(--orange-btn);color:#fff;font-weight:700;}
[data-theme="dark"] .mobile a.mob-cta{color:#1A0F05;}
@@media(prefers-reduced-motion:reduce){.mobile{transition:none;}}

@@media(min-width:900px){
  .hdr-in{grid-template-columns:auto 1fr auto;height:68px;gap:1rem;}
  .nav{display:flex;}
  .burger{display:none;}
  .hdr .btn{display:inline-flex;}
  .brand-mark{width:36px;height:36px;}
}

/* ═══════════════════════════════════════════════════════════════
   5. HERO  —  the one orchestrated moment
   ═══════════════════════════════════════════════════════════════ */
.hero{position:relative;overflow:hidden;padding-block:clamp(3rem,9vw,6rem) clamp(3rem,8vw,5.5rem);
  background:
    radial-gradient(90% 70% at 85% 0%, var(--hero-glow-1), transparent 70%),
    radial-gradient(70% 60% at 5% 100%, var(--hero-glow-2), transparent 70%),
    var(--bg);}
.hero-grid{display:grid;gap:clamp(2rem,5vw,3.5rem);align-items:center;}
@@media(min-width:900px){.hero-grid{grid-template-columns:1.05fr .95fr;}}

.eyebrow{display:inline-flex;align-items:center;gap:.5rem;font-size:.78rem;font-weight:700;
  color:var(--orange-text);background:var(--orange-soft);padding:.42rem .9rem;border-radius:999px;
  margin-block-end:1.1rem;}
.eyebrow .dot{width:6px;height:6px;border-radius:50%;background:var(--orange);}

h1{font-size:clamp(1.9rem,4.6vw,3.15rem);font-weight:800;line-height:1.28;
  letter-spacing:-.01em;color:var(--ink);}
html[lang="ar"] h1{line-height:1.5;}
h1 em{font-style:normal;color:var(--orange-text);}
.hero p.lede{margin-block-start:1.1rem;font-size:clamp(1rem,1.7vw,1.12rem);color:var(--muted);
  max-width:56ch;}
.hero-cta{display:flex;flex-wrap:wrap;gap:.7rem;margin-block-start:1.8rem;}
.hero-note{margin-block-start:1.1rem;font-size:.83rem;color:var(--dim);}

/* animated mark */
.mark-stage{position:relative;display:grid;place-items:center;
  aspect-ratio:1;max-width:min(430px,80vw);margin-inline:auto;width:100%;}
.mark-stage .halo{position:absolute;inset:6%;border-radius:50%;
  background:radial-gradient(circle, var(--halo), transparent 62%);
  filter:blur(26px);}
.mark-stage .ring{position:absolute;inset:0;border-radius:50%;border:1px dashed var(--border);}
.mark-stage .ring:nth-of-type(3){inset:11%;}
.mark-stage .mark{position:relative;width:64%;height:auto;grid-area:1 / 1;justify-self:center;
  animation:bladeIn .7s cubic-bezier(.2,.75,.3,1) both;}
@@keyframes bladeIn{
  from{opacity:0;transform:scale(.82) rotate(-16deg);}
  to{opacity:1;transform:none;}
}
/* laser sweep: one slow pass, the only looping motion on the page */
.sweep{position:absolute;inset-block:0;inset-inline-start:-30%;width:34%;
  background:linear-gradient(100deg,transparent, var(--sweep), transparent);
  filter:blur(10px);animation:sweep 2.8s ease-out 1.1s 1 both;pointer-events:none;}
@@keyframes sweep{0%{inset-inline-start:-32%;opacity:0}
  20%{opacity:.9}80%{opacity:.45}100%{inset-inline-start:106%;opacity:0}}

@@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation:none !important;transition:none !important;}
  .mark-stage .mark{opacity:1;transform:none;}
  html{scroll-behavior:auto;}
}

/* proof chips under hero */
.chips{display:flex;flex-wrap:wrap;gap:.5rem;margin-block-start:1.6rem;}
.chip{display:inline-flex;align-items:center;gap:.45rem;font-size:.8rem;font-weight:600;
  color:var(--muted);background:var(--surface);border:1px solid var(--border);
  padding:.45rem .85rem;border-radius:999px;}
.chip svg{width:14px;height:14px;flex:0 0 auto;color:var(--green);}

/* ═══════════════════════════════════════════════════════════════
   6. SECTIONS
   ═══════════════════════════════════════════════════════════════ */
section{padding-block:var(--section-y);}
.sec-head{max-width:62ch;margin-block-end:clamp(1.8rem,4vw,2.8rem);}
.kicker{font-size:.78rem;font-weight:700;color:var(--blue);margin-block-end:.55rem;}
h2{font-size:clamp(1.45rem,3.2vw,2.1rem);font-weight:800;line-height:1.35;color:var(--ink);}
html[lang="ar"] h2{line-height:1.55;}
.sec-head p{margin-block-start:.7rem;color:var(--muted);font-size:clamp(.95rem,1.5vw,1.03rem);}

.cards{display:grid;gap:clamp(.9rem,2vw,1.3rem);}
@@media(min-width:640px){.cards.c2,.cards.c4{grid-template-columns:repeat(2,1fr);}}
@@media(min-width:900px){
  .cards.c3{grid-template-columns:repeat(3,1fr);}
  .cards.c4{grid-template-columns:repeat(4,1fr);}
}
.card{background:var(--bg);border:1px solid var(--border);border-radius:var(--radius);
  padding:clamp(1.1rem,2.4vw,1.5rem);box-shadow:var(--shadow-sm);
  transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;}
.card:hover{transform:translateY(-2px);box-shadow:var(--shadow-md);border-color:var(--border-hover);}
.card h3{font-size:1.02rem;font-weight:800;margin-block-end:.5rem;}
.card p{color:var(--muted);font-size:.9rem;}
.ico{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;margin-block-end:.9rem;}
.ico svg{width:21px;height:21px;}
.i-orange{background:var(--orange-soft);color:var(--orange-text);}
.i-blue{background:var(--tint-blue);color:var(--blue);}
.i-green{background:var(--tint-green);color:var(--green);}
.i-purple{background:var(--tint-purple);color:var(--purple);}
.i-red{background:var(--tint-red);color:var(--red);}

.tint{background:var(--surface);}

/* stat cards */
.stat .n{font-family:var(--font-latin);font-size:clamp(2rem,5vw,2.6rem);font-weight:800;
  color:var(--orange-text);line-height:1;}
.stat .n sup{font-size:.5em;vertical-align:super;}
.stat h3{margin-block-start:.6rem;}

/* product / Laserburn */
.lb{display:grid;gap:clamp(1.5rem,4vw,2.5rem);align-items:center;}
@@media(min-width:900px){.lb{grid-template-columns:1.1fr .9fr;}}
.lb-list{display:grid;gap:.85rem;}
.lb-list li{display:flex;gap:.75rem;align-items:flex-start;list-style:none;color:var(--muted);font-size:.94rem;}
.lb-list svg{width:19px;height:19px;color:var(--green);flex:0 0 auto;margin-block-start:.25rem;}
.lb-list b{color:var(--ink);font-weight:700;}

/* app mock — pure CSS, no image asset needed */
.mock{border-radius:var(--radius);overflow:hidden;border:1px solid var(--border);
  background:#0D1524;box-shadow:var(--shadow-md);}
.mock-bar{display:flex;align-items:center;gap:.4rem;padding:.6rem .8rem;background:#131E33;
  border-block-end:1px solid #1E2C48;}
.mock-bar i{width:9px;height:9px;border-radius:50%;background:#33425F;display:block;}
.mock-bar .t{margin-inline-start:auto;font-family:var(--font-latin);font-size:.6rem;
  letter-spacing:.12em;color:#5C7099;}
html[lang="ar"] .mock-bar .t{letter-spacing:.12em !important;}
.mock-body{position:relative;aspect-ratio:16/10;
  background-image:linear-gradient(#182642 1px,transparent 1px),linear-gradient(90deg,#182642 1px,transparent 1px);
  background-size:26px 26px;}
.mock-body .art{position:absolute;inset:18% 16%;border:2px solid #4E7BD4;border-radius:10px;}
.mock-body .art::after{content:"";position:absolute;inset:22%;border:1px solid #26385C;}
.mock-body .hexpath{position:absolute;inset-block-start:38%;inset-inline-start:36%;
  width:28%;aspect-ratio:1;border:2px solid var(--orange);
  clip-path:polygon(50% 0,93% 25%,93% 75%,50% 100%,7% 75%,7% 25%);}
.mock-body .head{position:absolute;inset-block-start:44%;inset-inline-start:62%;width:14px;height:14px;
  border-radius:50%;background:#FFD9B0;box-shadow:0 0 16px 6px rgba(249,115,22,.75);}
.mock-foot{display:flex;gap:.4rem;padding:.6rem .8rem;background:#101A2D;border-block-start:1px solid #1E2C48;}
.mock-foot span{height:6px;border-radius:3px;background:#22314F;}

/* tiers */
.tier{position:relative;text-align:center;}
.tier.hot{border-color:var(--orange);box-shadow:0 0 0 1px var(--orange), var(--shadow-md);}
.tier .badge{position:absolute;inset-block-start:-11px;inset-inline:0;margin-inline:auto;
  width:max-content;background:var(--orange-btn);color:#fff;font-size:.68rem;font-weight:700;
  padding:.22rem .75rem;border-radius:999px;white-space:nowrap;}
.tier .price{font-family:var(--font-latin);font-size:1.85rem;font-weight:800;color:var(--navy);
  margin-block:.5rem .2rem;line-height:1;}
.tier.hot .price{color:var(--orange-text);}
.tier .price small{font-size:.42em;font-weight:600;color:var(--dim);}
.tier ul{list-style:none;margin-block-start:.9rem;display:grid;gap:.45rem;}
.tier li{font-size:.85rem;color:var(--muted);}

/* team */
.person{text-align:center;}
.avatar{width:74px;height:74px;border-radius:50%;margin-inline:auto;display:grid;place-items:center;
  font-family:var(--font-latin);font-weight:800;font-size:1.35rem;color:var(--navy);
  background:var(--surface-2);border:2px solid var(--orange);margin-block-end:.85rem;}
[data-theme="dark"] .avatar{color:#B9CBF7;}
.person .role{color:var(--orange-text);font-size:.82rem;font-weight:700;margin-block-start:.25rem;}
.person p{margin-block-start:.5rem;font-size:.84rem;}

/* segments */
.seg{display:flex;align-items:center;gap:.8rem;}
.seg .ico{margin:0;flex:0 0 auto;}
.seg h3{margin:0;font-size:.95rem;}
.seg p{margin-block-start:.15rem;font-size:.83rem;}

/* CTA band */
.cta-band{background:linear-gradient(120deg,var(--navy-deep),var(--navy) 62%,#24409B);
  color:#fff;border-radius:var(--radius);padding:clamp(1.8rem,5vw,3rem);
  display:grid;gap:2rem;color-scheme:dark;}
[data-theme="dark"] .cta-band{background:linear-gradient(120deg,#0E1830,#182B57 62%,#1B2F63);}
@@media(min-width:900px){.cta-band{grid-template-columns:1fr 1fr;align-items:start;}}
.cta-band h2{color:#fff;}
.cta-band h2 em{color:#FFB067;}
.cta-band p{color:#C6D6F0;margin-block-start:.8rem;}
.cta-band .contact-line{display:flex;align-items:center;gap:.6rem;margin-block-start:.9rem;
  color:#DCE6F5;font-size:.92rem;}
.cta-band .contact-line a{color:#DCE6F5;}
.cta-band .contact-line a:hover{color:#fff;}
.cta-band .contact-line svg{width:17px;height:17px;color:#FFB067;flex:0 0 auto;}

/* form */
.form{display:grid;gap:.95rem;}
.field{position:relative;}
.field label{display:block;font-size:.82rem;font-weight:700;color:#DCE6F5;margin-block-end:.4rem;}
.field label .req{color:#FFC08A;}
.field input,.field select,.field textarea{
  width:100%;padding:.8rem 1rem;border-radius:12px;min-height:48px;
  border:1px solid rgba(255,255,255,.22);background:rgba(255,255,255,.1);
  color:#fff;font:inherit;font-size:16px;line-height:1.45;
  outline:none;-webkit-appearance:none;appearance:none;
  transition:border-color .15s ease, background .15s ease, box-shadow .15s ease;}
.field textarea{min-height:104px;resize:vertical;padding-block:.9rem;}
.field input::placeholder,.field textarea::placeholder{color:#8AA0C4;opacity:1;}
.field select{
  padding-inline-end:2.6rem;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23DCE6F5' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
  background-repeat:no-repeat;
  background-position:right .9rem center;
  background-size:16px;
  cursor:pointer;}
html[dir="rtl"] .field select{background-position:left .9rem center;}
.field select option{color:#0F172A;background:#fff;}
.field input:hover,.field select:hover,.field textarea:hover{
  border-color:rgba(255,255,255,.38);background:rgba(255,255,255,.14);}
.field input:focus,.field select:focus,.field textarea:focus,
.field input:focus-visible,.field select:focus-visible,.field textarea:focus-visible{
  box-shadow:0 0 0 3px rgba(255,176,103,.45);border-color:#FFB067;background:rgba(255,255,255,.14);}
.field input:-webkit-autofill,
.field input:-webkit-autofill:hover,
.field input:-webkit-autofill:focus{
  -webkit-text-fill-color:#fff;
  caret-color:#fff;
  box-shadow:0 0 0 1000px rgba(20,36,70,.92) inset;
  transition:background-color 9999s ease-out;}
.field .err{display:none;font-size:.76rem;color:#FFC2C2;margin-block-start:.3rem;}
.field.invalid input,.field.invalid select,.field.invalid textarea{border-color:#FF9E9E;}
.field.invalid .err{display:block;}
.grid2{display:grid;gap:.85rem;}
@@media(min-width:560px){.grid2{grid-template-columns:1fr 1fr;}}
.form .btn{width:100%;min-height:50px;}
.form .btn:disabled{opacity:.6;cursor:wait;transform:none;}
.form-note{font-size:.76rem;color:#A8BCDD;}
.form-status{font-size:.86rem;font-weight:700;color:#B7F0C6;display:none;}
.form-status.show{display:block;}
.form-status.fail{color:#FFC2C2;}
/* honeypot: real-looking field, clipped from humans and assistive tech */
.hp{position:absolute!important;width:1px;height:1px;padding:0;margin:-1px;
  overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;}

/* footer */
footer{border-block-start:1px solid var(--border);padding-block:2.5rem;background:var(--surface);}
.foot-grid{display:grid;gap:1.5rem;}
@@media(min-width:760px){.foot-grid{grid-template-columns:1.6fr 1fr;}}
footer h3{font-size:.82rem;font-weight:800;color:var(--ink);margin-block-end:.7rem;}
footer a,footer p{font-size:.86rem;color:var(--muted);}
.foot-grid nav a{display:block;padding-block:.28rem;}
footer a:hover{color:var(--orange-text);}
.foot-mail{display:inline-block;margin-block-start:.55rem;font-weight:600;}
.legal{margin-block-start:2rem;padding-block-start:1.2rem;border-block-start:1px solid var(--border);
  font-size:.76rem;color:var(--dim);display:flex;flex-wrap:wrap;gap:.6rem 1.2rem;justify-content:space-between;}

/* directional icon flip */
html[dir="rtl"] .flip{transform:scaleX(-1);}
</style>
</head>

<body>
<a class="skip" href="#main" data-i18n="skip">تخطَّ إلى المحتوى</a>

<!-- ══════════════════ HEADER ══════════════════ -->
<header class="hdr">
  <div class="wrap hdr-in">
    <a class="brand" href="#top" aria-label="Octomake">
      <img class="brand-mark light" src="{{ asset('assets/octomake-mark.svg') }}" width="36" height="36" alt="">
      <img class="brand-mark dark" src="{{ asset('assets/octomake-mark-reverse.svg') }}" width="36" height="36" alt="">
      <span class="wm"><span class="o">OCTO</span><span class="m">MAKE</span></span>
    </a>

    <nav class="nav" aria-label="Primary">
      <a href="#problem"  data-i18n="nav.problem">المشكلة</a>
      <a href="#solution" data-i18n="nav.solution">الحل</a>
      <a href="#laserburn" data-i18n="nav.product">Laserburn</a>
      <a href="#proof"    data-i18n="nav.proof">الإنجازات</a>
    </nav>

    <div class="hdr-actions">
      <button class="icon-btn lang-btn" id="langBtn" type="button" aria-label="English">EN</button>
      <button class="icon-btn" id="themeBtn" type="button" data-i18n-aria="aria.theme">
        <svg id="themeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="4"></circle>
          <path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"></path>
        </svg>
      </button>
      <a class="btn btn-primary" href="#contact" data-i18n="nav.cta">اطلب عرض سعر</a>
      <button class="icon-btn burger" id="burger" type="button" aria-expanded="false" aria-controls="mobileNav"
              data-i18n-aria="aria.menu">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>
  <nav class="mobile" id="mobileNav" aria-label="Mobile">
    <a href="#problem"   data-i18n="nav.problem">المشكلة</a>
    <a href="#solution"  data-i18n="nav.solution">الحل</a>
    <a href="#laserburn" data-i18n="nav.product">Laserburn</a>
    <a href="#proof"     data-i18n="nav.proof">الإنجازات</a>
    <a href="#contact" class="mob-cta" data-i18n="nav.cta">اطلب عرض سعر</a>
  </nav>
</header>

<main id="main">
<!-- ══════════════════ HERO ══════════════════ -->
<section class="hero" id="top">
  <div class="sweep" aria-hidden="true"></div>
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow"><span class="dot"></span><span data-i18n="hero.eyebrow">صُنع في السعودية</span></span>
      <h1 data-i18n="hero.h1"></h1>
      <p class="lede" data-i18n="hero.lede"></p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="#contact" data-i18n="hero.cta1">اطلب عرض سعر</a>
        <a class="btn btn-ghost" href="#laserburn" data-i18n="hero.cta2">شاهد نظام التشغيل</a>
      </div>
      <div class="chips">
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
          stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          <span data-i18n="hero.chip1">نموذج أولي عامل</span></span>
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
          stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          <span data-i18n="hero.chip2">منصة تحكم من تطويرنا</span></span>
        <span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
          stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          <span data-i18n="hero.chip3">دعم ميداني خلال 24 ساعة</span></span>
      </div>
    </div>

    <div class="mark-stage" aria-hidden="true">
      <span class="halo"></span><span class="ring"></span><span class="ring"></span>
      <img class="mark mark-hero light" src="{{ asset('assets/octomake-mark.svg') }}" alt="">
      <img class="mark mark-hero dark" src="{{ asset('assets/octomake-mark-reverse.svg') }}" alt="">
    </div>
  </div>
</section>

<!-- ══════════════════ PROBLEM ══════════════════ -->
<section id="problem" class="tint">
  <div class="wrap">
    <div class="sec-head">
      <p class="kicker" data-i18n="problem.kicker">المشكلة</p>
      <h2 class="split" data-i18n="problem.h2"></h2>
      <p data-i18n="problem.sub"></p>
    </div>
    <div class="cards c3">
      <article class="card">
        <div class="ico i-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round"><path d="M12 3v9M7.5 6.2a8 8 0 1 0 9 0"/></svg></div>
        <h3 data-i18n="problem.c1t"></h3><p data-i18n="problem.c1p"></p>
      </article>
      <article class="card">
        <div class="ico i-orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M3 20h18M7 20V10M12 20V5M17 20v-7"/></svg></div>
        <h3 data-i18n="problem.c2t"></h3><p data-i18n="problem.c2p"></p>
      </article>
      <article class="card">
        <div class="ico i-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M4 13a8 8 0 0 1 16 0M4 13v4a2 2 0 0 0 2 2h1v-6H6a2 2 0 0 0-2 2zM20 13v4a2 2 0 0 1-2 2h-1v-6h1a2 2 0 0 1 2 2z"/></svg></div>
        <h3 data-i18n="problem.c3t"></h3><p data-i18n="problem.c3p"></p>
      </article>
    </div>
  </div>
</section>

<!-- ══════════════════ SOLUTION ══════════════════ -->
<section id="solution">
  <div class="wrap">
    <div class="sec-head">
      <p class="kicker" data-i18n="solution.kicker">الحل</p>
      <h2 class="split" data-i18n="solution.h2"></h2>
      <p data-i18n="solution.sub"></p>
    </div>
    <div class="cards c4">
      <article class="card">
        <div class="ico i-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4.5 13H11l-1 9 8.5-11H12l1-9z"/></svg></div>
        <h3 data-i18n="solution.c1t"></h3><p data-i18n="solution.c1p"></p>
      </article>
      <article class="card">
        <div class="ico i-orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M3 20V9l9-5 9 5v11M7 20v-6h10v6"/></svg></div>
        <h3 data-i18n="solution.c2t"></h3><p data-i18n="solution.c2p"></p>
      </article>
      <article class="card">
        <div class="ico i-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/></svg></div>
        <h3 data-i18n="solution.c3t"></h3><p data-i18n="solution.c3p"></p>
      </article>
      <article class="card">
        <div class="ico i-purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h6M14 7h6M4 17h10M18 17h2M12 4v6M16 14v6"/></svg></div>
        <h3 data-i18n="solution.c4t"></h3><p data-i18n="solution.c4p"></p>
      </article>
    </div>
  </div>
</section>

<!-- ══════════════════ LASERBURN ══════════════════ -->
<section id="laserburn" class="tint">
  <div class="wrap">
    <div class="sec-head">
      <p class="kicker">Laserburn</p>
      <h2 class="split" data-i18n="lb.h2"></h2>
      <p data-i18n="lb.sub"></p>
    </div>

    <div class="lb">
      <ul class="lb-list">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
          stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg><span data-i18n="lb.f1"></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
          stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg><span data-i18n="lb.f2"></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
          stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg><span data-i18n="lb.f3"></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
          stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg><span data-i18n="lb.f4"></span></li>
      </ul>

      <!-- CSS-only interface mock. Replace with a real screenshot when available:
           ASSET NEEDED — Laserburn UI screenshot, 1600×1000, PNG -->
      <div class="mock" role="img" aria-label="Laserburn interface preview">
        <div class="mock-bar"><i></i><i></i><i></i><span class="t">LASERBURN</span></div>
        <div class="mock-body"><span class="art"></span><span class="hexpath"></span><span class="head"></span></div>
        <div class="mock-foot">
          <span style="width:22%"></span><span style="width:14%"></span><span style="width:30%"></span>
        </div>
      </div>
    </div>

    <div class="cards c3" style="margin-block-start:clamp(1.8rem,4vw,2.6rem)">
      <article class="card tier">
        <h3 data-i18n="lb.t1n"></h3>
        <div class="price" data-i18n="lb.t1p"></div>
        <ul><li data-i18n="lb.t1a"></li><li data-i18n="lb.t1b"></li></ul>
      </article>
      <article class="card tier hot">
        <span class="badge" data-i18n="lb.pop"></span>
        <h3 data-i18n="lb.t2n"></h3>
        <div class="price"><span data-i18n="lb.t2p"></span> <small data-i18n="lb.perMonth"></small></div>
        <ul><li data-i18n="lb.t2a"></li><li data-i18n="lb.t2b"></li><li data-i18n="lb.t2c"></li></ul>
      </article>
      <article class="card tier">
        <h3 data-i18n="lb.t3n"></h3>
        <div class="price"><span data-i18n="lb.t3p"></span> <small data-i18n="lb.perMonth"></small></div>
        <ul><li data-i18n="lb.t3a"></li><li data-i18n="lb.t3b"></li></ul>
      </article>
    </div>
  </div>
</section>

<!-- ══════════════════ PROOF ══════════════════ -->
<section id="proof">
  <div class="wrap">
    <div class="sec-head">
      <p class="kicker" data-i18n="proof.kicker">الإنجازات</p>
      <h2 class="split" data-i18n="proof.h2"></h2>
      <p data-i18n="proof.sub"></p>
    </div>
    <div class="cards c4">
      <article class="card stat"><div class="n">30</div><h3 data-i18n="proof.s1t"></h3><p data-i18n="proof.s1p"></p></article>
      <article class="card stat"><div class="n">3</div><h3 data-i18n="proof.s2t"></h3><p data-i18n="proof.s2p"></p></article>
      <article class="card stat"><div class="n">1</div><h3 data-i18n="proof.s3t"></h3><p data-i18n="proof.s3p"></p></article>
      <article class="card stat"><div class="n">MOU</div><h3 data-i18n="proof.s4t"></h3><p data-i18n="proof.s4p"></p></article>
    </div>
  </div>
</section>

<!-- ══════════════════ SEGMENTS ══════════════════ -->
<section class="tint">
  <div class="wrap">
    <div class="sec-head">
      <p class="kicker" data-i18n="seg.kicker">العملاء</p>
      <h2 class="split" data-i18n="seg.h2"></h2>
    </div>
    <div class="cards c2">
      <article class="card seg">
        <div class="ico i-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V9l6 3V9l6 3V7l6 4v10z"/></svg></div>
        <div><h3 data-i18n="seg.s1t"></h3><p data-i18n="seg.s1p"></p></div>
      </article>
      <article class="card seg">
        <div class="ico i-orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h12v6H4zM16 8h4v9a2 2 0 0 1-4 0zM8 11v4h4v-4"/></svg></div>
        <div><h3 data-i18n="seg.s2t"></h3><p data-i18n="seg.s2p"></p></div>
      </article>
      <article class="card seg">
        <div class="ico i-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 2 8l10 5 10-5zM6 11v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg></div>
        <div><h3 data-i18n="seg.s3t"></h3><p data-i18n="seg.s3p"></p></div>
      </article>
      <article class="card seg">
        <div class="ico i-purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
          stroke-linecap="round" stroke-linejoin="round"><path d="M3 17a9 9 0 0 1 18 0zM12 8V4M9 4h6"/></svg></div>
        <div><h3 data-i18n="seg.s4t"></h3><p data-i18n="seg.s4p"></p></div>
      </article>
    </div>
  </div>
</section>

<!-- ══════════════════ CTA + FORM ══════════════════ -->
<section id="contact">
  <div class="wrap">
    <div class="cta-band">
      <div>
        <h2 data-i18n="cta.h2"></h2>
        <p data-i18n="cta.p"></p>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
            stroke-linejoin="round"><path d="M4 5h16v14H4zM4 6l8 6 8-6"/></svg>
          <a href="mailto:info@octomakes.com" dir="ltr">info@octomakes.com</a>
        </div>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
            stroke-linejoin="round"><path d="M12 21s7-6.4 7-11a7 7 0 1 0-14 0c0 4.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/></svg>
          <span data-i18n="cta.city">الرياض · المملكة العربية السعودية</span>
        </div>
      </div>

      <form class="form" id="leadForm" novalidate method="post" action="{{ url('/leads') }}" autocomplete="on">
        @csrf
        <input type="hidden" name="lang" id="formLang" value="ar">
        <input type="hidden" name="source" value="octomakes.com">
        <!-- Honeypot: looks like a real CR field to bots. Do not remove. -->
        <div class="hp" aria-hidden="true">
          <label for="hp_url">Website</label>
          <input id="hp_url" name="hp_url" type="text" tabindex="-1" autocomplete="off">
        </div>
        <input type="hidden" name="_t" id="formTs" value="">

        <div class="grid2">
          <div class="field">
            <label for="f-name"><span data-i18n="form.name"></span> <span class="req">*</span></label>
            <input id="f-name" name="name" type="text" required autocomplete="name"
              data-i18n-placeholder="form.phName" maxlength="80">
            <span class="err" data-i18n="form.errName"></span>
          </div>
          <div class="field">
            <label for="f-org"><span data-i18n="form.org"></span></label>
            <input id="f-org" name="organisation" type="text" autocomplete="organization"
              data-i18n-placeholder="form.phOrg" maxlength="120">
          </div>
        </div>
        <div class="grid2">
          <div class="field">
            <label for="f-email"><span data-i18n="form.email"></span> <span class="req">*</span></label>
            <input id="f-email" name="email" type="email" required autocomplete="email" dir="ltr"
              inputmode="email" data-i18n-placeholder="form.phEmail" maxlength="120">
            <span class="err" data-i18n="form.errEmail"></span>
          </div>
          <div class="field">
            <label for="f-phone"><span data-i18n="form.phone"></span> <span class="req">*</span></label>
            <input id="f-phone" name="phone" type="tel" required autocomplete="tel" dir="ltr"
              inputmode="tel" data-i18n-placeholder="form.phPhone" maxlength="24">
            <span class="err" data-i18n="form.errPhone"></span>
          </div>
        </div>
        <div class="field">
          <label for="f-topic"><span data-i18n="form.topic"></span></label>
          <select id="f-topic" name="topic">
            <option value="machine" data-i18n="form.topic1"></option>
            <option value="software" data-i18n="form.topic2"></option>
            <option value="retrofit" data-i18n="form.topic3"></option>
            <option value="partnership" data-i18n="form.topic4"></option>
          </select>
        </div>
        <div class="field">
          <label for="f-msg"><span data-i18n="form.msg"></span></label>
          <textarea id="f-msg" name="message" rows="4" maxlength="2000"
            data-i18n-placeholder="form.phMsg"></textarea>
        </div>
        <button class="btn btn-onbrand" type="submit" data-i18n="form.submit"></button>
        <p class="form-note" data-i18n="form.note"></p>
        <p class="form-status{{ session('lead_ok') ? ' show' : '' }}" id="formStatus" role="status" aria-live="polite">{{ session('lead_ok') }}</p>
        @error('name')<p class="form-status show fail">{{ $message }}</p>@enderror
        @error('email')<p class="form-status show fail">{{ $message }}</p>@enderror
        @error('phone')<p class="form-status show fail">{{ $message }}</p>@enderror
      </form>
    </div>
  </div>
</section>
</main>

<!-- ══════════════════ FOOTER ══════════════════ -->
<footer>
  <div class="wrap foot-grid">
    <div>
      <a class="brand" href="#top" style="margin-block-end:.8rem">
        <img class="brand-mark light" src="{{ asset('assets/octomake-mark.svg') }}" width="28" height="28" alt="">
        <img class="brand-mark dark" src="{{ asset('assets/octomake-mark-reverse.svg') }}" width="28" height="28" alt="">
        <span class="wm"><span class="o">OCTO</span><span class="m">MAKE</span></span>
      </a>
      <p data-i18n="footer.blurb"></p>
      <a class="foot-mail" href="mailto:info@octomakes.com" dir="ltr">info@octomakes.com</a>
    </div>
    <nav>
      <h3 data-i18n="footer.explore"></h3>
      <a href="#problem"   data-i18n="nav.problem"></a>
      <a href="#solution"  data-i18n="nav.solution"></a>
      <a href="#laserburn" data-i18n="nav.product"></a>
      <a href="#proof"     data-i18n="nav.proof"></a>
    </nav>
  </div>
  <div class="wrap legal">
    <span>© <span id="yr"></span> Octomake · <span data-i18n="footer.made"></span></span>
    <span data-i18n="footer.rights"></span>
  </div>
</footer>

<script>
/* ═══════════════════════════════════════════════════════════════
   ALL COPY LIVES HERE. Edit text in this object only.
   ═══════════════════════════════════════════════════════════════ */
const COPY = {
  ar:{
    "skip":"تخطَّ إلى المحتوى",
    "nav.problem":"المشكلة","nav.solution":"الحل","nav.product":"Laserburn",
    "nav.proof":"الإنجازات","nav.cta":"اطلب عرض سعر",

    "hero.eyebrow":"صُنع في السعودية",
    "hero.h1":"نصنع آلة الليزر… <em>ونكتب برمجياتها</em>",
    "hero.lede":"ورشتك لا تحتمل أن تتوقف أسبوعين بانتظار قطعة غيار من الخارج. نصمّم ونجمّع آلات القطع بالليزر داخل المملكة، ونشغّلها بمنصة تحكم عربية تعمل من المتصفح — بدعم ميداني من مهندسين تصلهم بمكالمة.",
    "hero.cta1":"اطلب عرض سعر","hero.cta2":"شاهد نظام التشغيل",
    "hero.chip1":"نموذج أولي عامل","hero.chip2":"منصة تحكم من تطويرنا","hero.chip3":"دعم ميداني خلال 24 ساعة",

    "problem.kicker":"المشكلة",
    "problem.h2":"آلة تتعطل، <em>وموردٌ خلف البحار</em>",
    "problem.sub":"معظم ورش المملكة ومصانعها الصغيرة تعمل على آلات مستوردة لا يملك أحد داخل السوق قدرة إصلاحها أو تطوير برمجياتها.",
    "problem.c1t":"الإنتاج يتوقف",
    "problem.c1p":"عطل واحد يوقف خط الإنتاج أسابيع، بين انتظار الفني وشحن القطعة من الخارج.",
    "problem.c2t":"التكلفة تأكل الهامش",
    "problem.c2p":"شحن جوي مستعجل، ورسوم جمركية، وتراخيص برامج تُدفع عن كل جهاز وكل مستخدم.",
    "problem.c3t":"لا أحد يردّ",
    "problem.c3p":"واجهات غير معرّبة، ودعم عبر البريد بفارق توقيت، ولا مسؤول محلي تحاسبه.",

    "solution.kicker":"الحل",
    "solution.h2":"آلة وطنية… <em>ومنظومة دعم خلفها</em>",
    "solution.sub":"الميزة ليست في الآلة وحدها، بل في كل ما يحدث بعد تسليمها.",
    "solution.c1t":"استجابة تُقاس بالساعات",
    "solution.c1p":"صيانة ميدانية من فريق مهندسين داخل المملكة، لا تذكرة دعم تنتظر الرد.",
    "solution.c2t":"مستودع قطع محلي",
    "solution.c2p":"عدسات وأنابيب ومستهلكات جاهزة على الرف — بلا جمارك ولا انتظار.",
    "solution.c3t":"منصة تحكم مملوكة لنا",
    "solution.c3p":"Laserburn: نظام تشغيل نطوّره بأنفسنا، فنستطيع تعديله لك بدل انتظار مورد.",
    "solution.c4t":"تخصيص هندسي",
    "solution.c4p":"نعدّل مساحة العمل والقدرة والملحقات لتناسب خط إنتاجك، لا العكس.",

    "lb.h2":"نظام التشغيل <em>Laserburn</em>",
    "lb.sub":"يفتح من المتصفح، يصمّم ويقطع، ويتكلم عربي.",
    "lb.f1":"<b>بلا تثبيت.</b> افتحه من أي جهاز في الورشة — حاسب أو جوال — دون رخصة لكل مقعد.",
    "lb.f2":"<b>عربي بالكامل.</b> واجهة تشغيل يفهمها الفني من أول يوم، فتنخفض كلفة التدريب.",
    "lb.f3":"<b>يكمل عند انقطاع الشبكة.</b> يُرسل التصميم إلى ذاكرة الآلة فتواصل العمل وحدها.",
    "lb.f4":"<b>تصميم وقطع في أداة واحدة.</b> من رسم القطعة إلى تشغيل الليزر دون برامج وسيطة.",
    "lb.pop":"الأكثر طلباً","lb.perMonth":"ر.س / شهرياً",
    "lb.t1n":"الأساسية","lb.t1p":"مجاناً",
    "lb.t1a":"مدمجة مع كل آلة","lb.t1b":"تحكم عبر الهاتف وأدوات رسم عربية",
    "lb.t2n":"الاحترافية","lb.t2p":"150",
    "lb.t2a":"مساعد ذكاء اصطناعي","lb.t2b":"مولّد تصاميم جاهزة","lb.t2c":"تخزين سحابي غير محدود",
    "lb.t3n":"المؤسسات","lb.t3p":"500",
    "lb.t3a":"إدارة أسطول الآلات","lb.t3b":"تقارير الإنتاج وكفاءة التشغيل",

    "proof.kicker":"الإنجازات",
    "proof.h2":"طلبٌ مبكر <em>قبل أول وحدة</em>",
    "proof.sub":"اتفاقيات وقّعناها قبل تشغيل خط الإنتاج الكمّي.",
    "proof.s1t":"آلة قيد التحديث","proof.s1p":"اتفاقية مع عميل قائم لتحويل تشغيل آلاته إلى Laserburn.",
    "proof.s2t":"أجهزة بطلب مسبق","proof.s2p":"وعد شراء مؤكد لثلاث آلات فور بدء الإنتاج.",
    "proof.s3t":"نموذج أولي عامل","proof.s3p":"صُمّم وبُني داخلياً، واجتاز اختبارات القص والنقش.",
    "proof.s4t":"شراكة روبوتات","proof.s4p":"مذكرة تعاون مع جهة متخصصة تفتح قطاع التعليم والتدريب.",

    "seg.kicker":"العملاء","seg.h2":"من نخدم <em>اليوم</em>",
    "seg.s1t":"المصانع المتوسطة والورش","seg.s1p":"من لا يحتمل يومَ توقف واحداً.",
    "seg.s2t":"الدعاية والأثاث والديكور","seg.s2p":"دقة في القص وسرعة في تبديل التصاميم.",
    "seg.s3t":"الجهات التعليمية والمعامل","seg.s3p":"تشغيل آمن وبسيط، بلا تراخيص لكل طالب.",
    "seg.s4t":"المقاولات والمشاريع الكبرى","seg.s4p":"آلات مخصصة لخدمة شاقة ومستمرة.",

    "cta.h2":"تحدثنا كفاية عن الآلة — <em>نريد أن نسمع عن ورشتك</em>",
    "cta.p":"أخبرنا بما تقطعه اليوم وأين تتعطل، ونعود إليك بعرض مناسب أو زيارة فنية لموقعك.",
    "cta.city":"الرياض · المملكة العربية السعودية",
    "form.name":"الاسم","form.org":"المنشأة","form.email":"البريد الإلكتروني","form.phone":"رقم الجوال",
    "form.topic":"ما الذي يهمّك؟",
    "form.topic1":"شراء آلة ليزر","form.topic2":"اشتراك منصة Laserburn",
    "form.topic3":"تحديث آلة قائمة لدي","form.topic4":"شراكة أو توريد",
    "form.msg":"تفاصيل إضافية","form.submit":"أرسل الطلب","form.sending":"جارٍ الإرسال…",
    "form.phName":"الاسم الكامل","form.phOrg":"اسم الورشة أو الشركة",
    "form.phEmail":"you@company.com","form.phPhone":"05xxxxxxxx",
    "form.phMsg":"ماذا تقطع اليوم؟ وأين يتوقف العمل؟",
    "form.note":"نرد خلال يوم عمل واحد على info@octomakes.com. بياناتك تُستخدم للرد على طلبك فقط.",
    "form.errName":"الرجاء كتابة الاسم.",
    "form.errEmail":"الرجاء كتابة بريد إلكتروني صحيح.",
    "form.errPhone":"الرجاء كتابة رقم جوال صحيح.",
    "form.ok":"وصلنا طلبك — سنتواصل معك قريباً.",
    "form.fail":"تعذّر الإرسال. راسلنا مباشرة: info@octomakes.com",
    "aria.theme":"تبديل الوضع الداكن","aria.menu":"القائمة","aria.lang":"English",

    "footer.blurb":"أوكتوميك — تصميم وتصنيع أنظمة التصنيع الرقمي داخل المملكة، ومنصة تحكم سحابية عربية.",
    "footer.explore":"تصفّح",
    "footer.made":"صُنع في السعودية","footer.rights":"جميع الحقوق محفوظة."
  },

  en:{
    "skip":"Skip to content",
    "nav.problem":"Problem","nav.solution":"Solution","nav.product":"Laserburn",
    "nav.proof":"Traction","nav.cta":"Request a quote",

    "hero.eyebrow":"Made in Saudi Arabia",
    "hero.h1":"We build the laser cutter — <em>and write its software</em>",
    "hero.lede":"Your workshop cannot afford two weeks of downtime waiting on a part from overseas. We design and assemble laser cutting machines in the Kingdom and run them on our own browser-based control platform, backed by engineers you can actually call.",
    "hero.cta1":"Request a quote","hero.cta2":"See the software",
    "hero.chip1":"Working prototype","hero.chip2":"Control platform built in-house","hero.chip3":"On-site support within 24 hours",

    "problem.kicker":"The problem",
    "problem.h2":"The machine breaks. <em>The supplier is an ocean away</em>",
    "problem.sub":"Most Saudi workshops and small factories run on imported machines that nobody in the local market can repair or improve.",
    "problem.c1t":"Production stops",
    "problem.c1p":"One fault halts the line for weeks — first waiting on a technician, then on a shipment.",
    "problem.c2t":"Costs eat the margin",
    "problem.c2p":"Express air freight, customs fees, and software licences charged per machine and per seat.",
    "problem.c3t":"Nobody answers",
    "problem.c3p":"Interfaces with no Arabic, support across a time zone, and no local party to hold accountable.",

    "solution.kicker":"The solution",
    "solution.h2":"A local machine — <em>and the support behind it</em>",
    "solution.sub":"The advantage is not the machine alone. It is everything that happens after delivery.",
    "solution.c1t":"Response measured in hours",
    "solution.c1p":"On-site maintenance from engineers inside the Kingdom, not a ticket in a queue.",
    "solution.c2t":"Local parts stock",
    "solution.c2p":"Lenses, tubes and consumables on the shelf — no customs, no waiting.",
    "solution.c3t":"Software we own",
    "solution.c3p":"Laserburn is built in-house, so we can change it for you instead of asking a vendor.",
    "solution.c4t":"Engineering customisation",
    "solution.c4p":"We adapt bed size, power and attachments to your line — not the other way round.",

    "lb.h2":"The <em>Laserburn</em> platform",
    "lb.sub":"Opens in a browser. Designs and cuts. Speaks Arabic.",
    "lb.f1":"<b>No installation.</b> Open it on any machine in the workshop — desktop or phone — with no per-seat licence.",
    "lb.f2":"<b>Fully Arabic.</b> An interface your operator understands on day one, which cuts training cost.",
    "lb.f3":"<b>Survives a dropped connection.</b> The job is pushed to the machine's own memory and keeps running.",
    "lb.f4":"<b>Design and cut in one tool.</b> From drawing the part to firing the laser, with nothing in between.",
    "lb.pop":"Most popular","lb.perMonth":"SAR / month",
    "lb.t1n":"Basic","lb.t1p":"Free",
    "lb.t1a":"Included with every machine","lb.t1b":"Phone control and Arabic drawing tools",
    "lb.t2n":"Pro","lb.t2p":"150",
    "lb.t2a":"AI assistant","lb.t2b":"Ready-made design generator","lb.t2c":"Unlimited cloud storage",
    "lb.t3n":"Enterprise","lb.t3p":"500",
    "lb.t3a":"Fleet management","lb.t3b":"Production and efficiency reporting",

    "proof.kicker":"Traction",
    "proof.h2":"Demand <em>before the first unit</em>",
    "proof.sub":"Agreements signed before volume production begins.",
    "proof.s1t":"Machines being upgraded","proof.s1p":"Agreement with an existing customer to move their fleet onto Laserburn.",
    "proof.s2t":"Machines pre-ordered","proof.s2p":"Confirmed commitment for three units as soon as production starts.",
    "proof.s3t":"Working prototype","proof.s3p":"Designed and built in-house; passed cutting and engraving tests.",
    "proof.s4t":"Robotics partnership","proof.s4p":"Memorandum with a specialist body, opening education and training.",

    "seg.kicker":"Customers","seg.h2":"Who we serve <em>today</em>",
    "seg.s1t":"Mid-size factories and workshops","seg.s1p":"Operations that cannot absorb a lost day.",
    "seg.s2t":"Signage, furniture and interiors","seg.s2p":"Precision cutting and fast design turnaround.",
    "seg.s3t":"Schools, universities and fab labs","seg.s3p":"Safe, simple operation with no per-student licence.",
    "seg.s4t":"Contracting and large projects","seg.s4p":"Custom machines for heavy, continuous duty.",

    "cta.h2":"Enough about the machine — <em>tell us about your workshop</em>",
    "cta.p":"Tell us what you cut today and where it stalls. We will come back with a quote or a site visit.",
    "cta.city":"Riyadh · Saudi Arabia",
    "form.name":"Name","form.org":"Company","form.email":"Email","form.phone":"Mobile",
    "form.topic":"What are you interested in?",
    "form.topic1":"Buying a laser machine","form.topic2":"Laserburn subscription",
    "form.topic3":"Upgrading a machine I own","form.topic4":"Partnership or supply",
    "form.msg":"Anything else","form.submit":"Send request","form.sending":"Sending…",
    "form.phName":"Full name","form.phOrg":"Workshop or company name",
    "form.phEmail":"you@company.com","form.phPhone":"05xxxxxxxx",
    "form.phMsg":"What do you cut today, and where does it stall?",
    "form.note":"We reply within one business day at info@octomakes.com. Your details are used only to answer your request.",
    "form.errName":"Please enter your name.",
    "form.errEmail":"Please enter a valid email address.",
    "form.errPhone":"Please enter a valid mobile number.",
    "form.ok":"Got it — we'll be in touch shortly.",
    "form.fail":"Could not send. Email us directly: info@octomakes.com",
    "aria.theme":"Toggle dark mode","aria.menu":"Menu","aria.lang":"العربية",

    "footer.blurb":"Octomake designs and manufactures digital fabrication systems in Saudi Arabia, running on our own Arabic cloud control platform.",
    "footer.explore":"Explore",
    "footer.made":"Made in Saudi Arabia","footer.rights":"All rights reserved."
  }
};

/* ── tiny storage shim: localStorage where allowed, memory otherwise ── */
const store = (()=>{ const mem={};
  try{ const k='__t'; localStorage.setItem(k,'1'); localStorage.removeItem(k);
       return {get:k=>localStorage.getItem(k), set:(k,v)=>localStorage.setItem(k,v)};
  }catch(e){ return {get:function(k){return (k in mem)?mem[k]:null;}, set:function(k,v){mem[k]=v;}}; }
})();

/* ── language ── */
const root = document.documentElement;
function applyLang(lang){
  const dict = COPY[lang];
  root.lang = lang;
  root.dir  = (lang === 'ar') ? 'rtl' : 'ltr';
  document.querySelectorAll('[data-i18n]').forEach(el=>{
    const val = dict[el.dataset.i18n];
    if(val === undefined) return;
    if(/<[a-z]/i.test(val)) el.innerHTML = val; else el.textContent = val;
  });
  document.querySelectorAll('[data-i18n-placeholder]').forEach(el=>{
    const val = dict[el.dataset.i18nPlaceholder];
    if(val !== undefined) el.placeholder = val;
  });
  document.querySelectorAll('[data-i18n-aria]').forEach(el=>{
    const val = dict[el.dataset.i18nAria];
    if(val !== undefined) el.setAttribute('aria-label', val);
  });
  const langBtn = document.getElementById('langBtn');
  langBtn.textContent = (lang === 'ar') ? 'EN' : 'ع';
  langBtn.setAttribute('aria-label', dict['aria.lang']);
  document.title = (lang === 'ar')
    ? 'Octomake — أنظمة التصنيع الرقمي المصنوعة في السعودية'
    : 'Octomake — Digital fabrication systems, made in Saudi Arabia';
  const desc = document.querySelector('meta[name="description"]');
  if(desc) desc.setAttribute('content', (lang === 'ar')
    ? 'أوكتوميك تصمّم وتصنّع آلات القطع بالليزر داخل المملكة، وتشغّلها بمنصة Laserburn السحابية العربية. دعم ميداني خلال 24 ساعة ومخزون قطع غيار محلي.'
    : 'Octomake designs and builds laser cutting machines in Saudi Arabia, and runs them on Laserburn — an Arabic cloud control platform with on-site support within 24 hours.');
  const u = new URL(location); u.searchParams.set('lang', lang);
  history.replaceState(null,'',u);
  store.set('lang', lang);
  const langInput = document.getElementById('formLang');
  if(langInput) langInput.value = lang;
}
const urlLang = new URL(location).searchParams.get('lang');
applyLang(['ar','en'].includes(urlLang) ? urlLang : (store.get('lang') || 'ar'));
document.getElementById('langBtn').addEventListener('click',
  ()=> applyLang(root.lang === 'ar' ? 'en' : 'ar'));

/* ── theme ── */
const sunPath  = 'M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4';
function applyTheme(t){
  root.dataset.theme = t;
  const icon = document.getElementById('themeIcon');
  icon.innerHTML = (t === 'dark')
    ? '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"></path>'
    : '<circle cx="12" cy="12" r="4"></circle><path d="'+sunPath+'"></path>';
  const meta = document.querySelector('meta[name="theme-color"]:not([media])') || document.querySelector('meta[name="theme-color"]');
  if(meta) meta.setAttribute('content', t === 'dark' ? '#0A101E' : '#1E40AF');
  store.set('theme', t);
}
function prefersDark(){
  try{ return !!(window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches); }
  catch(e){ return false; }
}
const savedTheme = store.get('theme');
applyTheme(savedTheme || (prefersDark() ? 'dark' : 'light'));
document.getElementById('themeBtn').addEventListener('click',
  ()=> applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark'));

/* ── mobile menu ── */
const burger = document.getElementById('burger'), mnav = document.getElementById('mobileNav');
burger.addEventListener('click', ()=>{
  const open = mnav.classList.toggle('open');
  burger.setAttribute('aria-expanded', String(open));
});
mnav.querySelectorAll('a').forEach(a=> a.addEventListener('click', ()=>{
  mnav.classList.remove('open'); burger.setAttribute('aria-expanded','false');
}));
document.addEventListener('click', e=>{
  if(!mnav.classList.contains('open')) return;
  if(mnav.contains(e.target) || burger.contains(e.target)) return;
  mnav.classList.remove('open'); burger.setAttribute('aria-expanded','false');
});
document.addEventListener('keydown', e=>{
  if(e.key === 'Escape' && mnav.classList.contains('open')){
    mnav.classList.remove('open'); burger.setAttribute('aria-expanded','false'); burger.focus();
  }
});

/* ── header scroll shadow ── */
const hdr = document.querySelector('.hdr');
const onScroll = ()=> hdr.classList.toggle('scrolled', window.scrollY > 8);
window.addEventListener('scroll', onScroll, {passive:true});
onScroll();

/* ── scrollspy: highlight the current section in nav ── */
const navLinks = [...document.querySelectorAll('.nav a[href^="#"], .mobile a[href^="#"]')];
const spySections = navLinks
  .map(a => document.querySelector(a.getAttribute('href')))
  .filter(Boolean);
if('IntersectionObserver' in window && spySections.length){
  const setActive = id=>{
    navLinks.forEach(a=> a.classList.toggle('active', a.getAttribute('href') === '#'+id));
  };
  const spy = new IntersectionObserver(entries=>{
    const visible = entries.filter(e=> e.isIntersecting)
      .sort((a,b)=> b.intersectionRatio - a.intersectionRatio)[0];
    if(visible) setActive(visible.target.id);
  }, {rootMargin:'-40% 0px -50% 0px', threshold:[0,.25,.5,.75,1]});
  spySections.forEach(sec=> spy.observe(sec));
}

/* ── form validation + submit ── */
const form = document.getElementById('leadForm'), statusEl = document.getElementById('formStatus');
const formTs = document.getElementById('formTs');
if(formTs) formTs.value = String(Date.now());
const rules = {
  'f-name':  v => v.trim().length > 1,
  'f-email': v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()),
  'f-phone': v => /^[+()\d\s-]{8,}$/.test(v.trim())
};
function validateField(id){
  const input = document.getElementById(id), field = input.closest('.field');
  const ok = rules[id](input.value);
  field.classList.toggle('invalid', !ok);
  input.setAttribute('aria-invalid', String(!ok));
  return ok;
}
function showStatus(ok){
  statusEl.textContent = COPY[root.lang][ok ? 'form.ok' : 'form.fail'];
  statusEl.classList.toggle('fail', !ok);
  statusEl.classList.add('show');
}
Object.keys(rules).forEach(id=>{
  const el = document.getElementById(id);
  el.addEventListener('blur', ()=> validateField(id));
  el.addEventListener('input', ()=>{ if(el.closest('.field').classList.contains('invalid')) validateField(id); });
});
form.addEventListener('submit', e=>{
  statusEl.classList.remove('show','fail');
  const allOk = Object.keys(rules).map(validateField).every(Boolean);
  if(!allOk){
    e.preventDefault();
    const bad = form.querySelector('.field.invalid input');
    if(bad) bad.focus();
  }
});

document.getElementById('yr').textContent = new Date().getFullYear();
</script>
</body>
</html>
