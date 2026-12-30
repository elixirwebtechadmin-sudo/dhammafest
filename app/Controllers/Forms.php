<?php

namespace App\Controllers;

use App\Models\MessageModel;

/** Receives the contact, volunteer and donation forms. */
class Forms extends BaseController
{
    private const EXTRA = ['contact' => [], 'volunteer' => ['place' => 'Village or town', 'skills' => 'Would like to help with'], 'donation' => ['amount' => 'Amount (₹)', 'purpose' => 'Programme to support']];

    public function send()
    {
        $post = array_map(static fn ($v) => is_string($v) ? trim($v) : '', $this->request->getPost());
        $kind = isset(self::EXTRA[$post['kind'] ?? '']) ? $post['kind'] : 'contact';
        $back = redirect()->to(previous_url());

        // People never see this field; only automated senders fill it in.
        if (($post['website'] ?? '') !== '') {
            return $back->with('form_sent', $kind);
        }
        $rules = [
            'name'    => ['rules' => 'required|max_length[100]', 'errors' => ['required' => 'Enter your name.', 'max_length' => 'Use a shorter name.']],
            'email'   => ['rules' => 'permit_empty|valid_email|max_length[150]', 'errors' => ['valid_email' => 'Check the email address, for example name@example.com.']],
            'phone'   => ['rules' => 'permit_empty|regex_match[/^[0-9+() \-]{7,20}$/]', 'errors' => ['regex_match' => 'Check the phone number. Use digits only, for example 98765 43210.']],
            'message' => ['rules' => ($kind === 'contact' ? 'required|' : 'permit_empty|') . 'max_length[4000]', 'errors' => ['required' => 'Write your message.', 'max_length' => 'Keep the message under 4,000 characters.']],
        ];
        $errors = $this->validateData($post, $rules) ? [] : $this->validator->getErrors();

        if (! $errors && ($post['email'] ?? '') === '' && ($post['phone'] ?? '') === '') {
            $errors['email'] = 'Enter an email or a phone number so that we can reply.';
        }

        if (! $errors && ! service('throttler')->check('form-' . md5($this->request->getIPAddress()), 5, HOUR)) {
            $errors['form'] = 'Too many messages have come from this connection. Wait an hour, or email us instead.';
        }

        if ($errors) {
            return $back->with('form_errors', $errors)->with('form_old', ['kind' => $kind] + $post);
        }
        $details = [];

        foreach (self::EXTRA[$kind] as $key => $label) {
            if (($post[$key] ?? '') !== '') {
                $details[$label] = mb_substr($post[$key], 0, 200);
            }
        }
        model(MessageModel::class)->insert([
            'kind' => $kind, 'name' => $post['name'], 'email' => $post['email'] ?? '', 'phone' => $post['phone'] ?? '',
            'message' => $post['message'] ?? '', 'details' => json_encode($details, JSON_UNESCAPED_UNICODE), 'is_read' => 0,
        ]);
        $this->notify($kind, $post['name']);

        return $back->with('form_sent', $kind);
    }

    /** Tells the trust by email that something arrived. The message itself stays in the admin. */
    private function notify(string $kind, string $name): void
    {
        $to = setting('notify_email');

        if ($to === '') {
            return;
        }

        try {
            $email = service('email');
            $email->setFrom(setting('email_from', 'no-reply@' . parse_url(base_url(), PHP_URL_HOST)), setting('name'));
            $email->setTo($to);
            $email->setSubject("New {$kind} message on the website");
            $email->setMessage('A new message from ' . preg_replace('/\s+/', ' ', $name) . " is waiting in the admin:\n\n" . site_url('admin/messages'));
            $email->send();
        } catch (\Throwable $e) {
            log_message('error', 'Notification email failed: ' . $e->getMessage());
        }
    }
}
