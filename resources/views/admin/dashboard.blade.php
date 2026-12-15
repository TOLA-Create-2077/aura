@extends('layouts.admin')

@section('header', 'Dashboard Overview')

@section('content')

{{-- ==================== Stat Cards ==================== --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px;">
    
    <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div style="background: #EAF4F0; color: #0D4F3B; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px;">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <span style="background: #EAF4F0; color: #0D4F3B; font-size: 11px; padding: 4px 10px; border-radius: 6px; font-weight: 700;">Active</span>
        </div>
        <p style="color: #6B7280; font-size: 12px; margin: 0 0 4px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Total Categories</p>
        <h2 style="color: #1F2937; font-size: 28px; font-weight: 700; margin: 0;">{{ $totalCategories }}</h2>
    </div>

    <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div style="background: #FEF3C7; color: #B45309; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px;">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <span style="background: #FEF3C7; color: #B45309; font-size: 11px; padding: 4px 10px; border-radius: 6px; font-weight: 700;">Active</span>
        </div>
        <p style="color: #6B7280; font-size: 12px; margin: 0 0 4px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Total Products</p>
        <h2 style="color: #1F2937; font-size: 28px; font-weight: 700; margin: 0;">{{ $totalProducts }}</h2>
    </div>

    <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div style="background: #DBEAFE; color: #1D4ED8; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px;">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <span style="background: #DBEAFE; color: #1D4ED8; font-size: 11px; padding: 4px 10px; border-radius: 6px; font-weight: 700;">Total</span>
        </div>
        <p style="color: #6B7280; font-size: 12px; margin: 0 0 4px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Reservations</p>
        <h2 style="color: #1F2937; font-size: 28px; font-weight: 700; margin: 0;">{{ $totalReservations }}</h2>
    </div>

    <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div style="background: #FCE7F3; color: #BE185D; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px;">
                <i class="fa-solid fa-address-book"></i>
            </div>
            <span style="background: #FCE7F3; color: #BE185D; font-size: 11px; padding: 4px 10px; border-radius: 6px; font-weight: 700;">Messages</span>
        </div>
        <p style="color: #6B7280; font-size: 12px; margin: 0 0 4px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Contacts</p>
        <h2 style="color: #1F2937; font-size: 28px; font-weight: 700; margin: 0;">{{ $totalContacts }}</h2>
    </div>

</div>

{{-- ==================== Analytics Header ==================== --}}
<div style="margin-bottom: 20px;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div style="background: linear-gradient(135deg, #0D4F3B, #1a7a5c); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 10px; color: #fff; font-size: 18px;">
            <i class="fa-solid fa-chart-line"></i>
        </div>
        <div>
            <h2 style="font-size: 20px; font-weight: 700; color: #1F2937; margin: 0;">Website Analytics</h2>
            <p style="font-size: 12px; color: #6B7280; margin: 2px 0 0;">Google Analytics Overview</p>
        </div>
    </div>
</div>

{{-- ==================== Analytics Cards ==================== --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    
    {{-- Active Now --}}
    <div style="background: #fff; padding: 22px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, #22c55e, #16a34a);"></div>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
            <div style="background: #DCFCE7; color: #16a34a; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px;">
                <i class="fa-solid fa-circle" style="font-size: 10px;"></i>
            </div>
            <span style="background: #DCFCE7; color: #16a34a; font-size: 10px; padding: 4px 8px; border-radius: 6px; font-weight: 700; text-transform: uppercase;">Live</span>
        </div>
        <p style="color: #6B7280; font-size: 12px; margin: 0 0 6px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Active Now</p>
        <p style="color: #1F2937; font-size: 30px; font-weight: 700; margin: 0; line-height: 1;">{{ $activeNow }}</p>
        <p style="color: #9CA3AF; font-size: 11px; margin: 8px 0 0;">users in last 30 minutes</p>
    </div>

    {{-- Today --}}
    <div style="background: #fff; padding: 22px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, #3b82f6, #2563eb);"></div>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
            <div style="background: #DBEAFE; color: #2563eb; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px;">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
        </div>
        <p style="color: #6B7280; font-size: 12px; margin: 0 0 6px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Today</p>
        <p style="color: #1F2937; font-size: 30px; font-weight: 700; margin: 0; line-height: 1;">{{ $todayVisitors }}</p>
        <p style="color: #9CA3AF; font-size: 11px; margin: 8px 0 0;">visitors today</p>
    </div>

    {{-- Last 7 Days --}}
    <div style="background: #fff; padding: 22px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, #a855f7, #9333ea);"></div>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
            <div style="background: #F3E8FF; color: #9333ea; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px;">
                <i class="fa-solid fa-arrow-trend-up"></i>
            </div>
        </div>
        <p style="color: #6B7280; font-size: 12px; margin: 0 0 6px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Last 7 Days</p>
        <p style="color: #1F2937; font-size: 30px; font-weight: 700; margin: 0; line-height: 1;">{{ $lastWeekVisitors }}</p>
        <p style="color: #9CA3AF; font-size: 11px; margin: 8px 0 0;">visitors this week</p>
    </div>

    {{-- Active Users (Last 28 Days) --}}
    <div style="background: #fff; padding: 22px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, #ec4899, #db2777);"></div>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
            <div style="background: #FCE7F3; color: #db2777; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px;">
                <i class="fa-solid fa-users"></i>
            </div>
            <span style="background: #FCE7F3; color: #db2777; font-size: 10px; padding: 4px 8px; border-radius: 6px; font-weight: 700; text-transform: uppercase;">Last 28 Days</span>
        </div>
        <p style="color: #6B7280; font-size: 12px; margin: 0 0 6px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Active Users</p>
        <p style="color: #1F2937; font-size: 30px; font-weight: 700; margin: 0; line-height: 1;">{{ number_format($activeUsers) }}</p>
        <p style="color: #9CA3AF; font-size: 11px; margin: 8px 0 0;">users in last 28 days</p>
    </div>


</div>

{{-- ==================== Top Pages ==================== --}}
<div style="background: #fff; padding: 24px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h3 style="font-size: 16px; font-weight: 700; color: #1F2937; margin: 0;">🔥 Top Pages</h3>
            <p style="font-size: 12px; color: #6B7280; margin: 4px 0 0;">Most visited pages in the last 7 days</p>
        </div>
        <span style="background: #EAF4F0; color: #0D4F3B; font-size: 11px; padding: 5px 12px; border-radius: 6px; font-weight: 700; text-transform: uppercase;">Last 7 Days</span>
    </div>

    @php
        $maxViews = $topPages->max('screenPageViews') ?: 1;
        
        // 🟢 បញ្ចូល URL ដែលដូចគ្នា និងលុប Localhost
        $mergedPages = [];
        foreach ($topPages as $page) {
            $path = $page['pagePath'] ?? $page['url'] ?? $page['fullPageUrl'] ?? '';
            
            $path = preg_replace('#^(https?://)?(www\.)?auracambodia\.asia#', '', $path);
            $path = strtok($path, '?');
            $path = trim($path);
            
            // 🟢 លុប Localhost (127.0.0.1)
            if (str_contains($path, '127.0.0.1') || str_contains($path, 'localhost')) {
                continue;
            }
            
            // 🟢 បញ្ចូល URL ទាំងអស់ជាមួយគ្នា
            if ($path === '' || $path === '/' || str_contains($path, 'auracambodia.asia')) {
                $path = '/';
            } elseif (str_contains($path, 'reservation')) {
                $path = '/reservation';
            } elseif (str_contains($path, 'gallery')) {
                $path = '/gallery';
            } elseif (str_contains($path, 'menu')) {
                $path = '/menu';
            } elseif (str_contains($path, 'events')) {
                $path = '/events';
            } elseif (str_contains($path, 'about')) {
                $path = '/about';
            } elseif (str_contains($path, 'contact')) {
                $path = '/contact';
            } elseif (str_contains($path, 'team')) {
                $path = '/team';
            } elseif (str_contains($path, 'venues')) {
                $path = '/venues';
            } elseif (str_contains($path, 'careers')) {
                $path = '/careers';
            } elseif (str_contains($path, 'admin')) {
                $path = '/admin/dashboard';
            } elseif (str_contains($path, 'login')) {
                $path = '/login';
            }
            
            if (isset($mergedPages[$path])) {
                $mergedPages[$path]['screenPageViews'] += $page['screenPageViews'];
            } else {
                $mergedPages[$path] = [
                    'path' => $path,
                    'screenPageViews' => $page['screenPageViews'],
                ];
            }
        }
        
        usort($mergedPages, fn($a, $b) => $b['screenPageViews'] - $a['screenPageViews']);
        $mergedPages = array_slice($mergedPages, 0, 5);
    @endphp

    <div style="display: flex; flex-direction: column; gap: 14px;">
        @forelse($mergedPages as $index => $page)
            @php
                $path = $page['path'];
                
                $name = match(true) {
                    $path === '/' => 'Home',
                    str_contains($path, 'gallery') => 'Gallery',
                    str_contains($path, 'menu') => 'Menu',
                    str_contains($path, 'events') => 'Events',
                    str_contains($path, 'reservation') => 'Reservation',
                    str_contains($path, 'about') => 'About',
                    str_contains($path, 'contact') => 'Contact',
                    str_contains($path, 'team') => 'Team',
                    str_contains($path, 'venues') => 'Venues',
                    str_contains($path, 'careers') => 'Careers',
                    str_contains($path, 'admin') => 'Admin',
                    str_contains($path, 'login') => 'Login',
                    default => trim($path, '/') ?: 'Home',
                };

                $icon = match(true) {
                    $path === '/' => '🏠',
                    str_contains($path, 'gallery') => '🖼️',
                    str_contains($path, 'menu') => '🍽️',
                    str_contains($path, 'events') => '🎉',
                    str_contains($path, 'reservation') => '📅',
                    str_contains($path, 'about') => 'ℹ️',
                    str_contains($path, 'contact') => '📞',
                    str_contains($path, 'team') => '👥',
                    str_contains($path, 'venues') => '🏛️',
                    str_contains($path, 'careers') => '💼',
                    str_contains($path, 'admin') => '⚙️',
                    str_contains($path, 'login') => '🔐',
                    default => '📄',
                };

                $views = $page['screenPageViews'];
                $percentage = $maxViews > 0 ? round(($views / $maxViews) * 100) : 0;

                $rankColors = [
                    0 => ['bg' => '#FEF3C7', 'color' => '#B45309'],
                    1 => ['bg' => '#E5E7EB', 'color' => '#4B5563'],
                    2 => ['bg' => '#FED7AA', 'color' => '#C2410C'],
                ];
                $rank = $rankColors[$index] ?? ['bg' => '#F3F4F6', 'color' => '#6B7280'];
            @endphp

            <div style="display: flex; align-items: center; gap: 14px; padding: 14px; background: #F9FAFB; border-radius: 10px; transition: all 0.2s;" 
                 onmouseover="this.style.background='#F3F4F6'; this.style.transform='translateX(4px)';" 
                 onmouseout="this.style.background='#F9FAFB'; this.style.transform='translateX(0)';">
                
                <div style="background: {{ $rank['bg'] }}; color: {{ $rank['color'] }}; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                    {{ $index + 1 }}
                </div>

                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                        <span style="font-size: 16px;">{{ $icon }}</span>
                        <span style="font-weight: 600; color: #1F2937; font-size: 14px;">{{ $name }}</span>
                    </div>
                    
                    <div style="background: #E5E7EB; height: 6px; border-radius: 3px; overflow: hidden;">
                        <div style="background: linear-gradient(90deg, #0D4F3B, #22c55e); height: 100%; width: {{ $percentage }}%; border-radius: 3px;"></div>
                    </div>
                </div>

                <div style="text-align: right; flex-shrink: 0;">
                    <div style="font-weight: 700; color: #0D4F3B; font-size: 18px;">{{ number_format($views) }}</div>
                    <div style="font-size: 11px; color: #6B7280; font-weight: 500;">views</div>
                </div>

            </div>
        @empty
            <div style="text-align: center; padding: 40px; color: #9CA3AF;">
                <i class="fa-solid fa-chart-simple" style="font-size: 32px; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                <p style="margin: 0; font-size: 14px;">No page data available</p>
            </div>
        @endforelse
    </div>

</div>

@endsection