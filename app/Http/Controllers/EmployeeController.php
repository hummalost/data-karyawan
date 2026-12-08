<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    // No. 30, 32, 33: daftar karyawan + pencarian nama + filter departemen
    public function index(Request $request)
    {
        $employees = Employee::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('nama', 'like', '%' . $request->q . '%');
            })
            ->when($request->filled('departemen'), function ($query) use ($request) {
                $query->where('departemen', $request->departemen);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();   // supaya pencarian & filter tetap terbawa saat pindah halaman

        return view('employees.index', [
            'employees'      => $employees,
            'departemenList' => Employee::DEPARTEMEN,
        ]);
    }

    // No. 31: form tambah
    public function create()
    {
        return view('employees.create', [
            'departemenList' => Employee::DEPARTEMEN,
            'jabatanList'    => Employee::JABATAN,
        ]);
    }

    // No. 31: simpan data baru
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        $employee = Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', "Data karyawan {$employee->nama} berhasil ditambahkan.");
    }

    // No. 34: halaman detail
    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    // No. 31: form edit
    public function edit(Employee $employee)
    {
        return view('employees.edit', [
            'employee'       => $employee,
            'departemenList' => Employee::DEPARTEMEN,
            'jabatanList'    => Employee::JABATAN,
        ]);
    }

    // No. 31: simpan perubahan
    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate($this->rules($employee), $this->messages(), $this->attributes());

        $employee->update($data);

        return redirect()->route('employees.show', $employee)
            ->with('success', "Data karyawan {$employee->nama} berhasil diperbarui.");
    }

    // No. 31: hapus data
    public function destroy(Employee $employee)
    {
        $nama = $employee->nama;
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', "Data karyawan {$nama} berhasil dihapus.");
    }

    // ===== Aturan validasi =====
    private function rules(?Employee $employee = null): array
    {
        return [
            'nik'           => ['required', 'string', 'max:20',
                                Rule::unique('employees', 'nik')->ignore($employee?->id)],
            'nama'          => ['required', 'string', 'max:100'],
            'jabatan'       => ['required', 'string', 'max:100'],
            'departemen'    => ['required', Rule::in(Employee::DEPARTEMEN)],
            'tanggal_masuk' => ['required', 'date', 'before_or_equal:today'],
            'gaji'          => ['required', 'integer', 'min:0', 'max:1000000000'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'                     => ':attribute wajib diisi.',
            'nik.max'                      => 'NIK maksimal 20 karakter.',
            'nik.unique'                   => 'NIK sudah terdaftar, gunakan NIK lain.',
            'nama.max'                     => 'Nama maksimal 100 karakter.',
            'jabatan.max'                  => 'Jabatan maksimal 100 karakter.',
            'departemen.in'                => 'Departemen yang dipilih tidak valid.',
            'tanggal_masuk.date'           => 'Format tanggal masuk tidak valid.',
            'tanggal_masuk.before_or_equal'=> 'Tanggal masuk tidak boleh melebihi hari ini.',
            'gaji.integer'                 => 'Gaji harus berupa angka.',
            'gaji.min'                     => 'Gaji tidak boleh bernilai negatif.',
            'gaji.max'                     => 'Nilai gaji terlalu besar.',
        ];
    }

    private function attributes(): array
    {
        return [
            'nik'           => 'NIK',
            'nama'          => 'Nama',
            'jabatan'       => 'Jabatan',
            'departemen'    => 'Departemen',
            'tanggal_masuk' => 'Tanggal masuk',
            'gaji'          => 'Gaji',
        ];
    }
}