@extends('admin.layouts.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <ul class="nav nav-pills flex-column flex-md-row mb-4">
        <li class="nav-item"><a class="nav-link" href="{{ url('admin/profile') }}"><i class="icon-base ti tabler-user me-1"></i> My Profile</a></li>
        <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="icon-base ti tabler-lock me-1"></i> Security</a></li>
    </ul>
    @include('admin.partials.simple-form', [
        'title' => $title,
        'backUrl' => url('admin/dashboard'),
        'formAction' => url('admin/security/save'),
        'details' => (object) [],
        'fields' => [
            ['name' => 'current_password', 'label' => 'Current Password', 'type' => 'password', 'required' => true],
            ['name' => 'password', 'label' => 'New Password', 'type' => 'password', 'required' => true],
            ['name' => 'password_confirmation', 'label' => 'Confirm Password', 'type' => 'password', 'required' => true],
        ],
    ])
</div>
@endsection
@section('scripts')
@include('admin.partials.ajax-form-script')
@endsection
