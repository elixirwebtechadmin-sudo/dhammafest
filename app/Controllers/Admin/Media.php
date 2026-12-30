<?php

namespace App\Controllers\Admin;

use App\Models\EntryModel;
use App\Models\MediaModel;
use App\Models\PageModel;
use App\Models\SettingModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Media extends AdminController
{
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'application/pdf' => 'pdf'];
    private const MAX_SIDE = 2000;

    public function index()
    {
        return $this->page('media', 'Photos and files', ['files' => model(MediaModel::class)->orderBy('id', 'DESC')->findAll(), 'form' => $this->fieldSupport()]);
    }

    public function list()
    {
        return $this->response->setJSON(['files' => array_map([$this, 'show'], model(MediaModel::class)->orderBy('id', 'DESC')->findAll())]);
    }

    public function upload()
    {
        $file = $this->request->getFile('file');

        if (! $file || ! $file->isValid()) {
            return $this->fail('The upload did not finish. This server accepts files up to ' . ini_get('upload_max_filesize') . 'B.');
        }
        // The type comes from the file's contents, never from its name.
        $mime = $file->getMimeType();

        if (! isset(self::TYPES[$mime])) {
            return $this->fail('Use a JPG, PNG, WebP or GIF picture, or a PDF.');
        }
        $dir  = 'uploads/' . date('Y/m');
        $name = bin2hex(random_bytes(8)) . '.' . self::TYPES[$mime];

        if (! is_dir(FCPATH . $dir)) {
            mkdir(FCPATH . $dir, 0755, true);
        }
        $path  = "{$dir}/{$name}";
        $width = $height = 0;

        if ($mime === 'application/pdf') {
            $file->move(FCPATH . $dir, $name);
        } else {
            $size = @getimagesize($file->getTempName());

            if (! $size || $size[0] * $size[1] > 50_000_000) {
                return $this->fail('This picture is damaged or too large. Use one under 50 megapixels.');
            }

            // Saving a fresh copy shrinks big photos and drops hidden data such as GPS location.
            if ($mime === 'image/gif') {
                $file->move(FCPATH . $dir, $name);
            } else {
                $this->reencode($file->getTempName(), FCPATH . $path, $mime);
            }
            [$width, $height] = getimagesize(FCPATH . $path);
        }
        $id = model(MediaModel::class)->insert(['path' => $path, 'name' => mb_substr($file->getClientName(), 0, 180), 'mime' => $mime, 'size' => filesize(FCPATH . $path), 'width' => $width, 'height' => $height]);

        return $this->response->setJSON(['file' => $this->show(model(MediaModel::class)->find($id))]);
    }

    public function delete(int $id)
    {
        $file = model(MediaModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();

        if ($this->used($file['path'])) {
            return redirect()->back()->with('error', "“{$file['name']}” is still used on the site. Remove it there first.");
        }
        @unlink(FCPATH . $file['path']);
        model(MediaModel::class)->delete($id);

        return redirect()->back()->with('notice', "“{$file['name']}” was deleted.");
    }

    private function used(string $path): bool
    {
        return model(PageModel::class)->groupStart()->like('draft', $path)->orLike('live', $path)->groupEnd()->countAllResults()
            || model(EntryModel::class)->like('data', $path)->countAllResults()
            || model(SettingModel::class)->where('value', $path)->countAllResults();
    }

    private function reencode(string $from, string $to, string $mime): void
    {
        $image = imagecreatefromstring(file_get_contents($from));
        $turn  = $mime === 'image/jpeg' && function_exists('exif_read_data') ? (@exif_read_data($from)['Orientation'] ?? 1) : 1;
        $angle = [3 => 180, 6 => -90, 8 => 90][$turn] ?? 0;
        $image = $angle ? imagerotate($image, $angle, 0) : $image;
        $scale = min(1, self::MAX_SIDE / max(imagesx($image), imagesy($image)));

        if ($scale < 1) {
            $small = imagescale($image, (int) round(imagesx($image) * $scale), (int) round(imagesy($image) * $scale));
            $image = $small ?: $image;
        }
        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        match ($mime) {
            'image/png'  => imagepng($image, $to, 8),
            'image/webp' => imagewebp($image, $to, 84),
            default      => imagejpeg($image, $to, 84),
        };
    }

    private function show(array $f): array
    {
        return ['id' => $f['id'], 'path' => $f['path'], 'url' => media_url($f['path']), 'name' => $f['name'], 'image' => str_starts_with($f['mime'], 'image/')];
    }

    private function fail(string $message)
    {
        return $this->response->setStatusCode(422)->setJSON(['error' => $message]);
    }
}
