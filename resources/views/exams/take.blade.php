@extends('layouts.student')

@section('title', 'Take Exam')

@section('content')

@php
    $totalQuestions = $questions->count();
    $answeredCount = $answers->filter(fn ($a) => $a !== null && trim((string) $a) !== '')->count();
    $submitted = $attempt->status === 'submitted';
@endphp

<div class="container py-4 exam">

    <header class="exam-hero mb-4">
        <div>
            <h1>{{ $exam->title }}</h1>
            <p>{{ $exam->course->title ?? 'Exam' }}</p>
        </div>
        <span class="exam-status">
            <i class="fas {{ $submitted ? 'fa-check-circle' : 'fa-pencil-alt' }} me-1"></i>
            {{ $submitted ? 'Submitted' : 'In progress' }}
        </span>
    </header>

    @if(session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    @if($submitted)

        <div class="exam-card text-center py-5">
            <svg class="done-check" viewBox="0 0 80 80" aria-hidden="true">
                <circle cx="40" cy="40" r="36" pathLength="1"/>
                <path d="M24 42l11 11 22-24" pathLength="1"/>
            </svg>
            <h2 class="exam-title mt-3">Exam submitted</h2>
            <p class="text-muted">Your answers have been submitted successfully.</p>

            @if($exam->results_published)
                <div class="score mt-3" data-score="{{ (float) $attempt->score }}">{{ number_format((float) $attempt->score, 2) }}</div>
                <p class="text-muted">Your score</p>
                @if((float) $attempt->score >= (float) $exam->passing_mark)
                    <span class="badge rounded-pill bg-success px-3 py-2">Passed</span>
                @else
                    <span class="badge rounded-pill bg-danger px-3 py-2">Not passed</span>
                @endif
            @else
                <div class="alert alert-info d-inline-block mt-3">Your results have not been published yet.</div>
            @endif

            <div><a href="{{ route('exams.index') }}" class="exam-btn primary mt-4">Back to exams</a></div>
        </div>

    @else

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="exam-card">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted fw-semibold">
                            Question <span id="currentNumber">1</span> of {{ $totalQuestions }}
                        </span>
                        <span class="marks"><span id="currentMarks">{{ $questions->first()->marks ?? 0 }}</span> marks</span>
                    </div>

                    <div class="track mb-4"><div id="progressBar"></div></div>

                    @foreach($questions as $index => $question)
                        <fieldset class="question-panel"
                                  data-index="{{ $index }}"
                                  data-question-id="{{ $question->id }}"
                                  data-marks="{{ $question->marks ?? 0 }}"
                                  @if($index) hidden @endif>

                            <legend class="exam-title">{{ $question->question }}</legend>

                            @if(in_array($question->type, ['true_false', 'multiple_choice']))
                                @php
                                    $choices = [];
                                    if ($question->type === 'true_false') {
                                        $choices = ['true' => 'True', 'false' => 'False'];
                                    } else {
                                        foreach (($question->options ?? []) as $key => $option) {
                                            $value = is_int($key) ? (string) $option : (string) $key;
                                            $choices[$value] = is_scalar($option) ? $option : $value;
                                        }
                                    }
                                @endphp

                                @foreach($choices as $value => $label)
                                    <label class="answer-option" style="--i: {{ $loop->index }}">
                                        <input type="radio"
                                               class="answer-input"
                                               name="answer_{{ $question->id }}"
                                               value="{{ $value }}"
                                               @checked((string) ($answers[$question->id] ?? '') === (string) $value)>
                                        <span class="bubble">{{ chr(65 + $loop->index) }}</span>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            @else
                                <textarea class="form-control answer-input"
                                          name="answer_{{ $question->id }}"
                                          rows="6"
                                          placeholder="Write your answer here...">{{ $answers[$question->id] ?? '' }}</textarea>
                            @endif
                        </fieldset>
                    @endforeach

                    <div class="small text-muted mt-3" id="saveStatus" role="status">
                        <i class="fas fa-cloud me-1"></i> Answers are saved automatically.
                    </div>

                    <div class="d-flex justify-content-between gap-2 mt-4">
                        <button type="button" class="exam-btn ghost" id="previousButton" disabled>
                            <i class="fas fa-arrow-left me-2"></i>Previous
                        </button>
                        <button type="button" class="exam-btn primary" id="nextButton">Next</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="exam-card side">
                    <div class="ring" id="ring">
                        <div><strong id="answeredCount">{{ $answeredCount }}</strong><small>of {{ $totalQuestions }} answered</small></div>
                    </div>
                    <p class="text-center text-muted small">
                        <span id="remainingCount">{{ $totalQuestions - $answeredCount }}</span> remaining
                    </p>

                    <div class="nav-grid">
                        @foreach($questions as $index => $question)
                            <button type="button"
                                    class="question-nav-btn"
                                    data-index="{{ $index }}"
                                    aria-label="Go to question {{ $index + 1 }}">{{ $index + 1 }}</button>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('exams.submit', $exam) }}" id="submitExamForm" class="mt-4">
                        @csrf
                        <button type="submit" class="exam-btn submit w-100">
                            <i class="fas fa-paper-plane me-2"></i>Submit exam
                        </button>
                    </form>
                </aside>
            </div>
        </div>

        <dialog id="confirmDialog" class="exam-dialog">
            <h2 class="exam-title">Submit your exam?</h2>
            <p id="confirmMessage"></p>
            <p id="confirmError" class="text-danger small" role="alert"></p>
            <div class="d-flex justify-content-end gap-2">
                <button type="button" class="exam-btn ghost" id="cancelSubmit">Keep working</button>
                <button type="button" class="exam-btn submit" id="confirmSubmit">Submit exam</button>
            </div>
        </dialog>

    @endif
