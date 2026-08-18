@extends('admin.layouts.app')
@section('content')
@include('admin.partials.crud-list', array_merge(['title' => $title], $listConfig ?? []))
@endsection
@section('scripts')
@include('admin.partials.delete-script')
@endsection
