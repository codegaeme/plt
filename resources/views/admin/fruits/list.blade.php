@extends('admin.layouts.masterlayouts')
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

                            <div class="card-header">
                                <a href="{{ route('admins.fruits.create') }}" class="btn btn-primary btn-sm"> <i
                                        class="mdi mdi-plus fs-16 align-middle"></i>Add new Fruits</a>
                            </div>

                            <div class="card-body">
                                <div class="row  p-2">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Name</th>
                                                <th>Status</th>
                                                <th>Image</th>
                                                <th>Price</th>
                                                <th>Acton</th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            @foreach ($listFruit as $key => $item)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>{{ $item->price ?? '' }}</td>

                                                    <td><img src="{{ asset($item->image) }}" width="100px"
                                                            alt="{{ $item->name }}"></td>
                                                    <td>
                                                        <span
                                                            class="badge {{ $item->status === 1 ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $item->status === 1 ? 'Show' : 'Hide' }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-secondary dropdown-toggle"
                                                                type="button"
                                                                id="dropdownMenuButton_{{ $item->id ?? 'default' }}"
                                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                                style="padding: .25rem .5rem;">

                                                                <i class="bi bi-three-dots-vertical"></i>

                                                            </button>

                                                            <ul class="dropdown-menu"
                                                                aria-labelledby="dropdownMenuButton_{{ $item->id ?? 'default' }}">

                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('admins.fruits.show', $item->id ?? '#') }}">
                                                                        <i class="bi bi-info-circle me-2"></i> Chi tiết
                                                                    </a>
                                                                </li>

                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('admins.fruits.edit', $item->id ?? '#') }}">
                                                                        <i class="bi bi-pencil-square me-2"></i> Chỉnh sửa
                                                                    </a>
                                                                </li>

                                                                <li>
                                                                    <hr class="dropdown-divider">
                                                                </li>

                                                                <li>
                                                                    <a class="dropdown-item text-danger" href="#"
                                                                        onclick="event.preventDefault()
                                                                        ;  if (confirm('Bạn có chắc chắn muốn xóa mục này không? Thao tác này không thể hoàn tác!')) {
                                                                                 document.getElementById('delete-form-{{ $item->id ?? 'default' }}').submit() }">
                                                                        <i class="bi bi-trash-fill me-2"></i> Xóa
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        @if (isset($item->id))
                                                            <form id="delete-form-{{ $item->id }}"
                                                                action="{{ route('admins.fruits.destroy', $item->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                        {{ $listFruit->links() }}
                                    </table>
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
