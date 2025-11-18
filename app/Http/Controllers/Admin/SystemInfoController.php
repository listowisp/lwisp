<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class SystemInfoController extends Controller
{
    public function index()
    {
        $appName        = config('app.name');
        $appEnv         = app()->environment();
        $appUrl         = config('app.url');
        $appDebug       = config('app.debug');

        $appVersion     = null;
        $versionPath    = base_path('VERSION');
        if (file_exists($versionPath)) {
            $appVersion = trim(file_get_contents($versionPath));
        }

        $laravelVersion = app()->version();
        $phpVersion     = PHP_VERSION;

        $dbConfig = config('database.connections.mysql');
        $dbName   = $dbConfig['database'] ?? null;
        $dbUser   = $dbConfig['username'] ?? null;
        $dbHost   = $dbConfig['host'] ?? null;

        $dbVersion = null;
        try {
            $row = DB::selectOne('select version() as version');
            if ($row && isset($row->version)) {
                $dbVersion = $row->version;
            }
        } catch (\Throwable $e) {
            $dbVersion = 'Unavailable: ' . $e->getMessage();
        }

        $sessionDriver = config('session.driver');
        $cacheStore    = config('cache.default') ?? config('cache.store');
        $queueDriver   = config('queue.default') ?? config('queue.connection');

        $phpSapi   = php_sapi_name();
        $serverOs  = PHP_OS_FAMILY . ' (' . PHP_OS . ')';
        $timezone  = config('app.timezone');
        $memoryLimit = ini_get('memory_limit');
        $uploadMax   = ini_get('upload_max_filesize');

        $gitBranch = null;
        $gitCommit = null;
        try {
            $gitBranch = trim(shell_exec('cd ' . base_path() . ' && git rev-parse --abbrev-ref HEAD 2>/dev/null')) ?: null;
            $gitCommit = trim(shell_exec('cd ' . base_path() . ' && git rev-parse --short HEAD 2>/dev/null')) ?: null;
        } catch (\Throwable $e) {
            // ignore
        }

        return view('admin.system-info', compact(
            'appName',
            'appEnv',
            'appUrl',
            'appDebug',
            'appVersion',
            'laravelVersion',
            'phpVersion',
            'dbName',
            'dbUser',
            'dbHost',
            'dbVersion',
            'sessionDriver',
            'cacheStore',
            'queueDriver',
            'phpSapi',
            'serverOs',
            'timezone',
            'memoryLimit',
            'uploadMax',
            'gitBranch',
            'gitCommit'
        ));
    }
}

