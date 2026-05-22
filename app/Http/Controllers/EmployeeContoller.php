<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeContoller extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employee.index', compact('employees'));
    }

    public function create()
    {
        return view('employee.create');
    }

    public function store(EmployeeRequest $request)
    {

        Employee::create($request->validated());
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil disimpan ya!.');
    }

    public function edit($id)
    {
        // mencari data karyawan berdasarkan id
        $employee = Employee::findOrFail($id);
        return view('employee.edit', compact('employee'));
    }
    public function update(EmployeeRequest $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->validated());

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil di simpan');
    }

    public function destroy($id)
    {
        // MENGAMBIL DATA YANG MAU DI HAPUS BERDASARKAN VARIABEL ID
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }
}
