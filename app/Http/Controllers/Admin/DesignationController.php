<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $designations = Designation::latest()->paginate(10);
        
        return view('admin.designations.index', compact('designations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.designations.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100|unique:designations,title',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            Designation::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            return redirect()->route('admin.designations.index')
                           ->with('success', 'Designation created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Something went wrong. Please try again.')
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function show($id)
{
    // Fetch the designation
    $designation = Designation::findOrFail($id);

    return view('admin.designations.show', compact('designation'));
}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $designation = Designation::findOrFail($id);
        return view('admin.designations.edit', compact('designation'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $designation = Designation::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100|unique:designations,title,' . $id,
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            $designation->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            return redirect()->route('admin.designations.index')
                           ->with('success', 'Designation updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Something went wrong. Please try again.')
                           ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $designation = Designation::findOrFail($id);
            
            // Check if designation has employees
            if ($designation->employees()->count() > 0) {
                return redirect()->back()
                               ->with('error', 'Cannot delete designation. It has associated employees.');
            }

            $designation->delete();

            return redirect()->route('admin.designations.index')
                           ->with('success', 'Designation deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Something went wrong. Please try again.');
        }
    }
}