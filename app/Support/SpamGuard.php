<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

/**
 * Invisible anti-spam checks for public forms (no captcha for real visitors).
 * The form includes resources/views/partials/spam-guard.blade.php.
 */
class SpamGuard
{
    /** Hidden field that people never see; bots fill it in. */
    public const HONEYPOT = 'website';

    /** Encrypted time the form was displayed. */
    public const STAMP = 'form_ts';

    /** A person needs at least this long to fill the form in. */
    public const MIN_SECONDS = 3;

    /** Throwaway mailbox providers used by spam robots. */
    private const DISPOSABLE_DOMAINS = [
        'fextemp.com', 'mailinator.com', 'guerrillamail.com', 'guerrillamail.net', 'sharklasers.com',
        'yopmail.com', 'yopmail.fr', 'yopmail.net', '10minutemail.com', '10minutemail.net',
        'temp-mail.org', 'tempmail.com', 'tempmail.net', 'temp-mail.io', 'tempmailo.com',
        'trashmail.com', 'trashmail.de', 'dispostable.com', 'getnada.com', 'nada.email',
        'maildrop.cc', 'mailnesia.com', 'mintemail.com', 'mohmal.com', 'emailondeck.com',
        'throwawaymail.com', 'fakeinbox.com', 'spamgourmet.com', 'mytemp.email', 'tempr.email',
        'discard.email', 'burnermail.io', 'moakt.com', 'tmpmail.org', 'tmpmail.net',
        'mailpoof.com', 'inboxkitten.com', 'emailfake.com', 'crazymailing.com', 'mail.tm',
    ];

    public static function stamp(): string
    {
        return Crypt::encryptString((string) now()->timestamp);
    }

    /** Returns the reason the submission looks automated, or null when it looks human. */
    public static function reason(Request $request): ?string
    {
        if (filled($request->input(self::HONEYPOT))) {
            return 'honeypot';
        }

        try {
            $shownAt = (int) Crypt::decryptString((string) $request->input(self::STAMP));
        } catch (DecryptException) {
            return 'missing-stamp';
        }
        if (now()->timestamp - $shownAt < self::MIN_SECONDS) {
            return 'too-fast';
        }

        $name = (string) $request->input('name');
        if (preg_match('~(https?://|www\.|\b[a-z0-9-]+\.(com|net|org|cc|ru|xyz|top|io|info|biz|site|online)\b)~i', $name)) {
            return 'link-in-name';
        }

        $domain = strtolower((string) substr(strrchr((string) $request->input('email'), '@') ?: '', 1));
        if ($domain !== '' && in_array($domain, self::DISPOSABLE_DOMAINS, true)) {
            return 'disposable-email';
        }

        return null;
    }

    /** True (and logged) when the submission should be dropped silently. */
    public static function blocks(Request $request): bool
    {
        $reason = self::reason($request);
        if ($reason === null) {
            return false;
        }

        Log::info('Formulaire public bloqué comme spam', [
            'reason' => $reason,
            'path'   => $request->path(),
            'ip'     => $request->ip(),
        ]);

        return true;
    }
}
