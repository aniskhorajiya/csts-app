@extends('layouts.user')
@section('title', 'create ticket')
@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-sm" style="width: 100%; max-width: 800px; height: 600px;">
        
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">
                <i class="fas fa-ticket-alt me-2"></i> Create Ticket
            </h3>
        </div>

        <div class="card-body overflow-auto" style="padding: 2rem;">
            <form action="{{ route('user.store.ticket') }}" method="POST" novalidate>
                @csrf

                <div class="form-group mb-3">
                    <label for="subject">Subject <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="subject"
                        id="subject"
                        class="form-control @error('subject') is-invalid @enderror"
                        value="{{ old('subject') }}"
                        placeholder="Enter ticket subject"
                        required
                    >
                    @error('subject')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="description">Description <span class="text-danger">*</span></label>
                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Describe your issue or request"
                        required
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="priority">Priority <span class="text-danger">*</span></label>
                    <select
                        name="priority"
                        id="priority"
                        class="form-control @error('priority') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Select Priority --</option>
                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group text-end">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-paper-plane me-1"></i> Submit Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
