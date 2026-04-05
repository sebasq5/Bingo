<?php
$pageTitle = 'LEON Bingo';
$gameUrl = 'bingo.php';
$printUrl = 'carteleras.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    :root {
      --ink: #081120;
      --panel: rgba(255,255,255,0.10);
      --panel-border: rgba(255,255,255,0.18);
      --gold: #ffd166;
      --gold-strong: #ffb703;
      --aqua: #06d6a0;
      --rose: #ef476f;
    }

    * { box-sizing: border-box; font-family: 'Fredoka', sans-serif; }
    html, body { min-height: 100%; }
    body {
      margin: 0;
      color: #f8fafc;
      background:
        radial-gradient(circle at 14% 18%, rgba(6,214,160,0.35), transparent 26%),
        radial-gradient(circle at 84% 12%, rgba(255,209,102,0.24), transparent 22%),
        radial-gradient(circle at 84% 86%, rgba(239,71,111,0.28), transparent 22%),
        linear-gradient(145deg, #09111f 0%, #13213b 45%, #0f172a 100%);
    }

    .blob {
      position: absolute;
      border-radius: 999px;
      filter: blur(18px);
      opacity: 0.45;
      animation: float 9s ease-in-out infinite;
      pointer-events: none;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0) translateX(0); }
      50% { transform: translateY(-16px) translateX(10px); }
    }

    .glass {
      background: var(--panel);
      border: 1px solid var(--panel-border);
      backdrop-filter: blur(14px);
      box-shadow: 0 18px 40px rgba(0,0,0,0.28);
    }

    .hero-title {
      background: linear-gradient(90deg, #fff7cc, #ffd166, #ffffff, #ffd166, #fff7cc);
      background-size: 240% auto;
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: shine 3s linear infinite;
    }

    @keyframes shine {
      0% { background-position: 0% center; }
      100% { background-position: 240% center; }
    }

    .step-card {
      border: 1px solid rgba(255,255,255,0.14);
      background: linear-gradient(165deg, rgba(255,255,255,0.12), rgba(255,255,255,0.06));
      box-shadow: 0 14px 34px rgba(0,0,0,0.22);
    }

    .cta-primary {
      background: linear-gradient(135deg, var(--gold), var(--gold-strong));
      color: #0f172a;
      box-shadow: 0 14px 32px rgba(255,183,3,0.24);
    }

    .cta-secondary {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.18);
      color: #fff;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.6rem 1rem;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,0.18);
      background: rgba(255,255,255,0.08);
      color: rgba(255,255,255,0.92);
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      font-size: 0.78rem;
    }
  </style>
