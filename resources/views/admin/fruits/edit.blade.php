@extends('admin.layouts.masterlayouts')

@section('css')
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Lấy tham chiếu đến các phần tử
            const form = document.querySelector('form');
            const nameInput = document.getElementById('fruit_name_input');
            const imageInput = document.getElementById('fruit_image_input');
            const statusRadios = document.querySelectorAll('input[name="status"]');

            const nameErrorSpan = document.getElementById('span_name');
            const imageErrorSpan = document.getElementById('span_image');

            const imagePreview = document.getElementById('image_preview');
            const previewContainer = document.getElementById('image_preview_container');
            const currentImageContainer = document.getElementById('current_image_container');

            // --- HÀM XEM TRƯỚC ẢNH MỚI ---
            function previewImage() {
                // Kiểm tra xem đã có file mới được chọn chưa
                if (imageInput.files && imageInput.files[0]) {
                    const file = imageInput.files[0];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        previewContainer.style.display = 'block';
                        currentImageContainer.style.display = 'none'; // Ẩn ảnh cũ
                    };

                    reader.readAsDataURL(file);
                } else {
                    // Nếu không có file mới, hiện lại ảnh cũ (nếu có)
                    if (imagePreview.dataset.currentSrc) {
                        currentImageContainer.style.display = 'block';
                        previewContainer.style.display = 'none';
                    } else {
                        previewContainer.style.display = 'none';
                    }
                }
            }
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

            // --- HÀM KIỂM TRA ẢNH (CHỈ LÀM VIỆC KHI CÓ FILE MỚI ĐƯỢC CHỌN) ---
            function validateImage() {
                const file = imageInput.files[0];
                let isValid = true;

                if (file) {
                    // Kiểm tra định dạng file
                    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg', 'image/webp'];
                    if (!allowedTypes.includes(file.type)) {
                        imageErrorSpan.textContent = "Chỉ chấp nhận file JPEG, PNG, GIF, JPG hoặc WebP.";
                        imageErrorSpan.style.color = "red";
                        isValid = false;
                    } else {
                        imageErrorSpan.textContent = "Ảnh mới hợp lệ.";
                        imageErrorSpan.style.color = "green";
                    }
                } else {
                    // Trường hợp Edit, nếu không chọn file mới thì không cần validate
                    imageErrorSpan.textContent = "Bỏ qua kiểm tra ảnh nếu không chọn file mới.";
                    imageErrorSpan.style.color = "gray";
                }
                return isValid;
            }

            // --- HÀM KIỂM TRA TÊN ---
            function validateName() {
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

            // --- HÀM ẨN/HIỆN TRƯỜNG KHUYẾN MÃI (Bổ sung theo yêu cầu cũ) ---
            function toggleDiscountField() {
                const discountField = document.getElementById('discount_price_field');
                const selectedStatus = document.querySelector('input[name="status"]:checked').value;

                if (selectedStatus === '1') {
                    discountField.style.display = 'block';
                } else {
                    discountField.style.display = 'none';
                }
            }

            // --- LẮNG NGHE SỰ KIỆN ---

            // 1. Lắng nghe sự kiện input file thay đổi (xem trước và validate)
            imageInput.addEventListener('change', function() {
                previewImage();
                validateImage();
            });

            // 2. Lắng nghe sự kiện Radio Button thay đổi (toggle Discount)
            statusRadios.forEach(radio => {
                radio.addEventListener('change', toggleDiscountField);
            });

            // 3. Lắng nghe sự kiện khi gửi form (Validate tất cả)
            form.addEventListener('submit', function(event) {
                const isNameValid = validateName();
                // Không bắt buộc validateImage() ở đây nếu không có file mới.
                // Validation ảnh nên để Laravel xử lý khi form được gửi.

                if (!isNameValid) {
                    event.preventDefault();
                }
            });

            // 4. Thiết lập trạng thái ban đầu khi tải trang
            toggleDiscountField();
        });
    </script>
@endsection

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="content-page">
        <div class="content">
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">Chỉnh sửa Nông sản: {{ $fruit->name }}</h4>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row p-2">
                                    <form action="{{ route('admins.fruits.update', $fruit->id) }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT') {{-- Bắt buộc phải có cho chức năng UPDATE --}}

                                        <div class="mt-3">
                                            <label for="fruit_image_input">Name</label>
                                            <input type="text" class="form-control" id="fruit_name_input" name="name"
                                                value="{{ $fruit->name }}" placeholder="Tên của nông sản ...">
                                            <span id="span_name"></span>
                                        </div>
                                        <div class="mt-3">
                                            <label for="fruit_price_input">Price</label>
                                            <input type="number" class="form-control" id="fruit_price_input"
                                                value="{{ $fruit->price }}" name="price"
                                                placeholder="Giá nông sản trên 1g...">
                                            <span id="span_price"></span>
                                        </div>

                                        {{-- TRƯỜNG IMAGE --}}
                                        <div class="mt-3">
                                            <label for="fruit_image_input">Image (Để trống nếu không muốn thay đổi)</label>
                                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                                id="fruit_image_input" name="image">
                                            <span id="span_image">
                                                @error('image')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </span>
                                        </div>

                                        {{-- KHUNG HIỂN THỊ ẢNH CŨ --}}
                                        @if ($fruit->image)
                                            <div class="mt-2" id="current_image_container">
                                                <p>Ảnh hiện tại: </p>
                                                {{-- Sử dụng asset() hoặc Storage::url() tùy theo cách bạn lưu file --}}
                                                <img src="{{ asset($fruit->image) }}" alt="Ảnh Hiện Tại"
                                                    style="max-width: 200px; height: auto; border: 1px solid #ddd;">
                                            </div>
                                        @endif

                                        {{-- KHUNG XEM TRƯỚC ẢNH MỚI --}}
                                        <div class="mt-2" id="image_preview_container" style="display: none;">
                                            <p>Xem trước ảnh mới: </p>
                                            <img id="image_preview" src="#" alt="Image Preview"
                                                data-current-src="{{ $fruit->image }}"
                                                style="max-width: 200px; height: auto; border: 1px solid #ddd;">
                                        </div>

                                        {{-- TRƯỜNG STATUS --}}
                                        <div class="mt-3">
                                            <label class="d-block">Status:</label>
                                            <div class="d-flex gap-4">
                                                {{-- Lựa chọn Show (Value=1) --}}
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="status_show" value="1"
                                                        {{ old('status', $fruit->status) == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="status_show">Show</label>
                                                </div>

                                                {{-- Lựa chọn Hide (Value=0) --}}
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="status_hide" value="0"
                                                        {{ old('status', $fruit->status) == 0 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="status_hide">Hide</label>
                                                </div>
                                            </div>
                                        </div>


                                        <button type="submit" class="btn btn-primary mt-3">Cập nhật</button>
                                        <a href="{{ route('admins.fruits.index') }}" class="btn btn-secondary mt-3">Hủy</a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
