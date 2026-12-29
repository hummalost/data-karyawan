<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    // Tantangan: Dashboard jumlah karyawan per departemen
    public function dashboard()
    {
        $stats = Employee::select('departemen', DB::raw('count(*) as total'))
                         ->groupBy('departemen')
                         ->get();
        $totalKaryawan = Employee::count();
        return view('dashboard', compact('stats', 'totalKaryawan'));
    }

    // Read + Search + Filter
    public function index(Request $request)
    {
        $query = Employee::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('departemen')) {
            $query->where('departemen', $request->departemen);
        }

        $employees = $query->latest()->paginate(10);
        $departemens = Employee::select('departemen')->distinct()->pluck('departemen');

        return view('employees.index', compact('employees', 'departemens'));
    }

    public function create() { return view('employees.create'); }

    // Create + Validation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:employees,nik|max:20',
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:50',
            'departemen' => 'required|max:50',
            'tanggal_masuk' => 'required|date',
            'gaji' => 'required|numeric|min:0',
        ]);

        Employee::create($validated);
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function show(Employee $employee) { return view('employees.show', compact('employee')); }

    public function edit(Employee $employee) { return view('employees.edit', compact('employee')); }

    // Update + Validation
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nik' => 'required|max:20|unique:employees,nik,' . $employee->id,
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:50',
            'departemen' => 'required|max:50',
            'tanggal_masuk' => 'required|date',
            'gaji' => 'required|numeric|min:0',
        ]);

        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    // Delete
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil dihapus.');
    }
}