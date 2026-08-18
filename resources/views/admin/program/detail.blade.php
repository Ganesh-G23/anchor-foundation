@extends('admin.program.layout-detail')

@section('program_tab_content')
    <div class="text-muted">
        <p class="mb-2">Program overview and synced playlist information.</p>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ url('admin/program/edit/' . ($program->id ?? '')) }}" class="btn btn-sm btn-primary">
                <i class="icon-base ti tabler-edit me-1"></i> Edit Program
            </a>
            <a href="{{ url('admin/program/detail/' . ($program->id ?? '') . '/videos') }}" class="btn btn-sm btn-label-primary">
                View Videos
            </a>
        </div>
    </div>
@endsection
