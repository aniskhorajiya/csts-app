@extends('layouts.user')
@section('title', 'task')
@section('content')

<div class="container-fluid d-flex justify-content-center">
    <div class="card shadow-sm mt-5 w-100" style="max-width: 900px;">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">
                <i class="fas fa-tasks me-2"></i> Ticket List
            </h3>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th style="width: 120px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Sample data --}}
                        @php
                            $tasks = [
                                ['id' => 1, 'subject' => 'Fix login bug', 'priority' => 'high', 'status' => 'open'],
                                ['id' => 2, 'subject' => 'Update dashboard UI', 'priority' => 'medium', 'status' => 'in_progress'],
                                ['id' => 3, 'subject' => 'Prepare release note', 'priority' => 'low', 'status' => 'closed'],
                            ];

                            $priorityColors = ['low' => 'secondary', 'medium' => 'warning', 'high' => 'danger'];
                            $statusColors = ['open' => 'primary', 'in_progress' => 'info', 'closed' => 'success'];
                        @endphp

                        @foreach($tickets as $index => $ticket)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $ticket['subject'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $priorityColors[$ticket['priority']] ?? 'secondary' }}">
                                        {{ ucfirst($ticket['priority']) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $statusColors[$ticket['status']] ?? 'secondary' }}">
                                        {{ str_replace('_', ' ', ucfirst($ticket['status'])) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('user.show.ticket', $ticket->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


@endsection