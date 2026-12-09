<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Fix the misspelt "Dehli Hair Saloon" case-study slug.
 *
 * The title was already corrected to "Delhi Hair Salon" in admin, but the
 * URL slug stayed "dehli-hair-saloon-premium-grooming-brand-website-nXJE6".
 * This renames the slug in the database, keeping the existing random
 * suffix (nXJE6) so the record's identity is unchanged.
 *
 * The old URL keeps working: Frontend\CaseStudyController::show() 301
 * redirects any legacy "dehli-…" slug to its corrected "delhi-…" form.
 */
return new class extends Migration
{
    protected string $oldSlug = 'dehli-hair-saloon-premium-grooming-brand-website-nXJE6';
    protected string $newSlug = 'delhi-hair-salon-premium-grooming-brand-website-nXJE6';

    public function up(): void
    {
        $exists = DB::table('case_studies')->where('slug', $this->oldSlug)->exists();
        $taken = DB::table('case_studies')->where('slug', $this->newSlug)->exists();

        if ($exists && !$taken) {
            DB::table('case_studies')
                ->where('slug', $this->oldSlug)
                ->update(['slug' => $this->newSlug]);
        }
    }

    public function down(): void
    {
        $exists = DB::table('case_studies')->where('slug', $this->newSlug)->exists();
        $taken = DB::table('case_studies')->where('slug', $this->oldSlug)->exists();

        if ($exists && !$taken) {
            DB::table('case_studies')
                ->where('slug', $this->newSlug)
                ->update(['slug' => $this->oldSlug]);
        }
    }
};
