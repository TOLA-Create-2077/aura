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
use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\RunRealtimeReportRequest;
use Google\Analytics\Data\V1beta\Metric;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\FilterExpression;
use Google\Analytics\Data\V1beta\Filter;
use Google\Analytics\Data\V1beta\Filter\StringFilter;
use Google\Analytics\Data\V1beta\Filter\StringFilter\MatchType;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalProducts = MenuItem::count();
        $totalReservations = Reservation::count();
        $totalUsers = User::count();
        $totalContacts = Contact::count();

        $activeNow = 0;
        $todayVisitors = 0;
        $lastWeekVisitors = 0;
        $pageViews = 0;
        $topPages = collect();

        // 🟢 Realtime API (Active Now + Today)
        try {
            $client = new BetaAnalyticsDataClient([
                'credentials' => storage_path('app/analytics/service-account-credentials.json'),
            ]);

            $propertyId = config('analytics.property_id');

            // 🟢 Active Now (last 30 minutes)
            $realtimeRequest = (new RunRealtimeReportRequest())
                ->setProperty('properties/' . $propertyId)
                ->setMetrics([
                    new Metric(['name' => 'activeUsers']),
                ]);

            $realtimeResponse = $client->runRealtimeReport($realtimeRequest);

            foreach ($realtimeResponse->getRows() as $row) {
                $activeNow = (int) $row->getMetricValues()[0]->getValue();
            }

            // 🟢 Today (from 00:00 to now) - Use minutesAgo filter
            // Realtime API supports last 30 minutes only
            // So we need to use Data API for today with correct timezone

            $today = Carbon::today();
            $now = Carbon::now();
            
            // Use Data API for today
            $todayData = Analytics::fetchTotalVisitorsAndPageViews(
                Period::create($today, $now)
            );
            $todayVisitors = $todayData->sum('activeUsers');

            // ប្រសិនបើ Data API បង្ហាញ 0 សូមប្រើ Realtime
            if ($todayVisitors == 0) {
                $todayVisitors = $activeNow;
            }

        } catch (\Exception $e) {
            \Log::error('Realtime Error: ' . $e->getMessage());
        }

        // 🟢 Last 7 Days + This Month
        try {
            // Last 7 Days
            $lastWeek = Analytics::fetchTotalVisitorsAndPageViews(Period::days(7));
            $lastWeekVisitors = $lastWeek->sum('activeUsers');

            // This Month (Page Views)
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $thisMonth = Analytics::fetchTotalVisitorsAndPageViews(
                Period::create($startOfMonth, $endOfMonth)
            );
            $pageViews = $thisMonth->sum('screenPageViews');

            // Top Pages
            $topPages = Analytics::fetchMostVisitedPages(Period::days(7), 10);
        } catch (\Exception $e) {
            \Log::error('Analytics Error: ' . $e->getMessage());
        }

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
            'topPages'
        ));
    }
}