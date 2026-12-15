<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Contact;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\RunRealtimeReportRequest;
use Google\Analytics\Data\V1beta\Metric;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 🟢 Counters ពី Database
        $totalCategories = Category::count();
        $totalProducts = MenuItem::count();
        $totalReservations = Reservation::count();
        $totalUsers = User::count();
        $totalContacts = Contact::count();

        // 🟢 Analytics ពី Cache
        $analytics = Cache::remember('dashboard_analytics', 3600, function () {
            $data = [
                'activeNow' => 0,
                'todayVisitors' => 0,
                'lastWeekVisitors' => 0,
                'pageViews' => 0,
                'activeUsers' => 0,
                'topPages' => collect(),
            ];

            try {
                // 🟢 Active Now (Realtime API - 30 នាទីចុងក្រោយ)
                $client = new BetaAnalyticsDataClient([
                    'credentials' => storage_path('app/analytics/service-account-credentials.json'),
                ]);

                $propertyId = config('analytics.property_id');

                $realtimeRequest = (new RunRealtimeReportRequest())
                    ->setProperty('properties/' . $propertyId)
                    ->setMetrics([
                        new Metric(['name' => 'activeUsers']),
                    ]);

                $realtimeResponse = $client->runRealtimeReport($realtimeRequest);

                foreach ($realtimeResponse->getRows() as $row) {
                    $data['activeNow'] = (int) $row->getMetricValues()[0]->getValue();
                }

                // 🟢 Today (Data API)
                $today = Carbon::today();
                $todayData = Analytics::fetchTotalVisitorsAndPageViews(
                    Period::create($today, $today)
                );
                $data['todayVisitors'] = $todayData->sum('activeUsers');

                if ($data['todayVisitors'] == 0) {
                    $data['todayVisitors'] = $data['activeNow'];
                }

                // 🟢 Last 7 Days
                $lastWeek = Analytics::fetchTotalVisitorsAndPageViews(Period::days(7));
                $data['lastWeekVisitors'] = $lastWeek->sum('activeUsers');

                // 🟢 Last 28 Days (ដូច Google Analytics)
                $last28Days = Analytics::fetchTotalVisitorsAndPageViews(Period::days(28));
                $data['pageViews'] = $last28Days->sum('screenPageViews');
                $data['activeUsers'] = $last28Days->sum('activeUsers');

                // 🟢 Top Pages (7 days)
                $data['topPages'] = Analytics::fetchMostVisitedPages(Period::days(7), 10);

            } catch (\Exception $e) {
                \Log::error('Analytics Error: ' . $e->getMessage());
            }

            return $data;
        });

        $activeNow = $analytics['activeNow'];
        $todayVisitors = $analytics['todayVisitors'];
        $lastWeekVisitors = $analytics['lastWeekVisitors'];
        $pageViews = $analytics['pageViews'];
        $activeUsers = $analytics['activeUsers'];
        $topPages = $analytics['topPages'];

        return view('admin.dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalReservations',
            'totalUsers',
            'totalContacts',
            'activeNow',
            'todayVisitors',
            'lastWeekVisitors',
            'pageViews',
            'activeUsers',
            'topPages'
        ));
    }
}