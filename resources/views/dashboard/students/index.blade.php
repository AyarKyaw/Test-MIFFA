@extends('layouts.student')

@section('title', 'Dashboard | MIFFA ACADEMY')

@section('content')

@php
    $progress = max(0, min(100, (int) round($overallProgress ?? 0)));
    $lessons = collect($unfinishedLessons ?? []);
    $nextLesson = $lessons->firstWhere('status_label', 'In Progress') ?? $lessons->first();
    $classes = collect($upcomingClasses ?? []);
    $exams = collect($recentExamResults ?? []);
    $homework = collect($recentHomework ?? []);
    $badges = collect($achievements ?? []);
@endphp

<div class="dash p-2">

    {{-- Welcome and progress --}}
    <header class="hero mb-4">
        <div class="hero-text">
            <h1>Hello, {{ auth()->user()->name ?? 'Student' }}! 👋</h1>

            @if(!empty($activeCourse))
                <p>You are studying <strong>{{ $activeCourse->title }}</strong></p>
                @if($nextLesson)
                    <a href="{{ route('courses.learn', [$activeCourse->id, 'lesson' => $nextLesson->id]) }}" class="hero-btn">
                        <i class="fas fa-play me-2"></i>Continue: {{ \Illuminate\Support\Str::limit($nextLesson->title, 35) }}
                    </a>
                @endif
            @else
                <p>Welcome back! Your courses and tasks are below.</p>
            @endif
        </div>

        @if(!empty($activeCourse))
            <div class="ring" role="img" aria-label="{{ $progress }}% of course completed">
                <svg viewBox="0 0 120 120">
                    <circle class="ring-bg" cx="60" cy="60" r="52"/>
                    @if($progress > 0)
                        <circle class="ring-fill" cx="60" cy="60" r="52" pathLength="100" style="stroke-dasharray: {{ $progress }} 100"/>
                    @endif
                </svg>
                <div><strong>{{ $progress }}%</strong><span>completed</span></div>
            </div>
        @endif
    </header>

    <div class="row g-4">
        <div class="col-12 col-lg-8">

            {{-- Up next --}}
            @if(!empty($activeCourse) && $lessons->isNotEmpty())
                <section class="panel">
                    <h2><i class="fas fa-book-open"></i> Up next <span class="count">{{ $lessons->count() }}</span></h2>
                    <div class="scroll">
                        @foreach($lessons as $lesson)
                            @php $active = $lesson->status_label === 'In Progress'; @endphp
                            <a href="{{ route('courses.learn', [$activeCourse->id, 'lesson' => $lesson->id]) }}" class="lesson {{ $active ? 'active' : '' }}">
                                <span class="icon"><i class="fas {{ $active ? 'fa-play' : 'fa-book' }}"></i></span>
                                <span class="grow">
                                    <strong>{{ $lesson->title }}</strong>
                                    <small>{{ $lesson->status_label }}</small>
                                </span>
                                <span class="go">{{ $active ? 'Resume' : 'Open' }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Upcoming classes --}}
            @if($classes->isNotEmpty())
                <section class="panel">
                    <h2><i class="fas fa-calendar-alt"></i> Upcoming classes</h2>
                    @foreach($classes as $class)
                        <div class="class-row">
                            <div class="date {{ $loop->first ? 'first' : '' }}">
                                @if($class->scheduled_at)
                                    <strong>{{ $class->scheduled_at->format('d') }}</strong>
                                    <span>{{ $class->scheduled_at->format('M') }}</span>
                                @else
                                    <i class="fas fa-clock"></i>
                                @endif
                            </div>
                            <div class="grow">
                                <strong>{{ $class->title }}</strong>
                                <small><i class="far fa-clock me-1"></i>{{ $class->formatted_time ?? $class->scheduled_at?->format('M d, Y - h:i A') ?? 'Upcoming' }}</small>
                                <small><i class="fas fa-map-marker-alt me-1"></i>{{ $class->location ?? 'Online / Main Campus' }}</small>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            @if(empty($activeCourse) && $classes->isEmpty() && $homework->isEmpty())
                <section class="panel text-center py-5">
                    <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                    <h5 class="fw-bold">No active enrolments found</h5>
                    <p class="text-muted mb-0">You are currently not enrolled in any active courses or classes.</p>
                </section>
            @endif
        </div>

        <div class="col-12 col-lg-4">

            {{-- Exam results --}}
            @if($exams->isNotEmpty())
                <section class="panel">
                    <h2><i class="fas fa-clipboard-check"></i> Exam results</h2>
                    @foreach($exams as $attempt)
                        @php
                            $published = (bool) ($attempt->exam->results_published ?? false);
                            $passed = $attempt->exam
                                && $attempt->exam->passing_mark !== null
                                && $attempt->score >= $attempt->exam->passing_mark;
                        @endphp
                        <div class="result {{ ! $published ? 'wait' : ($passed ? 'pass' : 'fail') }}">
                            <div class="score">{{ $published ? (float) $attempt->score : '–' }}</div>
                            <div class="grow">
                                <strong>{{ $attempt->exam->title ?? 'Exam' }}</strong>
                                <small>{{ $attempt->submitted_at?->format('d M Y, h:i A') ?? 'Submitted' }}</small>
                            </div>
                            <span class="tag">{{ ! $published ? 'Pending' : ($passed ? 'Passed' : 'Failed') }}</span>
                        </div>
                    @endforeach
                </section>
            @endif

            {{-- Homework --}}
            @if($homework->isNotEmpty())
                <section class="panel">
                    <h2><i class="fas fa-file-signature"></i> Recent homework</h2>
                    @foreach($homework as $lesson)
                        @php
                            $score = $lesson->pivot->quiz_score ?? null;
                            $status = $lesson->pivot->status ?? ($score !== null ? 'graded' : 'submitted');
                            $file = $lesson->pivot->file_path ?? $lesson->pivot->homework_file ?? $lesson->pivot->homework_file_path ?? null;
                            $updatedAt = $lesson->pivot->updated_at ?? $lesson->pivot->created_at ?? null;
                            $courseId = $lesson->pivot->course_id ?? $activeCourse->id ?? null;
                        @endphp
                        <div class="homework">
                            <div class="d-flex justify-content-between gap-2">
                                <strong>{{ $lesson->title }}</strong>
                                <span class="tag {{ $score !== null ? 'green' : '' }}">
                                    {{ $score !== null ? $score . '/' . ($lesson->total_marks ?? 100) : ucfirst($status) }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small>{{ $updatedAt ? \Carbon\Carbon::parse($updatedAt)->diffForHumans() : 'Recently' }}</small>
                                <div class="d-flex gap-3">
                                    @if($file)
                                        <a href="{{ Storage::url($file) }}" target="_blank" rel="noopener"><i class="fas fa-paperclip me-1"></i>File</a>
                                    @endif
                                    @if($courseId)
                                        <a href="{{ route('courses.learn', [$courseId, 'lesson' => $lesson->id]) }}">Go to lesson</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            {{-- Achievements --}}
            @if($badges->isNotEmpty())
                <section class="panel">
                    <h2><i class="fas fa-trophy"></i> Achievements</h2>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($badges as $achievement)
                            <div class="medal">
                                <span>{{ $achievement->icon ?? '🏆' }}</span>
                                <small>{{ $achievement->name }}</small>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</div>

<style>
    .dash { --navy:#0b3281; --orange:#ff7a00; --soft:#eef3ff; --line:#e3e8f4; color:#1d2540; }
    .dash .hero { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:24px; padding:32px;
        border-radius:24px; color:#fff; background:linear-gradient(120deg,#071f55,var(--navy) 60%,#1c4fb8); }
    .dash .hero-text { flex:1 1 260px; min-width:0; }
    .dash .hero h1 { color:#fff; font-size:1.9rem; font-weight:800; }
    .dash .hero p { font-size:1.05rem; opacity:.9; }
    .dash .hero-btn { display:inline-block; background:var(--orange); color:#1b1000; font-weight:700; padding:12px 22px;
        border-radius:14px; text-decoration:none; transition:transform .2s; }
    .dash .hero-btn:hover { transform:translateY(-3px); }
    .dash .ring { position:relative; width:150px; height:150px; margin:auto; }
    .dash .ring svg { transform:rotate(-90deg); fill:none; stroke-width:12; }
    .dash .ring-bg { stroke:rgba(255,255,255,.18); }
    .dash .ring-fill { stroke:var(--orange); stroke-linecap:round; animation:fill 1.2s ease-out; }
    .dash .ring > div { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; }
    .dash .ring strong { font-size:2rem; line-height:1; }
    @keyframes fill { from { stroke-dasharray:0 100; } }

    .dash .panel { background:#fff; border:1px solid var(--line); border-radius:20px; padding:22px; margin-bottom:24px; }
    .dash .panel h2 { display:flex; align-items:center; gap:10px; font-size:1.15rem; font-weight:800; color:var(--navy); margin-bottom:16px; }
    .dash .count { margin-left:auto; background:var(--soft); border-radius:99px; padding:2px 12px; font-size:.9rem; }
    .dash .grow { flex:1; min-width:0; }
    .dash .grow strong, .dash .grow small { display:block; overflow-wrap:anywhere; }
    .dash small { color:#5d6680; }
    .dash .scroll { max-height:390px; overflow:auto; }

    .dash .lesson { display:flex; align-items:center; gap:14px; padding:14px; margin-bottom:10px; border:1px solid var(--line);
        border-radius:14px; color:inherit; text-decoration:none; transition:border-color .2s, background .2s; }
    .dash .lesson:hover { border-color:var(--navy); background:var(--soft); }
    .dash .lesson.active { border-color:var(--orange); background:#fff6ec; }
    .dash .icon { width:42px; height:42px; flex:0 0 42px; display:grid; place-items:center; border-radius:12px; background:var(--soft); color:var(--navy); }
    .dash .active .icon { background:var(--orange); color:#fff; }
    .dash .go { background:var(--navy); color:#fff; border-radius:99px; padding:6px 16px; font-size:.85rem; font-weight:700; }

    .dash .class-row, .dash .result { display:flex; align-items:center; gap:14px; padding:12px 0; border-top:1px solid var(--line); }
    .dash .date { width:60px; height:64px; flex:0 0 60px; display:flex; flex-direction:column; align-items:center; justify-content:center;
        border-radius:14px; background:var(--soft); color:var(--navy); }
    .dash .date strong { font-size:1.4rem; line-height:1; }
    .dash .date.first { background:var(--navy); color:#fff; }

    .dash .result { --tone:#146c43; --tint:#e3f3ea; }
    .dash .result.fail { --tone:#b02a37; --tint:#fbe7e9; }
    .dash .result.wait { --tone:#7a5a00; --tint:#fff3cd; }
    .dash .score { width:54px; height:54px; flex:0 0 54px; display:grid; place-items:center; border-radius:50%; background:var(--tint); color:var(--tone); font-weight:800; }
    .dash .tag { align-self:flex-start; white-space:nowrap; border-radius:99px; padding:3px 12px; font-size:.78rem; font-weight:700;
        background:var(--tint,#fff3cd); color:var(--tone,#7a5a00); }
    .dash .result .tag { align-self:center; }
    .dash .tag.green { background:#e3f3ea; color:#146c43; }
    .dash .homework { padding:12px 0; border-top:1px solid var(--line); }
    .dash .homework a { color:var(--navy); font-size:.85rem; font-weight:700; text-decoration:none; }
    .dash .medal { width:80px; text-align:center; }
    .dash .medal span { width:56px; height:56px; margin:0 auto 6px; display:grid; place-items:center; border-radius:50%; background:#fff3cd; font-size:1.6rem; }

    @media (max-width:575px) { .dash .hero { padding:22px; } .dash .go { display:none; } }
    @media (prefers-reduced-motion:reduce) { .dash * { animation:none !important; transition:none !important; } }
</style>
@endsection