<?php
function sanitizeRoomId(string $roomId): string {
  $roomId = preg_replace('/[^A-Za-z0-9_-]/', '', $roomId);
  return is_string($roomId) ? $roomId : '';
}

function sanitizeHostKey(string $hostKey): string {
  $hostKey = preg_replace('/[^A-Za-z0-9]/', '', $hostKey);
  return is_string($hostKey) ? $hostKey : '';
}

function generateRoomId(): string {
  try {
    return bin2hex(random_bytes(5));
  } catch (Throwable $error) {
    return uniqid('room', true);
  }
}

function generateHostKey(): string {
  try {
    return bin2hex(random_bytes(16));
  } catch (Throwable $error) {
    return sha1(uniqid('host', true));
  }
}

$roomId = sanitizeRoomId((string)($_GET['room'] ?? ''));
$hostKey = sanitizeHostKey((string)($_GET['host'] ?? ''));
if ($roomId === '') {
  $roomId = generateRoomId();
  $hostKey = generateHostKey();
  $tabParam = '';
  $requestedTab = strtolower((string)($_GET['tab'] ?? ''));
  if (in_array($requestedTab, ['board', 'live'], true)) {
    $tabParam = '&tab=' . rawurlencode($requestedTab);
  }

  $redirectUrl = $_SERVER['PHP_SELF'] . '?room=' . rawurlencode($roomId) . '&host=' . rawurlencode($hostKey) . $tabParam;
  header('Location: ' . $redirectUrl);
  exit;
}

