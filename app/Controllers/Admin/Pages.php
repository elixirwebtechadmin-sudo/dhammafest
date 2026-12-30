<?php

namespace App\Controllers\Admin;

use App\Libraries\Blocks;
use App\Models\PageModel;
use App\Models\RevisionModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends AdminController
{
    /** Pages the site itself links to; they can be edited but not renamed or deleted. */
    private const FIXED = ['home', 'programmes', 'reports', 'news', 'gallery'];

    public function index()
    {
        return $this->page('pages', 'Pages', ['pages' => model(PageModel::class)->orderBy('id')->findAll(), 'fixed' => self::FIXED]);
    }

    public function create()
    {
        $title = mb_substr(trim((string) $this->request->getPost('title')), 0, 150) ?: 'New page';
        $start = [['type' => 'title', 'data' => ['title' => $title]], ['type' => 'text', 'data' => ['heading' => 'First heading', 'body' => '<p>Write here.</p>']]];
        $id    = model(PageModel::class)->insert(['slug' => $this->freeSlug('', $title), 'title' => $title, 'description' => '', 'draft' => $this->pack($start), 'live' => null, 'version' => 1]);

        return redirect()->to(site_url("admin/pages/{$id}"));
    }

    public function copy(int $id)
    {
        $page = $this->find($id);
        $new  = model(PageModel::class)->insert(['slug' => $this->freeSlug($page['slug'] . '-copy', ''), 'title' => $page['title'] . ' (copy)', 'description' => $page['description'], 'draft' => $page['draft'], 'live' => null, 'version' => 1]);

        return redirect()->to(site_url("admin/pages/{$new}"));
    }

    public function builder(int $id)
    {
        $page = $this->find($id);
        $defs = [];

        foreach (Blocks::definitions() as $type => $def) {
            $defs[$type] = ['fields' => self::forBrowser($def['fields'])] + $def;
        }

        return view('admin/builder', ['page' => $page, 'config' => $this->fieldSupport() + [
            'defs'      => $defs, 'blocks' => json_decode($page['draft'] ?: '[]', true), 'version' => (int) $page['version'], 'id' => $id,
            'title'     => $page['title'], 'slug' => $page['slug'], 'description' => $page['description'], 'fixed' => in_array($page['slug'], self::FIXED, true),
            'live'      => $page['live'] !== null, 'changed' => $page['draft'] !== $page['live'],
            'revisions' => model(RevisionModel::class)->select('id, user_name, created_at')->where('page_id', $id)->orderBy('id', 'DESC')->findAll(),
            'url'       => ['render' => site_url('admin/pages/render'), 'save' => site_url("admin/pages/{$id}/save"), 'revision' => site_url('admin/revisions'), 'view' => $page['slug'] === 'home' ? base_url() : site_url($page['slug'])],
        ]]);
    }

    /** The page as shown inside the builder. canvas.js fills #canvas with the sections. */
    public function canvas(int $id)
    {
        $page = $this->find($id);

        return view('site/layout', [
            'title' => $page['title'], 'description' => '', 'content' => '<div id="canvas"></div>',
            'head'  => '<link rel="stylesheet" href="' . asset_url('canvas.css') . '"><script src="' . asset_url('canvas.js') . '" defer></script>',
        ], ['saveData' => false]);
    }

    public function render()
    {
        return $this->response->setJSON(['blocks' => Blocks::render(Blocks::clean($this->input()['blocks'] ?? []), true)]);
    }

    public function save(int $id)
    {
        $page = $this->find($id);
        $in   = $this->input();

        if (! is_array($in['blocks'] ?? null)) {
            return $this->fail('Nothing was saved, because the page arrived incomplete. Try again.', 400);
        }

        if ((int) ($in['version'] ?? 0) !== (int) $page['version']) {
            return $this->fail('Someone else has changed this page since you opened it. Reload to see their version.', 409);
        }
        $json = $this->pack($in['blocks']);
        $save = ['draft' => $json, 'version' => $page['version'] + 1];

        if (is_array($in['meta'] ?? null)) {
            $title = mb_substr(trim((string) ($in['meta']['title'] ?? '')), 0, 150) ?: $page['title'];
            $save += ['title' => $title, 'description' => mb_substr(trim((string) ($in['meta']['description'] ?? '')), 0, 300)];

            if (! in_array($page['slug'], self::FIXED, true)) {
                $save['slug'] = $this->freeSlug((string) ($in['meta']['slug'] ?? ''), $title, $id);
            }
        }

        if (! empty($in['publish'])) {
            $save += ['live' => $json, 'published_at' => date('Y-m-d H:i:s')];
            model(RevisionModel::class)->record($id, $json, UserModel::$current['name']);
        }
        // The version in the WHERE stops two saves landing at the same moment.
        model(PageModel::class)->where('version', $page['version'])->update($id, $save);

        if (! db_connect()->affectedRows()) {
            return $this->fail('Someone else has changed this page since you opened it. Reload to see their version.', 409);
        }
        $page = $this->find($id);

        return $this->response->setJSON(['version' => (int) $page['version'], 'slug' => $page['slug'], 'title' => $page['title'], 'changed' => $page['draft'] !== $page['live'], 'live' => $page['live'] !== null, 'view' => $page['slug'] === 'home' ? base_url() : site_url($page['slug'])]);
    }

    public function discard(int $id)
    {
        $page = $this->find($id);

        if ($page['live'] !== null) {
            model(PageModel::class)->update($id, ['draft' => $page['live'], 'version' => $page['version'] + 1]);
        }

        return redirect()->to(site_url("admin/pages/{$id}"));
    }

    public function revision(int $id)
    {
        $rev = model(RevisionModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->response->setJSON(['blocks' => json_decode($rev['blocks'], true)]);
    }

    public function unpublish(int $id)
    {
        $page = $this->find($id);

        if ($page['slug'] === 'home') {
            return redirect()->back()->with('error', 'The home page has to stay published.');
        }
        model(PageModel::class)->update($id, ['live' => null, 'version' => $page['version'] + 1]);

        return redirect()->back()->with('notice', "“{$page['title']}” is hidden from visitors. Publish it again from the page builder.");
    }

    public function delete(int $id)
    {
        $page = $this->find($id);

        if (in_array($page['slug'], self::FIXED, true)) {
            return redirect()->back()->with('error', 'Other parts of the site link to this page, so it cannot be deleted.');
        }
        model(PageModel::class)->delete($id);
        model(RevisionModel::class)->where('page_id', $id)->delete();

        return redirect()->to(site_url('admin/pages'))->with('notice', "“{$page['title']}” was deleted.");
    }

    private function find(int $id): array
    {
        return model(PageModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function freeSlug(string $wanted, string $title, int $self = 0): string
    {
        return $this->slug($wanted, $title, static fn ($s) => in_array($s, PageModel::RESERVED, true) || model(PageModel::class)->where(['slug' => $s, 'id !=' => $self])->countAllResults() > 0);
    }

    private function input(): array
    {
        $in = json_decode((string) $this->request->getBody(), true);

        return is_array($in) ? $in : [];
    }

    private function pack(array $blocks): string
    {
        return json_encode(Blocks::clean($blocks), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function fail(string $message, int $status)
    {
        return $this->response->setStatusCode($status)->setJSON(['error' => $message]);
    }
}
