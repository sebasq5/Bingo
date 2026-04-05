<?php
$pageTitle = 'Carteleras Bingo';
$homeUrl = 'index.php';
$gameUrl = 'bingo.php';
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
    * { box-sizing: border-box; font-family: 'Fredoka', sans-serif; }
    html, body { min-height: 100%; }
    body {
      margin: 0;
      line-height: 1.5;
      color: #f8fafc;
      background:
        radial-gradient(circle at 14% 18%, rgba(6,214,160,0.28), transparent 26%),
        radial-gradient(circle at 84% 12%, rgba(255,209,102,0.22), transparent 22%),
        radial-gradient(circle at 84% 86%, rgba(239,71,111,0.24), transparent 22%),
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

    @keyframes shine {
      0% { background-position: 0% center; }
      100% { background-position: 240% center; }
    }

    .glass {
      background: rgba(255,255,255,0.10);
      border: 1px solid rgba(255,255,255,0.18);
      backdrop-filter: blur(14px);
      box-shadow: 0 18px 40px rgba(0,0,0,0.28);
    }

    .card-shell {
      background: linear-gradient(165deg, rgba(255,255,255,0.16), rgba(255,255,255,0.08));
      border: 2px solid rgba(255,255,255,0.18);
      box-shadow: 0 18px 34px rgba(10, 12, 30, 0.3);
      backdrop-filter: blur(12px);
      width: 100%;
    }

    .bingo-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 8px;
    }

    .bingo-cell {
      aspect-ratio: 1 / 1;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 16px;
      border: 2px solid rgba(255,255,255,0.18);
      background: rgba(255,255,255,0.94);
      color: #0f172a;
      font-weight: 900;
      box-shadow: inset 0 1px 0 rgba(255,255,255,0.75);
      user-select: none;
      font-size: clamp(0.95rem, 2.1vw, 1.08rem);
    }

    .bingo-cell.header {
      background: linear-gradient(135deg, #0f172a, #1f3c88);
      color: #ffffff;
      border-color: rgba(255,255,255,0.24);
      letter-spacing: 0.22em;
      font-size: clamp(0.78rem, 1.8vw, 0.95rem);
    }

    .bingo-cell.free {
      background: linear-gradient(135deg, #ffd166, #f4a261);
      color: #1f2937;
      text-transform: uppercase;
      font-size: 0.8rem;
      line-height: 1.1;
      text-align: center;
      padding: 0.5rem;
    }

    .free-icon {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 0.1rem;
      font-size: 1.55rem;
      line-height: 1;
    }

    .free-icon span {
      display: block;
      font-size: 0.7rem;
      font-weight: 900;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .quantity-input {
      background: rgba(0,0,0,0.26);
      border: 1px solid rgba(255,255,255,0.22);
      color: #fff;
      box-shadow: inset 0 2px 8px rgba(0,0,0,0.18);
    }

    .cards-layout {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 340px));
      justify-content: center;
      align-items: start;
      gap: 1rem;
    }

    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 340px));
      justify-content: center;
      align-items: start;
      gap: 1rem;
      width: 100%;
    }

    .cta-primary {
      background: linear-gradient(135deg, #ffd166, #ffb703);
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

    .gallery-note {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.65rem 1rem;
      border-radius: 999px;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.16);
      color: rgba(255,255,255,0.84);
      font-weight: 800;
      font-size: 0.82rem;
    }

    .cards-summary {
      display: inline-flex;
      align-items: center;
      gap: 0.55rem;
      padding: 0.6rem 0.95rem;
      border-radius: 999px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.14);
      color: rgba(255,255,255,0.86);
      font-weight: 800;
      font-size: 0.82rem;
    }

    @media (min-width: 768px) {
      .card-shell {
        width: min(100%, 340px);
        margin-inline: auto;
      }
    }
  </style>
