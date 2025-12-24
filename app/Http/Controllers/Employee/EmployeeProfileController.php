<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Employee;

class EmployeeProfileController extends Controller
{
    /**
     * Middleware: Only logged-in employees
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:employee']);
    }

    /**
     * Display employee profile (index/show)
     */
    public function index()
    {
        return $this->show();
    }

    /**
     * Show logged-in employee profile
     */
    public function show()
    {
        $employee = Auth::user(); // current logged in employee
        return view('employee.profile.show', compact('employee'));
    }

    /**
     * Show edit form
     */
    public function edit()
    {
        $employee = Auth::user();
        return view('employee.profile.edit', compact('employee'));
    }

    /**
     * Update employee profile
     */
    public function update(Request $request)
    {
        $employee = Auth::user();

        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('employees')->ignore($employee->id)
            ],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|confirmed|min:8',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.unique' => 'This email is already taken.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'profile_image.image' => 'Profile image must be an image file.',
            'profile_image.max' => 'Profile image must not exceed 2MB.',
        ]);

        try {
            // Update basic fields
            $employee->name = $request->name;
            $employee->email = $request->email;
            $employee->phone = $request->phone;
            $employee->address = $request->address;

            // Password update if provided
            if ($request->filled('password')) {
                $employee->password = Hash::make($request->password);
            }

            // Profile image upload
            if ($request->hasFile('profile_image')) {
                // Delete old image if exists
                if ($employee->profile_image && file_exists(public_path('uploads/employees/' . $employee->profile_image))) {
                    unlink(public_path('uploads/employees/' . $employee->profile_image));
                }

                // Create directory if it doesn't exist
                $uploadPath = public_path('uploads/employees');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Generate unique filename
                $fileName = time() . '_' . $employee->id . '.' . $request->profile_image->extension();
                
                // Move uploaded file
                $request->profile_image->move($uploadPath, $fileName);
                
                // Update employee record
                $employee->profile_image = $fileName;
            }

            // Save changes
            $employee->save();

            return redirect()->route('employee.profile.show')
                           ->with('success', 'Profile updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to update profile. Please try again.');
        }
    }

    /**
     * Remove profile image
     */
    public function removeImage(Request $request)
    {
        try {
            $employee = Auth::user();
            
            if ($employee->profile_image) {
                // Delete file if exists
                $imagePath = public_path('uploads/employees/' . $employee->profile_image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                
                // Remove from database
                $employee->profile_image = null;
                $employee->save();
                
                return response()->json(['success' => true, 'message' => 'Profile image removed successfully.']);
            }
            
            return response()->json(['success' => false, 'message' => 'No profile image found.']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to remove image.']);
        }
    }
}