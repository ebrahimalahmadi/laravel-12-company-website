@extends('backend.master')
@section('title', __('keywords.services'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h4 page-title">{{ __('keywords.services') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="toolbar row mb-3">
                            <div class="col">
                                <form class="form-inline">
                                    <div class="form-row">
                                        <div class="form-group col-auto">
                                            <h5 class="mb-0 mr-auto">
                                                Service list
                                                <span class="mx-3 circle circle-sm bg-primary">
                                                    <i class="h5 fe fe-16  text-white mb-0">{{ count($Services) }}</i>
                                                </span>
                                            </h5>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col ml-auto">
                                <div class="dropdown float-right">
                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                        data-target="#eventModal"><span class="fe fe-plus fe-16 mr-3"></span>New
                                        Service</button>
                                </div>
                            </div>
                        </div>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <th>{{ __('keywords.title') }}</th>
                                    <th>{{ __('keywords.description') }}</th>
                                    <th width="15%">{{ __('keywords.icon') }}</th>
                                    <th width="15%">{{ __('keywords.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($Services) > 0)
                                    @foreach ($Services as $key => $Service)
                                        {{-- <tr>
                                            <td>{{ $Services->firstItem() + $loop->index }}</td>
                                            <td>{{ $Service->title }}</td>
                                            <td>{{ $Service->description }}</td>
                                            <td>{{ $Service->icon }}</td>
                                            <td><span class="badge badge-pill badge-warning">Hold</span></td>
                                        </tr> --}}
                                        <tr>
                                            <td>{{ $Services->firstItem() + $loop->index }}</td>
                                            <td>{{ $Service->title }}</td>
                                            <td>{{ $Service->description }}</td>
                                            <td>
                                                <i class=" {{ $Service->icon }} fa-2x"></i>
                                            </td>
                                            {{-- <td><span class="badge badge-pill badge-warning">Hold</span></td> --}}
                                            <td>
                                                <div class="d-inline-flex ">

                                                    {{-- <a href="#"class="btn btn-sm btn-primary">
                                                        aa
                                                        <div class="p-3"><span class="fe fe-24 fe-edit"></span></div>
                                                    </a> --}}

                                                    <a href="">

                                                        <div class="p-3"><span class="fe fe-24 fe-edit"></span></div>
                                                    </a>
                                                    {{-- <a href="">

                                                        <div class="p-3"><span class="fe fe-24 fe-edit"></span></div>
                                                    </a> --}}
                                                    <a href="">

                                                        <div class="p-3"><span class="fe fe-24 fe-edit"></span></div>
                                                    </a>
                                                    <a href="">

                                                        <div class="p-3"><span class="fe fe-24 fe-edit"></span></div>
                                                    </a>
                                                </div>
                                                {{-- <div class="p-3"><span class="fe fe-24 fe-edit"></span></div> --}}
                                                {{--                                                 
                                                <a href="#">
                                                    <i class="fa fe-edit fa-2x"></i>
                                                </a> --}}
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="100%">
                                            <div class="alert alert-danger">{{ __('keywords.no_records_found') }}</div>
                                        </td>
                                    </tr>

                                @endif
                            </tbody>
                        </table>
                        {{ $Services->render('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->

@endsection
