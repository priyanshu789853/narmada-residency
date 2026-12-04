<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\SitemapGenerator;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate website sitemap';

    public function handle()
    {
        SitemapGenerator::create('https://narmada-residency.onrender.com')
            ->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated successfully!');

        return self::SUCCESS;
    }
}