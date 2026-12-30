<?php

namespace App\Controllers;

use App\Libraries\Blocks;
use App\Models\EntryModel;
use App\Models\PageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Everything visitors see. */
class Site extends BaseController
{
    public function page(string $slug = 'home')
    {
        if ($slug === 'home' && $this->request->getUri()->getRoutePath() !== '' && trim($this->request->getUri()->getRoutePath(), '/') === 'home') {
            return redirect()->to(base_url(), 301);
        }
        $page = model(PageModel::class)->where('slug', $slug)->first();

        if (! $page || $page['live'] === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $html = implode('', array_column(Blocks::render(json_decode($page['live'], true) ?: []), 'html'));

        return $this->show($slug === 'home' ? '' : $page['title'], $page['description'], $html);
    }

    public function entry(string $type, string $slug)
    {
        $entries = model(EntryModel::class);
        $entry   = $entries->live($type, $slug) ?? throw PageNotFoundException::forPageNotFound();
        $data    = ['entry' => $entry];

        if ($type === 'programme') {
            $data['others'] = array_filter($entries->published('programme'), static fn ($p) => ($p['group'] ?? '') === ($entry['group'] ?? '') && $p['id'] !== $entry['id']);
            $data['years']  = [];

            foreach ($entries->published('report') as $report) {
                if ($rows = array_filter($report['figures'] ?? [], static fn ($f) => ($f['programme'] ?? '') === $slug)) {
                    $data['years'][$report['title']] = $rows;
                }
            }
        }
        $title = ($type === 'report' ? 'Annual report ' : '') . $entry['title'];

        return $this->show($title, $entry['summary'] ?? '', view('site/' . $type, $data, ['saveData' => false]), media_url($entry['image'] ?? ''));
    }

    public function missing()
    {
        $this->response->setStatusCode(404);

        return $this->show('Page not found', '', view('site/missing'));
    }

    public function sitemap()
    {
        $urls = [];

        foreach (model(PageModel::class)->where('live IS NOT NULL')->findAll() as $p) {
            $urls[] = [$p['slug'] === 'home' ? base_url() : site_url($p['slug']), $p['published_at']];
        }

        foreach (config('ContentTypes')->types as $type => $def) {
            foreach ($def['path'] ? model(EntryModel::class)->published($type) : [] as $e) {
                $urls[] = [site_url($def['path'] . '/' . $e['slug']), $e['updated_at']];
            }
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as [$url, $date]) {
            $xml .= '<url><loc>' . esc($url) . '</loc>' . ($date ? '<lastmod>' . substr($date, 0, 10) . '</lastmod>' : '') . '</url>';
        }

        return $this->response->setContentType('application/xml')->setBody($xml . '</urlset>');
    }

    public function robots()
    {
        return $this->response->setContentType('text/plain')->setBody("User-agent: *\nDisallow: /admin\nSitemap: " . site_url('sitemap.xml') . "\n");
    }

    private function show(string $title, string $description, string $content, string $image = ''): string
    {
        return view('site/layout', compact('title', 'description', 'content', 'image'), ['saveData' => false]);
    }
}
