<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\DocumentDownload;
use App\Models\News;
use App\Models\PageVisit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->query('range', '30');
        $startDate = match ($range) {
            '7' => Carbon::now()->subDays(6)->startOfDay(),
            '90' => Carbon::now()->subDays(89)->startOfDay(),
            'all' => null,
            default => Carbon::now()->subDays(29)->startOfDay(),
        };

        $visitQuery = PageVisit::query();
        if ($startDate) {
            $visitQuery->where('visited_at', '>=', $startDate);
        }

        // KPI Metrics
        $totalVisits = (clone $visitQuery)->count();
        $uniqueVisitors = (clone $visitQuery)->distinct('session_id')->count('session_id');
        if ($uniqueVisitors === 0 && $totalVisits > 0) {
            $uniqueVisitors = (clone $visitQuery)->distinct('ip_address')->count('ip_address');
        }

        $todayVisits = PageVisit::where('visited_at', '>=', Carbon::today())->count();
        $totalArticleViews = (int) News::sum('views');
        $totalDownloads = DocumentDownload::when($startDate, fn ($q) => $q->where('downloaded_at', '>=', $startDate))->count();
        $totalMessages = ContactMessage::when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))->count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        // Daily Trend (Last N days, max 30 buckets or 14 days for readability)
        $trendDays = $range === '7' ? 7 : ($range === '90' ? 30 : 14);
        $trendStart = Carbon::now()->subDays($trendDays - 1)->startOfDay();

        $rawDaily = PageVisit::select(
                DB::raw("DATE(visited_at) as day"),
                DB::raw("COUNT(*) as visits"),
                DB::raw("COUNT(DISTINCT COALESCE(session_id, ip_address)) as uniques")
            )
            ->where('visited_at', '>=', $trendStart)
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $dailyLabels = [];
        $dailyVisits = [];
        $dailyUniques = [];
        for ($i = $trendDays - 1; $i >= 0; $i--) {
            $d = Carbon::now()->subDays($i);
            $key = $d->format('Y-m-d');
            $dailyLabels[] = $d->format('d M');
            $dailyVisits[] = (int) ($rawDaily[$key]->visits ?? 0);
            $dailyUniques[] = (int) ($rawDaily[$key]->uniques ?? 0);
        }

        // Top Pages
        $topPages = (clone $visitQuery)
            ->select('path', DB::raw('COUNT(*) as visits'), DB::raw('COUNT(DISTINCT COALESCE(session_id, ip_address)) as uniques'))
            ->groupBy('path')
            ->orderByDesc('visits')
            ->limit(10)
            ->get();

        // Device Breakdown
        $devices = (clone $visitQuery)
            ->select('device_type', DB::raw('COUNT(*) as total'))
            ->groupBy('device_type')
            ->orderByDesc('total')
            ->get()
            ->pluck('total', 'device_type')
            ->toArray();

        $deviceData = [
            'desktop' => (int) ($devices['desktop'] ?? 0),
            'mobile' => (int) ($devices['mobile'] ?? 0),
            'tablet' => (int) ($devices['tablet'] ?? 0),
        ];

        // Browser & OS Breakdown
        $browsers = (clone $visitQuery)
            ->select('browser', DB::raw('COUNT(*) as total'))
            ->whereNotNull('browser')
            ->groupBy('browser')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $operatingSystems = (clone $visitQuery)
            ->select('os', DB::raw('COUNT(*) as total'))
            ->whereNotNull('os')
            ->groupBy('os')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Traffic Sources (Referrers & UTM)
        $referrers = (clone $visitQuery)
            ->select(
                DB::raw("COALESCE(utm_source, referrer_domain, 'Akses Langsung (Direct)') as source"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('source')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        // Locale Preference
        $locales = (clone $visitQuery)
            ->select('locale', DB::raw('COUNT(*) as total'))
            ->groupBy('locale')
            ->pluck('total', 'locale')
            ->toArray();

        // Top Articles & Top Documents
        $topArticles = News::orderByDesc('views')->limit(6)->get();
        $topDocuments = Document::orderByDesc('download_count')->limit(6)->get();

        // Recent Visits Log
        $recentVisits = PageVisit::orderByDesc('visited_at')->limit(15)->get();

        // Auto-generated Decision Insights
        $insights = $this->buildDecisionInsights(
            $totalVisits,
            $uniqueVisitors,
            $deviceData,
            $topPages,
            $topArticles,
            $totalDownloads,
            $locales,
            $unreadMessages
        );

        return view('admin.analytics.index', compact(
            'range',
            'totalVisits',
            'uniqueVisitors',
            'todayVisits',
            'totalArticleViews',
            'totalDownloads',
            'totalMessages',
            'unreadMessages',
            'dailyLabels',
            'dailyVisits',
            'dailyUniques',
            'topPages',
            'deviceData',
            'browsers',
            'operatingSystems',
            'referrers',
            'locales',
            'topArticles',
            'topDocuments',
            'recentVisits',
            'insights'
        ));
    }

    public function exportCsv(Request $request)
    {
        $filename = 'wana-analytics-' . now()->format('Ymd-His') . '.csv';
        $visits = PageVisit::orderByDesc('visited_at')->limit(5000)->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($visits) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Waktu', 'Path', 'Route', 'Device', 'Browser', 'OS', 'Bahasa', 'Referrer', 'UTM Source', 'UTM Campaign', 'IP']);
            foreach ($visits as $v) {
                fputcsv($handle, [
                    $v->visited_at?->format('Y-m-d H:i:s'),
                    $v->path,
                    $v->route_name,
                    $v->device_type,
                    $v->browser,
                    $v->os,
                    $v->locale,
                    $v->referrer_domain ?: 'Direct',
                    $v->utm_source,
                    $v->utm_campaign,
                    $v->ip_address,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function messagesIndex()
    {
        $messages = ContactMessage::orderByDesc('created_at')->get();
        return view('admin.analytics.messages', compact('messages'));
    }

    public function messageRead($id)
    {
        $msg = ContactMessage::findOrFail($id);
        $msg->update(['is_read' => !$msg->is_read]);
        return back()->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function messageDelete($id)
    {
        ContactMessage::findOrFail($id)->delete();
        return back()->with('success', 'Pesan kontak berhasil dihapus.');
    }

    private function buildDecisionInsights(
        int $totalVisits,
        int $uniqueVisitors,
        array $deviceData,
        $topPages,
        $topArticles,
        int $totalDownloads,
        array $locales,
        int $unreadMessages
    ): array {
        $insights = [];

        if ($totalVisits === 0) {
            $insights[] = [
                'type' => 'info',
                'title' => 'Mulai Kumpulkan Data Kunjungan',
                'detail' => 'Pelacakan kunjungan otomatis sudah aktif. Setiap pengunjung yang membuka halaman publik akan langsung terekam untuk analisis keputusan.',
            ];
            return $insights;
        }

        $mobileShare = round(($deviceData['mobile'] / max($totalVisits, 1)) * 100);
        if ($mobileShare >= 55) {
            $insights[] = [
                'type' => 'warning',
                'title' => "Dominasi Pengguna Mobile ({$mobileShare}%)",
                'detail' => 'Mayoritas pengunjung mengakses via HP. Prioritaskan gambar berukuran ringan (WebP/JPG terkompresi) dan judul singkat di Set Tampilan Web.',
            ];
        } else {
            $desktopShare = round(($deviceData['desktop'] / max($totalVisits, 1)) * 100);
            $insights[] = [
                'type' => 'success',
                'title' => "Trafik Desktop Kuat ({$desktopShare}%)",
                'detail' => 'Pengunjung banyak datang dari komputer/laptop (kemungkinan peneliti, mitra, atau lembaga). Maksimalkan konten laporan di Perpustakaan & Program.',
            ];
        }

        if ($topPages->count() > 0) {
            $fav = $topPages->first();
            $share = round(($fav->visits / max($totalVisits, 1)) * 100);
            $insights[] = [
                'type' => 'info',
                'title' => "Halaman Terpopuler: {$fav->path} ({$share}% trafik)",
                'detail' => 'Tempatkan pengumuman kegiatan, ajakan kolaborasi, atau blok konten penting pada halaman ini agar jangkauannya maksimal.',
            ];
        }

        $enVisits = (int) ($locales['en'] ?? 0);
        $enShare = round(($enVisits / max($totalVisits, 1)) * 100);
        if ($enShare >= 15) {
            $insights[] = [
                'type' => 'info',
                'title' => "Minat Audiens Internasional ({$enShare}% Bahasa Inggris)",
                'detail' => 'Terdapat pengunjung versi EN yang signifikan. Pastikan mengisi kolom Bahasa Inggris saat mengunggah berita dan blok konten baru.',
            ];
        }

        if ($unreadMessages > 0) {
            $insights[] = [
                'type' => 'warning',
                'title' => "{$unreadMessages} Pesan Kontak Belum Dibaca",
                'detail' => 'Ada pesan masuk dari formulir Hubungi Kami yang menunggu tindak lanjut untuk potensi kemitraan atau kolaborasi.',
            ];
        }

        if ($topArticles->count() > 0 && ($topArticles->first()->views ?? 0) > 0) {
            $bestArticle = $topArticles->first();
            $insights[] = [
                'type' => 'success',
                'title' => "Topik Paling Diminati: " . \Illuminate\Support\Str::limit($bestArticle->title_id, 45),
                'detail' => "Artikel ini telah dibaca {$bestArticle->views} kali. Pertimbangkan membuat artikel lanjutan atau dokumentasi galeri pada topik serupa.",
            ];
        }

        return $insights;
    }
}
