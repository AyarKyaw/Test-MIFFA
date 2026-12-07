
@extends('dashboard.layouts.master')

@section('title', 'Exam Results - MIFFA')

@section('content')
<main class="main-content" id="main-content">
    <div class="section__content section__content--p30">
        <div class="row row-tight" style="margin-top: 16px;">
            <div class="col-md-12">

                <section class="m-card">

                    <header class="m-card__header">
                        <div>
                            <h3 class="m-card__title">Exam Results</h3>
                            <p class="m-card__subtitle">
                                {{ $exam->title }}
                            </p>
                        </div>

                         <div class="table-data__tool-right">
        <div class="table-data__tool-right">

    <form action="{{ route('admin.exams.toggleResults', $exam->id) }}"
          method="POST"
          style="display: inline-block;">
        @csrf

        @if($exam->results_published)
            <button type="submit"
                    class="au-btn au-btn--green au-btn--small"
                    onclick="return confirm('Hide exam results from students?')">
                <i class="fa-solid fa-eye-slash"></i>
                Hide Results from Students
            </button>
        @else
            <button type="submit"
                    class="au-btn au-btn--green au-btn--small"
                    onclick="return confirm('Publish exam results to students?')">
                <i class="fa-solid fa-eye"></i>
                Show Results to Students
            </button>
        @endif
    </form>

    <a href="{{ route('admin.exams.exportResults', $exam->id) }}"
    class="btn btn-success"
    style="border-radius: 6px; padding: 8px 16px;">
        <i class="fas fa-file-excel"></i>
        Export Excel
    </a>

    <a href="{{ route('admin.exams.index') }}"
       class="au-btn au-btn--green au-btn--small">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Exams
    </a>

</div>
    </div>
                    </header>

                    <div class="m-card__body">

                        {{-- Exam Information --}}
                        <div class="row mb-4">
                            <div class="col-md-3 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Course</small>
                                    <h5 class="mt-2">
                                        {{ $exam->course->title ?? 'N/A' }}
                                    </h5>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Total Questions</small>
                                    <h5 class="mt-2">
                                        {{ $exam->questions->count() }}
                                    </h5>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Passing Mark</small>
                                    <h5 class="mt-2">
                                        {{ $exam->passing_mark ?? 'N/A' }}
                                    </h5>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Total Submissions</small>
                                    <h5 class="mt-2">
                                        {{ $attempts->total() }}
                                    </h5>
                                </div>
                            </div>
                        </div>

                        {{-- Results Table --}}
                        <div class="table-responsive">
                            <table class="table table-data2">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student</th>
                                        <th>Email</th>
                                        <th>Score</th>
                                        <th>Result</th>
                                        <th>Action</th>
                                        <th>Submitted At</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($attempts as $index => $attempt)

                                        @php
                                            $passed = $exam->passing_mark !== null
                                                && $attempt->score >= $exam->passing_mark;
                                        @endphp

                                        <tr class="tr-shadow">
                                            <td>
                                                {{ $attempts->firstItem() + $index }}
                                            </td>

                                            <td>
                                                <strong>
                                                    {{ $attempt->user->name ?? 'Unknown Student' }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $attempt->user->email ?? 'N/A' }}
                                            </td>

                                            <td>
                                                <strong>
                                                    {{ number_format((float) $attempt->score, 2) }}
                                                </strong>
                                            </td>

                                            <td>
                                                @if($passed)
                                                    <span class="badge"
                                                        style="background-color: #28a745; color: #ffffff; padding: 8px 14px;">
                                                        PASSED
                                                    </span>
                                                @else
                                                    <span class="badge"
                                                        style="background-color: #dc3545; color: #ffffff; padding: 8px 14px;">
                                                        FAILED
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                <a href="{{ route('admin.exams.viewAttempt', $attempt->id) }}"
                                                class="btn btn-sm"
                                                style="background-color: #0b3281; color: #fff; border-radius: 6px; padding: 7px 16px;">
                                                    <i class="fas fa-eye me-1"></i>
                                                    View
                                                </a>
                                            </td>
                                            <td>
                                                {{ $attempt->submitted_at
                                                    ? $attempt->submitted_at->format('d M Y, h:i A')
                                                    : 'N/A' }}
                                            </td>
                                        </tr>

                                        <tr class="spacer"></tr>

                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                No students have submitted this exam yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-3">
                            {{ $attempts->links() }}
                        </div>

                    </div>
                </section>

            </div>
        </div>
    </div>
</main>
@endsection
