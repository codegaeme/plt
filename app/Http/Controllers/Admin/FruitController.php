<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fruit;
use Illuminate\Http\Request;

class FruitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listFruit = Fruit::paginate(10);
        $title = 'List Fruits';
        return view('admin.fruits.list', compact('title', 'listFruit'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add new Fruits';
        return view('admin.fruits.add', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'image' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048'
            ],
            'price' => [
                'required',     // Giá bán là bắt buộc
                'numeric',      // Phải là số
                'min:0',        // Giá trị tối thiểu là 0 (hoặc 1 nếu bạn không chấp nhận giá 0)
            ],
        ]);

        if ($request->hasFile('image')) {
            // Lấy file từ request
            $imageFile = $request->file('image');

            // Tạo tên file duy nhất (để tránh trùng lặp)
            $fileName = time() . '.' . $imageFile->getClientOriginalExtension();

            // Lưu file vào thư mục public/uploads/fruits
            $imageFile->move(public_path('uploads/fruits'), $fileName);

            // Ghi tên file vào $data để lưu vào database
            $img = 'uploads/fruits/' . $fileName;

            $data = [
                'name' => $request->name,
                'image' =>  $img,
                'price' => $request->price,
                'status' => $request->status

            ];

            Fruit::create($data);
            return redirect()->route('admins.fruits.index')->with('success', 'Add new fruit successfully');
        }
    }


    public function show(string $id)
    {
        $fruit = Fruit::findOrFail($id);
        $title = 'Fruit Detail';
        return view('admin.fruits.detail', compact('title', 'fruit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $fruit = Fruit::findOrFail($id);
        $title = 'Fruit Update';
        return view('admin.fruits.edit', compact('title', 'fruit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // 1. Tìm bản ghi nông sản hiện tại
        $fruit = Fruit::findOrFail($id);

        // 2. Định nghĩa quy tắc Validation
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                // Đảm bảo tên là duy nhất, NHƯNG bỏ qua tên của bản ghi hiện tại
                'unique:fruits,name,' . $fruit->id,
            ],
            'price' => [
                'required',     // Giá bán là bắt buộc
                'numeric',      // Phải là số
                'min:0',        // Giá trị tối thiểu là 0 (hoặc 1 nếu bạn không chấp nhận giá 0)
            ],
            // Ảnh là tùy chọn trong update, dùng 'nullable'
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048'
            ],
            'status' => 'required|in:0,1',
            'discount_price' => 'nullable|numeric|min:0',
        ], [

            'name.unique' => 'Tên nông sản này đã tồn tại.',
            'image.image' => 'File được chọn phải là một định dạng ảnh hợp lệ.',

        ]);


        $data = $request->except(['_token', '_method', 'image']);


        if ($request->hasFile('image')) {


            if ($fruit->image) {

                $oldImagePath = public_path($fruit->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }


            $imageFile = $request->file('image');
            $fileName = time() . '.' . $imageFile->getClientOriginalExtension();


            $imageFile->move(public_path('uploads/fruits'), $fileName);
            $data['image'] = 'uploads/fruits/' . $fileName;
        }

        $fruit->update($data);

        return redirect()->route('admins.fruits.index')->with('success', 'Update Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $fruit = Fruit::findOrFail($id);


        if ($fruit->image) {

            $imagePathPublic = public_path($fruit->image);

            if (file_exists($imagePathPublic)) {

                unlink($imagePathPublic);
            }
        }

        $fruit->delete();

        return redirect()->route('admins.fruits.index')->with('success', 'Delete Successfully');
    }
}
