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
                                            <h5>Chi tiết biến thể: {{ $fruit->name }}</h5>
                                            <hr>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-md-12">
                                            <div class="card shadow-sm">
                                                <div class="card-header bg-primary text-white">
                                                    Thông tin Cơ bản
                                                </div>
                                                <ul class="list-group list-group-flush">

                                                    <li class="list-group-item">
                                                        <strong>Tên Nông sản:</strong> {{ $fruit->name }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Giá trị tăng:</strong> {{ $fruit->price }} %
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Trạng thái:</strong>
                                                        <span
                                                            class="badge {{ $fruit->status === 1 ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $fruit->status === 1 ? 'Hiển thị' : 'Ẩn' }}
                                                        </span>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="mt-4 text-end">
                                        <a href="{{ route('admins.att.edit', $fruit->id) }}"
                                            class="btn btn-warning me-2">
                                            <i class="bi bi-pencil"></i> Chỉnh sửa
                                        </a>
                                        <a href="{{ route('admins.att.index') }}" class="btn btn-secondary">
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
