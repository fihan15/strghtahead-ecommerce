@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">

        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit User</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="{{ route('admin.users') }}">
                        <div class="text-tiny">Users</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Edit</div>
                </li>
            </ul>
        </div>

        <div class="wg-box">
            <div class="col-lg-12">
                <div class="page-content my-account__edit">
                    <div class="my-account__edit-form">
                        @if ($errors->any())
                            <div class="alert alert-danger mb-3">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.user.update') }}"
                            method="POST"
                            class="form-new-product form-style-1">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="id" value="{{ $user->id }}">

                            {{-- NAME --}}
                            <fieldset class="name">
                                <div class="body-title">
                                    Name <span class="tf-color-1">*</span>
                                </div>
                                <input class="flex-grow"
                                    type="text"
                                    placeholder="Full Name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    required>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </fieldset>

                            {{-- MOBILE --}}
                            <fieldset class="name">
                                <div class="body-title">
                                    Mobile Number <span class="tf-color-1">*</span>
                                </div>
                                <input class="flex-grow"
                                    type="text"
                                    placeholder="Mobile Number"
                                    name="mobile"
                                    value="{{ old('mobile', $user->mobile) }}"
                                    required>
                                @error('mobile')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </fieldset>

                            {{-- EMAIL --}}
                            <fieldset class="name">
                                <div class="body-title">
                                    Email Address <span class="tf-color-1">*</span>
                                </div>
                                <input class="flex-grow"
                                    type="email"
                                    placeholder="Email Address"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    required>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </fieldset>

                            {{-- PASSWORD RESET --}}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="my-3">
                                        <h5 class="text-uppercase mb-0">Reset Password</h5>
                                        <small class="text-danger">
                                            Leave blank if you don’t want to reset password
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <fieldset class="name">
                                        <div class="body-title pb-3">New password</div>
                                        <input class="flex-grow"
                                            type="password"
                                            placeholder="New password"
                                            name="password">
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </fieldset>
                                </div>

                                <div class="col-md-12">
                                    <fieldset class="name">
                                        <div class="body-title pb-3">Confirm new password</div>
                                        <input class="flex-grow"
                                            type="password"
                                            placeholder="Confirm new password"
                                            name="password_confirmation">
                                    </fieldset>
                                </div>

                                <div class="col-md-12">
                                    <div class="my-3">
                                        <button type="submit"
                                                class="btn btn-primary tf-button w208">
                                            Update User
                                        </button>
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

@endsection