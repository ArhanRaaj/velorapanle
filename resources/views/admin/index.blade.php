@extends('layouts.admin')

@section('title')
    Administrative Overview
@endsection

@section('content-header')
    <h1>Administrative Overview<small>A quick glance at your system health.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Overview</li>
    </ol>
@endsection

@section('content')
@php
    $totalUsers = DB::table('users')->count();
    $totalServers = DB::table('servers')->count();
    $totalNodes = DB::table('nodes')->count();
    $totalAllocations = DB::table('allocations')->count();
    $suspendedServers = DB::table('servers')->where('status', 'suspended')->count();
    $activeServers = $totalServers - $suspendedServers;
@endphp

<!-- Stat Boxes Grid -->
<div class="row">
    <div class="col-lg-3 col-xs-6">
        <div class="info-box">
            <span class="info-box-icon"><i class="fa fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Users</span>
                <span class="info-box-number">{{ $totalUsers }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-xs-6">
        <div class="info-box">
            <span class="info-box-icon"><i class="fa fa-server"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Servers</span>
                <span class="info-box-number">{{ $totalServers }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-xs-6">
        <div class="info-box">
            <span class="info-box-icon"><i class="fa fa-sitemap"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Nodes</span>
                <span class="info-box-number">{{ $totalNodes }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-xs-6">
        <div class="info-box">
            <span class="info-box-icon"><i class="fa fa-globe"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Allocations</span>
                <span class="info-box-number">{{ $totalAllocations }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- System Update Banner -->
    <div class="col-md-8">
        <div class="box @if($version->isLatestPanel()) box-success @else box-danger @endif">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> System Updates & Version</h3>
            </div>
            <div class="box-body" style="padding: 25px;">
                @if ($version->isLatestPanel())
                    <div style="display: flex; align-items: center;">
                        <div style="font-size: 32px; color: #10b981; margin-right: 20px;"><i class="fa fa-check-circle"></i></div>
                        <div>
                            <p style="font-size: 16px; font-weight: 600; color: #fff; margin: 0;">Panel is Up to Date</p>
                            <p class="text-muted" style="margin: 4px 0 0 0;">You are running version <code>v{{ config('app.version') }}</code>. No updates are currently available.</p>
                        </div>
                    </div>
                @else
                    <div style="display: flex; align-items: center;">
                        <div style="font-size: 32px; color: #ef4444; margin-right: 20px;"><i class="fa fa-exclamation-triangle"></i></div>
                        <div>
                            <p style="font-size: 16px; font-weight: 600; color: #fff; margin: 0;">Update Available!</p>
                            <p class="text-muted" style="margin: 4px 0 0 0;">The latest version is <a href="https://github.com/Pterodactyl/Panel/releases/v{{ $version->getPanel() }}" target="_blank"><code>v{{ $version->getPanel() }}</code></a>. You are running <code>v{{ config('app.version') }}</code>.</p>
                            <a href="https://pterodactyl.io/panel/1.0/updating.html" target="_blank" class="btn btn-xs btn-danger" style="margin-top: 10px;">Update Guide</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- System Health and Status -->
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-heartbeat"></i> Server Status Matrix</h3>
            </div>
            <div class="box-body">
                <div class="row text-center">
                    <div class="col-xs-6" style="border-right: 1px solid var(--velora-border);">
                        <span class="text-muted" style="font-size: 12px; text-transform: uppercase; font-weight: 600;">Active Servers</span>
                        <h2 style="font-weight: 700; color: #10b981; margin-top: 5px;">{{ $activeServers }}</h2>
                    </div>
                    <div class="col-xs-6">
                        <span class="text-muted" style="font-size: 12px; text-transform: uppercase; font-weight: 600;">Suspended Servers</span>
                        <h2 style="font-weight: 700; color: #ef4444; margin-top: 5px;">{{ $suspendedServers }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Links -->
    <div class="col-md-4">
        <div class="box box-solid">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-link"></i> Quick Actions & Links</h3>
            </div>
            <div class="box-body">
                <a href="{{ $version->getDiscord() }}" target="_blank" class="btn btn-default btn-block" style="text-align: left; margin-bottom: 12px; padding: 12px;">
                    <i class="fa fa-support text-warning" style="margin-right: 10px;"></i> Get Help <small>(via Discord)</small>
                </a>
                <a href="https://pterodactyl.io" target="_blank" class="btn btn-default btn-block" style="text-align: left; margin-bottom: 12px; padding: 12px;">
                    <i class="fa fa-book text-primary" style="margin-right: 10px;"></i> Read Documentation
                </a>
                <a href="https://github.com/pterodactyl/panel" target="_blank" class="btn btn-default btn-block" style="text-align: left; margin-bottom: 12px; padding: 12px;">
                    <i class="fa fa-github text-primary" style="margin-right: 10px;"></i> GitHub Codebase
                </a>
                <a href="{{ $version->getDonations() }}" target="_blank" class="btn btn-default btn-block" style="text-align: left; padding: 12px;">
                    <i class="fa fa-money text-success" style="margin-right: 10px;"></i> Support the Project
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
