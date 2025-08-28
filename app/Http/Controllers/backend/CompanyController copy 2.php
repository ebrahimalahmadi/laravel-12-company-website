<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use Illuminate\Support\Facades\Storage;

class CompanyController_copy2 extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Companies = Company::paginate(config('pagination.count'));
        return view('backend.Companies.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.Companies.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // 1- get image
            $image = $request->file('image');
            // 2- generate new name
            $newImageName = time() . '-' . $image->getClientOriginalName();
            // 3- store
            $image->storeAs('Companies', $newImageName, 'public');
            // 4- save in db
            $data['image'] = $newImageName;
        }

        Company::create($data);

        return to_route('admin.companies.index')->with('success', __('keywords.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        return view('backend.Companies.show', get_defined_vars());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        return view('backend.Companies.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($company->image && Storage::disk('public')->exists("Companies/$company->image")) {
                Storage::disk('public')->delete("Companies/$company->image");
            }

            // upload new image
            $image = $request->file('image');
            $newImageName = time() . '-' . $image->getClientOriginalName();
            $image->storeAs('Companies', $newImageName, 'public');
            $data['image'] = $newImageName;
        }

        $company->update($data);

        return to_route('admin.companies.index')->with('success', __('keywords.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        if ($company->image && Storage::disk('public')->exists("Companies/$company->image")) {
            Storage::disk('public')->delete("Companies/$company->image");
        }

        $company->delete();

        return to_route('admin.companies.index')->with('success', __('keywords.deleted_successfully'));
    }
}
