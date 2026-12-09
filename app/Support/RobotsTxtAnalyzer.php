<?php

namespace App\Support;

class RobotsTxtAnalyzer
{
    public static function blocksAllCrawlers(string $robotsTxt): bool
    {
        $groups = [];
        $agents = [];
        $hasRules = false;
        $disallowsAll = false;

        foreach (preg_split('/\r\n|\r|\n/', $robotsTxt) ?: [] as $line) {
            $line = trim(explode('#', $line, 2)[0]);
            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }

            [$directive, $value] = array_map('trim', explode(':', $line, 2));
            $directive = strtolower($directive);

            if ($directive === 'user-agent') {
                if ($hasRules) {
                    $groups[] = ['agents' => $agents, 'disallows_all' => $disallowsAll];
                    $agents = [];
                    $hasRules = false;
                    $disallowsAll = false;
                }

                $agents[] = strtolower($value);

                continue;
            }

            if (in_array($directive, ['allow', 'disallow'], true) && $agents) {
                $hasRules = true;
                if ($directive === 'disallow' && $value === '/') {
                    $disallowsAll = true;
                }
            }
        }

        if ($agents) {
            $groups[] = ['agents' => $agents, 'disallows_all' => $disallowsAll];
        }

        foreach ($groups as $group) {
            if (in_array('*', $group['agents'], true) && $group['disallows_all']) {
                return true;
            }
        }

        return false;
    }
}
