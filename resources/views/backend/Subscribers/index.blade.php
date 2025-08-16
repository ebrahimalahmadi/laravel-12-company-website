@php
    $git_count_Subscribers = App\Models\Subscriber::all();
@endphp
@extends('backend.master')
@section('title', __('keywords.Subscribers'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="col ml-auto mb-3">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-3">
                        <h2 class="h5 page-title">{{ __('keywords.subscribers') }}</h2>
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
                                                Subscriber list
                                                <span class="mx-3 circle circle-sm bg-primary">
                                                    <i
                                                        class="h5 fe fe-16 text-white mb-0">{{ count($git_count_Subscribers) }}</i>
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
                                    <th>{{ __('keywords.email') }}</th>
                                    <th width="15%">{{ __('keywords.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($Subscribers) > 0)
                                    @foreach ($Subscribers as $key => $Subscriber)
                                        <tr>
                                            <td>{{ $Subscribers->firstItem() + $loop->index }}</td>
                                            <td>{{ $Subscriber->email }}</td>
                                            <td>
                                                <form
                                                    action="{{ route('admin.subscribers.destroy', ['subscriber' => $Subscriber]) }}"
                                                    method="post" class="d-inline-flex"
                                                    id="deleteForm-{{ $Subscriber->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm ml-1"
                                                        onclick="confirmDelete({{ $Subscriber->id }})">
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

                        {{ $Subscribers->render('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- تحميل مكتبة SweetAlert2 --}}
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
                cancelButtonText: 'Cencel'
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
