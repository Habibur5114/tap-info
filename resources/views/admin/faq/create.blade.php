@extends('admin.layouts.master')
@section('faq', 'active')
@section('title') {{ $data['title'] ?? 'Faq Create' }} @endsection
@push('style')
{{-- <style>
    .hr-text {
        display: flex;
        align-items: center;
        margin: 2rem 0;
        font-size: .825rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        line-height: 1rem;
        color: #6c7a91;
        height: 1px;
    }
    .hr-text:before {
        content: "";
        margin-right: .5rem;
    }
    .hr-text:after, .hr-text:before {
        flex: 1 1 auto;
        height: 1px;
        background-color: #dce1e7;
    }
    .hr-text:after {
        content: "";
        margin-left: .5rem;
    }
</style> --}}
@endpush
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Faq Create</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.faq.index') }}">Manage Faq</a></li>
                        <li class="breadcrumb-item active">Faq Create</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h3 class="card-title"> Create Faq</h3>
                                </div>
                                <div class="col-6">
                                    <div class="float-right">
                                        <a href="{{ route('admin.faq.index') }}" class="btn btn-primary btn-sm">Back</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-4">
                            <form action="{{ route('admin.faq.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row d-flex justify-content-center">
                                    <div class="col-lg-8">
                                        {{-- <div class="hr-text col-lg-12">Information in English</div> --}}
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="title" class="form-lable">Question (English)</label>
                                                <input type="text" name="title" id="title" class="form-control"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="title_de" class="form-lable">Question (German)</label>
                                                <input type="text" name="title_de" id="title_de" class="form-control"
                                                    required>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="summernote" class="form-lable">Answer (English)</label>
                                                <textarea name="body" id="summernote" cols="30" rows="5"
                                                    class="form-control" required style="height: 150px !important;"></textarea>
                                            </div>
                                        </div>
                                        {{-- <div class="hr-text col-lg-12">Information in German</div> --}}
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="summernote" class="form-lable">Answer (German)</label>
                                                <textarea name="body_de" id="summernote" cols="30" rows="5"
                                                    class="form-control" required style="height: 150px !important;"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="is_active" class="form-lable">Status</label>
                                                <select name="is_active" id="is_active"  class="form-control">
                                                    <option value="1">Active</option>
                                                    <option value="2">Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-success">Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
