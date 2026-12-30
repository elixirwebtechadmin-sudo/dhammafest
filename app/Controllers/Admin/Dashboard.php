<?php

namespace App\Controllers\Admin;

use App\Models\EntryModel;
use App\Models\MessageModel;
use App\Models\PageModel;

class Dashboard extends AdminController
{
    public function index()
    {
        $todo = [];

        foreach (json_decode(setting('registrations', '[]'), true) ?: [] as $r) {
            if (($r['number'] ?? '') === '') {
                $todo[] = ['Add the number for ' . $r['label'], 'admin/settings'];
            }
        }

        if (setting('bank_account_number') === '' && setting('upi_id') === '') {
            $todo[] = ['Add bank or UPI details so the Donate page can show them', 'admin/settings'];
        }

        if (setting('phone') === '') {
            $todo[] = ['Add an office phone number', 'admin/settings'];
        }

        if (setting('logo') === '') {
            $todo[] = ['Upload the trust’s logo', 'admin/settings'];
        }

        if (! model(EntryModel::class)->where('type', 'album')->countAllResults()) {
            $todo[] = ['Add a photo album. The Gallery link appears in the menu once you do', 'admin/content/album/new'];
        }

        if (! model(EntryModel::class)->where('type', 'post')->countAllResults()) {
            $todo[] = ['Post a first news item. The News link appears in the menu once you do', 'admin/content/post/new'];
        }
        $changed = array_filter(model(PageModel::class)->findAll(), static fn ($p) => $p['draft'] !== $p['live']);

        return $this->page('dashboard', 'Overview', ['todo' => $todo, 'changed' => $changed, 'messages' => model(MessageModel::class)->orderBy('id', 'DESC')->findAll(6)]);
    }
}