</div>

<style>
    .exam { --navy:#0b3281; --orange:#ff7a00; --soft:#eaf0ff; --line:#dfe5f2; }

    .exam-hero { display:flex; flex-wrap:wrap; gap:12px; justify-content:space-between; align-items:center;
        padding:28px 32px; border-radius:24px; color:#fff; position:relative; overflow:hidden;
        background:linear-gradient(120deg,#071f55,var(--navy) 60%,#1c4fb8); }
    .exam-hero::after { content:""; position:absolute; right:-60px; top:-90px; width:240px; height:240px;
        border-radius:50%; border:36px solid var(--orange); opacity:.85; animation:drift 9s ease-in-out infinite alternate; }
    .exam-hero > * { position:relative; z-index:1; }
    .exam-hero h1 { font-size:1.7rem; font-weight:800; margin:0; color:#fff; }
    .exam-hero p { margin:4px 0 0; opacity:.8; }
    .exam-status { background:#fff; color:var(--navy); padding:8px 16px; border-radius:99px; font-weight:700; }

    .exam-card { background:#fff; border:1px solid var(--line); border-radius:22px; padding:28px;
        box-shadow:0 18px 40px -28px rgba(11,50,129,.45); }
    .exam-title { color:var(--navy); font-weight:800; font-size:1.3rem; line-height:1.5; }
    .marks { background:#fff0e3; color:#b85800; padding:5px 14px; border-radius:99px; font-weight:700; }
    .track { height:8px; background:var(--soft); border-radius:99px; overflow:hidden; }
    .track div { height:100%; width:0; background:linear-gradient(90deg,var(--navy),var(--orange)); transition:width .5s ease; }

    .question-panel { border:0; padding:0; margin:0; min-width:0; }
    .question-panel legend { margin-bottom:20px; }
    .question-panel.from-right { animation:fromRight .4s ease both; }
    .question-panel.from-left { animation:fromLeft .4s ease both; }

    .answer-option { display:flex; align-items:center; gap:14px; position:relative; padding:14px 16px; margin-bottom:12px;
        border:2px solid var(--line); border-radius:16px; cursor:pointer; font-weight:600;
        transition:border-color .2s, background .2s, transform .2s; }
    .from-right .answer-option, .from-left .answer-option { animation:rise .4s ease backwards; animation-delay:calc(var(--i) * 70ms); }
    .answer-option:hover { border-color:#9db2e6; transform:translateX(4px); }
    .answer-option input { position:absolute; opacity:0; }
    .bubble { flex:0 0 38px; height:38px; display:grid; place-items:center; border-radius:50%;
        background:var(--soft); color:var(--navy); font-weight:800; }
    .answer-option:has(input:checked) { background:var(--soft); border-color:var(--navy); }
    .answer-option input:checked + .bubble { background:var(--navy); color:#fff; animation:pop .35s ease; }
    .answer-option:has(input:focus-visible), .exam-btn:focus-visible, .question-nav-btn:focus-visible
        { outline:3px solid var(--orange); outline-offset:2px; }
    .question-panel textarea { border:2px solid var(--line); border-radius:16px; padding:16px; }
    .question-panel textarea:focus { border-color:var(--navy); box-shadow:0 0 0 4px var(--soft); }

    .exam-btn { display:inline-block; border:2px solid transparent; border-radius:14px; padding:11px 22px;
        font-weight:700; text-decoration:none; transition:transform .15s, box-shadow .15s; }
    .exam-btn:hover:not(:disabled) { transform:translateY(-2px); box-shadow:0 10px 20px -12px rgba(11,50,129,.7); }
    .exam-btn:disabled { opacity:.45; }
    .exam-btn.primary { background:var(--navy); color:#fff; }
    .exam-btn.ghost { background:#fff; color:var(--navy); border-color:var(--line); }
    .exam-btn.submit { background:#157347; color:#fff; }

    .side { position:sticky; top:20px; }
    .ring { --p:0; width:140px; height:140px; margin:0 auto 10px; border-radius:50%; display:grid; place-items:center;
        background:conic-gradient(var(--orange) calc(var(--p) * 1%), var(--soft) 0); }
    .ring > div { width:114px; height:114px; border-radius:50%; background:#fff; display:flex;
        flex-direction:column; justify-content:center; text-align:center; }
    .ring strong { font-size:2rem; color:var(--navy); line-height:1; }
    .ring small { color:#6c757d; font-size:.75rem; }
    .nav-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(44px,1fr)); gap:8px;
        max-height:240px; overflow:auto; padding:4px; }
    .question-nav-btn { height:44px; border-radius:12px; border:2px solid var(--line); background:#fff;
        font-weight:700; transition:all .2s; }
    .question-nav-btn.answered { background:#e7f6ec; border-color:#28a745; color:#146c43; }
    .question-nav-btn.failed { background:#fdecee; border-color:#dc3545; color:#b02a37; }
    .question-nav-btn.active { background:var(--navy); border-color:var(--navy); color:#fff; transform:scale(1.08); }

    .exam-dialog { border:0; border-radius:22px; padding:28px; width:min(440px,92vw); }
    .exam-dialog[open] { animation:pop .3s ease; }
    .exam-dialog::backdrop { background:rgba(7,31,85,.6); backdrop-filter:blur(4px); }

    .done-check { width:96px; fill:none; stroke:#198754; stroke-width:6; stroke-linecap:round; stroke-linejoin:round; }
    .done-check * { stroke-dasharray:1; animation:draw .7s ease both; }
    .done-check path { animation-delay:.5s; }
    .score { font-size:4rem; font-weight:800; color:var(--navy); }

    @keyframes fromRight { from { opacity:0; transform:translateX(30px); } }
    @keyframes fromLeft { from { opacity:0; transform:translateX(-30px); } }
    @keyframes rise { from { opacity:0; transform:translateY(14px); } }
    @keyframes pop { 50% { transform:scale(1.07); } }
    @keyframes draw { from { stroke-dashoffset:1; opacity:0; } }
    @keyframes drift { to { transform:translate(-30px,35px) rotate(30deg); } }

    @media (max-width:991px) { .side { position:static; } .exam-card { padding:20px; } }
    @media (prefers-reduced-motion:reduce) { .exam *, .exam *::after { animation:none !important; transition:none !important; } }
</style>

@if($submitted)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.querySelector('.score');
    if (!el || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const target = Number(el.dataset.score), start = performance.now();
    const tick = now => {
        const t = Math.max(0, Math.min((now - start) / 1200, 1));
        el.textContent = (target * (1 - Math.pow(1 - t, 3))).toFixed(2);
        if (t < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
});
</script>
@else
<script>
document.addEventListener('DOMContentLoaded', () => {
    const $ = id => document.getElementById(id);
    const panels = [...document.querySelectorAll('.question-panel')];
    const navButtons = [...document.querySelectorAll('.question-nav-btn')];
    const form = $('submitExamForm'), dialog = $('confirmDialog');
    const saveUrl = @json(route('exams.answer', $exam));
    const csrfToken = @json(csrf_token());

    const chains = new Map();   // one save queue per question, so saves stay in order
    const timers = new Map();   // typing delay per textarea
    const failed = new Set();
    let current = 0;

    const readAnswer = panel =>
        (panel.querySelector('input:checked') || panel.querySelector('textarea'))?.value ?? '';
    const answered = new Set(panels.filter(p => readAnswer(p).trim() !== ''));

    const setStatus = (icon, text) =>
        $('saveStatus').innerHTML = `<i class="fas ${icon} me-1"></i> ${text}`;

    function update() {
        $('answeredCount').textContent = answered.size;
        $('remainingCount').textContent = panels.length - answered.size;
        $('ring').style.setProperty('--p', panels.length ? answered.size / panels.length * 100 : 0);
        navButtons.forEach((button, i) => {
            button.classList.toggle('answered', answered.has(panels[i]));
            button.classList.toggle('failed', failed.has(panels[i]));
            button.classList.toggle('active', i === current);
        });
    }

    function show(index) {
        if (index < 0 || index >= panels.length) return;
        const direction = index < current ? 'from-left' : 'from-right';
        current = index;
        panels.forEach((panel, i) => {
            panel.hidden = i !== index;
            panel.classList.remove('from-left', 'from-right');
        });
        panels[index].classList.add(direction);
        $('currentNumber').textContent = index + 1;
        $('currentMarks').textContent = panels[index].dataset.marks;
        $('progressBar').style.width = ((index + 1) / panels.length * 100) + '%';
        $('previousButton').disabled = index === 0;
        $('nextButton').innerHTML = index === panels.length - 1
            ? 'Finish <i class="fas fa-check ms-2"></i>'
            : 'Next <i class="fas fa-arrow-right ms-2"></i>';
        update();
    }

    function save(panel) {
        clearTimeout(timers.get(panel));
        timers.delete(panel);
        const answer = readAnswer(panel);
        setStatus('fa-spinner fa-spin', 'Saving answer...');

        const request = (chains.get(panel) || Promise.resolve()).then(async () => {
            try {
                const response = await fetch(saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ question_id: panel.dataset.questionId, answer }),
                });
                if (!response.ok) throw new Error('Save failed');
                failed.delete(panel);
                answer.trim() ? answered.add(panel) : answered.delete(panel);
                setStatus('fa-check-circle text-success', 'Answer saved');
            } catch (error) {
                failed.add(panel);
                setStatus('fa-exclamation-circle text-danger', 'Could not save. Check your connection.');
            }
            update();
        });

        chains.set(panel, request);
        return request;
    }

    panels.forEach(panel => panel.querySelectorAll('.answer-input').forEach(input => {
        input.addEventListener('change', () => save(panel));
        if (input.tagName === 'TEXTAREA') {
            input.addEventListener('input', () => {
                clearTimeout(timers.get(panel));
                timers.set(panel, setTimeout(() => save(panel), 600));
            });
        }
    }));

    function askToSubmit() {
        const left = panels.filter(p => !readAnswer(p).trim()).length;
        $('confirmMessage').textContent =
            (left ? `You have ${left} unanswered question(s). ` : 'All questions are answered. ') +
            'You cannot change your answers after submitting.';
        $('confirmError').textContent = '';
        dialog.showModal();
    }

    navButtons.forEach((button, i) => button.addEventListener('click', () => show(i)));
    $('previousButton').addEventListener('click', () => show(current - 1));
    $('nextButton').addEventListener('click', () =>
        current === panels.length - 1 ? askToSubmit() : show(current + 1));
    form.addEventListener('submit', event => { event.preventDefault(); askToSubmit(); });
    $('cancelSubmit').addEventListener('click', () => dialog.close());

    $('confirmSubmit').addEventListener('click', async function () {
        this.disabled = true;
        // Send anything still waiting to be saved, and retry earlier failures.
        new Set([...timers.keys(), ...failed]).forEach(save);
        await Promise.all(chains.values());
        if (!dialog.open) { this.disabled = false; return; }
        if (failed.size) {
            $('confirmError').textContent = 'Some answers could not be saved. Please try again.';
            this.disabled = false;
            return;
        }
        form.submit();
    });

    show(0);
});
</script>
@endif

@endsection