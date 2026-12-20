<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/**
 * H2: Yönetim panelinden tek tıkla Bakım Modu açma/kapatma.
 */
class MaintenanceController extends Controller
{
    public const SECRET_TOKEN = 'pusula-admin';

    public function index()
    {
        abort_unless(auth()->user()->role === 'yönetici', 403);

        return view('admin.maintenance.index', [
            'isDown' => app()->isDownForMaintenance(),
            'secretUrl' => url('/'.self::SECRET_TOKEN),
        ]);
    }

    public function toggle(Request $request)
    {
        abort_unless(auth()->user()->role === 'yönetici', 403);

        if (app()->isDownForMaintenance()) {
            Artisan::call('up');
            ActivityLog::record('güncelledi', null, 'Bakım modunu kapattı (site yayına açıldı).');

            return redirect()->route('admin.maintenance.index')
                ->with('success', 'Bakım modu kapatıldı. Site tüm ziyaretçilere açık.');
        }

        Artisan::call('down', [
            '--secret' => self::SECRET_TOKEN,
            '--retry' => 60,
        ]);
        ActivityLog::record('güncelledi', null, 'Bakım modunu etkinleştirdi.');

        return redirect('/'.self::SECRET_TOKEN)
            ->with('success', 'Bakım modu etkinleştirildi. Yönetici geçiş çerezi tarayıcınıza tanımlandı.');
    }
}
