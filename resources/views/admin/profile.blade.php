@extends('admin.layouts.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <ul class="nav nav-pills flex-column flex-md-row mb-4">
        <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="icon-base ti tabler-user me-1"></i> My Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('admin/security') }}"><i class="icon-base ti tabler-lock me-1"></i> Security</a></li>
    </ul>
    @include('admin.partials.simple-form', [
        'title' => $title,
        'backUrl' => url('admin/dashboard'),
        'formAction' => url('admin/profile/save'),
        'details' => $details,
        'fields' => [
            ['name' => 'name', 'label' => 'Visible name', 'required' => true],
            ['name' => 'email', 'label' => 'Sign-in email', 'type' => 'email', 'required' => true],
        ],
    ])
</div>
@endsection
@section('scripts')
@include('admin.partials.ajax-form-script')
@endsection
