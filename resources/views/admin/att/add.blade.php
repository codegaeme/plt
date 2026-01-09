@extends('admin.layouts.masterlayouts')
@section('css')
@endsection
@section('js')
    <script>
        // 1. Lấy tham chiếu đến các phần tử (Đảm bảo ID đã được sửa trong HTML)
        const form = document.querySelector('form');
        const nameInput = document.getElementById('fruit_name_input');


        const nameErrorSpan = document.getElementById('span_name');

        // Lấy tham chiếu đến các phần tử
        const priceInput = document.getElementById('fruit_price_input');
        const priceErrorSpan = document.getElementById('span_price');

        // --- HÀM KIỂM TRA GIÁ (PRICE) ---
        function validatePrice() {
            // Lấy giá trị và loại bỏ khoảng trắng thừa
            const priceValue = priceInput.value.trim();
            let isValid = true;
            priceErrorSpan.textContent = ""; // Xóa thông báo lỗi cũ

            if (priceValue === "") {
                priceErrorSpan.textContent = "Giá bán là bắt buộc.";
                priceErrorSpan.style.color = "red";
                isValid = false;
            }
            // Kiểm tra xem giá trị có phải là một số hợp lệ không
            else if (isNaN(priceValue)) {
                priceErrorSpan.textContent = "Giá bán phải là một số.";
                priceErrorSpan.style.color = "red";
                isValid = false;
            }
            // Kiểm tra giá trị không âm (Giả sử giá phải lớn hơn 0)
            else if (parseFloat(priceValue) <= 0) {
                priceErrorSpan.textContent = "Giá bán phải lớn hơn 0.";
                priceErrorSpan.style.color = "red";
                isValid = false;
            } else {
                priceErrorSpan.textContent = "Hợp lệ.";
                priceErrorSpan.style.color = "green";
            }

            return isValid;
        }

        // --- LẮNG NGHE SỰ KIỆN ---

        // 1. Lắng nghe sự kiện khi giá trị thay đổi (người dùng nhập xong)
        priceInput.addEventListener('change', validatePrice);
        priceInput.addEventListener('keyup', validatePrice); // Tùy chọn: kiểm tra khi người dùng gõ

        // 2. Tích hợp vào sự kiện submit form (Nếu bạn đang kiểm tra toàn bộ form)
        // (Giả sử bạn đã có biến 'form' tham chiếu đến thẻ form)
        // form.addEventListener('submit', function(event) {
        //     const isPriceValid = validatePrice();
        //     // ... các validation khác
        //     if (!isPriceValid) {
        //         event.preventDefault();
        //     }
        // });



        // --- Bổ sung các hàm validateName() như đã làm ở câu trả lời trước ---
        function validateName() {
            // ... (Đặt lại nội dung hàm validateName() ở đây) ...
            const nameValue = nameInput.value.trim();
            let isValid = true;

            if (nameValue === "") {
                nameErrorSpan.textContent = "Tên không được để trống.";
                nameErrorSpan.style.color = "red";
                isValid = false;
            } else if (nameValue.length < 3) {
                nameErrorSpan.textContent = "Tên phải có ít nhất 3 ký tự.";
                nameErrorSpan.style.color = "red";
                isValid = false;
            } else {
                nameErrorSpan.textContent = "Hợp lệ.";
                nameErrorSpan.style.color = "green";
            }
            return isValid;
        }

        form.addEventListener('submit', function(event) {
            const isNameValid = validateName();


            if (!isNameValid || !isImageValid) {
                event.preventDefault();
            }
        });
    </script>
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
                                <div class="row  p-2">
                                    <form action="{{ route('admins.att.store') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="mt-3">
                                            <label for="fruit_image_input">Name</label>
                                            <input type="text" class="form-control" id="fruit_name_input" name="name" placeholder="Tên của biến thể...">
                                            <span id="span_name"></span>
                                        </div>
                                        <div class="mt-3">
                                            <label for="fruit_price_input">Price</label>
                                            <input type="number" class="form-control" id="fruit_price_input"
                                                name="price" placeholder="Giá nông sản trên 1g...">
                                            <span id="span_price"></span>
                                        </div>

                                        <div class="mt-3">
                                            <label class="d-block">Status:</label>
                                            <div class="d-flex gap-4">

                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="status_show" value="1" checked>
                                                    <label class="form-check-label" for="status_show">
                                                        Show
                                                    </label>
                                                </div>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="status_hide" value="0">
                                                    <label class="form-check-label" for="status_hide">
                                                        Hide
                                                    </label>
                                                </div>

                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary mt-3">Save</button>
                                    </form>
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
