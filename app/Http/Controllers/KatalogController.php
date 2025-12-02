<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class KatalogController extends Controller
{
    //1. function private untuk data kursus
    private function courseData()
    {
        return collect([
            ['Dasar Pemrograman', 'code.png', 'Pelajari logika dan algoritma dasar untuk menjadi programmer.'],
            ['Desain Grafis', 'desain-grafis.png', 'Kuasai Adobe Photoshop, Illustrator, dan teknik desain profesional.'],
            ['Bahasa Inggris', 'english.png', 'Tingkatkan kemampuan bahasa Inggris untuk komunikasi global.'],
            ['Digital Marketing', 'digital.png', 'Belajar strategi pemasaran digital dari para ahli industri.'],
            ['UI/UX Design', 'uiux.png', 'Pelajari dasar desain antarmuka dan pengalaman pengguna.'],
            ['Microsoft Office', 'microsoft.png', 'Kuasi Word, Excel, PowerPoint untuk produktivitas kerja.'],
            ['Data Science', 'datascience.png', 'Analisis data menggunakan Python dan alat statistik.'],
            ['Machine Learning', 'machine.png', 'Bangun model AI cerdas dengan Python dan TensorFlow.'],
            ['Public Speaking', 'publicspeaking.png', 'Tingkatkan kemampuan berbicara di depan umum.'],
            ['Video Editing', 'videoediting.png', 'Edit video profesional dengan Premiere Pro dan DaVinci.'],
            ['Kewirausahaan', 'entrepreneurship.png', 'Bangun bisnis dari ide hingga sukses.'],
            ['Cyber Security', 'cyber.png', 'Pelajari dasar keamanan siber dan proteksi data.'],
            ['Cloud Computing', 'cloud.png', 'Kenali layanan cloud seperti AWS dan Google Cloud.'],
            ['Graphic Illustration', 'illustration.png', 'Pelajari ilustrasi digital dengan Procreate & Adobe.'],
            ['Photography', 'photo.png', 'Teknik fotografi profesional untuk pemula.'],
            ['Memasak Makanan Sehat', 'cooking.png', 'Pelajari resep dan teknik memasak bergizi untuk keluarga.'],
            ['Fotografi Dasar', 'photo.png', 'Pelajari dasar-dasar komposisi dan pencahayaan untuk hasil maksimal.'],
            ['Bisnis Online', 'business.png', 'Pelajari strategi membangun bisnis digital dari nol.'],
            ['Data Analysis', 'data.png', 'Kuasai dasar analisis data dengan Excel dan Python.'],
            ['Bahasa Jepang', 'japanese.png', 'Pelajari bahasa dan budaya Jepang untuk karier dan studi.'],
        ]);
    }

    //2. Halaman publik
    public function index(Request $request)
    {
        return $this->renderCoursePage($request, 'katalog');
    }

    //3. Halaman murid
    public function murid(Request $request)
    {
        return $this->renderCoursePage($request, 'murid.daftar_kursus');
    }

    //4. function umum untuk pagination + search
    private function renderCoursePage(Request $request, $view)
    {
        $allCourses = $this->courseData();

        // filter search
        $search = $request->input('search');
        if ($search) {
            $allCourses = $allCourses->filter(function ($course) use ($search) {
                return stripos($course[0], $search) !== false ||
                       stripos($course[2], $search) !== false;
            })->values();
        }

        // pagination
        $perPage = 8;
        $current = $request->input('page', 1);
        $sliced = $allCourses->slice(($current - 1) * $perPage, $perPage)->values();

        $kursus = new \Illuminate\Pagination\LengthAwarePaginator(
            $sliced,
            $allCourses->count(),
            $perPage,
            $current,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view($view, compact('kursus'));
    }

    public function detail($slug)
    {
        $courses = $this->courseData();

        // Cari kursus berdasarkan slug
        $kursus = $courses->first(function ($item) use ($slug) {
            return Str::slug($item[0]) === $slug;
        });

        if (!$kursus) {
            abort(404);
        }

        return view('detail_kursus_public', [
            'judul' => $kursus[0],
            'gambar' => $kursus[1],
            'deskripsi' => $kursus[2],
        ]);
    }
}