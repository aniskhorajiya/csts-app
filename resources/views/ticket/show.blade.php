{{-- @extends('layouts.user')
@section('title', 'ticket show')
@section('content')
<div class="container-fluid d-flex justify-content-center">
    <div class="card shadow-sm mt-5 w-100" style="max-width: 800px;">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">
                <i class="fas fa-ticket-alt me-2"></i> Ticket Details
            </h3>
            <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="card-body p-4">
            @php
                // Example data (replace with DB data)
                $ticket = [
                    'subject' => 'Fix login bug',
                    'description' => 'Users are unable to log in due to incorrect session handling. This issue affects all browsers.',
                    'priority' => 'high',
                    'status' => 'open'
                ];

                $priorityColors = ['low' => 'secondary', 'medium' => 'warning', 'high' => 'danger'];
                $statusColors = ['open' => 'success', 'in progress' => 'info', 'closed' => 'dark'];

                // Example chat messages
                $messages = [
                    ['sender' => 'Admin', 'message' => 'Hello, we are looking into your issue.', 'time' => '10:30 AM'],
                    ['sender' => 'User', 'message' => 'Thanks, please fix it soon.', 'time' => '10:32 AM'],
                ];
            @endphp

            <div class="mb-3">
                <strong>Subject:</strong>
                <p class="mb-0">{{ $ticket['subject'] }}</p>
            </div>

            <div class="mb-3">
                <strong>Description:</strong>
                <p class="mb-0">{{ $ticket['description'] }}</p>
            </div>

            <div class="mb-3">
                <strong>Priority:</strong>
                <span class="badge bg-{{ $priorityColors[$ticket['priority']] ?? 'secondary' }}">
                    {{ ucfirst($ticket['priority']) }}
                </span>
            </div>

            <div class="mb-3">
                <strong>Status:</strong>
                <span class="badge bg-{{ $statusColors[$ticket['status']] ?? 'secondary' }}">
                    {{ ucfirst($ticket['status']) }}
                </span>
            </div>

            <hr>

            <!-- Comments / Chat -->
            <h5 class="mb-3">Comments / Replies</h5>
            <div class="border rounded p-3 mb-3" style="background: #f9f9f9; max-height: 250px; overflow-y: auto;">
                @foreach($messages as $msg)
                    <div class="mb-2">
                        <strong>{{ $msg['sender'] }}</strong>
                        <small class="text-muted">{{ $msg['time'] }}</small>
                        <p class="mb-1">{{ $msg['message'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Reply Form -->
            <form method="POST" action="#">
                @csrf
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Type your reply..." required>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-paper-plane"></i> Send
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection --}}

{{-- resources/views/tickets/show.blade.php --}}
@extends('layouts.user')

@section('title', 'View Ticket')

{{-- @section('content') --}}
{{-- resources/views/tickets/show.blade.php --}}
{{-- @extends('adminlte::page')

@section('title', 'View Ticket')

@section('content_header')
@stop --}}

@section('content')
<div class="card shadow-sm mx-auto mt-4" style="max-width: 800px;">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0">🎫 Ticket Details</h3>
    </div>

    <div class="card-body p-4">
        <!-- Ticket Info -->
        <div class="mb-4">
            <p><strong>Subject:</strong> Cannot log into account</p>
            <p><strong>Description:</strong> I am unable to log into my account since yesterday. It says invalid credentials, but I’m sure the password is correct.</p>
            <p><strong>Priority:</strong> <span class="badge bg-danger">High</span></p>
            <p><strong>Status:</strong> <span class="badge bg-warning text-dark">Open</span></p>
        </div>

        <hr>

        <!-- Comment Section -->
        <h5 class="mb-3">💬 Comments</h5>
        <div class="list-group mb-4" id="comment-list">
            <div class="list-group-item">
                <strong>Admin:</strong> Please try resetting your password.
                <button class="btn btn-sm btn-link text-primary reply-btn float-end">Reply</button>
            </div>
            <div class="list-group-item">
                <strong>User:</strong> I tried that but still no luck.
                <button class="btn btn-sm btn-link text-primary reply-btn float-end">Reply</button>
            </div>
        </div>

        <!-- Hidden Reply Box -->
        <div id="reply-box" class="mt-3 mb-3" style="display:none;">
            <textarea class="form-control mb-2" placeholder="Type your reply..."></textarea>
            <button class="btn btn-success btn-sm">Send Reply</button>
            <button class="btn btn-secondary btn-sm" id="cancel-reply">Cancel</button>
        </div>
    </div>
</div>

<script>
    const replyBtns = document.querySelectorAll('.reply-btn');
    const replyBox = document.getElementById('reply-box');
    const cancelReply = document.getElementById('cancel-reply');
    let currentReplyTo = null;

    replyBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            currentReplyTo = e.target.closest('.list-group-item');
            currentReplyTo.after(replyBox);
            replyBox.style.display = 'block';
            replyBox.scrollIntoView({ behavior: 'smooth' });
        });
    });

    cancelReply.addEventListener('click', () => {
        replyBox.style.display = 'none';
    });
</script>


@endsection

{{-- @section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.reply-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                let form = document.getElementById('reply-form-' + this.dataset.id);
                form.classList.toggle('d-none');
            });
        });
    });
</script>
@endsection --}}

{{-- @section('content')
<div class="card shadow-sm mx-auto mt-4" style="max-width: 800px;">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0">🎫 Ticket Details</h3>
    </div>

    <div class="card-body p-4">
        <!-- Ticket Info -->
        <div class="mb-4">
            <h5><strong>Subject:</strong> Cannot log into account</h5>
            <p><strong>Description:</strong> I am unable to log into my account since yesterday. It says invalid credentials, but I’m sure the password is correct.</p>
            <p><strong>Priority:</strong> <span class="badge bg-danger">High</span></p>
            <p><strong>Status:</strong> <span class="badge bg-warning text-dark">Open</span></p>
        </div>

        <!-- Comments Section -->
        <h5 class="mb-3">💬 Comments</h5>
        <div class="list-group mb-4">
            <div class="list-group-item">
                <strong>Admin:</strong> Please try resetting your password.
                <button class="btn btn-sm btn-link text-primary reply-btn float-end">Reply</button>
            </div>
            <div class="list-group-item">
                <strong>User:</strong> I tried that but still no luck.
                <button class="btn btn-sm btn-link text-primary reply-btn float-end">Reply</button>
            </div>
        </div>

        <!-- Hidden Reply Box -->
        <div id="reply-box" class="mt-3" style="display:none;">
            <textarea class="form-control mb-2" placeholder="Type your reply..."></textarea>
            <button class="btn btn-success btn-sm">Send Reply</button>
            <button class="btn btn-secondary btn-sm" id="cancel-reply">Cancel</button>
        </div>
    </div>
</div>

<script>
    const replyBtns = document.querySelectorAll('.reply-btn');
    const replyBox = document.getElementById('reply-box');
    const cancelReply = document.getElementById('cancel-reply');

    replyBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            replyBox.style.display = 'block';
            replyBox.scrollIntoView({ behavior: 'smooth' });
        });
    });

    cancelReply.addEventListener('click', () => {
        replyBox.style.display = 'none';
    });
</script>

@endsection --}}

