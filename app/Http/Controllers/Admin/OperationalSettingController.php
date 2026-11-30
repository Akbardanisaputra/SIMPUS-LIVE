<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOperationalHourRequest;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Models\OperationalHour;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OperationalSettingController extends Controller
{
    public function hoursIndex(): View
    {
        $hours = OperationalHour::query()->orderBy('hari_ke')->get();

        return view('admin.jam-layanan.index', compact('hours'));
    }

    public function updateHour(UpdateOperationalHourRequest $request, OperationalHour $operationalHour): RedirectResponse
    {
        $data = $request->validated();
        $data['is_closed'] = $request->boolean('is_closed');
        $data['is_ugd_24h'] = $request->boolean('is_ugd_24h');

        $operationalHour->update($data);

        return back()->with('success', "Jam layanan hari {$operationalHour->nama_hari} berhasil diperbarui.");
    }

    public function settingsEdit(): View
    {
        $setting = SiteSetting::current();

        return view('admin.pengaturan.edit', compact('setting'));
    }

    public function settingsUpdate(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $setting = SiteSetting::query()->first();

        if ($setting) {
            $setting->update($request->validated());
        } else {
            SiteSetting::create($request->validated());
        }

        return back()->with('success', 'Profil dan pengaturan status Puskesmas Cimanggung berhasil disimpan.');
    }
}
