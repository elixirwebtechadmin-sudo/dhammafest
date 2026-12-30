<?php

namespace App\Controllers\Admin;

use App\Models\MessageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Messages extends AdminController
{
    public const KINDS = ['contact' => 'Contact', 'volunteer' => 'Volunteer', 'donation' => 'Donation enquiry'];

    public function index()
    {
        $kind  = (string) $this->request->getGet('kind');
        $model = model(MessageModel::class);

        if (isset(self::KINDS[$kind])) {
            $model->where('kind', $kind);
        }

        return $this->page('messages', 'Messages', ['messages' => $model->orderBy('id', 'DESC')->paginate(30), 'pager' => $model->pager, 'kind' => $kind]);
    }

    public function show(int $id)
    {
        $m = model(MessageModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
        model(MessageModel::class)->update($id, ['is_read' => 1]);

        return $this->page('message', 'Message from ' . $m['name'], ['m' => $m]);
    }

    public function delete(int $id)
    {
        model(MessageModel::class)->delete($id);

        return redirect()->to(site_url('admin/messages'))->with('notice', 'Message deleted.');
    }

    public function export()
    {
        $out = fopen('php://temp', 'r+');
        fwrite($out, "\xEF\xBB\xBF"); // so Excel shows Hindi correctly
        fputcsv($out, ['Received', 'Kind', 'Name', 'Email', 'Phone', 'Details', 'Message'], ',', '"', '');

        foreach (model(MessageModel::class)->orderBy('id', 'DESC')->findAll() as $m) {
            $details = implode('; ', array_map(static fn ($k, $v) => "{$k}: {$v}", array_keys($d = json_decode($m['details'] ?? '', true) ?: []), $d));
            // A leading = + - @ would run as a formula when opened in a spreadsheet.
            $safe = static fn (?string $v): string => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : (string) $v;
            fputcsv($out, array_map($safe, [$m['created_at'], self::KINDS[$m['kind']] ?? $m['kind'], $m['name'], $m['email'], $m['phone'], $details, $m['message']]), ',', '"', '');
        }
        rewind($out);

        return $this->response->download('messages-' . date('Y-m-d') . '.csv', stream_get_contents($out));
    }
}
