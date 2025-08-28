<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\Testmonial;
use App\Http\Requests\StoreTestmonialRequest;
use App\Http\Requests\UpdateTestmonialRequest;
use App\Traits\ImageUploadTrait;

class TestmonialController extends Controller
{
    use ImageUploadTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $Testmonials = Testmonial::paginate(config('pagination.count'));
        return view('backend.Testmonials.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('backend.Testmonials.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTestmonialRequest $request)
    {
        //
        $data = $request->validated();
        // image uploading 
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'testmonials');
        }
        Testmonial::create($data);
        return to_route('admin.testmonials.index')->with('success', __('keywords.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Testmonial $testmonial)
    {
        //
        return view('backend.Testmonials.show', get_defined_vars());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testmonial $testmonial)
    {
        //
        return view('backend.Testmonials.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTestmonialRequest $request, Testmonial $testmonial)
    {
        //
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->updateImage($request->file('image'), $testmonial->image, 'testmonials');
        }

        $testmonial->update($data);
        return to_route('admin.testmonials.index')->with('success', __('keywords.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testmonial $testmonial)
    {
        //
        $this->deleteImage($testmonial->image, 'testmonials');
        $testmonial->delete();
        return to_route('admin.testmonials.index')->with('success', __('keywords.deleted_successfully'));
    }
}
