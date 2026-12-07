
@extends('dashboard.layouts.master')

@section('title', 'Exams - MIFFA')

@section('content')
<main class="main-content" id="main-content">
    <div class="section__content section__content--p30">
        <div class="row row-tight" style="margin-top: 16px;">
            <div class="col-md-12">

                <section class="m-card" aria-labelledby="exams-title">
                    <header class="m-card__header d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="m-card__title" id="exams-title">Exams</h2>
                            <p class="m-card__subtitle">
                                Manage examinations, schedules, and passing marks
                            </p>
                        </div>
                    </header>

                    {{-- Success message --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Validation errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-data__tool">
                        <div class="table-data__tool-left">
                            <span class="text-muted">
                                Total Exams: {{ $exams->total() }}
                            </span>
                        </div>

                        <div class="table-data__tool-right">
                            <a href="{{ route('admin.exams.create') }}"
                               class="au-btn au-btn--green au-btn--small text-decoration-none d-inline-flex align-items-center gap-1">
                                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                Create Exam
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-data2">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>Exam Title</th>
                                    <th>Course</th>
                                    <th>Exam Date</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Passing Mark</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($exams as $exam)
                                    <tr class="tr-shadow">
                                        <td>
                                            {{ $exams->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <span class="fw-bold text-dark">
                                                {{ $exam->title }}
                                            </span>

                                            @if ($exam->description)
                                                <br>
                                                <small class="text-muted">
                                                    {{ Str::limit($exam->description, 70) }}
                                                </small>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="text-muted">
                                                {{ $exam->course->title ?? 'N/A' }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($exam->start_time)->format('h:i A') }}
                                        </td>

                                        <td>
                                            @if ($exam->end_time)
                                                {{ \Carbon\Carbon::parse($exam->end_time)->format('h:i A') }}
                                            @else
                                                <span class="text-muted">Not set</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($exam->passing_mark !== null)
                                                <span class="badge bg-light text-dark border">
                                                    {{ $exam->passing_mark }}
                                                </span>
                                            @else
                                                <span class="text-muted">Not set</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="table-data-feature justify-content-end gap-1">
                                                <a href="{{ route('admin.exams.results', $exam->id) }}"
                                                    class="item"
                                                    data-bs-toggle="tooltip"
                                                    title="View Results">
                                                        <i class="fa-solid fa-chart-column text-success"></i>
                                                </a>
                                                <a href="{{ route('admin.exams.edit', $exam->id) }}"
                                                   class="item"
                                                   data-bs-toggle="tooltip"
                                                   title="Edit Exam">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>

                                                <form action="{{ route('admin.exams.destroy', $exam->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this exam?');"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="item"
                                                            type="submit"
                                                            data-bs-toggle="tooltip"
                                                            title="Delete Exam">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr class="spacer"></tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            No exams found.
                                            <a href="{{ route('admin.exams.create') }}">
                                                Create your first exam
                                            </a>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($exams->hasPages())
                        <div class="mt-3 d-flex justify-content-end">
                            {{ $exams->appends(request()->query())->links() }}
                        </div>
                    @endif

                </section>

            </div>
        </div>
    </div>
</main>
@endsection
