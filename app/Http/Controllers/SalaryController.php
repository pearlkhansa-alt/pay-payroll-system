<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalaryRequest;
use App\Models\Employee;
use App\Models\Salary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        $salaries = Salary::all();
        return view('salary.index', compact('salaries'));
    }

    public function create($employeeId)
    {
        $employee = Employee::findOrFail($employeeId);
        return view('salary.create', compact('employee'));
    }

    public function store(SalaryRequest $request)
    {
        Salary::create([
            'employee_id' => $request->employee_id,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan_makan' => $request->tunjangan_makan ?? 0,
            'tunjangan_transportasi' => $request->tunjangan_transportasi ?? 0,
            'potongan' => $request->potongan ?? 0,
            'gaji_bersih' => $request->gaji_bersih,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun
        ]);

        return redirect()->route('gaji.index')->with('success', 'Data gaji berhasil disimpan.');
    }

    public function show($id)
    {
        $salary = Salary::findOrFail($id);
        return view('salary.show', compact('salary'));
    }

    public function download($id)
    {

        // mendapatkan data gaji pdf
        $salary = Salary::with('employee')->findOrFail($id);

        // Logika untuk menghasilkan PDF dari data gaji
        $pdf = Pdf::loadView('salary.pdf', compact('salary'))
            ->setPaper('a4', 'portrait');

        // Memberikan nama file yang dinamis berdasarkan nama karyawan dan bulan gaji
        $filename = 'slip-gaji-' . $salary->employee->name . '-' . $salary->bulan . '-' . $salary->tahun . '.pdf';

        return $pdf->download($filename);
    }

    public function delete($id)
    {
        $salary = Salary::findOrFail($id);
       $salary->delete();

        return redirect()->route('gaji.index')->with('success', 'Slip gaji berhasil dihapus.');
    }
}
