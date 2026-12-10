<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BroadcastController extends Controller
{
    /**
     * Display WhatsApp reminder broadcaster for upcoming Posyandu day
     */
    public function index(Request $request): View
    {
        $query = Child::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'ilike', "%{$search}%")
                  ->orWhere('parent_name', 'ilike', "%{$search}%")
                  ->orWhere('parent_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('age')) {
            $now = Carbon::now();
            switch ($request->input('age')) {
                case '0-5':
                    $query->where('date_of_birth', '>', $now->copy()->subMonths(6));
                    break;
                case '6-23':
                    $query->where('date_of_birth', '<=', $now->copy()->subMonths(6))
                          ->where('date_of_birth', '>', $now->copy()->subMonths(24));
                    break;
                case '24-59':
                    $query->where('date_of_birth', '<=', $now->copy()->subMonths(24));
                    break;
            }
        }

        $children = $query->orderBy('full_name', 'asc')->paginate(10)->withQueryString();
        $totalChildren = Child::count();
        $posyanduName = Auth::user()->posyandu_name ?? 'Posyandu Melati RW 03';

        // Default next Posyandu schedule recommendation
        $defaultDate = Carbon::now()->addDays(3)->translatedFormat('l, d F Y');
        $defaultTime = '08.30 - 11.30 WIB';
        $defaultLocation = $posyanduName . ' (Balai Warga RW 03)';

        return view('kader.broadcast.index', compact(
            'children',
            'totalChildren',
            'posyanduName',
            'defaultDate',
            'defaultTime',
            'defaultLocation'
        ));
    }
}
