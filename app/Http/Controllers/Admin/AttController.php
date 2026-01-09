<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Att;
use Illuminate\Http\Request;

class AttController extends Controller
{
    public function index()
    {
        $listAtt = Att::paginate(10);
        $title = 'List Attribute';
        return view('admin.att.list', compact('title', 'listAtt'));
    }

    public function create()
    {
        $title = 'Add new Att';
        return view('admin.att.add', compact('title'));
    }
    public function store(Request $request)
    {

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);



        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'status' => $request->status

        ];

        Att::create($data);
        return redirect()->route('admins.att.index')->with('success', 'Create successfully');
    }
    public function show(string $id)
    {
        $fruit = Att::findOrFail($id);
        $title = 'Att Detail';
        return view('admin.att.detail', compact('title', 'fruit'));
    }
    public function edit(string $id)
    {
        $fruit = Att::findOrFail($id);
        $title = 'Att Update';
        return view('admin.att.edit', compact('title', 'fruit'));
    }
    public function update(Request $request, $id)
    {
        // 1. Tìm bản ghi nông sản hiện tại
        $fruit = Att::findOrFail($id);

        // 2. Định nghĩa quy tắc Validation
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',

            ],
            'price' => [
                'required',     // Giá bán là bắt buộc
                'numeric',      // Phải là số
                'min:0',        // Giá trị tối thiểu là 0 (hoặc 1 nếu bạn không chấp nhận giá 0)
            ],

            'status' => 'required|in:0,1',

        ]);


        $data = $request->except(['_token', '_method', 'image']);


        $fruit->update($data);

        return redirect()->route('admins.att.index')->with('success', 'Update Successfully');
    }
    public function destroy($id)
    {

        $fruit = Att::findOrFail($id);

        $fruit->delete();

        return redirect()->route('admins.att.index')->with('success', 'Delete Successfully');
    }
}
