<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $allCourses = collect([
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

        // 🔍 Filter berdasarkan pencarian
        $search = $request->input('search');
        if ($search) {
            $allCourses = $allCourses->filter(function ($course) use ($search) {
                return stripos($course[0], $search) !== false || stripos($course[2], $search) !== false;
            })->values();
        }

        // Pagination: 8 kursus per halaman
        $perPage = 8;
        $currentPage = $request->input('page', 1);
        $pagedData = $allCourses->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $kursus = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedData,
            $allCourses->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('katalog', compact('kursus'));
    }
}