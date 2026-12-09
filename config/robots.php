<?php

return [
    'default_content' => <<<'ROBOTS'
# DeraNexa Robots.txt
# Generated dynamically by Laravel

# Allow all robots
User-agent: *
Allow: /
Disallow: /admin
Disallow: /dashboard
Disallow: /login
Disallow: /register
Disallow: /password
Disallow: /search
Disallow: /api

# Block bad bots
User-agent: MJ12bot
Disallow: /

# Sitemap location
Sitemap: {sitemap_url}
ROBOTS,
];