$pageTitle = 'Bingo Game';
$defaultConfig = [
  'game_title' => '¡BINGO!',
  'background_color' => '#0f0c29',
  'surface_color' => 'rgba(255,255,255,0.10)',
  'text_color' => '#e2e0ff',
  'primary_color' => '#ffd700',
  'accent_color' => '#7b2cbf',
  'font_family' => 'Fredoka',
  'font_size' => 16,
];
?>
<!doctype html>
<html lang="es" class="h-full">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
  <script src="/_sdk/element_sdk.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Fredoka', sans-serif; }
    html, body { height: 100%; margin: 0; }

    :root {
      --gold-1: #ffd166;
      --gold-2: #ffb703;
      --ink-1: #0f172a;
      --ink-2: #1e293b;
      --frost: rgba(255,255,255,0.12);
      --frost-border: rgba(255,255,255,0.28);
    }

    @keyframes popIn {
      0% { transform: scale(0); opacity: 0; }
      70% { transform: scale(1.2); }
      100% { transform: scale(1); opacity: 1; }
    }
    @keyframes ballDrop {
      0% { transform: translateY(-80px) scale(0.5); opacity: 0; }
      60% { transform: translateY(10px) scale(1.05); }
      100% { transform: translateY(0) scale(1); opacity: 1; }
    }
    @keyframes pulse-glow {
      0%, 100% { box-shadow: 0 0 20px rgba(255,200,0,0.6); }
      50% { box-shadow: 0 0 40px rgba(255,200,0,1); }
    }
    @keyframes shimmer {
      0% { background-position: -200% center; }
      100% { background-position: 200% center; }
    }
    @keyframes confettiFall {
      0% { transform: translateY(-10px) rotate(0deg); opacity: 1; }
      100% { transform: translateY(60px) rotate(360deg); opacity: 0; }
    }
    @keyframes bounce-in {
      0% { transform: scale(0.2) rotate(-180deg); opacity: 0; }
      70% { transform: scale(1.2); }
      100% { transform: scale(1) rotate(0deg); opacity: 1; }
    }
    .pop-in { animation: popIn 0.35s ease-out; }
    .ball-drop { animation: ballDrop 0.5s ease-out; }
    .marked-cell { animation: popIn 0.25s ease-out; }
    .draw-btn:not(:disabled):hover { animation: pulse-glow 1.2s infinite; }
    .shimmer-text {
      background: linear-gradient(90deg, #ffd700, #fff, #ffd700);
      background-size: 200% auto;
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: shimmer 2s linear infinite;
    }
    .history-ball { animation: bounce-in 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55); }
    .confetti-piece { animation: confettiFall 1s ease-out forwards; position: absolute; pointer-events: none; }

    @keyframes floatBlob {
      0%, 100% { transform: translateY(0px) translateX(0px); }
      50% { transform: translateY(-18px) translateX(8px); }
    }

    .bg-blob {
      position: absolute;
      border-radius: 999px;
      filter: blur(14px);
      opacity: 0.35;
      animation: floatBlob 8s ease-in-out infinite;
      pointer-events: none;
    }

    .glass-panel {
      background: rgba(255,255,255,0.10);
      border: 2px solid rgba(255,255,255,0.22);
      backdrop-filter: blur(14px);
    }

    .soft-panel {
      background: linear-gradient(165deg, rgba(255,255,255,0.16), rgba(255,255,255,0.08));
      border: 1px solid var(--frost-border);
      box-shadow: 0 14px 34px rgba(10, 12, 30, 0.36);
      backdrop-filter: blur(12px);
    }

    .title-chip {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 8px 14px;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,0.25);
      background: rgba(255,255,255,0.12);
      color: #fef3c7;
      font-weight: 700;
      font-size: 14px;
      letter-spacing: 0.6px;
      text-transform: uppercase;
    }

    .status-pill {
      display: inline-block;
      margin-top: 8px;
      padding: 10px 18px;
      border-radius: 999px;
      border: 1px solid rgba(255, 209, 102, 0.55);
      background: rgba(17, 24, 39, 0.55);
      box-shadow: 0 6px 18px rgba(0,0,0,0.35);
    }

    .main-orb {
      box-shadow: 0 20px 60px rgba(0,0,0,0.45), inset 0 4px 12px rgba(255,255,255,0.22);
    }

    .primary-btn {
      background: linear-gradient(135deg, var(--gold-1), var(--gold-2));
      border: 1px solid rgba(255,255,255,0.6);
    }

    .secondary-btn {
      background: rgba(255,255,255,0.14);
      border: 2px solid rgba(255,255,255,0.25);
    }

    .history-column {
      background: rgba(255,255,255,0.08);
      border: 2px solid rgba(255,255,255,0.22);
      border-radius: 18px;
      padding: 14px;
    }

    .history-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 8px;
    }

    .number-chip {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 40px;
      border-radius: 12px;
      font-weight: 800;
      border: 2px solid;
      transition: all 0.25s ease;
      user-select: none;
    }

    .chip-locked {
      background: rgba(20, 24, 34, 0.55);
      border-color: rgba(255,255,255,0.20);
      color: rgba(255,255,255,0.45);
      filter: grayscale(0.45);
    }

    .chip-unlocked {
      color: #ffffff;
      border-color: rgba(255,255,255,0.8);
      box-shadow: 0 0 0 1px rgba(255,255,255,0.25), 0 8px 16px rgba(0,0,0,0.26);
      transform: translateY(-1px);
    }

    .chip-lion {
      min-height: 46px;
      border-radius: 14px;
      font-size: 24px;
    }

    .history-tab {
      padding: 0.85rem 1.1rem;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,0.22);
      background: rgba(255,255,255,0.08);
      color: rgba(255,255,255,0.76);
      font-weight: 800;
      transition: all 0.2s ease;
    }

    .history-tab:hover {
      background: rgba(255,255,255,0.16);
      color: #ffffff;
    }

    .history-tab.is-active {
      background: linear-gradient(135deg, #ffd166, #ffb703);
      color: #111827;
      border-color: rgba(255,255,255,0.65);
      box-shadow: 0 10px 24px rgba(0,0,0,0.28);
    }

    .share-card {
      background: linear-gradient(165deg, rgba(255,255,255,0.14), rgba(255,255,255,0.08));
      border: 1px solid rgba(255,255,255,0.2);
      box-shadow: 0 18px 38px rgba(10, 12, 30, 0.32);
      backdrop-filter: blur(12px);
    }

    .share-link-input {
      background: rgba(0,0,0,0.28);
      border: 1px solid rgba(255,255,255,0.2);
      box-shadow: inset 0 2px 6px rgba(0,0,0,0.18);
    }

    .drawn-timeline {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
      align-items: stretch;
    }

    .timeline-chip {
      min-width: 88px;
      padding: 0.95rem 1rem;
      border-radius: 18px;
      border: 1px solid rgba(255,255,255,0.22);
      color: #fff;
      font-weight: 900;
      text-align: center;
      box-shadow: 0 12px 28px rgba(0,0,0,0.22);
      display: flex;
      flex-direction: column;
      gap: 0.15rem;
      align-items: center;
      justify-content: center;
    }

    .timeline-index {
      font-size: 0.72rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      opacity: 0.82;
    }

    .timeline-value {
      font-size: 1.4rem;
      line-height: 1;
    }

    .timeline-empty {
      width: 100%;
      border: 1px dashed rgba(255,255,255,0.28);
      border-radius: 18px;
      padding: 1.15rem 1rem;
      text-align: center;
      color: rgba(255,255,255,0.74);
      background: rgba(255,255,255,0.06);
    }

    #cardGrid { display: none; }
    #cardHeader { display: none; }
  </style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <style>body { box-sizing: border-box; }</style>
 </head>
 <body class="h-full overflow-auto" style="background: radial-gradient(circle at 15% 10%, #1b9aaa 0%, transparent 30%), radial-gradient(circle at 85% 90%, #ef476f 0%, transparent 28%), linear-gradient(145deg, #14213d, #1f1f47, #111827);">
  <div id="app" class="w-full min-h-full relative overflow-hidden">
   <div class="bg-blob" style="width:220px;height:220px;background:#ffd166;left:4%;top:10%;"></div>
   <div class="bg-blob" style="width:260px;height:260px;background:#06d6a0;right:8%;top:18%;animation-delay:1.4s;"></div>
   <div class="bg-blob" style="width:190px;height:190px;background:#ef476f;left:42%;bottom:6%;animation-delay:2.8s;"></div>
   <div class="max-w-5xl mx-auto px-4 py-8 md:py-10 relative z-10">
    <div class="text-center mb-8 md:mb-10">
     <div class="title-chip mb-4"><i data-lucide="party-popper" style="width:18px;height:18px;"></i> Bingo Night</div>
     <h1 id="gameTitle" class="text-6xl md:text-7xl font-black shimmer-text tracking-wider mb-3" style="letter-spacing: 2px;">¡BINGO!</h1>
     <p id="statusText" class="status-pill text-yellow-300 text-lg md:text-2xl font-bold">Pulsa SORTEAR para comenzar</p>
    </div>

    <div class="mb-8 mx-auto max-w-4xl">
     <div class="share-card rounded-3xl p-4 md:p-5 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
      <div class="text-left">
       <div class="text-white/65 text-xs md:text-sm font-black uppercase tracking-[0.24em]">Enlace compartible</div>
       <div class="text-white text-lg md:text-xl font-black">Sala <?php echo htmlspecialchars($roomId, ENT_QUOTES, 'UTF-8'); ?></div>
        <div id="roleLabel" class="text-white/70 text-sm mt-1">Todos los que entren aquí verán el historial al mismo tiempo.</div>
      </div>
      <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto md:min-w-[540px]">
       <input id="shareLink" type="text" readonly class="share-link-input flex-1 min-w-0 rounded-2xl px-4 py-3 text-white text-sm md:text-base outline-none" />
       <button id="copyShareBtn" type="button" class="secondary-btn rounded-2xl px-5 py-3 font-black text-white/95 whitespace-nowrap transition-all hover:bg-white/20 active:scale-95">
        Copiar enlace
       </button>
      </div>
     </div>
    </div>

    <div class="flex justify-center mb-8 md:mb-10">
     <div id="currentBall" class="main-orb w-44 h-44 md:w-52 md:h-52 rounded-full flex flex-col items-center justify-center text-white font-black border-8 border-white/30 shadow-2xl" style="background: radial-gradient(circle at 35% 35%, #555, #1a1a2e);">
      <span id="ballLetter" class="text-4xl opacity-70">—</span> <span id="ballNumber" class="text-7xl leading-none">?</span>
     </div>
    </div>

    <div id="gameControls" class="flex gap-4 justify-center mb-10 flex-wrap">
      <button id="drawBtn" onclick="drawNumber()" class="draw-btn primary-btn px-8 py-5 rounded-2xl font-black text-2xl text-gray-900 flex items-center gap-3 transition-all shadow-xl hover:shadow-2xl active:scale-95"> <i data-lucide="sparkles" style="width:32px;height:32px;"></i> <span>SORTEAR</span> </button> <button onclick="repeatLastNumber()" class="secondary-btn px-8 py-5 rounded-2xl font-black text-xl text-white/90 flex items-center gap-3 transition-all hover:bg-white/20 active:scale-95 shadow-lg"> <i data-lucide="repeat" style="width:28px;height:28px;"></i> <span>REPETIR</span> </button> <button onclick="resetGame()" class="secondary-btn px-8 py-5 rounded-2xl font-black text-xl text-white/90 flex items-center gap-3 transition-all hover:bg-white/20 active:scale-95 shadow-lg"> <i data-lucide="rotate-ccw" style="width:28px;height:28px;"></i> <span>NUEVO</span> </button>
    </div>

    <div id="lionModeWrap" class="flex justify-center mb-8">
     <label class="inline-flex items-center gap-3 rounded-2xl px-5 py-3 text-white font-bold soft-panel">
      <input id="lionFreeMode" type="checkbox" checked class="w-5 h-5 accent-yellow-400">
      Leoncito gratis (75 + leoncito)
     </label>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
     <div class="rounded-2xl p-6 text-center shadow-lg soft-panel" style="background:linear-gradient(135deg, rgba(255,200,0,0.20), rgba(255,150,0,0.12)); border:2px solid rgba(255,200,0,0.45);">
      <div class="text-5xl font-black text-yellow-300" id="drawnCount">0</div>
      <div class="text-lg text-white/70 mt-2 font-semibold">SORTEADOS</div>
     </div>
     <div class="rounded-2xl p-6 text-center shadow-lg soft-panel" style="background:linear-gradient(135deg, rgba(0,255,150,0.18), rgba(0,200,100,0.12)); border:2px solid rgba(0,255,150,0.45);">
      <div class="text-5xl font-black text-green-300" id="markedCount">0</div>
      <div class="text-lg text-white/70 mt-2 font-semibold">LEONCITO</div>
     </div>
     <div class="rounded-2xl p-6 text-center shadow-lg soft-panel" style="background:linear-gradient(135deg, rgba(82,183,136,0.18), rgba(46,139,87,0.12)); border:2px solid rgba(82,183,136,0.45);">
      <div class="text-5xl font-black text-purple-300" id="remainCount">76</div>
      <div class="text-lg text-white/70 mt-2 font-semibold">RESTANTES</div>
     </div>
    </div>

    <div class="rounded-3xl p-6 md:p-8 glass-panel" style="border:3px solid rgba(255,200,0,0.4); box-shadow: 0 20px 36px rgba(10,12,30,0.45);">
     <div class="flex flex-col items-center gap-4 mb-6">
      <h2 class="text-white text-3xl font-black flex items-center gap-3 justify-center"><i data-lucide="history" style="width:36px;height:36px;"></i> NÚMEROS DEL JUEGO</h2>
      <div class="flex flex-wrap items-center justify-center gap-3">
       <button id="tabBoardBtn" class="history-tab is-active" type="button" data-history-tab="board">Tablero</button>
       <button id="tabLiveBtn" class="history-tab" type="button" data-history-tab="live">Números que van saliendo</button>
      </div>
     </div>

     <div id="historyTabBoard" class="history-tab-panel">
      <div class="mb-5 flex flex-wrap items-center justify-center gap-3 text-sm font-semibold">
       <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-white/80" style="background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.25);">
        <span class="w-3 h-3 rounded-full" style="background:rgba(255,255,255,0.4);"></span> Bloqueado
       </span>
       <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-white/90" style="background:rgba(6,214,160,0.18); border:1px solid rgba(255,255,255,0.35);">
        <span class="w-3 h-3 rounded-full" style="background:#06d6a0;"></span> Desbloqueado
       </span>
      </div>
      <div id="lionHistory" class="mb-6 max-w-xs mx-auto"></div>
      <div class="grid grid-cols-1 md:grid-cols-5 gap-4 md:gap-5">
       <div class="history-column" style="border-color:#e63946; background:rgba(230,57,70,0.12);">
        <div class="text-white text-4xl font-black mb-4 text-center">B</div>
        <div id="col-B" class="history-grid"></div>
       </div>
       <div class="history-column" style="border-color:#f4a261; background:rgba(244,162,97,0.12);">
        <div class="text-white text-4xl font-black mb-4 text-center">I</div>
        <div id="col-I" class="history-grid"></div>
       </div>
       <div class="history-column" style="border-color:#2a9d8f; background:rgba(42,157,143,0.12);">
        <div class="text-white text-4xl font-black mb-4 text-center">N</div>
        <div id="col-N" class="history-grid"></div>
       </div>
       <div class="history-column" style="border-color:#264653; background:rgba(38,70,83,0.12);">
        <div class="text-white text-4xl font-black mb-4 text-center">G</div>
        <div id="col-G" class="history-grid"></div>
       </div>
       <div class="history-column" style="border-color:#7b2cbf; background:rgba(123,44,191,0.12);">
        <div class="text-white text-4xl font-black mb-4 text-center">O</div>
        <div id="col-O" class="history-grid"></div>
       </div>
      </div>
     </div>

     <div id="historyTabLive" class="history-tab-panel hidden">
      <div class="rounded-2xl p-5 mb-5 soft-panel" style="background:rgba(6,214,160,0.12); border:1px solid rgba(255,255,255,0.2);">
       <div class="text-white/70 text-sm font-semibold uppercase tracking-[0.25em] mb-2">Orden de salida</div>
       <div id="lastDrawnLabel" class="text-white text-2xl md:text-3xl font-black">Aún no hay números</div>
      </div>
      <div id="drawnTimeline" class="drawn-timeline"></div>
     </div>

    </div>

    <div class="mt-8 rounded-3xl p-6 glass-panel" style="box-shadow: 0 20px 36px rgba(10,12,30,0.45);">
     <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
       <h3 class="text-2xl font-black text-white">Narrador de voz</h3>
       <p class="text-white/70">Anuncia automáticamente cada bola sorteada</p>
      </div>
      <label class="inline-flex items-center gap-3 text-white font-bold">
       <input id="voiceEnabled" type="checkbox" checked class="w-5 h-5 accent-yellow-400">
       Activar voz
      </label>
     </div>
     <div class="grid md:grid-cols-3 gap-4 mt-5">
      <div>
       <label class="text-white/80 text-sm font-semibold">Voz</label>
       <select id="voiceSelect" class="w-full mt-2 rounded-xl px-3 py-2 text-white" style="background:rgba(0,0,0,0.35);border:1px solid rgba(255,255,255,0.3); box-shadow: inset 0 2px 6px rgba(0,0,0,0.25);"></select>
      </div>
      <div>
       <label class="text-white/80 text-sm font-semibold">Velocidad</label>
       <input id="voiceRate" type="range" min="0.7" max="1.4" step="0.1" value="1" class="w-full mt-3">
       <div id="voiceRateLabel" class="text-white/70 text-sm mt-1">1.0x</div>
      </div>
      <div class="flex items-end">
        <button id="testVoiceBtn" class="w-full rounded-xl px-4 py-2 font-black text-gray-900" style="background:linear-gradient(135deg, #06d6a0, #00b894); border:1px solid rgba(255,255,255,0.55);">Probar voz</button>
      </div>
     </div>
    </div>
   </div>
  </div>
  <script>
    const defaultConfig = <?php echo json_encode($defaultConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    const roomId = <?php echo json_encode($roomId, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    const hostKey = <?php echo json_encode($hostKey, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    const userIsHost = hostKey.length > 0;
    const apiUrl = 'bingo_api.php';
    const colColors = ['#e63946','#f4a261','#2a9d8f','#264653','#7b2cbf'];
    const colLetters = ['B','I','N','G','O'];
    const initialTab = (() => {
      const requestedTab = new URLSearchParams(window.location.search).get('tab');
      return ['board', 'live'].includes(requestedTab) ? requestedTab : 'board';
    })();
    let cardNumbers = [];
    let drawnNumbers = [];
    let markedCells = new Set();
    let pool = [];
    let availableVoices = [];
    let currentStateVersion = -1;
    let stateApplied = false;
    let stateSyncInFlight = false;
    let drawInFlight = false;

    function getShareLink() {
      const url = new URL(window.location.href);
      url.searchParams.set('room', roomId);
      url.searchParams.delete('host');
      url.searchParams.delete('action');
      return url.toString();
    }

    function applyRoleUi() {
      const controls = document.getElementById('gameControls');
      const lionModeWrap = document.getElementById('lionModeWrap');
      const roleLabel = document.getElementById('roleLabel');

      if (userIsHost) {
        controls.classList.remove('hidden');
        lionModeWrap.classList.remove('hidden');
        roleLabel.textContent = 'Eres anfitrión. Comparte el enlace para que los demás vean la partida en vivo.';
        return;
      }

      controls.classList.add('hidden');
      lionModeWrap.classList.add('hidden');
      roleLabel.textContent = 'Modo espectador: viendo los números en tiempo real.';
    }

    function setShareLink() {
      const input = document.getElementById('shareLink');
      if (!input) return;
      input.value = getShareLink();
    }

    async function copyShareLink() {
      const text = getShareLink();
      const button = document.getElementById('copyShareBtn');
      const input = document.getElementById('shareLink');

      const finish = (message) => {
        if (button) {
          const previous = button.textContent;
          button.textContent = message;
          window.setTimeout(() => {
            button.textContent = previous;
          }, 1600);
        }
      };

      try {
        if (navigator.clipboard?.writeText && window.isSecureContext) {
          await navigator.clipboard.writeText(text);
          finish('Copiado');
          return;
        }
      } catch (error) {
        // Continue with fallback copy for older browsers or blocked permissions.
      }

      try {
        const helper = document.createElement('textarea');
        helper.value = text;
        helper.setAttribute('readonly', 'readonly');
        helper.style.position = 'fixed';
        helper.style.opacity = '0';
        helper.style.pointerEvents = 'none';
        helper.style.top = '0';
        helper.style.left = '0';
        document.body.appendChild(helper);
        helper.focus();
        helper.select();
        helper.setSelectionRange(0, helper.value.length);
        const copied = document.execCommand('copy');
        document.body.removeChild(helper);

        if (copied) {
          finish('Copiado');
          return;
        }
      } catch (error) {
        // Fall through to manual copy mode.
      }

      if (input) {
        input.focus();
        input.removeAttribute('readonly');
        input.select();
        input.setSelectionRange(0, input.value.length);
        input.setAttribute('readonly', 'readonly');
      }

      finish('Copia manual: Ctrl+C');
    }

    async function requestRoomAction(action, payload = {}, method = 'POST') {
      const params = new URLSearchParams({ room: roomId, action, ...payload });
      if (hostKey) {
        params.set('host', hostKey);
      }
      const options = {
        method,
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
        }
      };

      if (method === 'GET') {
        params.set('_ts', String(Date.now()));
        const response = await fetch(`${apiUrl}?${params.toString()}`, {
          method: 'GET',
          cache: 'no-store',
          headers: {
            'Accept': 'application/json',
            'Cache-Control': 'no-cache'
          }
        });
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
      }

      options.body = params.toString();
      const response = await fetch(apiUrl, options);
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }
      return response.json();
    }

    function updateCurrentBallFromState() {
      const ball = document.getElementById('currentBall');
      const ballLetter = document.getElementById('ballLetter');
      const ballNumber = document.getElementById('ballNumber');

      if (!drawnNumbers.length) {
        ball.className = 'main-orb w-44 h-44 md:w-52 md:h-52 rounded-full flex flex-col items-center justify-center text-white font-black border-8 border-white/30 shadow-2xl';
        ball.style.background = 'radial-gradient(circle at 35% 35%, #555, #1a1a2e)';
        ball.style.borderColor = 'rgba(255,255,255,0.3)';
        ballLetter.textContent = '—';
        ballNumber.textContent = '?';
        return;
      }

      const lastValue = drawnNumbers[drawnNumbers.length - 1];
      ball.className = 'w-40 h-40 rounded-full flex flex-col items-center justify-center text-white font-black border-8 ball-drop shadow-2xl';

      if (lastValue === 'LION') {
        ball.style.background = 'radial-gradient(circle at 35% 35%, #ffd166, #f4a261)';
        ball.style.borderColor = '#ffd166';
        ballLetter.textContent = '🦁';
        ballNumber.textContent = '!';
        return;
      }

      const num = Number(lastValue);
      const col = Math.floor((num - 1) / 15);
      const letter = colLetters[col];
      const color = colColors[col];
      ball.style.background = `radial-gradient(circle at 35% 35%, ${color}dd, ${color}66)`;
      ball.style.borderColor = `${color}`;
      ballLetter.textContent = letter;
      ballNumber.textContent = num;
    }

    function applyState(state, options = {}) {
      const shouldAnnounce = options.announce === true;
      const nextVersion = Number(state?.version ?? 0);
      if (stateApplied && nextVersion <= currentStateVersion) {
        return;
      }

      currentStateVersion = nextVersion;
      stateApplied = true;
      drawnNumbers = Array.isArray(state?.drawnNumbers) ? [...state.drawnNumbers] : [];

      const lionToggle = document.getElementById('lionFreeMode');
      if (lionToggle && typeof state?.lionFreeMode === 'boolean') {
        lionToggle.checked = state.lionFreeMode;
      }

      renderHistoryBoard();
      drawnNumbers.forEach((value) => unlockHistoryItem(value));
      renderDrawnTimeline();
      updateCurrentBallFromState();
      updateStats();

      const statusText = document.getElementById('statusText');
      statusText.textContent = state?.statusText || 'Pulsa SORTEAR para comenzar';

      const drawBtn = document.getElementById('drawBtn');
      drawBtn.disabled = drawnNumbers.length >= 76 || state?.statusText === '¡Se acabaron los números!';
      drawBtn.style.opacity = drawBtn.disabled ? '0.4' : '1';

      if (shouldAnnounce) {
        const lastValue = drawnNumbers[drawnNumbers.length - 1];
        if (lastValue === 'LION') {
          speakText('Leoncito');
        } else if (typeof lastValue === 'number' || /^[0-9]+$/.test(String(lastValue))) {
          const num = Number(lastValue);
          const col = Math.floor((num - 1) / 15);
          speakBall(colLetters[col], num);
        }
      }
    }

    async function syncRoomState() {
      if (stateSyncInFlight || drawInFlight) {
        return;
      }

      stateSyncInFlight = true;
      try {
        const data = await requestRoomAction('state', {}, 'GET');
        if (data && data.ok && data.state) {
          applyState(data.state, { announce: false });
        }
      } catch (error) {
        console.error('No se pudo sincronizar la sala', error);
        if (!drawnNumbers.length) {
          document.getElementById('statusText').textContent = 'Sin conexión con la sala. Reintentando...';
        }
      } finally {
        stateSyncInFlight = false;
      }
    }

    async function drawNumber() {
      if (!userIsHost) return;
      if (drawInFlight) return;

      drawInFlight = true;
      const drawBtn = document.getElementById('drawBtn');
      drawBtn.disabled = true;
      let drawSucceeded = false;

      try {
        const data = await requestRoomAction('draw');
        if (data && data.ok && data.state) {
          drawSucceeded = true;
          applyState(data.state, { announce: true });
        }
      } catch (error) {
        document.getElementById('statusText').textContent = 'No se pudo sortear el número';
        console.error(error);
      } finally {
        drawInFlight = false;
        if (!drawSucceeded) {
          drawBtn.disabled = false;
          drawBtn.style.opacity = '1';
        } else if (!drawBtn.disabled) {
          document.getElementById('drawBtn').style.opacity = '1';
        }
      }
    }

    async function resetGame() {
      if (!userIsHost) return;
      try {
        const data = await requestRoomAction('reset', { lionFreeMode: isLionFreeMode() ? '1' : '0' });
        if (data && data.ok && data.state) {
          applyState(data.state, { announce: false });
        }
      } catch (error) {
        console.error('No se pudo reiniciar la sala', error);
      }
    }

    async function updateLionMode() {
      if (!userIsHost) return;
      try {
        const data = await requestRoomAction('set_mode', { lionFreeMode: isLionFreeMode() ? '1' : '0' });
        if (data && data.ok && data.state) {
          applyState(data.state, { announce: false });
        }
      } catch (error) {
        console.error('No se pudo actualizar el modo Leoncito', error);
      }
    }

    function formatDrawValue(value) {
      if (value === 'LION') return '🦁 Leoncito';
      const num = Number(value);
      const col = Math.floor((num - 1) / 15);
      return `${colLetters[col]}-${num}`;
    }

    function getDrawLabel(value) {
      return value === 'LION' ? 'Leoncito' : formatDrawValue(value);
    }

    function renderHistoryBoard() {
      const lionContainer = document.getElementById('lionHistory');
      lionContainer.innerHTML = '';

      const lionChip = document.createElement('div');
      lionChip.id = 'hist-LION';
      lionChip.className = 'number-chip chip-lion chip-locked';
      lionChip.style.borderColor = 'rgba(255,209,102,0.55)';
      lionChip.textContent = '🦁 Leoncito';
      lionContainer.appendChild(lionChip);

      for (let c = 0; c < 5; c++) {
        const letter = colLetters[c];
        const container = document.getElementById(`col-${letter}`);
        container.innerHTML = '';

        for (let n = c * 15 + 1; n <= c * 15 + 15; n++) {
          const chip = document.createElement('div');
          chip.id = `hist-${n}`;
          chip.className = 'number-chip chip-locked';
          chip.textContent = String(n);
          chip.style.borderColor = `${colColors[c]}66`;
          container.appendChild(chip);
        }
      }
    }

    function unlockHistoryItem(value) {
      const id = value === 'LION' ? 'hist-LION' : `hist-${value}`;
      const chip = document.getElementById(id);
      if (!chip) return;

      chip.classList.remove('chip-locked');
      chip.classList.add('chip-unlocked', 'history-ball');

      if (value === 'LION') {
        chip.style.background = 'linear-gradient(135deg, #ffd166, #f4a261)';
        chip.style.color = '#1f2937';
        return;
      }

      const num = Number(value);
      const col = Math.floor((num - 1) / 15);
      chip.style.background = `linear-gradient(135deg, ${colColors[col]}, ${colColors[col]}cc)`;
    }

    function setHistoryTab(tabName) {
      const boardPanel = document.getElementById('historyTabBoard');
      const livePanel = document.getElementById('historyTabLive');
      const boardBtn = document.getElementById('tabBoardBtn');
      const liveBtn = document.getElementById('tabLiveBtn');
      const isLive = tabName === 'live';

      boardPanel.classList.toggle('hidden', isLive);
      livePanel.classList.toggle('hidden', !isLive);
      boardBtn.classList.toggle('is-active', !isLive);
      liveBtn.classList.toggle('is-active', isLive);
    }

    function renderDrawnTimeline() {
      const container = document.getElementById('drawnTimeline');
      const lastLabel = document.getElementById('lastDrawnLabel');
      container.innerHTML = '';

      if (!drawnNumbers.length) {
        lastLabel.textContent = 'Aún no hay números';
        const empty = document.createElement('div');
        empty.className = 'timeline-empty';
        empty.textContent = 'Aquí aparecerán los números en el mismo orden en que salieron.';
        container.appendChild(empty);
        return;
      }

      lastLabel.textContent = getDrawLabel(drawnNumbers[drawnNumbers.length - 1]);

      drawnNumbers.forEach((value, index) => {
        const chip = document.createElement('div');
        chip.className = 'timeline-chip history-ball';
        const label = formatDrawValue(value);
        if (value === 'LION') {
          chip.style.background = 'linear-gradient(135deg, #ffd166, #f4a261)';
          chip.style.color = '#1f2937';
        } else {
          const num = Number(value);
          const col = Math.floor((num - 1) / 15);
          chip.style.background = `linear-gradient(135deg, ${colColors[col]}, ${colColors[col]}cc)`;
        }
        chip.innerHTML = `<span class="timeline-index">#${index + 1}</span><span class="timeline-value">${label}</span>`;
        container.appendChild(chip);
      });
    }

    function repeatLastNumber() {
      if (!userIsHost) return;
      if (!drawnNumbers.length) {
        document.getElementById('statusText').textContent = 'Aun no hay numero para repetir';
        speakText('Aun no hay numero para repetir');
        return;
      }

      const last = drawnNumbers[drawnNumbers.length - 1];
      if (last === 'LION') {
        document.getElementById('statusText').textContent = 'Repite: LEONCITO';
        speakText('Leoncito');
        return;
      }

      const col = Math.floor((last - 1) / 15);
      const letter = colLetters[col];
      document.getElementById('statusText').textContent = `Repite: ${letter}-${last}`;
      speakBall(letter, last);
    }

    function isLionFreeMode() {
      const toggle = document.getElementById('lionFreeMode');
      return !!(toggle && toggle.checked);
    }

    function getSelectedVoice() {
      const idx = Number(document.getElementById('voiceSelect').value);
      if (Number.isNaN(idx) || idx < 0 || idx >= availableVoices.length) return null;
      return availableVoices[idx];
    }

    function speakText(text) {
      const enabled = document.getElementById('voiceEnabled');
      if (!enabled || !enabled.checked || !('speechSynthesis' in window)) return;

      const utter = new SpeechSynthesisUtterance(text);
      const selectedVoice = getSelectedVoice();
      if (selectedVoice) utter.voice = selectedVoice;

      const rate = Number(document.getElementById('voiceRate').value || 1);
      utter.rate = rate;
      utter.pitch = 1;
      utter.volume = 1;
      utter.lang = selectedVoice?.lang || 'es-ES';

      window.speechSynthesis.cancel();
      window.speechSynthesis.speak(utter);
    }

    function speakBall(letter, num) {
      const enabled = document.getElementById('voiceEnabled');
      if (!enabled || !enabled.checked || !('speechSynthesis' in window)) return;

      const selectedVoice = getSelectedVoice();
      const baseRate = Number(document.getElementById('voiceRate').value || 1);
      const letterNames = {
        B: 'be',
        I: 'i',
        N: 'ene',
        G: 'ge',
        O: 'o'
      };
      const spokenLetter = letterNames[letter] || String(letter).toLowerCase();

      const letterUtter = new SpeechSynthesisUtterance(`Letra ${spokenLetter}`);
      letterUtter.rate = Math.max(0.6, baseRate * 0.65);
      letterUtter.pitch = 1;
      letterUtter.volume = 1;
      letterUtter.lang = selectedVoice?.lang || 'es-ES';
      if (selectedVoice) letterUtter.voice = selectedVoice;

      const numberUtter = new SpeechSynthesisUtterance(`Numero ${num}`);
      numberUtter.rate = Math.max(0.7, baseRate * 0.9);
      numberUtter.pitch = 1;
      numberUtter.volume = 1;
      numberUtter.lang = selectedVoice?.lang || 'es-ES';
      if (selectedVoice) numberUtter.voice = selectedVoice;

      letterUtter.onend = () => {
        window.speechSynthesis.speak(numberUtter);
      };

      window.speechSynthesis.cancel();
      window.speechSynthesis.speak(letterUtter);
    }

    function loadVoices() {
      if (!('speechSynthesis' in window)) return;

      availableVoices = window.speechSynthesis.getVoices();
      const select = document.getElementById('voiceSelect');
      const previous = select.value;
      select.innerHTML = '';

      if (!availableVoices.length) {
        const opt = document.createElement('option');
        opt.textContent = 'Voz no disponible';
        opt.value = '-1';
        select.appendChild(opt);
        return;
      }

      availableVoices.forEach((voice, index) => {
        const opt = document.createElement('option');
        opt.value = String(index);
        opt.textContent = `${voice.name} (${voice.lang})`;
        if (voice.lang.startsWith('es')) opt.dataset.recommended = '1';
        select.appendChild(opt);
      });

      const preferredSpanish = availableVoices.findIndex(v => v.lang.toLowerCase().startsWith('es'));
      if (previous && availableVoices[Number(previous)]) {
        select.value = previous;
      } else if (preferredSpanish >= 0) {
        select.value = String(preferredSpanish);
      } else {
        select.value = '0';
      }
    }

    function initVoiceControls() {
      const rate = document.getElementById('voiceRate');
      const rateLabel = document.getElementById('voiceRateLabel');
      const testBtn = document.getElementById('testVoiceBtn');

      if (!('speechSynthesis' in window)) {
        document.getElementById('voiceEnabled').checked = false;
        document.getElementById('voiceEnabled').disabled = true;
        document.getElementById('voiceSelect').innerHTML = '<option>Este navegador no soporta voz</option>';
        rate.disabled = true;
        testBtn.disabled = true;
        return;
      }

      loadVoices();
      window.speechSynthesis.onvoiceschanged = loadVoices;

      rate.addEventListener('input', () => {
        rateLabel.textContent = `${Number(rate.value).toFixed(1)}x`;
      });

      testBtn.addEventListener('click', () => {
        speakText('Prueba de voz lista para cantar bingo.');
      });
    }

    function updateStats() {
      const lionDrawn = drawnNumbers.includes('LION');
      const numericDrawn = drawnNumbers.filter(v => typeof v === 'number').length;
      const totalRemaining = isLionFreeMode() ? (75 - numericDrawn) : (76 - drawnNumbers.length);

      document.getElementById('drawnCount').textContent = drawnNumbers.length;
      document.getElementById('markedCount').textContent = lionDrawn ? '1' : '0';
      document.getElementById('remainCount').textContent = totalRemaining;
    }

    function initGameOptions() {
      const lionToggle = document.getElementById('lionFreeMode');
      lionToggle.addEventListener('change', () => {
        updateLionMode();
      });

      const copyShareBtn = document.getElementById('copyShareBtn');
      copyShareBtn.addEventListener('click', copyShareLink);

      document.querySelectorAll('[data-history-tab]').forEach((button) => {
        button.addEventListener('click', () => {
          setHistoryTab(button.dataset.historyTab);
        });
      });
    }

    function applyThemeConfig(config) {
      const title = config.game_title || defaultConfig.game_title;
      const font = config.font_family || defaultConfig.font_family;
      const size = config.font_size || defaultConfig.font_size;
      document.getElementById('gameTitle').textContent = title;
      document.querySelectorAll('*').forEach(el => {
        el.style.fontFamily = `${font}, Fredoka, sans-serif`;
      });
      document.getElementById('gameTitle').style.fontSize = `${size * 4}px`;
    }

    function initElementSdkIfAvailable() {
      if (!window.elementSdk || typeof window.elementSdk.init !== 'function') {
        applyThemeConfig(defaultConfig);
        return;
      }

      window.elementSdk.init({
        defaultConfig,
        onConfigChange: async (config) => {
          applyThemeConfig(config);
        },
        mapToCapabilities: (config) => ({
          recolorables: [
            { get: () => config.primary_color || defaultConfig.primary_color, set: v => { config.primary_color = v; window.elementSdk.setConfig({primary_color: v}); }}
          ],
          borderables: [],
          fontEditable: { get: () => config.font_family || defaultConfig.font_family, set: v => { config.font_family = v; window.elementSdk.setConfig({font_family: v}); }},
          fontSizeable: { get: () => config.font_size || defaultConfig.font_size, set: v => { config.font_size = v; window.elementSdk.setConfig({font_size: v}); }}
        }),
        mapToEditPanelValues: (config) => new Map([
          ['game_title', config.game_title || defaultConfig.game_title]
        ])
      });
    }

    initElementSdkIfAvailable();
    initGameOptions();
    initVoiceControls();
    applyRoleUi();
    renderHistoryBoard();
    renderDrawnTimeline();
    updateCurrentBallFromState();
    updateStats();
    setShareLink();
    setHistoryTab(initialTab);
    syncRoomState();
    window.setInterval(syncRoomState, 1200);
    lucide.createIcons();
  </script>
 </body>
</html>
