<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\MedicalFile\StoreMedicalFileRequest;
use App\Http\Requests\Api\MedicalFile\UpdateMedicalFileRequest;
use App\Models\MedicalFile;
use App\Models\Student;
use Illuminate\Http\Request;

class MedicalFileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMedicalFileRequest $request, Student $student)
        {
            // Prevent duplicate medical file creation
            if ($student->medicalFile()->exists()) {
                return $this->error(
                    'This student already has a medical file. Duplicate creation is not allowed.',
                    400 // Bad Request
                );
            }

            // Create the medical file
            $medicalFile = $student->medicalFile()->create($request->validated());

            return $this->success($medicalFile, 'Medical file created successfully');
        }

    /**
     * Display the specified resource.
     */
    public function show(MedicalFile $medicalFile)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMedicalFileRequest $request, MedicalFile $medicalFile)
    {
        $newMedicalfile=$medicalFile->update($request->validated());
        return $this->success($newMedicalfile,'medical file updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalFile $medicalFile)
    {
        //
    }
}
