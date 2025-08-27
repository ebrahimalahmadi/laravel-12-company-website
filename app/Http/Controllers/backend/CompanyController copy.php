<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        //
        $Companies = Company::paginate(config('pagination.count'));
        return view('backend.Companies.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('backend.Companies.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
        //
        $data = $request->validated();
        // image uploading 
        // 1- get image
        $image = $request->image;
        // 2- change it's current name
        $newImageName = time() . '-' . $image->getClientOriginalName();
        // 3- move image to my project
        $image->storeAs('Companies', $newImageName, 'public');
        // 4- save new name to database record
        $data['image'] = $newImageName;
        Company::create($data);
        return to_route('admin.companies.index')->with('success', __('keywords.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        //
        //1755822914-logo-4.png
        // dd($companie->all());
        // return view('backend.Companies.show', get_defined_vars());
        return view('backend.Companies.show', get_defined_vars());
        // return view('backend.Companies.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        //
        return view('backend.Companies.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        //
        //
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // image uploading 
            // 0- delete old image
            Storage::delete("public/Companies/$company->image");
            // 1- get image
            $image = $request->image;
            // 2- change it's current name
            $newImageName = time() . '-' . $image->getClientOriginalName();
            // 3- move image to my project
            $image->storeAs('Companies', $newImageName, 'public');
            // 4- save new name to database record
            $data['image'] = $newImageName;
        }

        $company->update($data);
        // return to_route('admin.Companies.index')->with('success', __('keywords.updated_successfully'));
        return to_route('admin.companies.index')->with('success', __('keywords.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        //
        //
        Storage::delete("public/Companies/$company->image");
        $company->delete();
        return to_route('admin.companies.index')->with('success', __('keywords.deleted_successfully'));
    }
}
