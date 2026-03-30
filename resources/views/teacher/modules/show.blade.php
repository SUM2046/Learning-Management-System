@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Module Details</h4>
                    <div>
                        <a href="{{ route('teacher.modules.edit', $module) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('teacher.modules.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">ID</dt>
                        <dd class="col-sm-9">{{ $module->id }}</dd>

                        <dt class="col-sm-3">Title</dt>
                        <dd class="col-sm-9">{{ $module->title }}</dd>

                        <dt class="col-sm-3">Course</dt>
                        <dd class="col-sm-9">{{ $module->course->title }}</dd>

                        <dt class="col-sm-3">Description</dt>
                        <dd class="col-sm-9">{{ $module->description ?? 'N/A' }}</dd>

                        <dt class="col-sm-3">Order</dt>
                        <dd class="col-sm-9">{{ $module->order }}</dd>

                        <dt class="col-sm-3">Lessons</dt>
                        <dd class="col-sm-9">{{ $module->lessons->count() }}</dd>

                        <dt class="col-sm-3">Created At</dt>
                        <dd class="col-sm-9">{{ $module->created_at->format('Y-m-d H:i:s') }}</dd>

                        <dt class="col-sm-3">Updated At</dt>
                        <dd class="col-sm-9">{{ $module->updated_at->format('Y-m-d H:i:s') }}</dd>
                    </dl>

                    @if($module->lessons->count() > 0)
                    <h5 class="mt-4">Lessons in this Module</h5>
                    <table class="table table-striped mt-3">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($module->lessons as $lesson)
                            <tr>
                                <td>{{ $lesson->title }}</td>
                                <td>{{ $lesson->type }}</td>
                                <td>{{ $lesson->order }}</td>
                                <td>
                                    <a href="{{ route('teacher.lessons.show', $lesson) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
