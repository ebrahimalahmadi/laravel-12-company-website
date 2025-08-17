@php
    $git_count_Testmonials = App\Models\Testmonial::all();
@endphp
@extends('backend.master')
@section('title', __('keywords.testmonials'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="col ml-auto mb-3">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-3">
                        <h2 class="h5 page-title">{{ __('keywords.testmonials') }}</h2>

                        <div class="page-title-right">
                            <a href="{{ route('admin.testmonials.create') }}" class="btn btn-primary">
                                <span class="fe fe-plus fe-16 mr-3"></span>{{ __('keywords.add_new_testmonial') }}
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
                                                Testmonial list
                                                <span class="mx-3 circle circle-sm bg-primary">
                                                    <i
                                                        class="h5 fe fe-16 text-white mb-0">{{ count($git_count_Testmonials) }}</i>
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
                                    <th>{{ __('keywords.name') }}</th>
                                    <th>{{ __('keywords.position') }}</th>
                                    <th width="20%">{{ __('keywords.image') }}</th>
                                    {{-- <th width="15%">{{ __('keywords.description') }}</th> --}}
                                    <th width="15%">{{ __('keywords.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($Testmonials) > 0)
                                    @foreach ($Testmonials as $key => $Testmonial)
                                        <tr>
                                            <td>{{ $Testmonials->firstItem() + $loop->index }}</td>
                                            <td>{{ $Testmonial->name }}</td>
                                            <td>{{ $Testmonial->position }}</td>
                                            {{-- <td>{{ $Testmonial->image }}</td> --}}
                                            <td>
                                                {{-- <img src="{{ asset("storage/testmonials/$testmonial->image") }}"
                                                    alt="#" width="50px"> --}}
                                                <img class="img-fluid"
                                                    src="{{ asset("storage/testmonials/$Testmonial->image") }}"
                                                    alt="#" width="70px">
                                                {{-- <img src="{{asset('storg') }}"
                                                    alt="#" width="50px"> --}}

                                                {{-- <img src="{{ asset('') }}" alt=""> --}}

                                            </td>
                                            {{-- <td>{{ $Testmonial->description }}</td> --}}

                                            <td>
                                                <a href="{{ route('admin.testmonials.edit', ['testmonial' => $Testmonial]) }}"
                                                    class="btn btn-success btn-sm ">
                                                    <i class="fe fe-edit fa-2x"></i>
                                                </a>
                                                <a href="{{ route('admin.testmonials.show', ['testmonial' => $Testmonial]) }}"
                                                    class="btn btn-primary btn-sm ">
                                                    <i class="fe fe-eye fa-2x"></i>
                                                </a>
                                                <form
                                                    action="{{ route('admin.testmonials.destroy', ['testmonial' => $Testmonial]) }}"
                                                    method="post" class="d-inline-flex"
                                                    id="deleteForm-{{ $Testmonial->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm ml-1"
                                                        onclick="confirmDelete({{ $Testmonial->id }})">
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

                        {{ $Testmonials->render('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- تحميل مكتبة SweetAlert2 --}}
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
