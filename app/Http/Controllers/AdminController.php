<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materi;
use App\Models\Komentar;
use App\Models\Kursus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AdminController extends Controller
{
    // Dashboard Admin (Poin 3 & 8)
    public function index()
    {
        // Statistik nyata
        $totalUsers = User::count();
        $totalTutor = User::where('role', 'tutor')->count();
        $totalSiswa = User::where('role', 'murid')->count();
        $totalKomentar = Komentar::count();

        // Materi
        $totalMateriPublish = Materi::where('status', 'Published')->count();

        // Chart dummy
        // Chart DB: jumlah materi Published per bulan (6 bulan terakhir)
$chartLabels = [];
$chartData   = [];

for ($i = 5; $i >= 0; $i--) {
    $bulan = Carbon::now()->subMonths($i);

    // Label bulan (Jan, Feb, Mar ...)
    $chartLabels[] = $bulan->format('M');

    // Hitung materi Published di bulan tsb
    $chartData[] = Materi::where('status', 'Published')
        ->whereYear('created_at', $bulan->year)
        ->whereMonth('created_at', $bulan->month)
        ->count();
}

        return view('admin.dashboard_admin', compact(
            'totalUsers',
            'totalTutor',
            'totalSiswa',
            'totalKomentar',
            'totalMateriPublish',
            'chartLabels',
            'chartData'
        ));
    }

    // ================== KELOLA PENGGUNA ==================

    // List pengguna (bisa ditambah fitur search & paginate)
    public function kelolaPengguna(Request $request)
    {
        $q = $request->get('q');

        $users = User::when($q, function ($query) use ($q) {
                $query->where('name', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kelola_pengguna', compact('users', 'q'));
    }

    // FORM TAMBAH PENGGUNA
    public function formTambahPengguna()
    {
        // sesuaikan role dengan sistemmu
        $roles = ['admin', 'validator', 'tutor', 'murid'];
        // STATUS HARUS SAMA DENGAN ENUM DI DB: 'Aktif', 'Banned'
        $statuses = ['Aktif', 'Banned'];

        return view('admin.tambah_pengguna', compact('roles', 'statuses'));
    }

    // SIMPAN PENGGUNA BARU
    public function simpanPengguna(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role'     => ['required', Rule::in(['admin', 'validator', 'tutor', 'murid'])],
            // SESUAI ENUM
            'status'   => ['required', Rule::in(['Aktif', 'Banned'])],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'status'   => $validated['status'],
        ]);

        return redirect()->route('admin.pengguna')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // FORM EDIT PENGGUNA
    public function formEditPengguna(User $user)
    {
        $roles = ['admin', 'validator', 'tutor', 'murid'];
        $statuses = ['Aktif', 'Banned'];

        return view('admin.edit_pengguna', compact('user', 'roles', 'statuses'));
    }

    // UPDATE PENGGUNA
    public function updatePengguna(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'min:6'],
            'role'   => ['required', Rule::in(['admin', 'validator', 'tutor', 'murid'])],
            'status' => ['required', Rule::in(['Aktif', 'Banned'])],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->status = $validated['status'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.pengguna')->with('success', 'Pengguna berhasil diperbarui.');
    }

    // HAPUS PENGGUNA
    public function hapusPengguna(User $user)
    {
        // optional: cegah hapus diri sendiri
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.pengguna')->with('success', 'Pengguna berhasil dihapus.');
    }

    // BAN / UNBAN
    public function toggleBan(User $user)
    {
        // KARENA ENUM DI DB: 'Aktif' / 'Banned'
        $user->status = $user->status === 'Banned' ? 'Aktif' : 'Banned';
        $user->save();

        return back()->with('success', 'Status pengguna berhasil diubah.');
    }

    // ================== REVIEW MATERI & KOMENTAR ==================

    // Review Materi (Poin 3 & 7)
    public function reviewMateri()
    {
        $pendingMateri = Materi::with('tutor')
            ->where('status', 'Pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.review_materi', compact('pendingMateri'));
    }

    // Kelola Komentar (Poin 3)
    public function kelolaKomentar()
    {
        $komentar = Komentar::with('user')->get();
        return view('admin.komentar', compact('komentar'));
    }



    // ================== KELOLA TUTOR & KURSUS DIAMPU ==================
    public function tutorIndex()
    {
        $tutors = User::where('role', 'tutor')->orderBy('name')->paginate(10);
        return view('admin.tutor.index', compact('tutors'));
    }


    
    public function tutorKursusForm(User $tutor)
    {
        abort_unless($tutor->role === 'tutor', 404);

        $kursus = Kursus::orderBy('nama_kursus')->get();
        $assigned = $tutor->kursusDiampu()->pluck('kursus.id_kursus')->toArray();

        return view('admin.tutor.kursus', compact('tutor', 'kursus', 'assigned'));
    }



    public function tutorKursusSave(Request $request, User $tutor)
    {
        abort_unless($tutor->role === 'tutor', 404);

        $request->validate([
        'id_kursus'   => ['array'],
        'id_kursus.*' => ['integer', 'exists:kursus,id_kursus'],
    ]);

    $tutor->kursusDiampu()->sync($request->id_kursus ?? []);

    return redirect()->route('admin.tutor.index')->with('status', 'Kursus tutor berhasil diperbarui.');
    }

// ================== KELOLA KURSUS ==================

public function kursusIndex()
{
    $kursus = Kursus::orderBy('id_kursus', 'desc')->paginate(10);
    return view('admin.kursus.index', compact('kursus'));
}

public function kursusCreate()
{
    return view('admin.kursus.create');
}

public function kursusStore(Request $request)
{
    $kategoriList = [
        'Dasar Pemrograman',
        'Desain Grafis',
        'UI/UX',
        'Bahasa Inggris',
        'Digital Marketing',
        'Microsoft Office',
        'Data Science',
        'Machine Learning',
        'Public Speaking',
        'Video Editing',
        'Keweirausahaan',
        'Cyber Security',
        'Cloud Computing',
        'Graphic Illustration',
        'Photography',
        'Memasak Makanan Sehat',
        'Fotografi Dasar',
        'Bisnis Online',
        'Data Analysis',
        'Bahasa Jepang'
    ];

    $validated = $request->validate([
        'nama_kursus' => ['required', 'string', 'max:255'],
        'deskripsi'   => ['nullable', 'string'],
        'kategori'    => ['required', Rule::in($kategoriList)],
        'tingkatan'   => ['required', 'string', 'max:50'],
    ]);

    Kursus::create([
        'nama_kursus' => $validated['nama_kursus'],
        'deskripsi'   => $validated['deskripsi'] ?? null,
        'kategori'    => $validated['kategori'],
        'tingkatan'   => $validated['tingkatan'],
        // ✅ tgl_dibuat biarkan default DB (useCurrent)
        // 'tgl_dibuat' => now()->toDateString(),
    ]);

    return redirect()->route('admin.kursus.index')->with('success', 'Kursus berhasil ditambahkan.');
}



}