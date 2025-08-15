@php
    $git_count_Features = App\Models\Feature::all();
@endphp
@extends('backend.master')
@section('title', __('keywords.features'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="col ml-auto mb-3">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-3">
                        <h2 class="h5 page-title">{{ __('keywords.features') }}</h2>

                        <div class="page-title-right">
                            <a href="{{ route('admin.features.create') }}" class="btn btn-primary">
                                <span class="fe fe-plus fe-16 mr-3"></span>{{ __('keywords.add_new') }}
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
                                                Feature list
                                                <span class="mx-3 circle circle-sm bg-primary">
                                                    <i
                                                        class="h5 fe fe-16 text-white mb-0">{{ count($git_count_Features) }}</i>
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

                        {{-- جدول الخدمات --}}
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
                                @if (count($Features) > 0)
                                    @foreach ($Features as $key => $Feature)
                                        <tr>
                                            <td>{{ $Features->firstItem() + $loop->index }}</td>
                                            <td>{{ $Feature->title }}</td>
                                            <td>{{ $Feature->description }}</td>
                                            <td>
                                                <i class="fe {{ $Feature->icon }} fa-2x"></i>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.features.edit', ['feature' => $Feature]) }}"
                                                    class="btn btn-success btn-sm ">
                                                    <i class="fe fe-edit fa-2x"></i>
                                                </a>
                                                <a href="{{ route('admin.features.show', ['feature' => $Feature]) }}"
                                                    class="btn btn-primary btn-sm ">
                                                    <i class="fe fe-eye fa-2x"></i>
                                                </a>
                                                <form
                                                    action="{{ route('admin.features.destroy', ['feature' => $Feature]) }}"
                                                    method="post" class="d-inline-flex"
                                                    id="deleteForm-{{ $Feature->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm ml-1"
                                                        onclick="confirmDelete({{ $Feature->id }})">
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

                        {{ $Features->render('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // تأكيد الحذف
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cencel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm-' + id).submit();
                }
            });
        }

        // عرض رسالة النجاح بعد الحذف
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
