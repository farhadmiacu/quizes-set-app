@extends('admin.layout')

@section('page-title', 'নতুন Question Set তৈরি করুন')

@push('styles')
<style>
    /* ── Step containers ── */
    .step-wrapper {
        max-width: 700px;
        margin: 0 auto;
    }

    /* Step 1 */
    #step1 {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 36px 40px;
    }

    .form-heading {
        font-size: 22px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 6px;
    }

    .form-sub {
        font-size: 14px;
        color: var(--muted);
        margin-bottom: 32px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 8px;
    }

    .form-label span {
        color: var(--red);
    }

    .form-control {
        width: 100%;
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 11px 14px;
        font-family: 'Hind Siliguri', sans-serif;
        font-size: 14px;
        color: var(--text);
        transition: border-color .2s;
        outline: none;
    }

    .form-control:focus {
        border-color: var(--accent);
    }

    .form-control::placeholder {
        color: var(--muted);
    }

    select.form-control option {
        background: var(--surface2);
    }

    .preview-text {
        margin-top: 6px;
        font-size: 13px;
        color: var(--accent);
        min-height: 20px;
    }

    .invalid-feedback {
        color: var(--red);
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    /* Step 2 */
    #step2 { display: none; }

    .sticky-header {
        position: sticky;
        top: 64px;
        z-index: 40;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 14px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .sticky-set-name {
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
    }

    .sticky-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: var(--muted);
    }

    /* Question block */
    .question-block {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 16px;
        transition: border-color .2s;
    }

    .question-block.has-error {
        border-color: var(--red);
    }

    .question-block-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
    }

    .q-number-badge {
        width: 40px; height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 16px;
        color: #fff;
        flex-shrink: 0;
    }

    .q-label {
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
    }

    .q-error {
        display: none;
        font-size: 12px;
        color: var(--red);
        margin-top: 6px;
    }

    .q-error.show { display: block; }

    /* Options */
    .options-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 12px;
    }

    .option-row {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--surface2);
        border: 2px solid var(--border);
        border-radius: 8px;
        padding: 10px 12px;
        transition: border-color .15s;
    }

    .option-row.is-correct {
        border-color: var(--green);
        background: rgba(0,229,160,.06);
    }

    .option-radio {
        width: 17px; height: 17px;
        accent-color: var(--green);
        cursor: pointer;
        flex-shrink: 0;
    }

    .option-letter {
        width: 26px; height: 26px;
        border-radius: 6px;
        background: var(--surface3);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 12px;
        color: var(--muted);
        flex-shrink: 0;
    }

    .option-input {
        flex: 1;
        background: transparent;
        border: none;
        outline: none;
        font-family: 'Hind Siliguri', sans-serif;
        font-size: 14px;
        color: var(--text);
    }

    .option-input::placeholder { color: var(--muted); }

    .btn-remove-option {
        background: none;
        border: none;
        color: var(--muted);
        cursor: pointer;
        font-size: 16px;
        padding: 2px 4px;
        border-radius: 4px;
        transition: color .15s;
        flex-shrink: 0;
    }

    .btn-remove-option:hover { color: var(--red); }

    .btn-add-option {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
        background: none;
        border: 1px dashed var(--border);
        border-radius: 8px;
        padding: 9px 14px;
        width: 100%;
        color: var(--muted);
        font-family: 'Hind Siliguri', sans-serif;
        font-size: 13px;
        cursor: pointer;
        transition: all .2s;
        justify-content: center;
    }

    .btn-add-option:hover:not(:disabled) {
        border-color: var(--accent);
        color: var(--accent);
    }

    .btn-add-option:disabled {
        opacity: .35;
        cursor: not-allowed;
    }

    .form-footer {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--border);
    }

    .btn-add-question {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        background: var(--surface);
        border: 2px dashed var(--accent);
        border-radius: 12px;
        padding: 14px;
        width: 100%;
        color: var(--accent);
        font-family: 'Hind Siliguri', sans-serif;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s;
        justify-content: center;
    }

    .btn-add-question:hover {
        background: var(--accent);
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="step-wrapper">
    <form action="{{ route('admin.sets.store') }}" method="POST" id="mainForm">
        @csrf

        <!-- ══ STEP 1 ══ -->
        <div id="step1">
            <div class="form-heading">নতুন Question Set তৈরি করুন</div>
            <div class="form-sub">প্রথমে Set-এর তথ্য দিন, তারপর প্রশ্ন লিখুন।</div>

            <div class="form-group">
                <label class="form-label" for="setName">Set-এর নাম <span>*</span></label>
                <input type="text" id="setName" name="name" class="form-control"
                       placeholder="যেমন: বাংলা ব্যাকরণ সেট ১"
                       value="{{ old('name') }}" required>
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="questionCount">কতটি Question থাকবে? <span>*</span></label>
                <input type="number" id="questionCount" name="question_count" class="form-control"
                       min="1" max="200" placeholder="যেমন: 10"
                       value="{{ old('question_count') }}" required
                       oninput="updatePreview(this.value)">
                <div class="preview-text" id="qCountPreview"></div>
                @error('question_count')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status <span>*</span></label>
                <select id="status" name="status" class="form-control" required>
                    <option value="draft"     {{ old('status','draft')=='draft'     ? 'selected':'' }}>📝 Draft</option>
                    <option value="published" {{ old('status')=='published' ? 'selected':'' }}>✅ Published</option>
                </select>
            </div>

            <button type="button" id="btnStep1Next" class="btn btn-primary" disabled
                    onclick="goToStep2()">
                প্রশ্ন লেখা শুরু করুন →
            </button>
        </div>
        <!-- ══ END STEP 1 ══ -->

        <!-- ══ STEP 2 ══ -->
        <div id="step2">
            <!-- Sticky header -->
            <div class="sticky-header" id="stickyHeader">
                <div class="sticky-set-name" id="stickyName">—</div>
                <div class="sticky-meta">
                    <span id="stickyCount">— টি question</span>
                    <span class="badge" id="stickyStatus">—</span>
                </div>
            </div>

            <!-- Questions container -->
            <div id="questionsContainer"></div>

            <!-- Add More Question Button -->
            <button type="button" class="btn-add-question" onclick="addNewQuestion()">
                ➕ আরেকটি Question যোগ করুন
            </button>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary" onclick="return validateForm()">
                    💾 Set সেভ করুন
                </button>
                <a href="{{ route('admin.sets.index') }}" class="btn btn-secondary">বাতিল</a>
            </div>
        </div>
        <!-- ══ END STEP 2 ══ -->
    </form>
</div>
@endsection

@push('scripts')
<script>
    // ── State ──────────────────────────────────────────────
    const questions = []; // array of { text, options: [{text}], correctOption }

    // ── Repopulate from old() on validation failure ───────
    function loadFromOldData(oldQs) {
        oldQs.forEach(qData => {
            const rawOpts = Object.values(qData.options || {});
            const opts    = rawOpts.map(o => ({ text: o.text || '' }));
            questions.push({
                text:          qData.text || '',
                options:       opts.length >= 2 ? opts : [{ text: '' }, { text: '' }],
                correctOption: (qData.correct_option !== undefined && qData.correct_option !== '')
                                   ? parseInt(qData.correct_option) : -1,
            });
        });
        renderAllQuestions();
    }

    // ── Step 1 helpers ────────────────────────────────────
    function updatePreview(val) {
        const n = parseInt(val);
        const el = document.getElementById('qCountPreview');
        if (n > 0 && n <= 200) {
            el.textContent = '✅ ' + n + ' টি question block তৈরি হবে';
        } else {
            el.textContent = '';
        }
        checkStep1();
    }

    // ── Add More Question ─────────────────────────────────
    function addNewQuestion() {
        const qIndex = questions.length;
        questions.push({ text: '', options: [{ text: '' }, { text: '' }], correctOption: -1 });

        // Update count field in step 1 input to sync with validation
        const countInput = document.getElementById('questionCount');
        if (countInput) {
            countInput.value = questions.length;
            updatePreview(questions.length);
        }

        // Update sticky header count
        const stickyCount = document.getElementById('stickyCount');
        if (stickyCount) {
            stickyCount.textContent = questions.length + ' টি question';
        }

        // Render newly added question
        renderQuestion(qIndex);
    }

    function checkStep1() {
        const name  = document.getElementById('setName').value.trim();
        const count = parseInt(document.getElementById('questionCount').value);
        const btn   = document.getElementById('btnStep1Next');
        btn.disabled = !(name && count >= 1 && count <= 200);
    }

    document.getElementById('setName').addEventListener('input', checkStep1);
    document.getElementById('questionCount').addEventListener('input', checkStep1);

    function goToStep2() {
        const name   = document.getElementById('setName').value.trim();
        const count  = parseInt(document.getElementById('questionCount').value);
        const status = document.getElementById('status').value;

        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'block';

        // Sticky header
        document.getElementById('stickyName').textContent  = name;
        document.getElementById('stickyCount').textContent = count + ' টি question';
        const sb = document.getElementById('stickyStatus');
        sb.textContent  = status === 'published' ? '✅ Published' : '📝 Draft';
        sb.className    = 'badge ' + (status === 'published' ? 'badge-published' : 'badge-draft');

        generateQuestions(count);
    }

    // ── Generate question blocks ───────────────────────────
    function generateQuestions(n) {
        for (let i = 0; i < n; i++) {
            questions.push({ text: '', options: [{ text: '' }, { text: '' }], correctOption: -1 });
        }
        renderAllQuestions();
    }

    function renderAllQuestions() {
        const container = document.getElementById('questionsContainer');
        container.innerHTML = '';
        questions.forEach((_, i) => renderQuestion(i));
    }

    function renderQuestion(i) {
        const q      = questions[i];
        const letters = ['A','B','C','D'];
        const container = document.getElementById('questionsContainer');

        const block = document.createElement('div');
        block.className = 'question-block';
        block.id        = 'q-block-' + i;

        let optionsHtml = q.options.map((opt, j) => `
            <div class="option-row ${q.correctOption === j ? 'is-correct' : ''}" id="opt-row-${i}-${j}">
                <input type="radio" class="option-radio" name="questions[${i}][correct_option_radio]"
                       ${q.correctOption === j ? 'checked' : ''}
                       onchange="setCorrect(${i}, ${j})">
                <div class="option-letter">${letters[j] || (j+1)}</div>
                <input type="text" class="option-input"
                       name="questions[${i}][options][${j}][text]"
                       placeholder="Option ${letters[j] || (j+1)} লিখুন..."
                       value="${escapeHtml(opt.text)}"
                       oninput="questions[${i}].options[${j}].text = this.value">
                ${q.options.length > 2
                    ? `<button type="button" class="btn-remove-option" onclick="removeOption(${i}, ${j})" title="মুছুন">✕</button>`
                    : '<span style="width:24px"></span>'}
            </div>
        `).join('');

        // correct_option hidden input
        const correctHidden = `<input type="hidden" name="questions[${i}][correct_option]" id="hidden-correct-${i}" value="${q.correctOption >= 0 ? q.correctOption : ''}">`;

        block.innerHTML = `
            <div class="question-block-header">
                <div class="q-number-badge">${i + 1}</div>
                <div class="q-label">Question ${i + 1}</div>
            </div>
            <textarea class="form-control" rows="3"
                      name="questions[${i}][text]"
                      placeholder="এখানে প্রশ্নটি লিখুন..."
                      oninput="questions[${i}].text = this.value"
                      style="resize:vertical">${escapeHtml(q.text)}</textarea>
            <div class="q-error" id="q-error-${i}">❌ প্রশ্ন লিখুন এবং সঠিক উত্তর বেছে নিন।</div>
            <div class="options-list" id="opts-${i}">
                ${optionsHtml}
            </div>
            ${correctHidden}
            <button type="button" class="btn-add-option"
                    id="btn-add-opt-${i}"
                    ${q.options.length >= 4 ? 'disabled' : ''}
                    onclick="addOption(${i})">
                ＋ আরেকটি Option যোগ করুন
            </button>
        `;

        container.appendChild(block);
    }

    // ── Option management ─────────────────────────────────
    function addOption(qIndex) {
        const q = questions[qIndex];
        if (q.options.length >= 4) return;
        q.options.push({ text: '' });
        refreshQuestion(qIndex);
    }

    function removeOption(qIndex, optIndex) {
        const q = questions[qIndex];
        if (q.options.length <= 2) return;
        q.options.splice(optIndex, 1);
        if (q.correctOption === optIndex) {
            q.correctOption = -1;
        } else if (q.correctOption > optIndex) {
            q.correctOption--;
        }
        refreshQuestion(qIndex);
    }

    function setCorrect(qIndex, optIndex) {
        questions[qIndex].correctOption = optIndex;
        // update hidden input
        const hid = document.getElementById('hidden-correct-' + qIndex);
        if (hid) hid.value = optIndex;
        // update row highlights
        const opts = document.getElementById('opts-' + qIndex);
        if (opts) {
            opts.querySelectorAll('.option-row').forEach((row, j) => {
                row.classList.toggle('is-correct', j === optIndex);
            });
        }
    }

    function refreshQuestion(qIndex) {
        const old = document.getElementById('q-block-' + qIndex);
        if (old) old.remove();
        // Re-append at right position
        const container = document.getElementById('questionsContainer');
        const blocks    = container.querySelectorAll('.question-block');
        const refBlock  = blocks[qIndex] || null;

        const block = document.createElement('div');
        block.className = 'question-block';
        block.id        = 'q-block-' + qIndex;

        const q       = questions[qIndex];
        const letters = ['A','B','C','D'];

        let optionsHtml = q.options.map((opt, j) => `
            <div class="option-row ${q.correctOption === j ? 'is-correct' : ''}" id="opt-row-${qIndex}-${j}">
                <input type="radio" class="option-radio" name="questions[${qIndex}][correct_option_radio]"
                       ${q.correctOption === j ? 'checked' : ''}
                       onchange="setCorrect(${qIndex}, ${j})">
                <div class="option-letter">${letters[j] || (j+1)}</div>
                <input type="text" class="option-input"
                       name="questions[${qIndex}][options][${j}][text]"
                       placeholder="Option ${letters[j] || (j+1)} লিখুন..."
                       value="${escapeHtml(opt.text)}"
                       oninput="questions[${qIndex}].options[${j}].text = this.value">
                ${q.options.length > 2
                    ? `<button type="button" class="btn-remove-option" onclick="removeOption(${qIndex}, ${j})" title="মুছুন">✕</button>`
                    : '<span style="width:24px"></span>'}
            </div>
        `).join('');

        const correctHidden = `<input type="hidden" name="questions[${qIndex}][correct_option]" id="hidden-correct-${qIndex}" value="${q.correctOption >= 0 ? q.correctOption : ''}">`;

        block.innerHTML = `
            <div class="question-block-header">
                <div class="q-number-badge">${qIndex + 1}</div>
                <div class="q-label">Question ${qIndex + 1}</div>
            </div>
            <textarea class="form-control" rows="3"
                      name="questions[${qIndex}][text]"
                      placeholder="এখানে প্রশ্নটি লিখুন..."
                      oninput="questions[${qIndex}].text = this.value"
                      style="resize:vertical">${escapeHtml(q.text)}</textarea>
            <div class="q-error" id="q-error-${qIndex}">❌ প্রশ্ন লিখুন এবং সঠিক উত্তর বেছে নিন।</div>
            <div class="options-list" id="opts-${qIndex}">
                ${optionsHtml}
            </div>
            ${correctHidden}
            <button type="button" class="btn-add-option"
                    id="btn-add-opt-${qIndex}"
                    ${q.options.length >= 4 ? 'disabled' : ''}
                    onclick="addOption(${qIndex})">
                ＋ আরেকটি Option যোগ করুন
            </button>
        `;

        container.insertBefore(block, refBlock);
    }

    // ── Form validation ────────────────────────────────────
    function validateForm() {
        let valid = true;
        let firstErrorBlock = null;

        questions.forEach((q, i) => {
            const block    = document.getElementById('q-block-' + i);
            const errorEl  = document.getElementById('q-error-' + i);
            const textarea = block ? block.querySelector('textarea') : null;
            const textVal  = textarea ? textarea.value.trim() : q.text.trim();

            const hasText    = textVal.length > 0;
            const hasCorrect = q.correctOption >= 0;
            const allOptsFilled = q.options.every(o => o.text.trim().length > 0);

            if (!hasText || !hasCorrect || !allOptsFilled) {
                valid = false;
                if (block)  block.classList.add('has-error');
                if (errorEl) errorEl.classList.add('show');
                if (!firstErrorBlock) firstErrorBlock = block;
            } else {
                if (block)  block.classList.remove('has-error');
                if (errorEl) errorEl.classList.remove('show');
            }
        });

        if (!valid && firstErrorBlock) {
            firstErrorBlock.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        return valid;
    }

    // ── Utility ────────────────────────────────────────────
    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // Init preview if old value exists
    const initCount = document.getElementById('questionCount').value;
    if (initCount) updatePreview(initCount);

    // ── Auto-advance to step 2 on validation failure ──────
    @if(old('questions'))
    (function() {
        const oldQs = @json(old('questions', []));
        if (!oldQs || !oldQs.length) return;
        const name   = document.getElementById('setName').value.trim();
        const status = document.getElementById('status').value;
        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'block';
        document.getElementById('stickyName').textContent  = name;
        document.getElementById('stickyCount').textContent = oldQs.length + ' টি question';
        const sb = document.getElementById('stickyStatus');
        sb.textContent = status === 'published' ? '✅ Published' : '📝 Draft';
        sb.className   = 'badge ' + (status === 'published' ? 'badge-published' : 'badge-draft');
        loadFromOldData(oldQs);
    })();
    @endif
</script>
@endpush
