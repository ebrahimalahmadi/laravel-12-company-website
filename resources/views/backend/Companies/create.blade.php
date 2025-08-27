@extends('backend.master')
@section('title', __('keywords.add_new_Companies'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.add_new_Companies') }}</h2>
                <div class="card shadow">
                    <div class="card-header">
                        <strong class="card-title">Form controls</strong>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.companies.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                {{-- رفع صورة جديدة --}}
                                <div class="col-md-12 mb-2">
                                    <div class="form-group mb-3">
                                        <label for="image">{{ __('keywords.image') }}</label>
                                        <div class="custom-file">
                                            <input type="file" name="image" class="custom-file-input" id="customFile"
                                                accept="image/*" onchange="previewImage(event)">
                                            <label class="custom-file-label" for="customFile">Choose file</label>
                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- عرض معاينة الصورة المختارة --}}
                                    <div class="mt-3">
                                        <img id="preview" src="#" alt="Preview"
                                            style="max-width: 200px; display: none;" class="img-fluid rounded shadow">
                                    </div>
                                </div>

                                {{-- باقي الحقول مثلاً الاسم --}}
                                {{-- 
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="name">{{ __('keywords.name') }}</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                               value="{{ old('name') }}" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div> 
                                --}}

                            </div>

                            <div>
                                <button type="submit" class="btn btn-primary">{{ __('keywords.submit') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->

    {{-- JavaScript لعرض المعاينة --}}
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const preview = document.getElementById('preview');
                preview.src = reader.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
