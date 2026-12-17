<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Extracurricular;
use App\Models\SchoolHighlight;
use App\Models\SchoolSetting;
use App\Models\VisiMisi;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        $setting = SchoolSetting::current();

        $visiMisi = VisiMisi::active()->ordered()->get();
        $visiItems = $visiMisi->where('jenis', 'visi')->values();
        $misiItems = $visiMisi->where('jenis', 'misi')->values();

        $highlights = SchoolHighlight::active()->ordered()->get();
        $statistikItems = $highlights->where('tipe', 'statistik')->values();
        $keunggulanItems = $highlights->where('tipe', 'keunggulan')->values();

        $eskuls = Extracurricular::active()->ordered()->get();
        $eskulCategories = $eskuls->pluck('kategori')->unique()->values();

        $activities = Activity::with('photos')
            ->published()
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();
        $activityCategories = $activities->pluck('kategori')->unique()->values();

        return view('public.home', compact(
            'setting',
            'visiItems',
            'misiItems',
            'statistikItems',
            'keunggulanItems',
            'eskuls',
            'eskulCategories',
            'activities',
            'activityCategories'
        ));
    }

    public function showActivity(string $slug): View
    {
        $setting = SchoolSetting::current();

        $activity = Activity::with('photos')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherActivities = Activity::published()
            ->where('id', '!=', $activity->id)
            ->orderByDesc('tanggal')
            ->limit(3)
            ->get();

        return view('public.activity-show', compact('setting', 'activity', 'otherActivities'));
    }
}
