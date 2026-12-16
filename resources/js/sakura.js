/* ============================================================
   Sakura Bakery - animasi kelopak sakura pixel di canvas
   Kelopak digambar sebagai sprite pixel 8x8 (tanpa blur).
   ============================================================ */

const PETAL_SPRITE = [
  '..xxxx..',
  '.xppppx.',
  'xppppppx',
  'xppppppx',
  'xppppppx',
  '.xppppx.',
  '..xxxx..',
  '...xx...',
];

const PETAL_COLORS = ['#f7c8d4', '#f2a7be', '#e38ba4', '#fde8ee', '#ffd9e4'];

function drawPetal(ctx, x, y, scale, color, flip) {
  ctx.fillStyle = color;

  for (let row = 0; row < PETAL_SPRITE.length; row += 1) {
    const line = PETAL_SPRITE[row];
    for (let col = 0; col < line.length; col += 1) {
      if (line[col] !== 'x' && line[col] !== 'p') continue;

      const cx = flip ? PETAL_SPRITE[row].length - 1 - col : col;
      ctx.fillRect(
        Math.round(x + cx * scale),
        Math.round(y + row * scale),
        scale,
        scale,
      );
    }
  }
}

function initSakura() {
  const canvas = document.getElementById('sakura-canvas');
  if (!canvas) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const ctx = canvas.getContext('2d');
  const petals = [];
  let width = 0;
  let height = 0;
  let raf = 0;

  function resize() {
    const rect = canvas.getBoundingClientRect();
    const dpr = Math.min(window.devicePixelRatio || 1, 3);
    width = rect.width;
    height = rect.height;
    canvas.width = Math.floor(width * dpr);
    canvas.height = Math.floor(height * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.imageSmoothingEnabled = false;
    seed();
  }

  function makePetal(randomY) {
    const scale = 2 + Math.floor(Math.random() * 3);
    const edgeWidth = Math.min(110, width * 0.22);
    const fromLeft = Math.random() > 0.5;
    return {
      // Kelopak berjatuhan dari kedua sisi adegan, di sekitar pohon sakura.
      x: fromLeft ? Math.random() * edgeWidth : width - edgeWidth + Math.random() * edgeWidth,
      y: randomY ? Math.random() * height : -20,
      scale,
      speed: 0.35 + Math.random() * 0.9,
      drift: (Math.random() - 0.5) * 0.6,
      sway: Math.random() * Math.PI * 2,
      flip: Math.random() > 0.5,
      color: PETAL_COLORS[Math.floor(Math.random() * PETAL_COLORS.length)],
      rotSpeed: 0.01 + Math.random() * 0.02,
    };
  }

  function seed() {
    petals.length = 0;
    const count = Math.max(18, Math.min(46, Math.round((width * height) / 10000)));
    for (let i = 0; i < count; i += 1) petals.push(makePetal(true));
  }

  function frame() {
    ctx.clearRect(0, 0, width, height);

    for (const petal of petals) {
      petal.sway += petal.rotSpeed;
      petal.y += petal.speed;
      petal.x += petal.drift + Math.sin(petal.sway) * 0.6;

      if (petal.y > height + 20) Object.assign(petal, makePetal(false));
      if (petal.x < -20) petal.x = width + 10;
      if (petal.x > width + 20) petal.x = -10;

      drawPetal(ctx, petal.x, petal.y, petal.scale, petal.color, petal.flip);
    }

    raf = requestAnimationFrame(frame);
  }

  resize();
  window.addEventListener('resize', resize);

  if (reduceMotion) {
    // gambar sekali saja, tanpa animasi
    for (const petal of petals) {
      drawPetal(ctx, petal.x, petal.y, petal.scale, petal.color, petal.flip);
    }
    return;
  }

  frame();

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      cancelAnimationFrame(raf);
    } else {
      raf = requestAnimationFrame(frame);
    }
  });
}

document.addEventListener('DOMContentLoaded', initSakura);
