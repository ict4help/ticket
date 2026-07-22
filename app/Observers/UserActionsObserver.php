<?php

namespace App\Observers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\TicketService;
use App\Models\Setting;
use App\Models\UserAction;

class UserActionsObserver
{
    /**
     * Fields that should never be audited.
     */
    protected array $ignored = [
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
        'remember_token',
    ];

    public function created($model): void
    {
        $this->log($model, 'created');
    }

    public function updated($model): void
    {
        $this->log($model, 'updated');
    }

    public function deleted($model): void
    {
        $this->log($model, 'deleted');
    }

    protected function log($model, string $action): void
    {
        if (!Auth::check()) {
            return;
        }

        $setting = Setting::first();

        if (!$setting || $setting->useraction_status === 'Disabled') {
            return;
        }

        $changes = [];

        if ($action === 'created') {

            foreach ($model->getAttributes() as $field => $value) {

                if (in_array($field, $this->ignored)) {
                    continue;
                }

                if ($field === 'password') {
                    $value = '[hidden]';
                }

                $changes[] = [
                    'field' => $field,
                    'old'   => null,
                    'new'   => $this->formatValue($value),
                ];
            }

        } elseif ($action === 'updated') {

            foreach ($model->getChanges() as $field => $newValue) {

                if (in_array($field, $this->ignored)) {
                    continue;
                }

                if ($field === 'password') {
                    $changes[] = [
                        'field' => 'password',
                        'old'   => '[hidden]',
                        'new'   => '[changed]',
                    ];

                    continue;
                }

                $changes[] = [
                    'field' => $field,
                    'old'   => $this->formatValue($model->getOriginal($field)),
                    'new'   => $this->formatValue($newValue),
                ];
            }
        }

        if (empty($changes)) {
            $changes = null;
        }

        // Create audit record
        $userAction = UserAction::create([
            'user_id'       => Auth::id(),
            'action'        => $action,
            'app_table'     => $model->getTable(),
            'app_record_id' => $model->getKey(),
            'ip'            => Request::ip(),
            'changes'       => null,
        ]);

        // Save changes to file
        if ($changes) {
            $folder = now()->format('Y/m/d') . '/useraction' ;
            $filename = 'UA' . $userAction->id . '.json';
            $path = "{$folder}/{$filename}";

            Storage::disk('private')->makeDirectory($folder);

            Storage::disk('private')->put($path, json_encode($changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            UserAction::withoutEvents(function () use ($userAction, $path) {
                $userAction->update([
                    'changes' => $path,
                ]);
            });
        }
    }

    protected function formatValue($value)
    {
        if (is_null($value)) {
            return null;
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_array($value)) {
            return json_encode($value);
        }

        return (string) $value;
    }
}