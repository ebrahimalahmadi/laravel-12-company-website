<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{

    use ImageUploadTrait;


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $Members = Member::paginate(config('pagination.count'));
        return view('backend.Members.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('backend.Members.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(StoreMemberRequest $request)
    // {
    //     //
    //     //
    //     $data = $request->validated();
    //     // image uploading 
    //     // 1- get image
    //     $image = $request->image;
    //     // 2- change it's current name
    //     $newImageName = time() . '-' . $image->getClientOriginalName();
    //     // 3- move image to my project
    //     $image->storeAs('members', $newImageName, 'public');
    //     // 4- save new name to database record
    //     $data['image'] = $newImageName;
    //     Member::create($data);
    //     return to_route('admin.members.index')->with('success', __('keywords.created_successfully'));
    // }

    public function store(StoreMemberRequest $request)
    {
        //
        //
        $data = $request->validated();
        // image uploading 
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'members');
        }

        Member::create($data);
        return to_route('admin.members.index')->with('success', __('keywords.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        //
        return view('backend.Members.show', get_defined_vars());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        //
        return view('backend.Members.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMemberRequest $request, Member $member)
    {
        //
        //
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->updateImage($request->file('image'), $member->image, 'members');
        }

        $member->update($data);
        return to_route('admin.members.index')->with('success', __('keywords.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        //
        $this->deleteImage($member->image, 'members');

        $member->delete();
        return to_route('admin.members.index')->with('success', __('keywords.deleted_successfully'));
    }
}
