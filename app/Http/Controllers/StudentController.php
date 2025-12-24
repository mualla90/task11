<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\Student\StoreStudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students=Student::query()->with('medicalFile')->get();
        return $this->success($students,'students retrived successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $student=$request->validated();
        Student::query()->create($student);
        return $this->success($student,'student created successfull');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $studentWithMedicalFile=$student->medicalFile;
        return $this->success($studentWithMedicalFile,'show student with medeical file successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
