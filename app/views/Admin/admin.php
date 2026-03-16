<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <a href="<?= BASE_URL?>reports" class="btn btn-warning"><i class="fas fa-arrow-left me-1"></i> Back</a>

        </div>
        <div class="card-body">
		<div class="row">
    		<div class="col-md-12">
    		    <?= Flash::renderFromSession()?>
   		 </div>
		</div>
		<div class="row">
			<div class="col-xl-12">
     <header>
      <h1>🐍 Snake</h1>
      <div class="scores">
        <div><span>Skor:</span> <strong id="score">0</strong></div>
        <div class="badge">High Score: <strong id="hiscore">0</strong></div>
      </div>
    </header>

<div class="panel">
      <!-- Ukuran kanvas 400x400 dengan grid 20x20 (tile 20px) -->
      <canvas id="game" width="300" height="300" aria-label="Snake game"></canvas>

      <div class="controls">
        <button id="btnStart">Mulai / Restart</button>
        <button id="btnPause">Pause</button>
      </div>

      <!-- D-pad sederhana untuk ponsel -->
      <div class="dpad">
        <button id="btnUp">⬆️</button>
        <div class="empty"></div>
        <button id="btnRight">➡️</button>
        <button id="btnLeft">⬅️</button>
        <div class="empty"></div>
        <button id="btnDown">⬇️</button>
      </div>
    </div>

    <p class="footer">Kontrol: Panah atau WASD • Hindari dinding & tubuh sendiri • Makan makanan merah.</p>
  </div>


			</div>
			
		</div>
 	</div>
    </div>
</div>


