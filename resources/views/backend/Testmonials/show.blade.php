@extends('backend.master')
@section('title', __('keywords.show_testmonial'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.show_testmonial') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name">{{ __('keywords.name') }}</label>
                                    <p class="form-control font-weight-bold">{{ $testmonial->name }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="position">{{ __('keywords.position') }}</label>
                                    <p class="form-control font-weight-bold">{{ $testmonial->position }}</p>
                                </div>
                            </div>
                            {{-- <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="image">{{ __('keywords.image') }}</label>
                                    <p class="form-control font-weight-bold">{{ $testmonial->image }}</p>
                                </div>
                            </div> --}}

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="image">{{ __('keywords.image') }}</label>
                                    <div class="row mb-3">
                                        <div class="col"><img src="{{ asset("storage/testmonials/$testmonial->image") }}"
                                                alt="..." width="150px" class="img-fluid rounded"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="description">{{ __('keywords.description') }}</label>
                                    <p class="form-control font-weight-bold">{{ $testmonial->description }}</p>
                                </div>
                            </div>

                            {{-- <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="position">{{ __('keywords.position') }}</label>
                                    <div class="h3 mt-2">
                                        <a href="#" class="btn btn-danger ml-1 ">
                                            <i class="font-weight-bold fe {{ $testmonial->position }} fa-2x"></i>
                                        </a>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="icon">{{ __('keywords.icon') }}</label>
                                    <div class="h3 mt-2">
                                        <a href="#" class="btn btn-danger ml-1 ">
                                            <i class="font-weight-bold fe {{ $testmonial->image }} fa-2x"></i>
                                        </a>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="description">{{ __('keywords.description') }}</label>
                                    <p class="form-control font-weight-bold">{{ $testmonial->description }}</p>
                                </div>
                            </div> --}}

                        </div>

                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->

@endsection
