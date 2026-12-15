@extends('layouts.admin')

@section('header', 'Dashboard Overview')

@section('content')
<div class="dashboard-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px;">
    
    <!-- Total Categories Card -->
    <div class="stat-card" style="background: #ffffff; padding: 20px; border-radius: 10px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div class="stat-card-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div class="stat-icon" style="background: #EAF4F0; color: #0D4F3B; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <span class="stat-badge" style="background: #EAF4F0; color: #0D4F3B; font-size: 11px; padding: 3px 8px; border-radius: 4px; font-weight: 600;">Active</span>
        </div>
        <p class="stat-label" style="color: #6B7280; font-size: 13px; margin: 0 0 5px 0; text-transform: uppercase; font-weight: 700;">Total Categories</p>
        <h2 class="stat-value" style="color: #1F2937; font-size: 24px; font-weight: 700; margin: 0;">{{ $totalCategories }}</h2>
    </div>

    <!-- Total Products Card -->
    <div class="stat-card" style="background: #ffffff; padding: 20px; border-radius: 10px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div class="stat-card-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div class="stat-icon" style="background: #EAF4F0; color: #0D4F3B; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <span class="stat-badge" style="background: #EAF4F0; color: #0D4F3B; font-size: 11px; padding: 3px 8px; border-radius: 4px; font-weight: 600;">Active</span>
        </div>
        <p class="stat-label" style="color: #6B7280; font-size: 13px; margin: 0 0 5px 0; text-transform: uppercase; font-weight: 700;">Total Products</p>
        <h2 class="stat-value" style="color: #1F2937; font-size: 24px; font-weight: 700; margin: 0;">{{ $totalProducts }}</h2>
    </div>

    <!-- Total Reservations Card -->
    <div class="stat-card" style="background: #ffffff; padding: 20px; border-radius: 10px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div class="stat-card-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div class="stat-icon" style="background: #EAF4F0; color: #0D4F3B; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <span class="stat-badge" style="background: #EAF4F0; color: #0D4F3B; font-size: 11px; padding: 3px 8px; border-radius: 4px; font-weight: 600;">Total</span>
        </div>
        <p class="stat-label" style="color: #6B7280; font-size: 13px; margin: 0 0 5px 0; text-transform: uppercase; font-weight: 700;">Reservations</p>
        <h2 class="stat-value" style="color: #1F2937; font-size: 24px; font-weight: 700; margin: 0;">{{ $totalReservations }}</h2>
    </div>

    <!-- Total Users Card -->
    <div class="stat-card" style="background: #ffffff; padding: 20px; border-radius: 10px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div class="stat-card-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div class="stat-icon" style="background: #EAF4F0; color: #0D4F3B; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                <i class="fa-solid fa-users"></i>
            </div>
            <span class="stat-badge" style="background: #EAF4F0; color: #0D4F3B; font-size: 11px; padding: 3px 8px; border-radius: 4px; font-weight: 600;">System</span>
        </div>
        <p class="stat-label" style="color: #6B7280; font-size: 13px; margin: 0 0 5px 0; text-transform: uppercase; font-weight: 700;">Users</p>
        <h2 class="stat-value" style="color: #1F2937; font-size: 24px; font-weight: 700; margin: 0;">{{ $totalUsers }}</h2>
    </div>

</div>
@endsection