</head>
<body class="relative overflow-x-hidden">
  <div class="blob" style="width:260px;height:260px;background:#ffd166;left:4%;top:12%;"></div>
  <div class="blob" style="width:220px;height:220px;background:#06d6a0;right:6%;top:10%;animation-delay:1.5s;"></div>
  <div class="blob" style="width:180px;height:180px;background:#ef476f;left:48%;bottom:8%;animation-delay:3s;"></div>

  <main class="relative z-10 max-w-7xl mx-auto px-4 py-8 md:py-12">
    <section class="glass rounded-[2rem] p-6 md:p-8 mb-6 md:mb-8">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div>
          <span class="badge mb-4"><i data-lucide="printer" style="width:16px;height:16px;"></i> Carteleras imprimibles</span>
          <h1 class="text-5xl md:text-7xl font-black tracking-tight leading-none mb-4" style="background:linear-gradient(90deg, #fff7cc, #ffd166, #ffffff, #ffd166, #fff7cc);background-size:240% auto;background-clip:text;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:shine 3s linear infinite;">Tablas de bingo</h1>
          <p class="text-lg md:text-2xl text-white/82 max-w-3xl">
            Genera cuántas carteleras necesites, vuelve a crearlas con otro orden y luego imprime todo para repartirlas.
          </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
          <a href="<?php echo htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8'); ?>" class="cta-secondary inline-flex items-center justify-center gap-3 rounded-2xl px-6 py-4 text-lg font-black transition-transform hover:scale-[1.02] active:scale-95">
            <i data-lucide="house" style="width:22px;height:22px;"></i>
            Inicio
          </a>
          <a href="<?php echo htmlspecialchars($gameUrl, ENT_QUOTES, 'UTF-8'); ?>" class="cta-primary inline-flex items-center justify-center gap-3 rounded-2xl px-6 py-4 text-lg font-black transition-transform hover:scale-[1.02] active:scale-95">
            <i data-lucide="gamepad-2" style="width:22px;height:22px;"></i>
            Abrir bingo
          </a>
        </div>
      </div>
    </section>

    <section class="glass rounded-[2rem] p-6 md:p-8 mb-6 md:mb-8">
      <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-4 no-print">
        <div>
          <div class="text-white/70 text-sm font-black uppercase tracking-[0.24em] mb-2">Generador</div>
          <h2 class="text-2xl md:text-3xl font-black text-white">Crea varias tablas de una vez</h2>
          <div class="mt-3 gallery-note">
            <i data-lucide="layout-grid" style="width:16px;height:16px;"></i>
            Cada cartelera sale distinta y se ve en una galería en pantalla.
          </div>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
          <div class="cards-summary">
            <i data-lucide="layers-3" style="width:16px;height:16px;"></i>
            <span id="cardsCountLabel">0 carteleras</span>
          </div>
          <label class="text-white/80 text-sm font-bold flex items-center gap-3">
            <span>Cantidad</span>
            <input id="cardQuantityInput" type="number" min="1" max="24" value="4" class="quantity-input w-24 rounded-2xl px-4 py-3 text-center text-lg font-black outline-none">
          </label>
          <button id="generateCardsBtn" type="button" class="cta-secondary rounded-2xl px-5 py-3 font-black text-white/95 transition-all hover:bg-white/20 active:scale-95">Generar carteleras</button>
          <button id="regenerateCardsBtn" type="button" class="cta-secondary rounded-2xl px-5 py-3 font-black text-white/95 transition-all hover:bg-white/20 active:scale-95">Generar otra vez</button>
          <button id="printCardsBtn" type="button" class="cta-primary rounded-2xl px-5 py-3 font-black text-gray-900 transition-all hover:shadow-xl active:scale-95">Imprimir todas</button>
        </div>
      </div>
    </section>

    <section id="printArea">
      <div id="cardsMount" class="cards-grid"></div>
    </section>
  </main>

  <script>
    const roomLabel = 'LEON BINGO';
    const printableCardColumns = [
      { letter: 'B', min: 1, max: 15 },
      { letter: 'I', min: 16, max: 30 },
      { letter: 'N', min: 31, max: 45 },
      { letter: 'G', min: 46, max: 60 },
      { letter: 'O', min: 61, max: 75 },
    ];

    let printableCards = [];
    let printableCardCount = 4;

    function shuffleList(values) {
      const output = [...values];
      for (let index = output.length - 1; index > 0; index--) {
        const randomIndex = Math.floor(Math.random() * (index + 1));
        [output[index], output[randomIndex]] = [output[randomIndex], output[index]];
      }
      return output;
    }

    function buildPrintableCard() {
      const columns = printableCardColumns.map((column, columnIndex) => {
        const values = [];
        for (let number = column.min; number <= column.max; number++) {
          values.push(number);
        }
        const neededCount = columnIndex === 2 ? 4 : 5;
        return shuffleList(values).slice(0, neededCount);
      });

      const card = [];
      for (let rowIndex = 0; rowIndex < 5; rowIndex++) {
        const row = [];
        for (let columnIndex = 0; columnIndex < 5; columnIndex++) {
          if (rowIndex === 2 && columnIndex === 2) {
            row.push({ type: 'free', value: 'LEONCITO' });
            continue;
          }

          const values = columns[columnIndex];
          const valueIndex = columnIndex === 2 && rowIndex > 1 ? rowIndex - 1 : rowIndex;
          row.push({ type: 'number', value: values[valueIndex] });
        }
        card.push(row);
      }

      return card;
    }

    function buildPrintableCards(count = printableCardCount) {
      const safeCount = Math.max(1, Math.min(24, Number(count) || 1));
      printableCardCount = safeCount;
      printableCards = Array.from({ length: safeCount }, () => buildPrintableCard());
    }

    function renderPrintableCards() {
      const mount = document.getElementById('cardsMount');
      mount.innerHTML = '';
      const cardsCountLabel = document.getElementById('cardsCountLabel');
      if (cardsCountLabel) {
        cardsCountLabel.textContent = `${printableCards.length} cartelera${printableCards.length === 1 ? '' : 's'}`;
      }

      printableCards.forEach((card, cardIndex) => {
        const sheet = document.createElement('article');
        sheet.className = 'card-shell rounded-3xl p-4 md:p-5';

        const headerWrap = document.createElement('div');
        headerWrap.className = 'flex items-center justify-between gap-3 mb-4';
        headerWrap.innerHTML = `
          <div>
            <div class="text-white/65 text-[10px] md:text-xs font-black uppercase tracking-[0.28em]">${roomLabel}</div>
            <div class="text-white text-lg md:text-xl font-black leading-tight">Cartelera ${cardIndex + 1}</div>
          </div>
          <div class="text-white/55 text-[10px] md:text-xs font-bold uppercase tracking-[0.22em] text-right">Tabla lista</div>
        `;

        const grid = document.createElement('div');
        grid.className = 'bingo-grid';

        printableCardColumns.forEach((column) => {
          const header = document.createElement('div');
          header.className = 'bingo-cell header';
          header.textContent = column.letter;
          grid.appendChild(header);
        });

        card.forEach((row) => {
          row.forEach((cell) => {
            const node = document.createElement('div');
            node.className = cell.type === 'free' ? 'bingo-cell free' : 'bingo-cell';
            if (cell.type === 'free') {
              node.innerHTML = '<div class="free-icon">🦁<span>Free</span></div>';
            } else {
              node.textContent = cell.value;
            }
            grid.appendChild(node);
          });
        });

        sheet.appendChild(headerWrap);
        sheet.appendChild(grid);
        mount.appendChild(sheet);
      });
    }

    function buildPrintableDocumentHtml() {
      const styles = `
        <style>
          * { box-sizing: border-box; font-family: 'Fredoka', sans-serif; }
          body { margin: 0; padding: 18px; background: #f8fafc; color: #0f172a; }
          .print-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            align-items: start;
          }
          .card-shell {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 22px;
            padding: 14px;
            box-shadow: none;
            break-inside: avoid;
          }
          .header {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            align-items: center;
          }
          .brand {
            color: #64748b;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 0.25em;
            text-transform: uppercase;
          }
          .title {
            color: #0f172a;
            font-size: 20px;
            line-height: 1.1;
            font-weight: 900;
            margin-top: 4px;
          }
          .meta {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-align: right;
            text-transform: uppercase;
            letter-spacing: 0.14em;
          }
          .grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
          }
          .cell {
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            border: 2px solid #dbe4f0;
            background: #f8fafc;
            color: #0f172a;
            font-weight: 900;
            font-size: 20px;
          }
          .cell.header {
            background: #1e293b;
            color: #fff;
            border-color: #1e293b;
            font-size: 14px;
            letter-spacing: 0.22em;
          }
          .cell.free {
            background: linear-gradient(135deg, #ffd166, #f4a261);
            color: #1f2937;
            font-size: 12px;
          }
          .free-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            line-height: 1;
            font-size: 20px;
          }
          .free-icon span {
            font-size: 10px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            font-weight: 900;
          }
          @page { size: auto; margin: 12mm; }
          @media print {
            body { padding: 0; background: #fff; }
            .print-grid { gap: 10mm; }
          }
        </style>
      `;

      const cardsMarkup = printableCards.map((card, cardIndex) => {
        const cellsHtml = [
          ...printableCardColumns.map((column) => `<div class="cell header">${column.letter}</div>`),
          ...card.flatMap((row) => row.map((cell) => {
            if (cell.type === 'free') {
              return '<div class="cell free"><div class="free-icon">🦁<span>Free</span></div></div>';
            }
            return `<div class="cell">${cell.value}</div>`;
          })),
        ].join('');

        return `
          <article class="card-shell">
            <div class="header">
              <div>
                <div class="brand">${roomLabel}</div>
                <div class="title">Cartelera ${cardIndex + 1}</div>
              </div>
              <div class="meta">Tabla lista<br>para jugar</div>
            </div>
            <div class="grid">${cellsHtml}</div>
          </article>
        `;
      }).join('');

      return `<!doctype html>
      <html lang="es">
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carteleras para imprimir</title>
        ${styles}
      </head>
      <body>
        <div class="print-grid">${cardsMarkup}</div>
      </body>
      </html>`;
    }

    function printPrintableCards() {
      if (!printableCards.length) {
        refreshPrintableCards(printableCardCount);
      }

      const printWindow = window.open('', '_blank', 'noopener,noreferrer,width=1200,height=900');
      if (!printWindow) {
        alert('El navegador bloqueó la impresión. Permite ventanas emergentes e intenta otra vez.');
        return;
      }

      printWindow.document.open();
      printWindow.document.write(buildPrintableDocumentHtml());
      printWindow.document.close();
      printWindow.focus();

      const runPrint = () => {
        try {
          printWindow.print();
        } catch (error) {
          console.error(error);
        }
      };

      if (printWindow.document.readyState === 'complete') {
        window.setTimeout(runPrint, 250);
      } else {
        printWindow.addEventListener('load', () => window.setTimeout(runPrint, 250), { once: true });
      }
    }

    function refreshPrintableCards(count = printableCardCount) {
      buildPrintableCards(count);
      renderPrintableCards();
    }

    function initControls() {
      const quantityInput = document.getElementById('cardQuantityInput');
      const generateBtn = document.getElementById('generateCardsBtn');
      const regenerateBtn = document.getElementById('regenerateCardsBtn');
      const printBtn = document.getElementById('printCardsBtn');

      const syncQuantity = () => {
        const count = Math.max(1, Math.min(24, Number(quantityInput.value) || 1));
        quantityInput.value = String(count);
        return count;
      };

      generateBtn.addEventListener('click', () => {
        refreshPrintableCards(syncQuantity());
      });

      regenerateBtn.addEventListener('click', () => {
        refreshPrintableCards(syncQuantity());
      });

      printBtn.addEventListener('click', () => {
        printPrintableCards();
      });

      quantityInput.addEventListener('change', () => {
        syncQuantity();
      });
    }

    refreshPrintableCards();
    initControls();
    lucide.createIcons();
  </script>
</body>
</html>
