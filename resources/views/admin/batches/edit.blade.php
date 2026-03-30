@extends('layouts.admin')

@section('title', 'Edit Batch - ' . $batch->batch_id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Batch</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.batches.index') }}">Batches</a></li>
                        <li class="breadcrumb-item active">{{ $batch->batch_id }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit"></i> Edit Batch: {{ $batch->batch_id }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.batches.update', $batch) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="batch_id" class="form-label">Batch ID <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('batch_id') is-invalid @enderror" 
                                           id="batch_id" name="batch_id" value="{{ old('batch_id', $batch->batch_id) }}" 
                                           placeholder="e.g., CS2024, IT2024" required>
                                    @error('batch_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Unique identifier for this batch
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="degree_id" class="form-label">Degree</label>
                                    <select class="form-select @error('degree_id') is-invalid @enderror" 
                                            id="degree_id" name="degree_id">
                                        <option value="">No Degree (Standalone Courses Only)</option>
                                        @foreach($degrees as $degree)
                                            <option value="{{ $degree->id }}" {{ old('degree_id', $batch->degree_id) == $degree->id ? 'selected' : '' }}>
                                                {{ $degree->name }} ({{ $degree->duration_years }} Year(s))
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('degree_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Select a degree program or leave empty for standalone courses only
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <h6><i class="fas fa-exclamation-triangle"></i> Important Note</h6>
                            <p class="mb-0">
                                Changing the degree may affect course assignments and timetables. 
                                Please review course assignments after making changes.
                            </p>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.batches.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Batch
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection