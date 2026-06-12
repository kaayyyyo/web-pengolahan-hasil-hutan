<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Graduate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GraduateController extends Controller
{
    public function index()
    {
        return view('back.graduate.index');
    }

    public function datatable()
    {
        $graduates = Graduate::orderBy('tahun_lulus', 'desc')->get();
        return datatables()->of($graduates)
            ->addColumn('image', function (Graduate $graduate) {
                return '<img src="' . $graduate->getImage() . '" height="80px" style="border-radius:50%;object-fit:cover;width:80px;"/>';
            })
            ->addColumn('action', 'back.partials.datatable-action')
            ->addIndexColumn()
            ->rawColumns(['image', 'action'])
            ->toJson();
    }

    public function create()
    {
        return view('back.graduate.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|min:3',
            'tahun_lulus' => 'nullable',
            'pekerjaan'   => 'nullable',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $image = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('images', 'public');
        }

        Graduate::create([
            'name'        => $request->name,
            'tahun_lulus' => $request->tahun_lulus,
            'pekerjaan'   => $request->pekerjaan,
            'image'       => $image,
        ]);

        return redirect()->route('graduate')->with('success', 'Data lulusan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $graduate = Graduate::findOrFail($id);
        return view('back.graduate.edit', compact('graduate'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|min:3',
            'tahun_lulus' => 'nullable',
            'pekerjaan'   => 'nullable',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $graduate = Graduate::findOrFail($id);
        $image = $graduate->image;

        if ($request->hasFile('image')) {
            if ($graduate->image) {
                Storage::disk('public')->delete($graduate->image);
            }
            $image = $request->file('image')->store('images', 'public');
        }

        $graduate->update([
            'name'        => $request->name,
            'tahun_lulus' => $request->tahun_lulus,
            'pekerjaan'   => $request->pekerjaan,
            'image'       => $image,
        ]);

        return redirect()->route('graduate')->with('success', 'Data lulusan berhasil diperbarui');
    }

    public function delete($id)
    {
        $graduate = Graduate::findOrFail($id);
        if ($graduate->image) {
            Storage::disk('public')->delete($graduate->image);
        }
        $graduate->delete();
        return redirect()->route('graduate')->with('success', 'Data lulusan berhasil dihapus');
    }
}
