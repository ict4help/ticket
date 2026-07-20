<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;
use App\Helpers\AppVersionHelper;
use App\Helpers\LicenseHelper;
use ZipArchive;
use App\Models\Setting;
use App\Models\Timezone;
use App\Models\User;
use DB;
use Auth;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ids = Setting::max('id');
        
        return redirect()->route('setting.edit', [$ids]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $setting = Setting::findOrFail($id);
        $timezones = Timezone::orderBy('zone', 'asc')->get();

        return view('setting.edit', compact('setting', 'timezones'));
    }

    public function update(Request $request, Setting $setting)
    {
        //
        $data = $request::only(['appname', 'appstatus', 'license', 'licenseserverpath', 'appemail', 'timezone', 'cronjobstatus', 'logoheight', 'logowidth', 'appversion', 'updated_by' => Auth::user()->id]);

        foreach ($data as $key => $value) {
            if ($setting->$key != $value) {
                $setting->$key = $value;
            }
        }

        $setting->save();

        return redirect()->back()->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function toggleMaintenance(Request $request)
    {
        $setting = Setting::first();

        // Toggle maintenance mode
        $setting->appstatus = $setting->appstatus === 'Active' ? 'Inactive' : 'Active';
        $setting->save();

        return back()->with('success', 'Maintenance mode updated successfully!');
    }

    public function licenseCheck()
    {
        $result = LicenseHelper::checkLicense();

        $today = \Carbon\Carbon::today();
        $endDate = isset($result['end_date']) ? \Carbon\Carbon::parse($result['end_date']) : null;

        if ($endDate) {
            $isExpired = $endDate->lt($today); // expired if endDate is before today
            $diffInDays = $today->diffInDays($endDate);
            $isExpiringSoon = !$isExpired && $endDate->gt($today) && $diffInDays <= 7;
        } else {
            // Handle missing end_date case here
            $isExpired = false;
            $isExpiringSoon = false;
        }

        if (!$result['valid']) {
            \Log::debug('License is Invalid');
            
            return response()->json([
                'status' => 'Inactive',
                'message' => __('messages.license_invalid', [
                    'status' => $result['status'] ?? 'Unknown',
                    // 'message' => $result['message'] ?? 'License is not valid or expired.'
                    'message' => $result['message'] ?? __('messages.license_invalid_default'),
                    'expired' => null,
                    'expiring_soon' => null,
                ]),
            ], 404);
        }

        return response()->json([
            'status' => 'Active',
            'license_key' => $result['license_key'] ?? null,
            'message' => __('messages.license_active', ['license' => $result['license_key']]),
            'end_date' => $result['end_date'] ?? null,
            'expired' => $isExpired,
            'expiring_soon' => $isExpiringSoon,
        ]);
    }

    public function importUpdate(Request $request)
    {
        $license = LicenseHelper::checkLicense();
        if (!$license['valid']) {
            return back()->withErrors(['license' => '❌ License is not valid or inactive.']);
        }

        Request::validate([
            'update_file' => 'required|file|mimes:zip|max:51200',
        ]);

        $zipFile = Request::file('update_file');
        $zipPath = storage_path('app/updates/update.zip');
        $extractPath = storage_path('app/updates/temp');
        $backupPath = storage_path('app/updates/backup_' . date('Ymd_His') . '.zip');

        try {
            $currentVersion = AppVersionHelper::getAppVersion();

            // Move uploaded zip to the storage path
            // $zipFile->move(storage_path('app/updates'), 'update.zip');
            $zipFile->move(dirname($zipPath), basename($zipPath));
            $this->logUpdate("Update ZIP created $zipFile");

            // BACKUP existing files that will be overwritten
            $this->backupApp($backupPath, $zipPath);
            $this->logUpdate("Backup created at $backupPath");

            $zip = new ZipArchive;
            if ($zip->open($zipPath) === TRUE) {

                // Read version from version.txt
                $versionInZip = $zip->getFromName('version.txt');
                if (!$versionInZip) {
                    throw new \Exception('version.txt missing from update package.');
                }
                $versionInZip = trim($versionInZip);

                // Validate version format
                if (!$this->validateVersionFormat($versionInZip)) {
                    throw new \Exception("Invalid version format ($versionInZip). Expected format: x.y.z");
                }

                if (version_compare($versionInZip, $currentVersion, '<=')) {
                    throw new \Exception("Update version ($versionInZip) is not newer than current version ($currentVersion).");
                }

                $zip->extractTo($extractPath);
                $zip->close();

                // Delete files listed in deleted_files.json
                $deletedFilesListPath = $extractPath . '/deleted_files.json';

                if (file_exists($deletedFilesListPath)) {
                    $filesToDelete = json_decode(file_get_contents($deletedFilesListPath), true);

                    if (is_array($filesToDelete)) {
                        foreach ($filesToDelete as $file) {
                            $fullPath = base_path($file);
                            if (file_exists($fullPath)) {
                                \Illuminate\Support\Facades\File::delete($fullPath);
                                $this->logUpdate("Deleted old file: $file");
                            }
                        }
                    }
                }
            } else {
                throw new \Exception('Failed to open the update ZIP file.');
            }

            \Illuminate\Support\Facades\File::copyDirectory($extractPath, base_path());

            // We push the migration in case are new tables in the update package
            Artisan::call('migrate', ['--force' => true]);

            // Composer dump-autoload
            exec('composer dump-autoload');

            // Cleanup extracted files & update zip
            \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
            \Illuminate\Support\Facades\File::delete($zipPath);

            // Save new version in DB
            $maxId = DB::table('settings')->max('id');
            DB::table('settings')->where('id', $maxId)->update(
                ['appversion' => $versionInZip]
            );

            $this->logUpdate("Update to version $versionInZip applied successfully.");

            return back()->with('success', '✅ Update applied successfully.');

        } catch (\Exception $e) {
            $this->logUpdate("Update failed: " . $e->getMessage());

            // Attempt rollback if backup exists
            if (file_exists($backupPath)) {
                try {
                    $this->rollbackApp($backupPath, $currentVersion);
                    $this->logUpdate("Rollback successful after failure.");
                } catch (\Exception $rollbackEx) {
                    $this->logUpdate("Rollback failed: " . $rollbackEx->getMessage());
                    return back()->withErrors([
                        'update_file' => '❌ Update failed AND rollback failed. Manual intervention required.',
                    ]);
                }
            }

            return back()->withErrors(['update_file' => '❌ Update failed: ' . $e->getMessage()]);
        }
    }

    protected function backupApp(string $backupPath, string $updateZipPath)
    {
        $updateZip = new ZipArchive();

        if ($updateZip->open($updateZipPath) !== true) {
            throw new \Exception('Cannot open update ZIP.');
        }

        // Step 1: Collect all file paths from the update ZIP
        $filesToBackup = [];
        for ($i = 0; $i < $updateZip->numFiles; $i++) {
            $zipEntry = $updateZip->getNameIndex($i);

            // Skip directories
            if (substr($zipEntry, -1) === '/') continue;

            $filesToBackup[] = $zipEntry;
        }

        $updateZip->close();

        // Step 2: Create backup ZIP
        $zip = new ZipArchive();
        if ($zip->open($backupPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception('Cannot create backup ZIP.');
        }

        foreach ($filesToBackup as $relativePath) {
            $fullPath = base_path($relativePath);

            if (file_exists($fullPath)) {
                $zip->addFile($fullPath, $relativePath);
            }
        }

        $zip->close();
    }

    protected function rollbackApp(string $backupPath, string $versionToRestore)
    {
        $zip = new ZipArchive();
        if ($zip->open($backupPath) === TRUE) {
            $zip->extractTo(base_path());
            $zip->close();

            // Restore previous version in DB
            $maxId = DB::table('settings')->max('id');
            DB::table('settings')->where('id', $maxId)->update(
                ['appversion' => $versionToRestore]
            );

        } else {
            throw new \Exception('Cannot open backup ZIP for rollback.');
        }
    }

    protected function validateVersionFormat(string $version): bool
    {
        return preg_match('/^\d+\.\d+\.\d+$/', $version) === 1;
    }

    protected function logUpdate(string $message)
    {
        $logFile = storage_path('logs/update.log');
        $date = now()->toDateTimeString();
        file_put_contents($logFile, "[$date] $message" . PHP_EOL, FILE_APPEND);
    }

    public function showUpdateLogs()
    {
        $logFile = storage_path('logs/update.log');

        if (!file_exists($logFile)) {
            $logs = ['No update logs found.'];
        } else {
            // Read last 100 lines for performance
            $logs = array_reverse(array_filter(array_slice(file($logFile), -100)));
        }

        return view('settings.update-logs', compact('logs'));
    }

    public function runCleanup(Request $request)
    {
        Artisan::call('run:updatecleanup');
        Artisan::call('run:artisancommands');

        return back()->with('success', '✅ Cleanup completed successfully.');
    }

    public function downloadZip()
    {
        $version = \App\Helpers\AppVersionHelper::getRemoteVersion();
        // dd($version);

        if (!$version) {
            abort(500, 'Could not determine remote version.');
        }

        $licenseServerPath = Setting::orderBy('id', 'desc')->value('licenseserverpath', '/');
        $licenseKey = Setting::orderBy('id', 'desc')->value('license');
        // dd($licenseServerPath);

        // This should point to the ZIP file
        $zipUrl = $licenseServerPath . "/download/attendance/update_attendance_{$version['latest_version']}.zip";
        // dd($zipUrl);

        // Send POST request with license key and app version
        $certFile  = storage_path('certs/cert.pem');
        $chainFile = storage_path('certs/chain.pem');
        $fullchain = tempnam(sys_get_temp_dir(), 'ssl_fullchain_');
        file_put_contents($fullchain, file_get_contents($certFile));
        file_put_contents($fullchain, file_get_contents($chainFile), FILE_APPEND);

        try {
            // $response = Http::timeout(15)->get($zipUrl);
            /*$response = Http::withOptions([
                'verify' => $fullchain,
                'timeout' => 15, // use 0 for unlimited
            ])->get($zipUrl);*/
            $response = Http::withOptions([
                'verify' => $fullchain,
                'timeout' => 15,
            ])->withHeaders([
                'X-License-Key' => $licenseKey,
            ])->get($zipUrl);

            if (!$response->successful()) {
                abort(404, 'Update ZIP not found.');
            }

            $filename = "update_attendance_{$version['latest_version']}.zip";
            // dd(substr($response->body(), 0, 200));

            return response($response->body(), 200)
                ->header('Content-Type', 'application/zip')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
            abort(404, 'Failed to fetch update file.');
        }
    }
}
