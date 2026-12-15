<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\RunRealtimeReportRequest;
use Google\Analytics\Data\V1beta\Metric;

class UpdateAnalyticsCache extends Command
{
    protected $signature = 'analytics:update';
    protected $description = 'Update analytics cache for dashboard';

    public function handle()
    {
        $this->info('Updating analytics cache...');

        try {
            $activeNow = 0;
            $todayVisitors = 0;
            $lastWeekVisitors = 0;
            $pageViews = 0;
            $topPages = collect();

            // Realtime
            try {
                $client = new BetaAnalyticsDataClient([
                    'credentials' => storage_path('app/analytics/service-account-credentials.json'),
                ]);

                $propertyId = config('analytics.property_id');

                $request = (new RunRealtimeReportRequest())
                    ->setProperty('properties/' . $propertyId)
                    ->setMetrics([
                        new Metric(['name' => 'activeUsers']),
                    ]);

                $response = $client->runRealtimeReport($request);

                foreach ($response->getRows() as $row) {
                    $activeNow = (int) $row->getMetricValues()[0]->getValue();
                }
            } catch (\Exception $e) {
                \Log::error('Realtime Error: ' . $e->getMessage());
            }

            // Today
            $today = Carbon::today();
            $todayData = Analytics::fetchTotalVisitorsAndPageViews(
                Period::create($today, $today)
            );
            $todayVisitors = $todayData->sum('activeUsers');

            // 7 Days
            $lastWeek = Analytics::fetchTotalVisitorsAndPageViews(Period::days(7));
            $lastWeekVisitors = $lastWeek->sum('activeUsers');
            $pageViews = $lastWeek->sum('screenPageViews');

            // Top Pages
            $topPages = Analytics::fetchMostVisitedPages(Period::days(7), 10);

            Cache::put('dashboard_analytics', [
                'activeNow' => $activeNow,
                'todayVisitors' => $todayVisitors,
                'lastWeekVisitors' => $lastWeekVisitors,
                'pageViews' => $pageViews,
                'topPages' => $topPages,
            ], 3600);

            $this->info('✅ Analytics cache updated successfully!');
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Active Now', $activeNow],
                    ['Today', $todayVisitors],
                    ['Last 7 Days', $lastWeekVisitors],
                    ['Page Views', $pageViews],
                ]
            );
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            \Log::error('Analytics Command Error: ' . $e->getMessage());
        }
    }
}