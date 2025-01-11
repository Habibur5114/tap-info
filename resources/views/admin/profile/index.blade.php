@extends('admin.layouts.master')
@section('title') {{ $data['title'] ?? 'Profile' }} @endsection
@php
    $user= Auth::user();
@endphp
@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row d-flex justify-content-center">
                <div class="col-md-4 card card-info card-outline">
                    <div class="card-body box-profile position-relative">
                        <a href="{{route('admin.profile.edit')}}" class="position-absolute"
                            style="right: 0; top: 5px;" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <div class="text-center">
                            <img class="profile-user-img img-fluid img-circle"
                                src="{{getProfile(auth()->user()->image)}}" alt="{{$user->name}}">
                        </div>
                        <ul class="list-group list-group-unbordered mb-3 mt-3">
                            <li class="list-group-item border-top-0">
                                <b>{{__('main.name')}}</b> <a class="float-right">{{$user->name}}</a>
                            </li>
                            <li class="list-group-item">
                                <b>{{__('main.email')}}</b> <a class="float-right">{{$user->email}}</a>
                            </li>
                            <li class="list-group-item">
                                <b>{{__('main.role')}}</b> <a class="float-right">
                                    @foreach ($roles as $role)
                                        {{ $user->hasRole($role->name) ? ucfirst($role->name) : '' }}
                                    @endforeach</a>
                            </li>
                            @if(!empty($user->phone))
                            <li class="list-group-item">
                                <b>{{__('main.phone')}}</b> <a class="float-right">+{{$user->phone}}</a>
                            </li>
                            @endif
                        </ul>
                        {{-- <a href="{{route('user.setting')}}" class="btn btn-success btn-block"><b>Edit</b></a> --}}
                    </div>
                </div>

                {{-- <div class="col-md-9">
                    <div class="card">
                        <div class="card-body">
                            <form action="#" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="image" class="form-label">Profile Photo</label>
                                            <input type="file" name="image" id="image" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" name="name" id="name" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="text" name="email" id="email" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div> --}}

            </div>
        </div>
    </div>
</div>
@endsection
