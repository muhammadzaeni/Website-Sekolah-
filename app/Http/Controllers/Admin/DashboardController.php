<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\Extracurricular;
use App\Models\SchoolHighlight;
use App\Models\SchoolSetting;
use App\Models\User;
use App\Models\VisiMisi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'visi_count' => VisiMisi::where('jenis', 'visi')->count(),
            'misi_count' => VisiMisi::where('jenis', 'misi')->count(),
            'highlight_count' => SchoolHighlight::count(),
            'eskul_count' => Extracurricular::count(),
            'eskul_active' => Extracurricular::active()->count(),
            'kegiatan_count' => Activity::count(),
            'kegiatan_published' => Activity::published()->count(),
            'foto_count' => ActivityPhoto::count(),
            'admin_count' => User::count(),
        ];

        $recentActivities = Activity::withCount('photos')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $setting = SchoolSetting::current();

        return view('admin.dashboard', compact('stats', 'recentActivities', 'setting'));
    }
}
