@php
    $git_count_Companies = App\Models\Company::all();
@endphp
@extends('backend.master')
@section('title', __('keywords.Companies'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="col ml-auto mb-3">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-3">
                        <h2 class="h5 page-title">{{ __('keywords.Companies') }}</h2>

                        <div class="page-title-right">
                            <a href="{{ route('admin.companies.create') }}" class="btn btn-primary">
                                <span class="fe fe-plus fe-16 mr-3"></span>{{ __('keywords.add_new_Companies') }}
                            </a>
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
                                                Companies list
                                                <span class="mx-3 circle circle-sm bg-primary">
                                                    <i
                                                        class="h5 fe fe-16 text-white mb-0">{{ count($git_count_Companies) }}</i>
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

                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <th width="23%">{{ __('keywords.image') }}</th>
                                    <th width="5%">{{ __('keywords.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($Companies) > 0)
                                    @foreach ($Companies as $key => $Company)
                                        <tr>
                                            <td>{{ $Companies->firstItem() + $loop->index }}</td>
                                            <td>
                                                <img class="img-fluid"
                                                    src="{{ asset("storage/Companies/$Company->image") }}" alt="#"
                                                    width="70px">

                                            </td>
                                            <td>
                                                <a href="{{ route('admin.companies.edit', ['company' => $Company->id]) }}"
                                                    class="btn btn-success btn-sm ">
                                                    <i class="fe fe-edit fa-2x"></i>
                                                </a>
                                                <a href="{{ route('admin.companies.show', ['company' => $Company->id]) }}"
                                                    class="btn btn-primary btn-sm ">
                                                    <i class="fe fe-eye fa-2x"></i>
                                                </a>

                                                <form
                                                    action="{{ route('admin.companies.destroy', ['company' => $Company->id]) }}"
                                                    method="post" class="d-inline" id="deleteForm-{{ $Company->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="confirmDelete({{ $Company->id }})">
                                                        <i class="fe fe-trash-2 fa-2x"></i>
                                                    </button>
                                                </form>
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

                        {{ $Companies->render('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm-' + id).submit();
                }
            });
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'تم بنجاح!',
                text: '{{ session('success') }}',
                confirmButtonText: 'حسناً'
            });
        @endif
    </script>

@endsection
