const c   = document.getElementById('c');
const ctx = c.getContext('2d');
const S = 16, W = 20;

let snake, dir, food, score, dead, last, rafId;

function rand(a, b) { return Math.floor(Math.random() * (b - a + 1)) + a; }

function spawnFood() {
    food = {x: rand(0, W-1), y: rand(0, W-1)};
    for (let s of snake) if (s.x === food.x && s.y === food.y) return spawnFood();
}

function draw() {
    ctx.fillStyle = '#fff';
    ctx.fillRect(0, 0, c.width, c.height);

    ctx.fillStyle = '#333';
    for (let s of snake) ctx.fillRect(s.x*S, s.y*S, S-1, S-1);

    ctx.fillStyle = '#c00';
    ctx.fillRect(food.x*S, food.y*S, S-1, S-1);

    ctx.fillStyle = '#000';
    ctx.font = '14px Arial';
    ctx.fillText('Счёт: ' + score, 5, 14);
}

function die() {
    dead = true;
    ctx.fillStyle = '#000';
    ctx.font = '20px Arial';
    ctx.fillText('Игра окончена', 80, 150);
    ctx.fillText('Счёт: ' + score, 100, 180);

    fetch('save_score.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'score=' + score
    });
}

function tick(ts) {
    if (dead) return;
    if (ts - last < 150) { rafId = requestAnimationFrame(tick); return; }
    last = ts;

    const head = {x: snake[0].x + dir.x, y: snake[0].y + dir.y};

    if (head.x < 0 || head.x >= W || head.y < 0 || head.y >= W) { die(); return; }
    for (let s of snake) if (s.x === head.x && s.y === head.y) { die(); return; }

    snake.unshift(head);
    if (head.x === food.x && head.y === food.y) {
        score++;
        spawnFood();
    } else {
        snake.pop();
    }

    draw();
    rafId = requestAnimationFrame(tick);
}

function reset() {
    if (rafId) cancelAnimationFrame(rafId);
    snake = [{x:10,y:10}];
    dir   = {x:1,y:0};
    food  = {x:15,y:15};
    score = 0;
    dead  = false;
    last  = 0;
    draw();
    rafId = requestAnimationFrame(tick);
}

document.addEventListener('keydown', e => {
    const k = e.key;
    if (k === 'ArrowUp'    && dir.y === 0) dir = {x:0, y:-1};
    if (k === 'ArrowDown'  && dir.y === 0) dir = {x:0, y:1};
    if (k === 'ArrowLeft'  && dir.x === 0) dir = {x:-1, y:0};
    if (k === 'ArrowRight' && dir.x === 0) dir = {x:1, y:0};
});

document.getElementById('restart').addEventListener('click', reset);

reset();