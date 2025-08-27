@extends('backend.master')
@section('title', __('keywords.add_new_Companies'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.add_new_Companies') }}</h2>
                <div class="card shadow">
                    <div class="card-header">
                        <strong class="card-title">Form controls</strong>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.companies.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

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
