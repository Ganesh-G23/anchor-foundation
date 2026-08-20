@extends('admin.layouts.app')
@section('content')
@php
    $uploadUrl = url('admin/common/upload_files');
    $tempBaseUrl = asset('storage/uploads/temp');
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $title }}</h5>
            <a href="{{ url('admin/cms/members/list') }}" class="btn btn-label-secondary btn-sm">Back to list</a>
        </div>
        <div class="card-body">
            <form id="ajax-form" method="POST" action="{{ url('admin/cms/members/save') }}">
                @csrf
                @if (!empty($details->id))
                    <input type="hidden" name="id" value="{{ $details->id }}">
                @endif
                <div class="col-12 ajax-msg"></div>
                <div class="row">
                    <div class="mb-3 col-md-6 ajax-field">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $details->name ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>
                    <div class="mb-3 col-md-6 ajax-field">
                        <label class="form-label">Designation <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="designation" value="{{ old('designation', $details->designation ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>
                    <div class="mb-3 col-md-12 ajax-field">
                        <label class="form-label">Short Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="short_desc" rows="3">{{ old('short_desc', $details->short_desc ?? '') }}</textarea>
                        <span class="ajax-error"></span>
                    </div>
                    <div class="mb-3 col-md-6 ajax-field">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email', $details->email ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>
                    <div class="mb-3 col-md-6 ajax-field">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" value="{{ old('phone', $details->phone ?? '') }}">
                        <span class="ajax-error"></span>
                    </div>
                    <div class="mb-3 col-md-6 ajax-field">
                        <label class="form-label">Image</label>
                        <input type="file" class="form-control" id="image_file" accept="image/*">
                        <input type="hidden" name="image" id="image" value="{{ old('image', $details->image ?? '') }}">
                        <div id="image-preview" class="mt-2">
                            @php
                                $memberImagePreview = $details->image_path ?? (!empty($details->image) ? asset('storage/uploads/members/' . $details->image) : '');
                            @endphp
                            @include('admin.partials.media-preview-item', [
                                'previewUrl' => $memberImagePreview ?? '',
                                'hiddenTarget' => '#image',
                                'previewTarget' => '#image-preview',
                                'type' => 'image',
                                'imgStyle' => 'max-height:80px;',
                            ])
                        </div>
                        <span class="ajax-error"></span>
                    </div>
                    <div class="mb-3 col-md-6 ajax-field">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="1" @selected(old('status', $details->status ?? 1) == 1)>Active</option>
                            <option value="0" @selected(old('status', $details->status ?? 1) == 0)>Inactive</option>
                        </select>
                        <span class="ajax-error"></span>
                    </div>
                    @foreach (['instagram_url' => 'Instagram', 'linkedin_url' => 'LinkedIn', 'facebook_url' => 'Facebook', 'twitter_url' => 'Twitter'] as $field => $label)
                        <div class="mb-3 col-md-6 ajax-field">
                            <label class="form-label">{{ $label }}</label>
                            <input type="text" class="form-control" name="{{ $field }}" value="{{ old($field, $details->$field ?? '') }}">
                            <span class="ajax-error"></span>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-primary submit-button">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
@include('admin.partials.media-remove-script')
@include('admin.partials.ajax-form-script')
<script>
    const uploadUrl = @json($uploadUrl);
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const tempBaseUrl = @json($tempBaseUrl);
    $('#image_file').on('change', function() {
        const file = this.files[0];
        if (!file) return;
        const formData = new FormData();
        formData.append('files[]', file);
        formData.append('_token', csrfToken);
        $.ajax({
            url: uploadUrl, type: 'POST', data: formData, processData: false, contentType: false, dataType: 'json',
            success: function(res) {
                if (res.status == 1 && res.data && res.data.length) {
                    const fileName = res.data[0].fileName;
                    $('#image').val(fileName);
                    renderMediaImagePreview('#image-preview', '#image', tempBaseUrl + '/' + fileName, 'Member', 'max-height:80px;');
                }
            }
        });
    });
</script>
@endsection
