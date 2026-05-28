<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use ZipArchive;

class SuperAdminSchoolController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alias' => ['required', 'string', 'max:12', 'alpha_dash', 'unique:schools,alias'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'principal_name' => ['nullable', 'string', 'max:255'],
            'package' => ['required', Rule::in(array_keys(School::PACKAGES))],
            'subscription_started_at' => ['nullable', 'date'],
            'subscription_ends_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['string'],
        ]);

        $validated['alias'] = strtoupper($validated['alias']);
        $classes = $validated['classes'] ?? [];
        unset($validated['classes']);

        $school = School::create($validated);
        $this->syncDefaultClasses($school, $classes ?: collect(School::defaultClassOptions())->pluck('code')->all());

        return redirect()
            ->route('super-admin.dashboard')
            ->with('success', 'School added successfully with selected classes.');
    }

    public function update(Request $request, School $school): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alias' => ['required', 'string', 'max:12', 'alpha_dash', Rule::unique('schools', 'alias')->ignore($school)],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'principal_name' => ['nullable', 'string', 'max:255'],
            'package' => ['required', Rule::in(array_keys(School::PACKAGES))],
            'status' => ['required', Rule::in([School::STATUS_ACTIVE, School::STATUS_SUSPENDED])],
            'subscription_started_at' => ['nullable', 'date'],
            'subscription_ends_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['string'],
        ]);

        $validated['alias'] = strtoupper($validated['alias']);
        $classes = $validated['classes'] ?? [];
        unset($validated['classes']);

        $school->update($validated);
        $this->syncDefaultClasses($school, $classes);

        return redirect()
            ->route('super-admin.dashboard')
            ->with('success', 'School updated successfully.');
    }

    public function suspend(School $school): RedirectResponse
    {
        $school->update([
            'status' => $school->status === School::STATUS_SUSPENDED ? School::STATUS_ACTIVE : School::STATUS_SUSPENDED,
        ]);

        return redirect()
            ->route('super-admin.dashboard')
            ->with('success', 'School access status updated.');
    }

    public function message(Request $request, School $school): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $school->update([
            'notes' => trim(($school->notes ? $school->notes."\n\n" : '').'Super Admin Message: '.$validated['message']),
        ]);

        return redirect()
            ->route('super-admin.dashboard')
            ->with('success', 'Message saved for the school.');
    }

    public function destroy(School $school): RedirectResponse
    {
        $this->archiveSchool($school);
        $school->students()->delete();
        $school->teachers()->delete();
        $school->parents()->delete();
        $school->staff()->delete();
        $school->users()->delete();
        $school->delete();

        return redirect()
            ->route('super-admin.dashboard')
            ->with('success', 'School deleted and archived.');
    }

    private function syncDefaultClasses(School $school, array $selectedCodes): void
    {
        $selected = collect($selectedCodes);

        foreach (School::defaultClassOptions() as $class) {
            $existing = SchoolClass::where('school_id', $school->id)->where('code', $class['code'])->first();

            if ($selected->contains($class['code'])) {
                SchoolClass::updateOrCreate(
                    ['school_id' => $school->id, 'code' => $class['code']],
                    [
                        'name' => $class['name'],
                        'section' => $class['section'],
                        'capacity' => 30,
                        'description' => 'Default class created with school setup.',
                    ]
                );
            } elseif ($existing && $existing->students()->doesntExist()) {
                $existing->delete();
            }
        }
    }

    private function archiveSchool(School $school): void
    {
        Storage::disk('local')->makeDirectory('school-archives');

        $payload = [
            'school' => $school->load(['classes', 'students', 'teachers', 'parents', 'staff', 'users'])->toArray(),
            'archived_at' => now()->toIso8601String(),
        ];

        $jsonPath = storage_path('app/school-archives/'.$school->alias.'-'.$school->id.'.json');
        file_put_contents($jsonPath, json_encode($payload, JSON_PRETTY_PRINT));

        if (class_exists(ZipArchive::class)) {
            $zipPath = storage_path('app/school-archives/'.$school->alias.'-'.$school->id.'.zip');
            $zip = new ZipArchive();

            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                $zip->addFile($jsonPath, basename($jsonPath));
                $zip->close();
                unlink($jsonPath);
            }
        }
    }
}
