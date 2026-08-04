<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;
use App\Helpers\AppVersionHelper;
use App\Helpers\LicenseHelper;
use App\Services\ImapService;
use App\Services\SmtpService;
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
        abort_unless(auth()->user()->isAdmin(), 403);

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
    public function edit(ImapService $imapService, string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin(), 403);

        $setting = Setting::findOrFail($id);
        $timezones = Timezone::orderBy('zone', 'asc')->get();

        $updateLogFile = storage_path('logs/update.log');        

        if (!file_exists($updateLogFile)) {
            $updatelogs = ['N/A'];
        } else {
            // Read last 100 lines for performance
            $updatelogs = array_reverse(array_filter(array_slice(file($updateLogFile), -100)));
        }

        $appLogFile = storage_path('logs/laravel.log');

        if (!file_exists($appLogFile)) {
            $appLogs = ['N/A'];
        } else {
            // Read first 100 lines, same order as file
            $appLogs = array_slice(
                file($appLogFile, FILE_IGNORE_NEW_LINES),
                0,
                100
            );
        }
        
        return view('setting.edit', compact('setting', 'timezones', 'updatelogs', 'appLogs'));
    }

    public function update(Request $request, Setting $setting)
    {
        //
        abort_unless(auth()->user()->isAdmin(), 403);

        // dd($request->all());
        $data = $request->only(['appname', 'appstatus', 'license', 'licenseserverpath', 'logoheight', 'logowidth', 'appemail', 'timezone', 'website', 'appversion', 'email_fetch_limit', 'email_fetch_folder', 'email_processed_folder', 'email_mark_seen', 'email_move_processed', 'mfastatus', 'cronjobstatus', 'useraction_status']);

        $data['updated_by'] = Auth::id();

        foreach ($data as $key => $value) {
            if ($setting->$key != $value) {
                $setting->$key = $value;
            }
        }        

        $setting->save();
        
        /*$request->validate([
            'imap_host' => 'required',
            'imap_port' => 'required',
            'imap_encryption' => 'required',
            'imap_validate_cert' => 'required',
            'imap_username' => 'required',
            'imap_password' => 'nullable',
            'imap_protocol' => 'required',

            'smtp_driver' => 'required',
            'smtp_host' => 'required',
            'smtp_port' => 'required',
            'smtp_username' => 'required',
            'smtp_password' => 'required',
            'smtp_encryption' => 'required',
            'smtp_from_address' => 'required',            
            'smtp_from_name' => 'nullable',

        ]);*/

        // Update the .env file
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        /*TIMEZONE*/
        if ($request->filled('timezone')) {
            $envContent = preg_replace('/^APP_TIMEZONE=.*/m', 'APP_TIMEZONE=' . $request->timezone, $envContent);
        }

        /*IMAP*/
        // IMAP Host
        if ($request->filled('imap_host')) {
            $envContent = preg_replace('/^IMAP_HOST=.*/m', 'IMAP_HOST=' . $request->imap_host, $envContent);
        }
        $envContent = preg_replace('/IMAP_PORT=.*/', 'IMAP_PORT=' . $request->imap_port, $envContent);
        $envContent = preg_replace('/IMAP_ENCRYPTION=.*/', 'IMAP_ENCRYPTION=' . $request->imap_encryption, $envContent);
        $envContent = preg_replace('/IMAP_VALIDATE_CERT=.*/', 'IMAP_VALIDATE_CERT=' . $request->imap_validate_cert, $envContent);
        // $envContent = preg_replace('/IMAP_USERNAME=.*/', 'IMAP_USERNAME=' . $request->imap_username, $envContent);
        // IMAP Username
        if ($request->filled('imap_username')) {
            $envContent = preg_replace('/^IMAP_USERNAME=.*/m', 'IMAP_USERNAME=' . $request->imap_username, $envContent);
        }
        // IMAP Password
        if ($request->filled('imap_password')) {
            $envContent = preg_replace('/^IMAP_PASSWORD=.*/m', 'IMAP_PASSWORD=' . $request->imap_password, $envContent);
        }
        $envContent = preg_replace('/IMAP_PROTOCOL=.*/', 'IMAP_PROTOCOL=' . $request->imap_protocol, $envContent);

        /*SMTP*/
        $envContent = preg_replace('/MAIL_MAILER=.*/', 'MAIL_MAILER=' . $request->smtp_driver, $envContent);
        // SMTP Host
        if ($request->filled('smtp_host')) {
            $envContent = preg_replace('/^MAIL_HOST=.*/m', 'MAIL_HOST=' . $request->smtp_host, $envContent);
        }
        $envContent = preg_replace('/MAIL_PORT=.*/', 'MAIL_PORT=' . $request->smtp_port, $envContent);
        // SMTP Username
        if ($request->filled('smtp_username')) {
            $envContent = preg_replace('/^MAIL_USERNAME=.*/m', 'MAIL_USERNAME=' . $request->smtp_username, $envContent);
        }
        // SMTP Password
        if ($request->filled('smtp_password')) {
            $envContent = preg_replace('/^MAIL_PASSWORD=.*/m', 'MAIL_PASSWORD=' . $request->smtp_password, $envContent);
        }
        $envContent = preg_replace('/MAIL_ENCRYPTION=.*/', 'MAIL_ENCRYPTION=' . $request->smtp_encryption, $envContent);
        $envContent = preg_replace('/MAIL_FROM_ADDRESS=.*/', 'MAIL_FROM_ADDRESS=' . $request->smtp_from_address, $envContent);

        File::put($envPath, $envContent);

        // Also update runtime config immediately
        config([
            'app.timezone' => $request->filled('timezone') ? $request->timezone : config('app.timezone'),
            // 'imap.accounts.default.host' => $request->db_connection,
            'imap.accounts.default.username' => $request->filled('imap_host') ? $request->imap_host : config('imap.accounts.default.imap_host'),
            'imap.accounts.default.port' => $request->imap_port,
            'imap.accounts.default.encryption' => $request->imap_encryption,
            'imap.accounts.default.validate_cert' => $request->imap_validate_cert,
            'imap.accounts.default.username' => $request->filled('imap_username') ? $request->imap_username : config('imap.accounts.default.username'),
            'imap.accounts.default.password' => $request->filled('imap_password') ? $request->imap_password : config('imap.accounts.default.password'),
            'imap.accounts.default.protocol' => $request->imap_protocol,

            'mail.mailers.smtp.transport' => $request->smtp_driver,
            'mail.mailers.smtp.host' => $request->filled('smtp_host') ? $request->smtp_host : config('imap.accounts.default.smtp_host'),
            'mail.mailers.smtp.port' => $request->smtp_port,
            'mail.mailers.smtp.username' => $request->smtp_username,
            'mail.mailers.smtp.password' => $request->filled('smtp_password') ? $request->smtp_password : config('mail.mailers.smtp.password'),
            'mail.mailers.smtp.encryption' => $request->smtp_encryption,
            'imap.from.address' => $request->smtp_from_address,
        ]);

        Artisan::call('config:clear');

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
        abort_unless(auth()->user()->isAdmin(), 403);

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
                'message' => __('❌ License is <strong>Invalid</strong>', [
                    'status' => $result['status'] ?? 'Unknown',
                    // 'message' => $result['message'] ?? 'License is not valid or expired.'
                    'message' => $result['message'] ?? __('❌ License is <strong>Invalid</strong>'),
                    'expired' => null,
                    'expiring_soon' => null,
                ]),
            ], 404);
        }

        return response()->json([
            'status' => 'Active',
            'license_key' => $result['license_key'] ?? null,
            'message' => __('✅ License is <strong>Active</strong>', ['license' => $result['license_key']]),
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

        $request->validate([
            'update_file' => 'required|file|mimes:zip|max:51200',
        ]);

        $zipFile = $request->file('update_file');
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

            // Composer dump-autoload
            exec('composer dump-autoload');

            // Cleanup extracted files & update zip
            \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
            \Illuminate\Support\Facades\File::delete($zipPath);

            // Save new version in DB
            Setting::first()?->update([
                'appversion' => $versionInZip,
            ]);

            // Update the .env file
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            $envContent = preg_replace('/APP_VERSION=.*/', 'APP_VERSION=' . $versionInZip, $envContent);
            File::put($envPath, $envContent);

            Artisan::call('config:clear');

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
            $maxId = Setting::max('id');
            Setting::where('id', $maxId)->update(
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

        return view('setting.update-logs', compact('logs'));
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
        $zipUrl = $licenseServerPath . "/download/tms/update_tms_{$version['latest_version']}.zip";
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

            $filename = "update_tms_{$version['latest_version']}.zip";
            // dd(substr($response->body(), 0, 200));

            return response($response->body(), 200)
                ->header('Content-Type', 'application/zip')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
            abort(404, 'Failed to fetch update file.');
        }
    }

    public function runUpdateCleanup(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        Artisan::call('run:updatecleanup');

        return back()->with('success', '✅ Cleanup completed successfully.');
    }

    public function runLaravelLogs(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        Artisan::call('run:laravellogscleanup');

        return back()->with('success', '✅ Cleanup completed successfully.');
    }

    public function runArtisanCommands(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        Artisan::call('run:artisancommands');

        return back()->with('success', '✅ Cleanup completed successfully.');
    }

    public function runAllCleanupCommands(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        
        Artisan::call('run:updatecleanup');
        Artisan::call('run:laravellogscleanup');
        Artisan::call('run:artisancommands');

        return back()->with('success', '✅ Cleanup completed successfully.');
    }

    public function testImapConnection(ImapService $imapService)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return response()->json(
            $imapService->testConnection()
        );
    }

    public function testSmtpConnection(SmtpService $smtpService)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return response()->json(
            $smtpService->testConnection()
        );
    }
}
