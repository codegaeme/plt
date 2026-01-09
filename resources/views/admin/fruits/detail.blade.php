@extends('admin.layouts.masterlayouts')
@section('css')
@endsection
@section('js')
@endsection
@section('title')
    {{ $title }}
@endsection
@section('content')
    <div class="content-page">
        <div class="content">

            <!-- Start Content-->
            <div class="container-xxl">

                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">{{ $title }}</h4>
                    </div>


                </div>

                <!-- General Form -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12">
                                            <h5>Chi tiết Nông sản: {{ $fruit->name }}</h5>
                                            <hr>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card shadow-sm">
                                                <div class="card-body text-center">
                                                    <h5 class="card-title">Hình ảnh</h5>
                                                    @if ($fruit->image)
                                                        {{-- Sử dụng asset() nếu bạn lưu thẳng vào public, hoặc Storage::url() nếu bạn dùng symlink --}}
                                                        <img src="{{ asset($fruit->image) }}" class="img-fluid rounded"
                                                            alt="{{ $fruit->name }}"
                                                            style="max-height: 250px; object-fit: cover;">
                                                    @else
                                                        <p class="text-muted">Chưa có hình ảnh</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <div class="card shadow-sm">
                                                <div class="card-header bg-primary text-white">
                                                    Thông tin Cơ bản
                                                </div>
                                                <ul class="list-group list-group-flush">

                                                    <li class="list-group-item">
                                                        <strong>Tên Nông sản:</strong> {{ $fruit->name }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Giá Nông sản / g:</strong> {{ $fruit->price }} xu/ g
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Trạng thái:</strong>
                                                        <span
                                                            class="badge {{ $fruit->status === 1 ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $fruit->status === 1 ? 'Hiển thị' : 'Ẩn' }}
                                                        </span>
                                                    </li>





                                                    <li class="list-group-item">
                                                        <strong>Ngày tạo:</strong>
                                                        {{ $fruit->created_at->format('d/m/Y H:i') }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Cập nhật cuối:</strong>
                                                        {{ $fruit->updated_at->format('d/m/Y H:i') }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="mt-4 text-end">
                                        <a href="{{ route('admins.fruits.edit', $fruit->id) }}"
                                            class="btn btn-warning me-2">
                                            <i class="bi bi-pencil"></i> Chỉnh sửa
                                        </a>
                                        <a href="{{ route('admins.fruits.index') }}" class="btn btn-secondary">
                                            <i class="bi bi-arrow-left"></i> Quay lại
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div> <!-- container-fluid -->

        </div> <!-- content -->

        <!-- Footer Start -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col fs-13 text-muted text-center">
                        &copy;
                        <script>
                            document.write(new Date().getFullYear())
                        </script> - Made with <span class="mdi mdi-heart text-danger"></span> by <a
                            href="#!" class="text-reset fw-semibold">Zoyothemes</a>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->

    </div>
@endsection
