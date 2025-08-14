@php
    $git_count_Services = App\Models\Service::all();
@endphp
@extends('backend.master')
@section('title', __('keywords.services'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="col ml-auto mb-3">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-3">
                        <h2 class="h5 page-title">{{ __('keywords.services') }}</h2>

                        <div class="page-title-right">
                            <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><span
                                    class="fe fe-plus fe-16 mr-3"></span>{{ __('keywords.add_new') }}</a>
                        </div>
                    </div>
                </div>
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
                                                    <i
                                                        class="h5 fe fe-16  text-white mb-0">{{ count($git_count_Services) }}</i>
                                                    {{-- <i class="h5 fe fe-16  text-white mb-0">{{ count($Services) }}</i> --}}
                                                </span>
                                            </h5>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col ml-auto">
                                <div class="dropdown float-right">
                                    <form class="form-inline mr-auto searchform text-muted">
                                        <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted"
                                            type="search" placeholder="search..." aria-label="Search">
                                    </form>
                                </div>
                            </div>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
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
                                        <tr>
                                            <td>{{ $Services->firstItem() + $loop->index }}</td>
                                            <td>{{ $Service->title }}</td>
                                            <td>{{ $Service->description }}</td>
                                            <td>
                                                <i class="fe {{ $Service->icon }} fa-2x"></i>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.services.edit', ['service' => $Service]) }}"
                                                    class="btn btn-success btn-sm ">
                                                    <i class="fe fe-edit fa-2x"></i>
                                                </a>
                                                <a href="{{ route('admin.services.show', ['service' => $Service]) }}"
                                                    class="btn btn-primary btn-sm ">
                                                    <i class="fe fe-eye fa-2x"></i>
                                                </a>
                                                {{-- <a href="#" class="btn btn-danger btn-sm ml-1 ">
                                                    <i class="fe fe-trash-2 fa-2x"></i>
                                                </a> --}}
                                                {{-- <form
                                                    action="{{ route('admin.services.update', ['service' => $Service]) }}"
                                                    method="post" class="d-inline-flex">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm ml-1"
                                                        onclick="confirmDelete()">
                                                        <i class="fe fe-trash-2 fa-2x"></i>
                                                    </button>

                                                </form> --}}
                                                <form
                                                    action="{{ route('admin.services.update', ['service' => $Service]) }}"
                                                    method="post" class="d-inline-flex"
                                                    id="deleteForm-{{ $Service->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm ml-1"
                                                        onclick="confirmDelete({{ $Service->id }})">
                                                        <i class="fe fe-trash-2 fa-2x"></i>
                                                    </button>

                                                </form>

                                                {{-- <a href="#" class="btn btn-danger btn-sm ml-1 ">
                                                    <i class="fe fe-trash-2 fa-2x"></i>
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

    <script>
        // function confirmDelete(id) {
        //     alert("hbfsd");
        // }
        // function confirmDelete(id) {
        //     alert("your id is " + id);
        // }
        // function confirmDelete(id) {
        //     if (confirm("Are you Sure Want to delete this record ?")) {
        //         alert("confirm");
        //     }
        // }
        function confirmDelete(id) {
            if (confirm("Are you Sure Want to delete this record ?")) {
                document.getElemetById('deleteForm-' + id).submit();
            }
        }
    </script>
@endsection
