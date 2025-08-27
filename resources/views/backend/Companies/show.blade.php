@extends('backend.master')
@section('title', __('keywords.show_Companies'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.show_Companies') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="row">




                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="image">{{ __('keywords.image') }}</label>
                                    <div class="row mb-3">
                                        <div class="col"><img src="{{ asset("storage/Companies/$company->image") }}"
                                                alt="..." width="150px" class="img-fluid rounded"></div>
                                    </div>
                                </div>
                            </div>


                        </div>

                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->

@endsection
