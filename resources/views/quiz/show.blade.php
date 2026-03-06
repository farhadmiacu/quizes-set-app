<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $questionSet->name }} — Quiz</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0c12;
            --surface: #12151f;
            --surface2: #1a1e2e;
            --surface3: #222640;
            --border: #252a3d;
            --accent: #00d4ff;
            --accent2: #7c3aed;
            --green: #00e5a0;
            --red: #ff4d6d;
            --text: #dde4f0;
            --muted: #5a6380;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 32px 16px 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .quiz-container {
            width: 100%;
            max-width: 760px;
        }

        /* ── Back button ── */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 20px;
            transition: color .15s, border-color .15s, background .15s;
        }
        .back-btn:hover {
            color: var(--text);
            border-color: var(--accent);
            background: rgba(0,212,255,.05);
        }

        /* ── Header ── */
        .quiz-header {
            text-align: center;
            margin-bottom: 24px;
        }
        .quiz-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 6px;
        }
        .quiz-subtitle { font-size: 14px; color: var(--muted); }

        /* ── Progress bar ── */
        .progress-wrap { margin-bottom: 24px; }
        .progress-bar-track {
            height: 6px;
            background: var(--surface2);
            border-radius: 99px;
            overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            border-radius: 99px;
            transition: width .4s ease;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }

        /* ── Page label ── */
        .page-label {
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 18px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        /* ── Question block ── */
        .question-block {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px 24px;
            margin-bottom: 14px;
        }
        .q-header {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 14px;
        }
        .q-num {
            min-width: 32px; height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px; color: #fff;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .q-text {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
            line-height: 1.55;
            flex: 1;
        }

        /* ── Options ── */
        .options-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-left: 46px;
        }
        .option-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            background: var(--surface2);
            border: 2px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: border-color .15s, background .15s;
            user-select: none;
        }
        .option-card:hover:not(.disabled) {
            border-color: var(--accent);
            background: rgba(0,212,255,.04);
        }
        .option-card.disabled { cursor: default; }
        .option-card.correct  {
            border-color: var(--green);
            background: rgba(0,229,160,.08);
        }
        .option-card.wrong {
            border-color: var(--red);
            background: rgba(255,77,109,.08);
        }
        .opt-letter {
            width: 26px; height: 26px;
            border-radius: 6px;
            background: var(--surface3);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 11px; color: var(--muted);
            flex-shrink: 0;
            transition: background .15s, color .15s;
        }
        .option-card.correct .opt-letter { background: rgba(0,229,160,.2); color: var(--green); }
        .option-card.wrong   .opt-letter { background: rgba(255,77,109,.2); color: var(--red); }
        .opt-text { font-size: 14px; color: var(--text); flex: 1; }

        /* ── Feedback ── */
        .q-feedback {
            margin-top: 10px;
            margin-left: 46px;
            padding: 9px 14px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            display: none;
        }
        .q-feedback.correct-fb {
            background: rgba(0,229,160,.1);
            border: 1px solid rgba(0,229,160,.25);
            color: var(--green);
        }
        .q-feedback.wrong-fb {
            background: rgba(255,77,109,.1);
            border: 1px solid rgba(255,77,109,.25);
            color: var(--red);
        }

        /* ── Navigation ── */
        .quiz-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 12px 24px;
            border-radius: 8px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .2s;
        }
        .btn-primary { background: linear-gradient(135deg, var(--accent), var(--accent2)); color: #fff; }
        .btn-primary:hover:not(:disabled) { opacity: .85; }
        .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover:not(:disabled) { background: var(--surface3); }
        .btn:disabled { opacity: .35; cursor: not-allowed; }

        /* ── Page dots ── */
        .page-dots {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .page-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--surface3);
            transition: background .2s, transform .2s;
        }
        .page-dot.active { background: var(--accent); transform: scale(1.4); }
        .page-dot.done   { background: var(--green); }

        /* ── Result screen ── */
        #resultScreen {
            display: none;
            text-align: center;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 48px 36px;
        }
        .score-ring-wrap { display: flex; justify-content: center; margin-bottom: 28px; }
        .score-ring {
            width: 160px; height: 160px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .score-ring-inner {
            width: 118px; height: 118px;
            border-radius: 50%;
            background: var(--bg);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            z-index: 1;
        }
        .score-fraction { font-size: 30px; font-weight: 700; color: var(--text); }
        .score-pct { font-size: 14px; color: var(--muted); margin-top: 3px; }
        .result-msg { font-size: 26px; font-weight: 700; color: var(--text); margin-bottom: 8px; }
        .result-sub { font-size: 15px; color: var(--muted); margin-bottom: 28px; }
    </style>
</head>
<body>

<div class="quiz-container">
    <!-- Back to admin -->
    @auth
    <a href="{{ route('admin.sets.index') }}" class="back-btn">← অ্যাডমিন প্যানেল</a>
    @endauth

    <!-- Header -->
    <div class="quiz-header">
        <div class="quiz-title">{{ $questionSet->name }}</div>
        <div class="quiz-subtitle">মোট {{ $questionSet->questions->count() }} টি প্রশ্ন</div>
    </div>

    <!-- Progress bar -->
    <div class="progress-wrap">
        <div class="progress-bar-track">
            <div class="progress-bar-fill" id="progressFill" style="width:0%"></div>
        </div>
        <div class="progress-label">
            <span id="progressAnswered">০ টি উত্তর দেওয়া হয়েছে</span>
            <span id="progressTotal">মোট {{ $questionSet->questions->count() }} টি</span>
        </div>
    </div>

    <!-- Quiz pages -->
    <div id="quizPages"></div>

    <!-- Navigation -->
    <div class="quiz-nav" id="quizNav">
        <button class="btn btn-secondary" id="btnPrev" onclick="prevPage()" disabled>
            ← আগের পাতা
        </button>
        <div class="page-dots" id="pageDots"></div>
        <button class="btn btn-primary" id="btnNext" onclick="nextPage()">
            পরের পাতা →
        </button>
    </div>

    <!-- Result screen -->
    <div id="resultScreen">
        <div class="score-ring-wrap">
            <div class="score-ring" id="scoreRing">
                <div class="score-ring-inner">
                    <div class="score-fraction" id="scoreFraction">—</div>
                    <div class="score-pct" id="scorePct">—</div>
                </div>
            </div>
        </div>
        <div class="result-msg" id="resultMsg"></div>
        <div class="result-sub">আপনার ফলাফল দেখুন</div>
        <button class="btn btn-primary" onclick="location.reload()">🔄 আবার চেষ্টা করুন</button>
    </div>
</div>

<script>
    @php
        $quizData = $questionSet->questions->map(function ($q) {
            return [
                'text'    => $q->question_text,
                'options' => $q->options->map(function ($o) {
                    return [
                        'text'       => $o->option_text,
                        'is_correct' => $o->is_correct,
                    ];
                })->values()->toArray(),
            ];
        })->values()->toArray();
    @endphp

    const ALL_QUESTIONS = @json($quizData);
    const PER_PAGE      = 50;
    const TOTAL         = ALL_QUESTIONS.length;
    const TOTAL_PAGES   = Math.ceil(TOTAL / PER_PAGE);
    const LETTERS       = ['A','B','C','D'];

    const answered = new Array(TOTAL).fill(false);
    const chosen   = new Array(TOTAL).fill(null);
    let score      = 0;
    let currentPage = 0; // 0-indexed

    // ── Build all pages in DOM (hidden) ─────────────────────
    function buildPages() {
        const container = document.getElementById('quizPages');
        container.innerHTML = '';

        for (let p = 0; p < TOTAL_PAGES; p++) {
            const pageDiv = document.createElement('div');
            pageDiv.id        = 'page-' + p;
            pageDiv.className = 'quiz-page';
            pageDiv.style.display = (p === 0) ? 'block' : 'none';

            const start = p * PER_PAGE;
            const end   = Math.min(start + PER_PAGE, TOTAL);

            const pageLabel = document.createElement('div');
            pageLabel.className = 'page-label';
            pageLabel.textContent = 'পাতা ' + (p + 1) + ' / ' + TOTAL_PAGES +
                ' — প্রশ্ন ' + (start + 1) + '–' + end;
            pageDiv.appendChild(pageLabel);

            for (let i = start; i < end; i++) {
                pageDiv.appendChild(buildQuestionBlock(i));
            }
            container.appendChild(pageDiv);
        }
    }

    function buildQuestionBlock(i) {
        const q     = ALL_QUESTIONS[i];
        const block = document.createElement('div');
        block.className = 'question-block';
        block.id        = 'qblock-' + i;

        // Header
        const header = document.createElement('div');
        header.className = 'q-header';
        header.innerHTML = `<div class="q-num">${i + 1}</div>
                            <div class="q-text">${escHtml(q.text)}</div>`;
        block.appendChild(header);

        // Options
        const optList = document.createElement('div');
        optList.className = 'options-list';
        optList.id        = 'opts-' + i;

        q.options.forEach((opt, j) => {
            const card = document.createElement('div');
            card.className = 'option-card';
            card.id        = 'opt-' + i + '-' + j;
            card.innerHTML = `<div class="opt-letter">${LETTERS[j] || (j + 1)}</div>
                              <div class="opt-text">${escHtml(opt.text)}</div>`;
            card.addEventListener('click', () => handleAnswer(i, j));
            optList.appendChild(card);
        });
        block.appendChild(optList);

        // Feedback
        const fb = document.createElement('div');
        fb.className = 'q-feedback';
        fb.id        = 'fb-' + i;
        block.appendChild(fb);

        return block;
    }

    // ── Build page dots ─────────────────────────────────────
    function buildDots() {
        const wrap = document.getElementById('pageDots');
        wrap.innerHTML = '';
        for (let p = 0; p < TOTAL_PAGES; p++) {
            const dot = document.createElement('div');
            dot.className = 'page-dot' + (p === 0 ? ' active' : '');
            dot.id        = 'dot-' + p;
            wrap.appendChild(dot);
        }
    }

    // ── Answer handling ─────────────────────────────────────
    function handleAnswer(qIdx, optIdx) {
        if (answered[qIdx]) return;

        answered[qIdx] = true;
        chosen[qIdx]   = optIdx;

        const q    = ALL_QUESTIONS[qIdx];
        const isOk = q.options[optIdx].is_correct;
        if (isOk) score++;

        // Highlight options
        q.options.forEach((opt, j) => {
            const card = document.getElementById('opt-' + qIdx + '-' + j);
            card.classList.add('disabled');
            card.removeEventListener('click', () => {});
            if (opt.is_correct)  card.classList.add('correct');
            else if (j === optIdx) card.classList.add('wrong');
        });

        // Feedback
        const fb = document.getElementById('fb-' + qIdx);
        fb.style.display = 'block';
        fb.className = 'q-feedback ' + (isOk ? 'correct-fb' : 'wrong-fb');
        fb.textContent = isOk
            ? '✅ সঠিক উত্তর!'
            : '❌ ভুল! সঠিক উত্তরটি সবুজে দেখানো হয়েছে।';

        updateProgress();
        updateNav();
    }

    // ── Navigation ──────────────────────────────────────────
    function prevPage() {
        if (currentPage <= 0) return;
        setPage(currentPage - 1);
    }

    function nextPage() {
        if (currentPage >= TOTAL_PAGES - 1) {
            showResult();
            return;
        }
        setPage(currentPage + 1);
    }

    function setPage(p) {
        document.getElementById('page-' + currentPage).style.display = 'none';
        document.getElementById('dot-' + currentPage).classList.remove('active');
        document.getElementById('dot-' + currentPage).classList.add('done');

        currentPage = p;
        document.getElementById('page-' + currentPage).style.display = 'block';
        document.getElementById('dot-' + currentPage).classList.add('active');
        document.getElementById('dot-' + currentPage).classList.remove('done');

        window.scrollTo({ top: 0, behavior: 'smooth' });
        updateNav();
    }

    function updateNav() {
        const btnPrev = document.getElementById('btnPrev');
        const btnNext = document.getElementById('btnNext');
        const isLast  = currentPage === TOTAL_PAGES - 1;

        btnPrev.disabled = currentPage === 0;

        if (isLast) {
            btnNext.textContent = '✅ শেষ করুন';
        } else {
            btnNext.textContent = 'পরের পাতা →';
        }
        btnNext.disabled = false; // always enabled — user can skip unanswered
    }

    // ── Progress ────────────────────────────────────────────
    function updateProgress() {
        const done = answered.filter(Boolean).length;
        const pct  = TOTAL > 0 ? (done / TOTAL) * 100 : 0;
        document.getElementById('progressFill').style.width = pct + '%';
        document.getElementById('progressAnswered').textContent = done + ' টি উত্তর দেওয়া হয়েছে';
    }

    // ── Result ──────────────────────────────────────────────
    function showResult() {
        document.getElementById('quizPages').style.display = 'none';
        document.getElementById('quizNav').style.display   = 'none';
        document.querySelector('.progress-wrap').style.display = 'none';

        const total = TOTAL;
        const pct   = total > 0 ? Math.round((score / total) * 100) : 0;

        document.getElementById('scoreRing').style.background =
            `conic-gradient(#00e5a0 0% ${pct}%, #222640 ${pct}% 100%)`;

        document.getElementById('scoreFraction').textContent = score + ' / ' + total;
        document.getElementById('scorePct').textContent      = pct + '%';

        let msg = '';
        if (pct === 100)    msg = '🎉 পারফেক্ট স্কোর!';
        else if (pct >= 70) msg = '👏 চমৎকার করেছেন!';
        else if (pct >= 40) msg = '👍 মোটামুটি ভালো!';
        else                msg = '😔 আরও চেষ্টা করুন!';

        document.getElementById('resultMsg').textContent  = msg;
        document.getElementById('resultScreen').style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // ── Utility ─────────────────────────────────────────────
    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ── Init ────────────────────────────────────────────────
    buildPages();
    buildDots();
    updateNav();
</script>
</body>
</html>
