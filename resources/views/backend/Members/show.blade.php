@extends('backend.master')
@section('title', __('keywords.show_members'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.show_members') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name">{{ __('keywords.name') }}</label>
                                    <p class="form-control font-weight-bold">{{ $member->name }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="position">{{ __('keywords.position') }}</label>
                                    <p class="form-control font-weight-bold">{{ $member->position }}</p>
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

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="facebook">{{ __('keywords.facebook') }}</label>
                                    <p class="form-control font-weight-bold">{{ $member->facebook }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="twitter">{{ __('keywords.twitter') }}</label>
                                    <p class="form-control font-weight-bold">{{ $member->twitter }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="linkedin">{{ __('keywords.linkedin') }}</label>
                                    <p class="form-control font-weight-bold">{{ $member->linkedin }}</p>
                                </div>
                            </div>


                        </div>

                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->

@endsection