<script>
    // ====== Konfigurasi dasar ======
    const canvas = document.getElementById('game');
    const ctx = canvas.getContext('2d');

    const TILE = 20;            // ukuran satu kotak (px)
    const GRID = canvas.width / TILE; // jumlah kotak per baris/kolom (20x20)

    // Warna
    const COLORS = {
      bg: '#0b1224',
      grid: '#13223d',
      head: '#38bdf8',
      body: '#22c55e',
      body2: '#16a34a',
      food: '#ef4444',
      text: '#e5e7eb',
      shadow: 'rgba(0,0,0,0.25)'
    };

    // Status permainan
    let snake = [];
    let dir = { x: 1, y: 0 };       // arah gerak (awal ke kanan)
    let nextDir = { x: 1, y: 0 };   // buffer untuk mencegah reverse instan
    let food = { x: 12, y: 10 };
    let score = 0;
    let hiScore = Number(localStorage.getItem('snake_hiscore') || 0);
    let running = false;
    let gameOver = false;
    let speed = 8; // langkah per detik (akan naik sedikit sesuai skor)
    let lastTs = 0;

    // UI elemen
    const elScore = document.getElementById('score');
    const elHi = document.getElementById('hiscore');
    const btnStart = document.getElementById('btnStart');
    const btnPause = document.getElementById('btnPause');

    elHi.textContent = hiScore;

    // ====== Inisialisasi ulang permainan ======
    function initGame() {
      snake = [
        { x: 10, y: 10 }, // kepala
        { x: 9, y: 10 },
        { x: 8, y: 10 }
      ];
      dir = { x: 1, y: 0 };
      nextDir = { x: 1, y: 0 };
      score = 0;
      speed = 8;
      gameOver = false;
      running = true;
      elScore.textContent = score;
      spawnFood();
      draw(); // render awal
      requestAnimationFrame(loop);
    }

    // ====== Loop permainan berbasis waktu ======
    function loop(ts) {
      if (!running) return;
      const interval = 1000 / speed;
      if (ts - lastTs >= interval) {
        update();
        draw();
        lastTs = ts;
      }
      requestAnimationFrame(loop);
    }

    // ====== Update logika ======
    function update() {
      // Terapkan arah dari buffer (menghindari reverse)
      dir = nextDir;

      // Hitung posisi kepala baru
      const head = { ...snake[0] };
      head.x += dir.x;
      head.y += dir.y;

      // Cek tabrakan dinding (non-wrap)
      if (head.x < 0 || head.x >= GRID || head.y < 0 || head.y >= GRID) {
        endGame();
        return;
      }

      // Cek tabrakan tubuh sendiri
      for (let i = 0; i < snake.length; i++) {
        if (snake[i].x === head.x && snake[i].y === head.y) {
          endGame();
          return;
        }
      }

      // Makan makanan?
      const ate = head.x === food.x && head.y === food.y;
      snake.unshift(head); // tambahkan kepala baru di depan
      if (ate) {
        score += 1;
        elScore.textContent = score;
        // Sedikit naikkan kecepatan tiap 5 skor, maksimal 18
        if (score % 5 === 0) speed = Math.min(18, speed + 1);
        spawnFood();
        // Update high score
        if (score > hiScore) {
          hiScore = score;
          elHi.textContent = hiScore;
          localStorage.setItem('snake_hiscore', String(hiScore));
        }
      } else {
        snake.pop(); // buang ekor bila tidak makan
      }
    }

    // ====== Spawn makanan di sel kosong ======
    function spawnFood() {
      let x, y, clash;
      do {
        x = Math.floor(Math.random() * GRID);
        y = Math.floor(Math.random() * GRID);
        clash = snake.some(s => s.x === x && s.y === y);
      } while (clash);
      food = { x, y };
    }

    // ====== Render ======
    function draw() {
      // Background
      ctx.fillStyle = COLORS.bg;
      ctx.fillRect(0, 0, canvas.width, canvas.height);

      // Grid halus (opsional)
      ctx.strokeStyle = COLORS.grid;
      ctx.lineWidth = 1;
      ctx.beginPath();
      for (let i = 1; i < GRID; i++) {
        // vertikal
        ctx.moveTo(i * TILE + 0.5, 0);
        ctx.lineTo(i * TILE + 0.5, canvas.height);
        // horizontal
        ctx.moveTo(0, i * TILE + 0.5);
        ctx.lineTo(canvas.width, i * TILE + 0.5);
      }
      ctx.stroke();

      // Gambar makanan
      drawCell(food.x, food.y, COLORS.food, true);

      // Gambar ular (kepala warna beda)
      snake.forEach((seg, idx) => {
        const color = idx === 0 ? COLORS.head : (idx % 2 ? COLORS.body : COLORS.body2);
        drawCell(seg.x, seg.y, color, false);
      });

      // Bila game over, tampilkan overlay teks
      if (gameOver) {
        ctx.fillStyle = 'rgba(0,0,0,0.6)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = COLORS.text;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = 'bold 24px system-ui, sans-serif';
        ctx.fillText('Game Over', canvas.width / 2, canvas.height / 2 - 14);
        ctx.font = '16px system-ui, sans-serif';
        ctx.fillText('Tekan "Mulai / Restart" untuk main lagi', canvas.width / 2, canvas.height / 2 + 16);
      }
    }

    // Menggambar satu sel
    function drawCell(x, y, color, isFood) {
      const px = x * TILE;
      const py = y * TILE;
      if (isFood) {
        // makanan sebagai lingkaran
        ctx.shadowColor = COLORS.shadow;
        ctx.shadowBlur = 6;
        ctx.fillStyle = color;
        ctx.beginPath();
        ctx.arc(px + TILE/2, py + TILE/2, TILE*0.35, 0, Math.PI * 2);
        ctx.fill();
        ctx.shadowBlur = 0;
      } else {
        // segmen ular sebagai kotak rounded
        const r = 4; // radius sudut
        ctx.fillStyle = color;
        roundRect(ctx, px+1, py+1, TILE-2, TILE-2, r, true, false);
      }
    }

    // Helper untuk rounded rectangle
    function roundRect(ctx, x, y, w, h, r, fill, stroke) {
      if (w < 2 * r) r = w / 2;
      if (h < 2 * r) r = h / 2;
      ctx.beginPath();
      ctx.moveTo(x + r, y);
      ctx.arcTo(x + w, y, x + w, y + h, r);
      ctx.arcTo(x + w, y + h, x, y + h, r);
      ctx.arcTo(x, y + h, x, y, r);
      ctx.arcTo(x, y, x + w, y, r);
      ctx.closePath();
      if (fill) ctx.fill();
      if (stroke) ctx.stroke();
    }

    // ====== Kontrol keyboard ======
    window.addEventListener('keydown', (e) => {
      const k = e.key.toLowerCase();
      // Cegah scroll default pada arrow
      if (['arrowup','arrowdown','arrowleft','arrowright',' '].includes(e.key.toLowerCase())) {
        e.preventDefault();
      }
      switch (k) {
        case 'arrowup':
        case 'w':
          if (dir.y !== 1) nextDir = { x: 0, y: -1 };
          break;
        case 'arrowdown':
        case 's':
          if (dir.y !== -1) nextDir = { x: 0, y: 1 };
          break;
        case 'arrowleft':
        case 'a':
          if (dir.x !== 1) nextDir = { x: -1, y: 0 };
          break;
        case 'arrowright':
        case 'd':
          if (dir.x !== -1) nextDir = { x: 1, y: 0 };
          break;
        case ' ':
          togglePause();
          break;
      }
    });

    // ====== Tombol UI ======
    btnStart.addEventListener('click', () => {
      initGame();
      btnPause.textContent = 'Pause';
    });

    btnPause.addEventListener('click', () => {
      togglePause();
    });

    function togglePause() {
      if (gameOver) return; // tidak bisa pause saat game over
      running = !running;
      btnPause.textContent = running ? 'Pause' : 'Resume';
      if (running) requestAnimationFrame(loop);
    }

    // D-pad (untuk ponsel)
    document.getElementById('btnUp').addEventListener('click', () => {
      if (dir.y !== 1) nextDir = { x: 0, y: -1 };
    });
    document.getElementById('btnDown').addEventListener('click', () => {
      if (dir.y !== -1) nextDir = { x: 0, y: 1 };
    });
    document.getElementById('btnLeft').addEventListener('click', () => {
      if (dir.x !== 1) nextDir = { x: -1, y: 0 };
    });
    document.getElementById('btnRight').addEventListener('click', () => {
      if (dir.x !== -1) nextDir = { x: 1, y: 0 };
    });

    // ====== Akhiri permainan ======
    function endGame() {
      gameOver = true;
      running = false;
      draw(); // render overlay game over
    }

    // Render awal (saat halaman dibuka, belum mulai)
    draw();
  </script>


<script>
const BASE_URL = "<?= BASE_URL ?>"; 
</script>