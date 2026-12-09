<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\SeoHelper;
use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use JsonException;

class SchemaMarkupController extends Controller
{
    public function edit(): View
    {
        $settings = GeneralSetting::getInstance();
        $schemaMarkup = filled($settings->schema_markup)
            ? $settings->schema_markup
            : json_encode(SeoHelper::homepageSchema(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return view('admin.settings.schema-markup.edit', compact('settings', 'schemaMarkup'));
    }

    public function update(Request $request): RedirectResponse
    {
        if ($request->boolean('reset_to_generated')) {
            GeneralSetting::getInstance()->update(['schema_markup' => null]);
            GeneralSetting::clearCache();

            return redirect()->route('admin.settings.schema-markup.edit')
                ->with('success', 'Schema markup reset to the generated Website and Organization schema.');
        }

        $validated = $request->validate([
            'schema_markup' => [
                'required',
                'string',
                'max:100000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    try {
                        $decoded = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
                    } catch (JsonException) {
                        $fail('The schema markup must be valid JSON.');

                        return;
                    }

                    if (! is_array($decoded)) {
                        $fail('The schema markup must be a JSON object or array.');
                    }
                },
            ],
        ]);

        GeneralSetting::getInstance()->update($validated);
        GeneralSetting::clearCache();

        return redirect()->route('admin.settings.schema-markup.edit')
            ->with('success', 'Schema markup updated successfully.');
    }
}
