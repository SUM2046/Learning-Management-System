@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4>Assign Course to Degree & Semester</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.course-degree-semesters.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="course_id">Course</label>
                                    <select class="form-control @error('course_id') is-invalid @enderror" id="course_id" name="course_id" required>
                                        <option value="">Select Course</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                {{ $course->title }} 
                                                @if($course->course_type === 'standalone' && $course->individual_price)
                                                    - ${{ number_format($course->individual_price, 2) }}
                                                @elseif($course->course_type === 'degree')
                                                    (Degree Course)
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="degree_id">Degree</label>
                                    <select class="form-control @error('degree_id') is-invalid @enderror" id="degree_id" name="degree_id" required>
                                        <option value="">Select Degree</option>
                                        @foreach($degrees as $degree)
                                            <option value="{{ $degree->id }}" {{ old('degree_id') == $degree->id ? 'selected' : '' }}>
                                                {{ $degree->name }} ({{ $degree->duration_years }} years) - ${{ number_format($degree->price, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('degree_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="semester_id">Semester</label>
                                    <select class="form-control @error('semester_id') is-invalid @enderror" id="semester_id" name="semester_id" required>
                                        <option value="">Select Semester</option>
                                        @foreach($semesters as $semester)
                                            <option value="{{ $semester->id }}" {{ old('semester_id') == $semester->id ? 'selected' : '' }}>
                                                {{ $semester->name }} - {{ $semester->degree->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('semester_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @error('assignment')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="btn btn-primary">Assign Course</button>
                        <a href="{{ route('admin.course-degree-semesters.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection