<?php
$file = 'app/Http/Controllers/SitemapController.php';
$content = file_get_contents($file);

// Remove Portfolio import
$content = str_replace("use App\Models\Portfolio;\n", "", $content);

// Replace portfolio query with case study query
$search1 = "// Get all portfolios\n        \$portfolios = Portfolio::where('status', 'active')\n            ->orderBy('created_at', 'desc')\n            ->get()\n            ->map(fn(\$portfolio) => [\n                'url' => route('portfolio.detail', \$portfolio->slug),\n                'priority' => 0.7,\n                'changefreq' => 'weekly',\n                'lastmod' => \$portfolio->updated_at->toAtomString(),\n            ])\n            ->toArray();";

$replace1 = "// Get all case studies (used for portfolio section)\n        \$portfolios = CaseStudy::where('status', 'active')\n            ->orderBy('created_at', 'desc')\n            ->get()\n            ->map(fn(\$caseStudy) => [\n                'url' => route('case-studies.show', \$caseStudy->slug),\n                'priority' => 0.7,\n                'changefreq' => 'weekly',\n                'lastmod' => \$caseStudy->updated_at->toAtomString(),\n            ])\n            ->toArray();";

$content = str_replace($search1, $replace1, $content);

// Replace portfolio max in large sitemap
$content = str_replace("Portfolio::max('updated_at')", "CaseStudy::max('updated_at')", $content);

file_put_contents($file, $content);
echo "SitemapController updated!\n";
