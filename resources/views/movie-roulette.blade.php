<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>영화 추천 룰렛</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --roulette-size: 500px;
        }

        body {
            background-color: #1a1a2e;
            color: #e0e0e0;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #16213e, #0f3460);
            padding: 2rem 0;
            margin-bottom: 2rem;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #e94560;
        }

        /* ── 룰렛 영역 ── */
        .roulette-wrapper {
            position: relative;
            width: var(--roulette-size);
            height: var(--roulette-size);
            margin: 0 auto 2rem;
        }

        #roulette {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 6px solid #e94560;
            box-shadow:
                0 0 30px rgba(233, 69, 96, 0.4),
                0 0 60px rgba(233, 69, 96, 0.15),
                inset 0 0 20px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        #roulette.spinning {
            transition: transform var(--spin-duration) cubic-bezier(0.0, 0.7, 0.1, 1.0);
        }

        .roulette-sector {
            position: absolute;
            width: 0;
            height: 0;
            top: 50%;
            left: 50%;
            transform-origin: 0 0;
        }

        .sector-label {
            position: absolute;
            font-size: 0.78rem;
            font-weight: 600;
            color: #1a1a2e;
            white-space: nowrap;
            pointer-events: none;
        }

        /* ── 포인터 (상단 삼각형) ── */
        .roulette-pointer {
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 16px solid transparent;
            border-right: 16px solid transparent;
            border-top: 30px solid #e94560;
            z-index: 10;
            filter: drop-shadow(0 2px 6px rgba(233, 69, 96, 0.6));
        }

        /* 중앙 원 */
        .roulette-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50px;
            height: 50px;
            background: radial-gradient(circle, #e94560, #c0392b);
            border-radius: 50%;
            z-index: 5;
            box-shadow: 0 0 12px rgba(233, 69, 96, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        /* ── 버튼 ── */
        #spinButton {
            font-size: 1.4rem;
            font-weight: 700;
            padding: 0.9rem 3rem;
            border-radius: 50px;
            border: none;
            background: linear-gradient(135deg, #e94560, #c0392b);
            color: #fff;
            box-shadow: 0 6px 20px rgba(233, 69, 96, 0.4);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        #spinButton:hover:not(:disabled) {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 10px 30px rgba(233, 69, 96, 0.55);
        }

        #spinButton:active:not(:disabled) {
            transform: translateY(0) scale(0.97);
            box-shadow: 0 4px 12px rgba(233, 69, 96, 0.3);
        }

        #spinButton:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        #spinButton.is-spinning {
            animation: pulse 0.8s ease-in-out infinite;
        }

        /* ── 결과 카드 ── */
        #resultCard {
            max-width: 520px;
            margin: 2rem auto 0;
            background: linear-gradient(145deg, #16213e, #0f3460);
            border: 2px solid #e94560;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(233, 69, 96, 0.25);
        }

        #resultCard .result-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #e94560;
        }

        #resultCard .badge-genre {
            background-color: #e94560;
            font-size: 0.9rem;
        }

        #resultCard .badge-year {
            background-color: #0f3460;
            border: 1px solid #e94560;
            font-size: 0.9rem;
        }

        #resultCard .result-description {
            font-size: 1rem;
            line-height: 1.7;
            color: #b0b0b0;
        }

        #resultCard.fade-in {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* ── 반응형 ── */
        @media (max-width: 576px) {
            :root {
                --roulette-size: 300px;
            }

            .header h1 {
                font-size: 1.8rem;
            }

            .sector-label {
                font-size: 0.6rem;
            }

            .roulette-center {
                width: 36px;
                height: 36px;
                font-size: 0.9rem;
            }

            #spinButton {
                font-size: 1.1rem;
                padding: 0.75rem 2rem;
            }

            #resultCard {
                padding: 1.25rem;
            }

            #resultCard .result-title {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>🎬 영화 추천 룰렛</h1>
            <p class="lead text-secondary">오늘은 어떤 영화를 볼까요?</p>
        </div>
    </div>

    <div class="container pb-5 text-center">

        {{-- ── 섹션 1: 룰렛 ── --}}
        <section class="mb-4">
            <div class="roulette-wrapper">
                <div class="roulette-pointer"></div>
                <div id="roulette"></div>
                <div class="roulette-center">🎬</div>
            </div>
        </section>

        {{-- ── 섹션 2: 버튼 ── --}}
        <section class="mb-4">
            <button id="spinButton" type="button">🎲 룰렛 돌리기!</button>
        </section>

        {{-- ── 섹션 3: 결과 카드 ── --}}
        <section>
            <div id="resultCard" class="d-none">
                <h2 class="result-title mb-3" id="resultTitle"></h2>
                <div class="mb-3">
                    <span class="badge badge-genre me-2" id="resultGenre"></span>
                    <span class="badge badge-year" id="resultYear"></span>
                </div>
                <p class="result-description" id="resultDescription"></p>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            // ── 1. Blade → JS 데이터 전달 (@@json 디렉티브) ──
            const movies = @json($movies);

            // 12가지 파스텔 배경색 (섹터별)
            const sectorColors = [
                '#FFB3BA', '#FFDFBA', '#FFFFBA', '#BAFFC9',
                '#BAE1FF', '#D4BAFF', '#FFBAE1', '#FFD9BA',
                '#C9FFBA', '#BAFFF5', '#E8BAFF', '#FFEEBA',
            ];

            // ── DOM 요소 캐싱 ──
            const roulette     = document.getElementById('roulette');
            const spinButton   = document.getElementById('spinButton');
            const resultCard   = document.getElementById('resultCard');
            const resultTitle  = document.getElementById('resultTitle');
            const resultGenre  = document.getElementById('resultGenre');
            const resultYear   = document.getElementById('resultYear');
            const resultDesc   = document.getElementById('resultDescription');

            const totalSectors = movies.length;
            const sectorAngle  = 360 / totalSectors;

            // ── Web Audio API 사운드 엔진 ──
            let audioCtx = null;
            function ensureAudio() {
                if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                if (audioCtx.state === 'suspended') audioCtx.resume();
                return audioCtx;
            }

            // 틱 사운드 — 룰렛이 섹터를 지날 때마다
            function playTick(volume = 0.3) {
                const ctx = ensureAudio();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);

                osc.type = 'sine';
                osc.frequency.setValueAtTime(1800, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(1200, ctx.currentTime + 0.03);

                gain.gain.setValueAtTime(volume, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.06);

                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.06);
            }

            // 버튼 클릭 사운드
            function playClick() {
                const ctx = ensureAudio();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);

                osc.type = 'square';
                osc.frequency.setValueAtTime(600, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(800, ctx.currentTime + 0.05);

                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.08);

                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.08);
            }

            // 당첨 팡파레 — 상승 아르페지오 + 반짝이 효과
            function playFanfare() {
                const ctx = ensureAudio();
                const notes = [523, 659, 784, 1047]; // C5, E5, G5, C6
                notes.forEach((freq, i) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);

                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime);

                    const t = ctx.currentTime + i * 0.12;
                    gain.gain.setValueAtTime(0, t);
                    gain.gain.linearRampToValueAtTime(0.25, t + 0.04);
                    gain.gain.exponentialRampToValueAtTime(0.001, t + 0.5);

                    osc.start(t);
                    osc.stop(t + 0.5);
                });

                // 마지막 화음 (C Major)
                const chordTime = ctx.currentTime + notes.length * 0.12 + 0.05;
                [523, 659, 784, 1047].forEach(freq => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);

                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, chordTime);

                    gain.gain.setValueAtTime(0, chordTime);
                    gain.gain.linearRampToValueAtTime(0.15, chordTime + 0.05);
                    gain.gain.exponentialRampToValueAtTime(0.001, chordTime + 1.0);

                    osc.start(chordTime);
                    osc.stop(chordTime + 1.0);
                });
            }

            // 틱 사운드 스케줄러 — CSS ease-out 커브에 맞춰 간격 조절
            let tickTimer = null;
            function startTickSound(durationSec) {
                const startTime = performance.now();
                const totalMs = durationSec * 1000;
                let lastSector = -1;

                function tick() {
                    const elapsed = performance.now() - startTime;
                    if (elapsed >= totalMs) return;

                    // CSS cubic-bezier(0.0, 0.7, 0.1, 1.0) 근사: 빠르게 시작 → 느리게 끝
                    const t = elapsed / totalMs;
                    const progress = 1 - Math.pow(1 - t, 3); // ease-out 근사

                    const currentAngle = progress * (currentRotation - prevRotation) + prevRotation;
                    const normalizedAngle = ((currentAngle % 360) + 360) % 360;
                    const currentSector = Math.floor(normalizedAngle / sectorAngle);

                    if (currentSector !== lastSector) {
                        // 속도에 비례하여 볼륨 조절 (느려질수록 조용하게)
                        const speed = 1 - t;
                        playTick(0.1 + speed * 0.25);
                        lastSector = currentSector;
                    }

                    tickTimer = requestAnimationFrame(tick);
                }
                tickTimer = requestAnimationFrame(tick);
            }

            function stopTickSound() {
                if (tickTimer) {
                    cancelAnimationFrame(tickTimer);
                    tickTimer = null;
                }
            }

            let prevRotation = 0;

            // ── 2. SVG 룰렛 그리기 ──
            function buildRoulette() {
                const size = roulette.offsetWidth;
                const cx = size / 2;
                const cy = size / 2;
                const r  = size / 2;

                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svg.setAttribute('width', size);
                svg.setAttribute('height', size);
                svg.style.cssText = 'position:absolute;top:0;left:0;';

                movies.forEach((movie, i) => {
                    const startAngle = i * sectorAngle - 90;
                    const endAngle   = startAngle + sectorAngle;

                    const startRad = (startAngle * Math.PI) / 180;
                    const endRad   = (endAngle * Math.PI) / 180;

                    const x1 = cx + r * Math.cos(startRad);
                    const y1 = cy + r * Math.sin(startRad);
                    const x2 = cx + r * Math.cos(endRad);
                    const y2 = cy + r * Math.sin(endRad);

                    // 섹터 path
                    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    path.setAttribute('d', `M${cx},${cy} L${x1},${y1} A${r},${r} 0 0,1 ${x2},${y2} Z`);
                    path.setAttribute('fill', sectorColors[i % sectorColors.length]);
                    path.setAttribute('stroke', '#1a1a2e');
                    path.setAttribute('stroke-width', '1.5');
                    svg.appendChild(path);

                    // 라벨 — 섹터 중심 방향 배치
                    const midAngle = ((startAngle + endAngle) / 2) * Math.PI / 180;
                    const labelR = r * 0.62;
                    const lx = cx + labelR * Math.cos(midAngle);
                    const ly = cy + labelR * Math.sin(midAngle);

                    const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                    text.setAttribute('x', lx);
                    text.setAttribute('y', ly);
                    text.setAttribute('text-anchor', 'middle');
                    text.setAttribute('dominant-baseline', 'central');
                    text.setAttribute('fill', '#1a1a2e');
                    text.setAttribute('font-size', size < 400 ? '9' : '12');
                    text.setAttribute('font-weight', '700');

                    // 글자 회전 (읽기 쉬운 방향으로)
                    const rotateDeg = (startAngle + endAngle) / 2;
                    const adjustedRotate = (rotateDeg > 90 && rotateDeg < 270)
                        ? rotateDeg + 180
                        : rotateDeg;
                    text.setAttribute('transform', `rotate(${adjustedRotate}, ${lx}, ${ly})`);
                    text.textContent = movie.title;
                    svg.appendChild(text);
                });

                roulette.appendChild(svg);
            }

            buildRoulette();

            // ── 3. 회전 상태 관리 ──
            let currentRotation = 0;
            let isSpinning = false;

            // ── 4. 포인터 위치에서 영화 인덱스 계산 ──
            function getSelectedIndex(totalDeg) {
                // 포인터는 12시 방향(상단), 룰렛은 시계 방향 회전
                const normalizedAngle = ((totalDeg % 360) + 360) % 360;
                // 포인터가 가리키는 섹터: 반시계 방향으로 환산
                const pointerAngle = (360 - normalizedAngle) % 360;
                return Math.floor(pointerAngle / sectorAngle) % totalSectors;
            }

            // ── 5. 결과 카드 표시 ──
            function showResult(movie) {
                resultTitle.textContent = movie.title;
                resultGenre.textContent = movie.genre;
                resultYear.textContent  = movie.year + '년';
                resultDesc.textContent  = movie.description;

                // 페이드인 애니메이션 리셋 후 재생
                resultCard.classList.remove('d-none', 'fade-in');
                // reflow 강제 → 애니메이션 재트리거
                void resultCard.offsetWidth;
                resultCard.classList.add('fade-in');
            }

            // ── 6. 버튼 클릭 → 룰렛 회전 ──
            spinButton.addEventListener('click', () => {
                if (isSpinning) return;
                isSpinning = true;

                // 버튼 클릭 사운드
                playClick();

                // 버튼 비활성화 + 스피닝 상태
                spinButton.disabled = true;
                spinButton.classList.add('is-spinning');
                spinButton.textContent = '🎰 돌리는 중...';

                // 이전 결과 카드 숨기기
                resultCard.classList.add('d-none');
                resultCard.classList.remove('fade-in');

                // 회전 계산: 최소 1080도(3바퀴) + 추가 2~5바퀴 + 랜덤 각도
                const minSpin    = 1080;
                const extraSpins = 360 * (2 + Math.floor(Math.random() * 4));
                const randomStop = Math.random() * 360;
                const targetRotation = currentRotation + minSpin + extraSpins + randomStop;

                // 회전 시간: 3~5초 랜덤
                const duration = 3 + Math.random() * 2;

                // 이전 회전값 저장 (틱 사운드 계산용)
                prevRotation = currentRotation;

                // CSS transition 적용 후 회전
                roulette.style.setProperty('--spin-duration', duration + 's');
                roulette.classList.add('spinning');
                roulette.style.transform = `rotate(${targetRotation}deg)`;
                currentRotation = targetRotation;

                // 틱 사운드 시작 (섹터 경계 지날 때마다)
                startTickSound(duration);

                // transitionend 이벤트로 정확한 종료 감지
                function onSpinEnd(e) {
                    if (e.propertyName !== 'transform') return;
                    roulette.removeEventListener('transitionend', onSpinEnd);
                    roulette.classList.remove('spinning');

                    // 틱 사운드 정지
                    stopTickSound();

                    // 당첨 팡파레
                    playFanfare();

                    // 선택된 영화 계산 & 표시
                    const selectedIndex = getSelectedIndex(targetRotation);
                    const movie = movies[selectedIndex];
                    showResult(movie);

                    // 버튼 복구
                    spinButton.disabled = false;
                    spinButton.classList.remove('is-spinning');
                    spinButton.textContent = '🎲 다시 돌리기!';
                    isSpinning = false;
                }

                roulette.addEventListener('transitionend', onSpinEnd);
            });
        })();
    </script>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 0.4; }
        }
    </style>
</body>
</html>
