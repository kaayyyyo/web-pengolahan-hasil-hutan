<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index()
    {
        return view('back.facility.index');
    }

    public function datatable()
    {
        $facilities = Facility::orderBy('created_at', 'desc')->get();
        return datatables()->of($facilities)
            ->addColumn('image', function (Facility $facility) {
                if ($facility->image) {
                    return '<img src="' . $facility->getImage() . '" height="100px"/>';
                }
                return '-';
            })
            ->addColumn('action', 'back.partials.datatable-action')
            ->addIndexColumn()
            ->rawColumns(['image', 'action'])
            ->toJson();
    }

    public function create()
    {
        return view('back.facility.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|min:3',
            'description'   => 'nullable',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $image = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('images', 'public');
        }

        Facility::create([
            'name'        => $request->name,
            'description' => $request->description,
            'image'       => $image,
        ]);

        return redirect()->route('facility')->with('success', 'Fasilitas berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'          => 'required|min:3',
            'description'   => 'nullable',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $facility = Facility::findOrFail($id);

        $image = $facility->image;

        if ($request->hasFile('image')) {
            if ($facility->image) {
                Storage::disk('public')->delete($facility->image);
            }
            $image = $request->file('image')->store('images', 'public');
        }

        $facility->update([
            'name'        => $request->name,
            'description' => $request->description,
            'image'       => $image,
        ]);

        return redirect()->route('facility')->with('success', 'Fasilitas berhasil diperbarui');
    }

    public function edit($id)
    {
        $facility = Facility::findOrFail($id);
        return view('back.facility.edit', compact('facility'));
    }

    public function delete($id)
    {
        $facility = Facility::findOrFail($id);
        if ($facility->image) {
            Storage::disk('public')->delete($facility->image);
        }
        $facility->delete();
        
        return redirect()->route('facility')->with('success', 'Fasilitas berhasil dihapus');
    }
}
