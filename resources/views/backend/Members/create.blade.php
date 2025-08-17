@extends('backend.master')
@section('title', __('keywords.add_new_members'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.add_new_members') }}</h2>
                <div class="card shadow">
                    <div class="card-header">
                        <strong class="card-title">Form controls</strong>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.members.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name">{{ __('keywords.name') }}</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="{{ __('keywords.name') }}" value="{{ old('name') }}">
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        {{-- <x-input-error :messages="$errors->get('name')" class="mt-2" /> --}}
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="position">{{ __('keywords.position') }}</label>
                                        <input type="text" name="position" class="form-control"
                                            placeholder="{{ __('keywords.position') }}" value="{{ old('position') }}">
                                        @error('position')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        {{-- <x-input-error :messages="$errors->get('position')" class="mt-2" /> --}}
                                    </div>
                                </div>


                                <div class="col-md-12 mb-2">
                                    <div class="form-group mb-3">
                                        <div class="form-group mb-3">
                                            <label for="image">{{ __('keywords.image') }}</label>
                                            <div class="custom-file">
                                                <input type="file" name="image" class="custom-file-input"
                                                    placeholder="{{ __('keywords.image') }}" value="{{ old('image') }}"
                                                    id="customFile">
                                                @error('image')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                                <label class="custom-file-label" for="customFile">Choose
                                                    file</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="facebook">{{ __('keywords.facebook') }}</label>
                                        <input type="text" name="facebook" class="form-control"
                                            placeholder="{{ __('keywords.facebook') }}" value="{{ old('facebook') }}">
                                        @error('facebook')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        {{-- <x-input-error :messages="$errors->get('facebook')" class="mt-2" /> --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="twitter">{{ __('keywords.twitter') }}</label>
                                        <input type="text" name="twitter" class="form-control"
                                            placeholder="{{ __('keywords.twitter') }}" value="{{ old('twitter') }}">
                                        @error('twitter')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        {{-- <x-input-error :messages="$errors->get('twitter')" class="mt-2" /> --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="linkedin">{{ __('keywords.linkedin') }}</label>
                                        <input type="text" name="linkedin" class="form-control"
                                            placeholder="{{ __('keywords.linkedin') }}" value="{{ old('linkedin') }}">
                                        @error('linkedin')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        {{-- <x-input-error :messages="$errors->get('linkedin')" class="mt-2" /> --}}
                                    </div>
                                </div>

                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">{{ __('keywords.submit') }}</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->

@endsection
