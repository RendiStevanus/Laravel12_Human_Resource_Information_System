@extends('layouts.dashboard')
@section('content')
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Task</h3>
                    <p class="text-subtitle text-muted">
                        Handle detail employee task.
                    </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/dashboard">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">
                                Tasks
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Detail
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for=""><b>Title</b></label>
                        <p>{{ $task->title }}</p>
                    </div>
                    <div class="mb-3">
                        <label for=""><b>Employee</b></label>
                        <p>{{ $task->employee->fullname }}</p>
                    </div>
                    <div class="mb-3">
                        <label for=""><b>Due Date</b></label>
                        <p>
                            <span class="badge text-bg-primary">
                                {{ \Carbon\Carbon::parse($task->due_date)->format('d F Y') }}
                            </span>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label for=""><b>Status</b></label>
                        <p>
                            @if ($task->status == 'pending')
                                <span class="badge text-bg-warning">Pending</span>
                            @elseif ($task->status == 'done')
                                <span class="badge text-bg-success">Done</span>
                            @elseif ($task->status == 'in-progress')
                                <span class="badge text-bg-info">In-Progress</span>
                            @endif
                        </p>
                    </div>
                    <div class="mb-3">
                        <label for=""><b>Description</b></label>
                        <p>{{ ucwords($task->description) }}</p>
                    </div>

                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">
                        Back to list</a>
                </div>
            </div>
        </section>
    </div>
@endsection
