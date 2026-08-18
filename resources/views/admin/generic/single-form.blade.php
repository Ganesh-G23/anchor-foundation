@extends('admin.layouts.app')
@section('content')
@include('admin.partials.simple-form', array_merge(['title' => $title], $formConfig ?? []))
@endsection
@section('scripts')
@include('admin.partials.ajax-form-script')
@endsection
