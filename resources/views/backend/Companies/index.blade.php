@php
    $git_count_Companies = App\Models\Company::all();
@endphp
@extends('backend.master')
@section('title', __('keywords.Companies'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">

                {{-- Page Title --}}
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h5 mb-0">{{ __('keywords.Companies') }}</h2>
                    <a href="{{ route('admin.companies.create') }}" class="btn btn-primary btn-sm">
                        <i class="fe fe-plus me-1"></i>{{ __('keywords.add_new_Companies') }}
                    </a>
                </div>

                {{-- Companies Count --}}
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold">
                        {{ __('keywords.Companies') }}:
                        <span class="badge bg-primary">{{ count($git_count_Companies) }}</span>
                    </span>

                    {{-- Search Bar --}}
                    <form class="d-flex" role="search">
                        <input class="form-control form-control-sm" type="search" placeholder="Search..."
                            aria-label="Search">
                    </form>
                </div>

                {{-- Companies Table --}}
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="20%">{{ __('keywords.image') }}</th>
                                    <th width="5%">{{ __('keywords.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($Companies as $key => $Company)
                                    <tr>
                                        <td>{{ $Companies->firstItem() + $loop->index }}</td>
                                        <td>
                                            @if ($Company->image)
                                                <img src="{{ asset("storage/Companies/$Company->image") }}"
                                                    alt="Company Image" class="img-thumbnail"
                                                    style="width:70px; height:70px; object-fit:cover;">
                                            @else
                                                <span class="text-muted small">No Image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.companies.edit', $Company->id) }}"
                                                    class="btn btn-success btn-sm" title="Edit">
                                                    <i class="fe fe-edit"></i>
                                                </a>
                                                <a href="{{ route('admin.companies.show', $Company->id) }}"
                                                    class="btn btn-primary btn-sm" title="View">
                                                    <i class="fe fe-eye"></i>
                                                </a>
                                                <form action="{{ route('admin.companies.destroy', $Company->id) }}"
                                                    method="POST" class="d-inline" id="deleteForm-{{ $Company->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="confirmDelete({{ $Company->id }})" title="Delete">
                                                        <i class="fe fe-trash-2"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%">
                                            <div class="alert alert-warning text-center mb-0">
                                                {{ __('keywords.no_records_found') }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $Companies->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>

    {{-- SweetAlert2 for Delete Confirmation --}}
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
                title: 'Success!',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK'
            });
        @endif
    </script>
@endsection
