@extends('backend.master')
@section('title', __('keywords.services'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h4 page-title">{{ __('keywords.services') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="mb-0 mr-auto">
                            Customer list
                            <span class="badge badge-soft-dark radius-50 fz-14 ml-1">2</span>
                        </h5>
                        {{-- </p> --}}
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    {{-- <th>ID</th>
                                    <th>Name</th>
                                    <th>Company</th>
                                    <th>Address</th>
                                    <th>Activate</th> --}}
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
                                        {{-- @if (isset($Services)) --}}
                                        <tr>
                                            <td>{{ $Services->firstItem() + $loop->index }}</td>
                                            <td>{{ $Service->title }}</td>
                                            <td>{{ $Service->description }}</td>
                                            <td>{{ $Service->icon }}</td>
                                            <td><span class="badge badge-pill badge-warning">Hold</span></td>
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
