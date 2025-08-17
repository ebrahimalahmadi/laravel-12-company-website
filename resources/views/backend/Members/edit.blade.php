@extends('backend.master')
@section('title', __('keywords.edit_members'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.edit_members') }}</h2>
                <div class="card shadow">
                    <div class="card-header">
                        <strong class="card-title">Form controls</strong>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.members.update', ['member' => $member]) }}" method="post"
                            enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name">{{ __('keywords.name') }}</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="{{ __('keywords.name') }}" value="{{ $member->name }}">
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="position">{{ __('keywords.position') }}</label>
                                        <input type="text" name="position" class="form-control"
                                            placeholder="{{ __('keywords.position') }}" value="{{ $member->position }}">
                                        @error('position')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="image">{{ __('keywords.image') }}</label>
                                        <div class="row mb-3">
                                            <div class="col"><img src="{{ asset("storage/members/$member->image") }}"
                                                    alt="..." width="150px" class="img-fluid rounded"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label for="image">{{ __('keywords.image') }}</label>
                                    <input type="file" name="image" class="form-control-file">
                                </div>



                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="facebook">{{ __('keywords.facebook') }}</label>
                                        <input type="text" name="facebook" class="form-control"
                                            placeholder="{{ __('keywords.facebook') }}" value="{{ $member->facebook }}">
                                        @error('facebook')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="twitter">{{ __('keywords.twitter') }}</label>
                                        <input type="text" name="twitter" class="form-control"
                                            placeholder="{{ __('keywords.twitter') }}" value="{{ $member->twitter }}">
                                        @error('twitter')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="linkedin">{{ __('keywords.linkedin') }}</label>
                                        <input type="text" name="linkedin" class="form-control"
                                            placeholder="{{ __('keywords.linkedin') }}" value="{{ $member->linkedin }}">
                                        @error('linkedin')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">{{ __('keywords.Update') }}</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->

@endsection
