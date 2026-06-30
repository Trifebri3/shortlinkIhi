<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use App\Models\ShortLinkClick;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ShortLinkController extends Controller
{
    /**
     * Helper untuk Generate QR Code
     * Mengembalikan String SVG
     */
    private function generateQrWithLogo($url)
    {
        // Warna Hijau Emerald Deep: R=6, G=78, B=59
        // Style 'dot' memberikan kesan modern dan unik
        return (string) QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H') // 'H' penting agar QR tetap terbaca meski tengahnya ditimpa logo
            ->margin(2)
            ->color(6, 78, 59) 
            ->style('dot') // Membuat bentuk pixel menjadi bulat/titik (sangat unik)
            ->eye('square') // Mata QR tetap kotak agar scannable-nya stabil
            ->generate($url);
    }

    public function index(Request $request)
    {
        // Parameter input pencarian, filter, sorting, pagination, dan tab
        $search    = $request->input('search');
        $sortBy    = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $period    = $request->input('period', 'all');
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $tab       = $request->input('tab', 'links');
        $perPage   = (int) $request->input('per_page', 10);

        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        // 1. Query Data Short Link
        $linksQuery = ShortLink::query();

        if ($search) {
            $linksQuery->where(function ($q) use ($search) {
                $q->where('slug', 'like', "%{$search}%")
                  ->orWhere('brand_prefix', 'like', "%{$search}%")
                  ->orWhere('original_url', 'like', "%{$search}%");
            });
        }

        if ($period !== 'all') {
            $this->applyPeriodFilter($linksQuery, 'created_at', $period, $startDate, $endDate);
        }

        // Pengurutan
        if ($sortBy === 'clicks') {
            $linksQuery->orderBy('clicks', $sortOrder);
        } elseif ($sortBy === 'slug') {
            $linksQuery->orderBy('slug', $sortOrder);
        } elseif ($sortBy === 'brand_prefix') {
            $linksQuery->orderBy('brand_prefix', $sortOrder);
        } else {
            $linksQuery->orderBy('created_at', 'desc');
        }

        $links = $linksQuery->paginate($perPage, ['*'], 'links_page')->appends($request->query());

        // 2. Query Data Log Aktivitas Klik
        $logsQuery = ShortLinkClick::with('shortLink');

        if ($search) {
            $logsQuery->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                  ->orWhere('user_agent', 'like', "%{$search}%")
                  ->orWhere('referer', 'like', "%{$search}%")
                  ->orWhereHas('shortLink', function ($sq) use ($search) {
                      $sq->where('slug', 'like', "%{$search}%")
                        ->orWhere('brand_prefix', 'like', "%{$search}%")
                        ->orWhere('original_url', 'like', "%{$search}%");
                  });
            });
        }

        if ($period !== 'all') {
            $this->applyPeriodFilter($logsQuery, 'created_at', $period, $startDate, $endDate);
        }

        $logsQuery->orderBy('created_at', 'desc');
        $logs = $logsQuery->paginate($perPage, ['*'], 'logs_page')->appends($request->query());

        // 3. Kalkulasi Statistik Utama
        $totalLinks  = ShortLink::count();
        $totalClicks = (int) ShortLink::sum('clicks');
        
        $clicksToday = ShortLinkClick::whereDate('created_at', now()->toDateString())->count();
        
        $clicksThisMonth = ShortLinkClick::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // 4. Agregasi Grafik Tren Kunjungan (30 Hari Terakhir)
        $dailyClicksRaw = ShortLinkClick::selectRaw('DATE(created_at) as date, count(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $dailyClicksData = [];
        foreach ($dailyClicksRaw as $row) {
            $dailyClicksData[$row->date] = $row->count;
        }

        // 5. Agregasi Sumber Trafik (Referer)
        $rawReferers = ShortLinkClick::selectRaw('referer, count(*) as count')
            ->groupBy('referer')
            ->get();

        $refererStats = [
            'Direct' => 0,
            'Instagram' => 0,
            'Facebook' => 0,
            'Twitter' => 0,
            'WhatsApp' => 0,
            'Google' => 0,
            'Lainnya' => 0
        ];

        foreach ($rawReferers as $raw) {
            $ref = $raw->referer;
            $count = $raw->count;
            if (empty($ref)) {
                $refererStats['Direct'] += $count;
            } else {
                $host = strtolower(parse_url($ref, PHP_URL_HOST) ?? '');
                if (str_contains($host, 'instagram.com')) {
                    $refererStats['Instagram'] += $count;
                } elseif (str_contains($host, 'facebook.com') || str_contains($host, 'fb.com')) {
                    $refererStats['Facebook'] += $count;
                } elseif (str_contains($host, 'twitter.com') || str_contains($host, 't.co')) {
                    $refererStats['Twitter'] += $count;
                } elseif (str_contains($host, 'google.com')) {
                    $refererStats['Google'] += $count;
                } elseif (str_contains($host, 'whatsapp.com') || str_contains($host, 'wa.me')) {
                    $refererStats['WhatsApp'] += $count;
                } else {
                    $refererStats['Lainnya'] += $count;
                }
            }
        }
        $refererStats = array_filter($refererStats, function($val) { return $val > 0; });

        // 6. Agregasi Perangkat (User Agent)
        $rawDevices = ShortLinkClick::selectRaw('user_agent, count(*) as count')
            ->groupBy('user_agent')
            ->get();

        $deviceStats = [
            'Windows' => 0,
            'Android' => 0,
            'iOS' => 0,
            'macOS' => 0,
            'Linux' => 0,
            'Lainnya' => 0
        ];

        foreach ($rawDevices as $raw) {
            $ua = $raw->user_agent;
            $count = $raw->count;
            if (empty($ua)) {
                $deviceStats['Lainnya'] += $count;
            } else {
                if (preg_match('/windows|win32/i', $ua)) {
                    $deviceStats['Windows'] += $count;
                } elseif (preg_match('/android/i', $ua)) {
                    $deviceStats['Android'] += $count;
                } elseif (preg_match('/iphone|ipad|ipod/i', $ua)) {
                    $deviceStats['iOS'] += $count;
                } elseif (preg_match('/macintosh|mac os x/i', $ua)) {
                    $deviceStats['macOS'] += $count;
                } elseif (preg_match('/linux/i', $ua)) {
                    $deviceStats['Linux'] += $count;
                } else {
                    $deviceStats['Lainnya'] += $count;
                }
            }
        }
        $deviceStats = array_filter($deviceStats, function($val) { return $val > 0; });

        return view('welcome', compact(
            'links', 'logs', 'totalLinks', 'totalClicks', 'clicksToday', 'clicksThisMonth',
            'dailyClicksData', 'refererStats', 'deviceStats',
            'search', 'sortBy', 'sortOrder', 'period', 'startDate', 'endDate', 'tab', 'perPage'
        ));
    }

    private function applyPeriodFilter($query, $column, $period, $startDate = null, $endDate = null)
    {
        $now = now();
        switch ($period) {
            case 'today':
                $query->whereDate($column, $now->toDateString());
                break;
            case 'yesterday':
                $query->whereDate($column, $now->subDay()->toDateString());
                break;
            case 'this_week':
                $query->whereBetween($column, [
                    $now->startOfWeek()->toDateTimeString(),
                    $now->endOfWeek()->toDateTimeString()
                ]);
                break;
            case 'this_month':
                $query->whereMonth($column, $now->month)
                      ->whereYear($column, $now->year);
                break;
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween($column, [
                        $startDate . ' 00:00:00',
                        $endDate . ' 23:59:59'
                    ]);
                } elseif ($startDate) {
                    $query->where($column, '>=', $startDate . ' 00:00:00');
                } elseif ($endDate) {
                    $query->where($column, '<=', $endDate . ' 23:59:59');
                }
                break;
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'nullable|string|max:10',
            'slug'  => 'required|string|unique:short_links,slug',
            'url'   => 'required|url'
        ]);

        $brand = $request->brand ? strtoupper(trim($request->brand)) : null;
        $slug = trim($request->slug);

        $finalPath = $brand ? ($brand . '/' . $slug) : $slug;
        $newUrl = url($finalPath);

        $qrCode = (string) $this->generateQrWithLogo($newUrl);

        $link = ShortLink::create([
            'brand_prefix' => $brand,
            'slug'         => $slug,
            'original_url' => $request->url,
            'qr_code'      => $qrCode,
            'clicks'       => 0
        ]);

        return back()->with([
            'success'   => 'Shortlink berhasil dibuat!',
            'url'       => $newUrl,
            'qr_result' => $qrCode,
            'slug'      => $slug
        ]);
    }

    private function recordClick(ShortLink $link)
    {
        try {
            ShortLinkClick::create([
                'short_link_id' => $link->id,
                'ip_address'    => request()->ip(),
                'user_agent'    => request()->userAgent(),
                'referer'       => request()->header('referer'),
                'created_at'    => now(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Gagal mencatat log shortlink click: ' . $e->getMessage());
        }
    }

    public function show($brand, $slug)
    {
        $link = ShortLink::where('brand_prefix', strtoupper($brand))
                         ->where('slug', $slug)
                         ->firstOrFail();

        $link->increment('clicks');
        $this->recordClick($link);

        return redirect($link->original_url);
    }

    public function redirectDirect($slug)
    {
        $link = ShortLink::whereNull('brand_prefix')
                         ->where('slug', $slug)
                         ->firstOrFail();

        $link->increment('clicks');
        $this->recordClick($link);

        return redirect($link->original_url);
    }

    public function redirectWithPrefix($brand, $slug)
    {
        $link = ShortLink::where('brand_prefix', strtoupper($brand))
                         ->where('slug', $slug)
                         ->firstOrFail();

        $link->increment('clicks');
        $this->recordClick($link);

        return redirect($link->original_url);
    }

    public function destroy($id)
    {
        ShortLink::findOrFail($id)->delete();
        return back()->with('success', 'Link berhasil dihapus!');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Email atau Password salah!']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function exportLinks(Request $request)
    {
        $fileName = 'IHI_Shortlinks_Rekapan_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        // Eager load clicksLog sorted by created_at to calculate first and last click
        $links = ShortLink::with(['clicksLog' => function($q) {
            $q->orderBy('created_at', 'asc');
        }])->orderBy('created_at', 'desc')->get();

        $callback = function() use($links) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM to prevent MS Excel character issues
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, [
                'ID', 
                'Brand Prefix', 
                'Slug', 
                'Short Link URL', 
                'Original Destination URL', 
                'Total Clicks', 
                'Kunjungan Pertama', 
                'Kunjungan Terakhir', 
                'Tanggal Dibuat'
            ]);

            foreach ($links as $link) {
                $shortUrl = url(($link->brand_prefix ? $link->brand_prefix . '/' : '') . $link->slug);
                
                $firstClickLog = $link->clicksLog->first();
                $lastClickLog = $link->clicksLog->last();
                
                $firstClick = $firstClickLog ? $firstClickLog->created_at : '-';
                $lastClick = $lastClickLog ? $lastClickLog->created_at : '-';

                fputcsv($file, [
                    $link->id,
                    $link->brand_prefix ?? '-',
                    $link->slug,
                    $shortUrl,
                    $link->original_url,
                    $link->clicks,
                    $firstClick,
                    $lastClick,
                    $link->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportLogs(Request $request)
    {
        $fileName = 'IHI_Click_Logs_Export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $logs = ShortLinkClick::with('shortLink')->orderBy('created_at', 'desc')->get();

        $callback = function() use($logs) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM to prevent MS Excel character issues
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ['Waktu Klik', 'Short Link Path', 'Original Destination URL', 'IP Address', 'Referer', 'User Agent']);

            foreach ($logs as $log) {
                $path = $log->shortLink ? ($log->shortLink->brand_prefix ? $log->shortLink->brand_prefix . '/' : '') . $log->shortLink->slug : 'Deleted Link';
                $dest = $log->shortLink ? $log->shortLink->original_url : '-';
                
                fputcsv($file, [
                    $log->created_at,
                    $path,
                    $dest,
                    $log->ip_address ?? '-',
                    $log->referer ?? 'Direct / Langsung',
                    $log->user_agent ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
