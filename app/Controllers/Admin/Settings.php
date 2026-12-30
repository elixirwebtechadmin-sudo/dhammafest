<?php

namespace App\Controllers\Admin;

use App\Libraries\Blocks;
use App\Models\SettingModel;

class Settings extends AdminController
{
    private const SECTIONS = [
        'The trust' => [
            'name' => ['text', 'Short name'], 'name_rest' => ['text', 'Rest of the full name'], 'logo' => ['image', 'Logo', 'help' => 'Replaces the wheel in the header.'],
            'wall' => ['select', 'Wall paint', 'options' => ['firozi' => 'Firozi (teal)', 'neel' => 'Neel (blue)', 'pista' => 'Pista (green)', 'jamuni' => 'Jamuni (purple)'], 'default' => 'firozi', 'help' => 'Changes the main colour of the whole site.'],
            'footer_text' => ['textarea', 'Line in the footer'],
        ],
        'Contact' => [
            'address' => ['textarea', 'Head office address'], 'email' => ['text', 'Email shown on the site'], 'phone' => ['text', 'Office phone'], 'hours' => ['textarea', 'Office hours'],
            'map_query' => ['text', 'Place to show on the map', 'help' => 'A place name, a full address, or latitude and longitude. Leave empty to hide the map.'],
            'notify_email' => ['text', 'Send an alert to this email when a form is filled in', 'help' => 'Leave empty for no alerts. Messages are always kept in the admin.'],
        ],
        'Registrations' => ['registrations' => ['list', 'Registrations', 'help' => 'Shown on the About page. Without a number, visitors see “Number available on request”.', 'fields' => ['label' => ['text', 'Registration'], 'number' => ['text', 'Number and date']]]],
        'Ways to give' => [
            'bank_account_name' => ['text', 'Account name'], 'bank_account_number' => ['text', 'Account number'], 'bank_name' => ['text', 'Bank and branch'], 'bank_ifsc' => ['text', 'IFSC'],
            'upi_id' => ['text', 'UPI ID'], 'upi_qr' => ['image', 'UPI QR code'],
        ],
        'Social media' => ['facebook' => ['text', 'Facebook link'], 'instagram' => ['text', 'Instagram link'], 'youtube' => ['text', 'YouTube link'], 'whatsapp' => ['text', 'WhatsApp link']],
    ];
    private const MENU = ['menu' => ['list', 'Menu links', 'help' => 'Drag to reorder. News and Gallery stay hidden until something is published in them.', 'fields' => ['label' => ['text', 'Text'], 'url' => ['url', 'Goes to']]]];

    public function index()
    {
        return $this->form('Settings', 'admin/settings', self::SECTIONS);
    }

    public function menu()
    {
        return $this->form('Menu', 'admin/menu', ['Main menu' => self::MENU]);
    }

    private function form(string $title, string $url, array $sections)
    {
        $fields = array_merge(...array_values($sections));

        if ($this->request->is('post')) {
            $data = Blocks::cleanFields($fields, json_decode((string) $this->request->getPost('data'), true) ?: []);

            foreach (['email', 'notify_email'] as $k) {
                if (($data[$k] ?? '') !== '' && ! filter_var($data[$k], FILTER_VALIDATE_EMAIL)) {
                    return redirect()->back()->with('error', "“{$data[$k]}” is not a valid email. Nothing was saved.");
                }
            }
            model(SettingModel::class)->put(array_map(static fn ($v) => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : (string) $v, $data));

            return redirect()->to(site_url($url))->with('notice', 'Saved. The site shows the change now.');
        }
        $data = [];

        foreach ($fields as $key => $f) {
            $data[$key] = $f[0] === 'list' ? (json_decode(setting($key, '[]'), true) ?: []) : setting($key);
        }

        return $this->page('settings', $title, ['url' => $url, 'form' => ['sections' => array_map([self::class, 'forBrowser'], $sections), 'data' => $data] + $this->fieldSupport()]);
    }
}
