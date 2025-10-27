<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- 인증 페이지 -->
    <url>
        <loc>' . url('/login') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- 대시보드 -->
    <url>
        <loc>' . url('/') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    
    <url>
        <loc>' . url('/dashboard') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    
    <!-- 사용자 관리 -->
    <url>
        <loc>' . url('/user-management') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc>' . url('/team-management') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- 시설 관리 -->
    <url>
        <loc>' . url('/building-management') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc>' . url('/room-management') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc>' . url('/rack-management') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- 케이지 관리 -->
    <url>
        <loc>' . url('/cage-distribution-dashboard') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc>' . url('/cage-distribution') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc>' . url('/user-cage-management') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    
    <url>
        <loc>' . url('/cage-allocation') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- 동물 관리 -->
    <url>
        <loc>' . url('/animal-introduction-wizard') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <url>
        <loc>' . url('/animal-intake') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- IACUC 관리 -->
    <url>
        <loc>' . url('/iacuc-management') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc>' . url('/approval-number-management') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- 메시지 시스템 -->
    <url>
        <loc>' . url('/messages') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.7</priority>
    </url>
    
    <url>
        <loc>' . url('/messages/cart') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.6</priority>
    </url>
    
    <!-- 대시보드 (역할별) -->
    <url>
        <loc>' . url('/general-user-dashboard') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics-manager-dashboard') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    
    <!-- 통계 및 보고서 -->
    <url>
        <loc>' . url('/statistics-reports') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    
    <!-- 윤리 관리 감사 -->
    <url>
        <loc>' . url('/ethics') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/system-logs') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/message-logs') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/user-activity') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/users') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/buildings') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/rooms') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/racks') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/cages') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/animals') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/iacuc') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/messages') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    
    <url>
        <loc>' . url('/ethics/audit/work-logs') . '</loc>
        <lastmod>' . now()->format('Y-m-d') . '</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
</urlset>';

        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml');
    }
}