</head>
<body class="relative overflow-x-hidden">
  <div class="blob" style="width:260px;height:260px;background:#ffd166;left:4%;top:12%;"></div>
  <div class="blob" style="width:220px;height:220px;background:#06d6a0;right:6%;top:10%;animation-delay:1.5s;"></div>
  <div class="blob" style="width:180px;height:180px;background:#ef476f;left:48%;bottom:8%;animation-delay:3s;"></div>

  <main class="relative z-10 max-w-7xl mx-auto px-4 py-8 md:py-12">
    <section class="grid lg:grid-cols-[1.2fr_0.8fr] gap-6 items-center mb-8 md:mb-12">
      <div class="space-y-6">
        <span class="badge"><i data-lucide="party-popper" style="width:16px;height:16px;"></i> Bingo con sala compartida</span>
        <div>
          <h1 class="hero-title text-5xl md:text-7xl font-black tracking-tight leading-none mb-4">LEON BINGO</h1>
          <p class="text-lg md:text-2xl text-white/82 max-w-2xl">
            Una portada simple para explicar el juego, entrar a la partida y descargar carteleras aleatorias para imprimir y jugar.
          </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
          <a href="<?php echo htmlspecialchars($gameUrl, ENT_QUOTES, 'UTF-8'); ?>" class="cta-primary inline-flex items-center justify-center gap-3 rounded-2xl px-6 py-4 text-lg font-black transition-transform hover:scale-[1.02] active:scale-95">
            <i data-lucide="gamepad-2" style="width:22px;height:22px;"></i>
            Abrir bingo
          </a>
          <a href="<?php echo htmlspecialchars($printUrl, ENT_QUOTES, 'UTF-8'); ?>" class="cta-secondary inline-flex items-center justify-center gap-3 rounded-2xl px-6 py-4 text-lg font-black transition-transform hover:scale-[1.02] active:scale-95">
            <i data-lucide="printer" style="width:22px;height:22px;"></i>
            Ver carteleras
          </a>
        </div>
      </div>

      <div class="glass rounded-[2rem] p-5 md:p-6">
        <div class="rounded-[1.5rem] p-5 md:p-6 bg-white/6 border border-white/10">
          <div class="text-white/70 text-xs font-black uppercase tracking-[0.26em] mb-2">Resumen rápido</div>
          <div class="grid gap-4">
            <div class="step-card rounded-2xl p-4">
              <div class="text-2xl font-black text-yellow-300 mb-1">1</div>
              <div class="text-white font-bold">Entra al bingo y comparte el enlace de la sala.</div>
            </div>
            <div class="step-card rounded-2xl p-4">
              <div class="text-2xl font-black text-green-300 mb-1">2</div>
              <div class="text-white font-bold">El anfitrión pulsa <span class="text-yellow-200">SORTEAR</span> para sacar números.</div>
            </div>
            <div class="step-card rounded-2xl p-4">
              <div class="text-2xl font-black text-pink-300 mb-1">3</div>
              <div class="text-white font-bold">Los jugadores marcan sus cartones hasta cantar bingo.</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="grid md:grid-cols-3 gap-4 mb-8 md:mb-12">
      <div class="glass rounded-3xl p-6">
        <div class="text-white/70 text-sm font-black uppercase tracking-[0.24em] mb-3">Cómo se juega</div>
        <p class="text-white/88 leading-7">
          El anfitrión abre la sala, comparte el enlace y va sacando bolas una por una. Cada número aparece en pantalla con su letra B, I, N, G o O, y también se anuncia con voz si está activada.
        </p>
      </div>
      <div class="glass rounded-3xl p-6">
        <div class="text-white/70 text-sm font-black uppercase tracking-[0.24em] mb-3">Instrucciones</div>
        <p class="text-white/88 leading-7">
          Usa el botón <span class="text-yellow-200 font-black">SORTEAR</span> para avanzar, <span class="text-yellow-200 font-black">REPETIR</span> para volver a anunciar la última bola y <span class="text-yellow-200 font-black">NUEVO</span> para reiniciar la partida.
        </p>
      </div>
      <div class="glass rounded-3xl p-6">
        <div class="text-white/70 text-sm font-black uppercase tracking-[0.24em] mb-3">Carteleras</div>
        <p class="text-white/88 leading-7">
          En la pestaña <span class="text-yellow-200 font-black">Carteleras / tablas</span> puedes generar un cartón aleatorio, imprimirlo y repartirlo para jugar en físico.
        </p>
      </div>
    </section>

    <section class="grid lg:grid-cols-2 gap-5">
      <div class="glass rounded-[2rem] p-6 md:p-8">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-11 h-11 rounded-2xl flex items-center justify-center" style="background:rgba(255,209,102,0.16); border:1px solid rgba(255,209,102,0.35);">
            <i data-lucide="list-checks" style="width:22px;height:22px;color:#ffd166"></i>
          </div>
          <h2 class="text-2xl md:text-3xl font-black text-white">Reglas rápidas</h2>
        </div>
        <ul class="space-y-3 text-white/85 leading-7 text-lg">
          <li>• Cada número sale solo una vez, salvo que se reinicie la sala.</li>
          <li>• Si está activado, el modo Leoncito agrega ese comodín al juego.</li>
          <li>• Los espectadores ven el mismo historial en tiempo real.</li>
          <li>• Las carteleras se generan de forma aleatoria para cada impresión.</li>
        </ul>
      </div>

      <div class="glass rounded-[2rem] p-6 md:p-8">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-11 h-11 rounded-2xl flex items-center justify-center" style="background:rgba(6,214,160,0.16); border:1px solid rgba(6,214,160,0.32);">
            <i data-lucide="sparkles" style="width:22px;height:22px;color:#06d6a0"></i>
          </div>
          <h2 class="text-2xl md:text-3xl font-black text-white">Siguiente paso</h2>
        </div>
        <p class="text-white/85 leading-7 text-lg mb-5">
          Si ya quieres jugar, entra directo a la sala. Si solo quieres imprimir carteleras, abre la pestaña correspondiente dentro del bingo y genera una nueva tabla cuantas veces quieras.
        </p>
        <div class="flex flex-col sm:flex-row gap-3">
          <a href="<?php echo htmlspecialchars($gameUrl, ENT_QUOTES, 'UTF-8'); ?>" class="cta-primary inline-flex items-center justify-center gap-3 rounded-2xl px-6 py-4 text-lg font-black transition-transform hover:scale-[1.02] active:scale-95">
            <i data-lucide="arrow-right" style="width:22px;height:22px;"></i>
            Ir al bingo
          </a>
          <a href="<?php echo htmlspecialchars($printUrl, ENT_QUOTES, 'UTF-8'); ?>" class="cta-secondary inline-flex items-center justify-center gap-3 rounded-2xl px-6 py-4 text-lg font-black transition-transform hover:scale-[1.02] active:scale-95">
            <i data-lucide="file-text" style="width:22px;height:22px;"></i>
            Abrir carteleras
          </a>
        </div>
      </div>
    </section>
  </main>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>
