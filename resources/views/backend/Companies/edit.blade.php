@extends('backend.master')
@section('title', __('keywords.edit_Companies'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.edit_Companies') }}</h2>
                <div class="card shadow">
                    <div class="card-header">
                        <strong class="card-title">{{ __('keywords.edit_Companies') }}</strong>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.companies.update', ['company' => $company->id]) }}" method="post"
                            enctype="multipart/form-data">
                            @method('PUT')
                            @csrf

                            <div class="row">

                                {{-- عرض الصورة القديمة إن وجدت --}}
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="image">{{ __('keywords.image') }}</label>
                                        <div class="row mb-3">
                                            <div class="col">
                                                @if ($company->image)
                                                    <img src="{{ asset('storage/Companies/' . $company->image) }}"
                                                        alt="Company Image" width="150px" class="img-fluid rounded shadow">
                                                @else
                                                    <p class="text-muted">No image uploaded</p>
                                                @endif
                                            </div>
                                        </div>
                                        {{-- اختيار صورة جديدة --}}
                                        <input type="file" name="image" id="image" class="form-control">
                                        @error('image')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- مثال: لو عندك حقول أخرى للشركة --}}
                                {{-- <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="name">{{ __('keywords.name') }}</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            value="{{ old('name', $company->name) }}" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div> --}}

                                {{-- بإمكانك إضافة باقي الحقول هنا مثل الوصف أو غيره --}}

                            </div>

                            <div>
                                <button type="submit" class="btn btn-primary">{{ __('keywords.Update') }}</button>
                                <a href="{{ route('admin.companies.index') }}" class="btn btn-secondary">
                                    {{ __('keywords.cancel') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection
