<?php

namespace App\Http\Controllers;

use App\Models\UploadMobileApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UploadMobileAppController extends Controller
{
    public function index()
    {
        $uploadMobileApps = UploadMobileApp::with([
            'creator',
            'updater'
        ])
            ->latest()
            ->paginate(10);

        return view(
            'mobile_app.index',
            compact('uploadMobileApps')
        );
    }

    public function create()
    {
        return view('mobile_app.create');
    }

    /**
     * Helper to normalize application name across various forms and aliases.
     */
    public static function normalizeApplicationName(?string $appName): string
    {
        $raw = strtolower(trim((string) $appName));
        return match ($raw) {
            'attendance', 'office mitr', 'office_mitr', 'officemitr', 'office mitr (attendance)' => 'attendance',
            'mobile provisioning', 'mobile provision', 'mobile_provisioning', 'mobile_provision', 'mdm', 'mobile provisioning (mdm)' => 'mobile provisioning',
            'call review', 'call_review', 'callreview' => 'call review',
            default => $appName ?: 'call review',
        };
    }

    public function store(Request $request)
    {
        $normalizedApp = self::normalizeApplicationName($request->input('application'));
        $request->merge(['application' => $normalizedApp]);

        $request->validate(
            [
                'application' => 'required|string|max:100',

                'version_name' => [
                    'required',
                    'max:100',
                    Rule::unique('upload_mobile_apps')
                        ->where(fn($query) => $query->where(
                            'application',
                            $normalizedApp
                        )),
                ],

                'version_code' => [
                    'required',
                    'max:50',
                    Rule::unique('upload_mobile_apps')
                        ->where(fn($query) => $query->where(
                            'application',
                            $normalizedApp
                        )),
                ],

                'force_update' => 'nullable|boolean',

                'apk_url' => [
                    'required',
                    'file',
                    'max:102400',
                    function ($attribute, $value, $fail) {
                        if (strtolower($value->getClientOriginalExtension()) !== 'apk') {
                            $fail('Only APK files are allowed.');
                        }
                    },
                ],

                'update_message' => 'nullable|string',
            ],
            [
                'version_name.unique' => 'This Version Name already exists for this application.',
                'version_code.unique' => 'This Version Code already exists for this application.',
            ]
        );

        $apkPath = null;

        if ($request->hasFile('apk_url')) {

            $file = $request->file('apk_url');

            $fileName = sprintf(
                '%s_%s_%s.%s',
                str_replace([' ', '/'], '_', $normalizedApp),
                $request->version_code,
                time(),
                $file->getClientOriginalExtension()
            );

            $folder = match ($normalizedApp) {
                'attendance', 'office mitr', 'office_mitr' => 'mobile-apps/attendance',
                'mobile provisioning', 'mobile provision', 'mobile_provisioning' => 'mobile-apps/mobile_provisioning',
                default => 'mobile-apps/call_review',
            };

            $apkPath = $file->storeAs(
                $folder,
                $fileName,
                'public'
            );
        }

        UploadMobileApp::create([
            'application'    => $normalizedApp,
            'version_name'   => $request->version_name,
            'version_code'   => $request->version_code,
            'force_update'   => $request->boolean('force_update'),

            // Store relative path in DB
            'apk_url'        => $apkPath,

            'update_message' => $request->update_message,

            'created_by'     => Auth::id(),
            'updated_by'     => Auth::id(),
        ]);

        return redirect()
            ->route('upload-mobile-app.index')
            ->with(
                'success',
                'Mobile application version uploaded successfully.'
            );
    }

    public function show(UploadMobileApp $uploadMobileApp)
    {
        return view(
            'mobile_app.show',
            compact('uploadMobileApp')
        );
    }

    public function edit(UploadMobileApp $uploadMobileApp)
    {
        return view(
            'mobile_app.edit',
            compact('uploadMobileApp')
        );
    }

    public function update(Request $request, UploadMobileApp $uploadMobileApp)
    {
        $normalizedApp = self::normalizeApplicationName($request->input('application'));
        $request->merge(['application' => $normalizedApp]);

        $request->validate([
            'application' => 'required|string|max:100',

            'version_name' => [
                'required',
                'max:100',
                Rule::unique('upload_mobile_apps')
                    ->where(function ($query) use ($normalizedApp) {
                        return $query->where(
                            'application',
                            $normalizedApp
                        );
                    })
                    ->ignore($uploadMobileApp->id),
            ],

            'version_code' => [
                'required',
                'max:50',
                Rule::unique('upload_mobile_apps')
                    ->where(function ($query) use ($normalizedApp) {
                        return $query->where(
                            'application',
                            $normalizedApp
                        );
                    })
                    ->ignore($uploadMobileApp->id),
            ],

            'apk_url' => [
                'nullable',
                'file',
                'max:102400',
                function ($attribute, $value, $fail) {
                    if (
                        $value &&
                        strtolower($value->getClientOriginalExtension()) !== 'apk'
                    ) {
                        $fail('Only APK files are allowed.');
                    }
                },
            ],

            'update_message' => 'nullable|string',
        ], [
            'version_name.unique' =>
            'This Version Name already exists for this application.',

            'version_code.unique' =>
            'This Version Code already exists for this application.',
        ]);

        $apkPath = $uploadMobileApp->apk_url;

        if ($request->hasFile('apk_url')) {

            // Delete old APK
            if (
                !empty($uploadMobileApp->apk_url) &&
                Storage::disk('public')->exists($uploadMobileApp->apk_url)
            ) {
                Storage::disk('public')->delete(
                    $uploadMobileApp->apk_url
                );
            }

            $file = $request->file('apk_url');

            $fileName = sprintf(
                '%s_%s_%s.%s',
                str_replace([' ', '/'], '_', $normalizedApp),
                $request->version_code,
                time(),
                $file->getClientOriginalExtension()
            );

            $folder = match ($normalizedApp) {
                'attendance', 'office mitr', 'office_mitr' => 'mobile-apps/attendance',
                'mobile provisioning', 'mobile provision', 'mobile_provisioning' => 'mobile-apps/mobile_provisioning',
                default => 'mobile-apps/call_review',
            };

            $apkPath = $file->storeAs(
                $folder,
                $fileName,
                'public'
            );
        }

        $uploadMobileApp->update([
            'application'    => $normalizedApp,
            'version_name'   => $request->version_name,
            'version_code'   => $request->version_code,
            'apk_url'        => $apkPath,
            'update_message' => $request->update_message,
            'force_update'   => $request->boolean('force_update'),
            'updated_by'     => Auth::id(),
        ]);

        return redirect()
            ->route('upload-mobile-app.index')
            ->with(
                'success',
                'Record Updated Successfully.'
            );
    }

    public function destroy(UploadMobileApp $uploadMobileApp)
    {
        if (
            $uploadMobileApp->apk_url &&
            Storage::disk('public')->exists(
                $uploadMobileApp->apk_url
            )
        ) {
            Storage::disk('public')
                ->delete($uploadMobileApp->apk_url);
        }

        $uploadMobileApp->delete();

        return redirect()
            ->route('upload-mobile-app.index')
            ->with(
                'success',
                'Record Deleted Successfully.'
            );
    }
}