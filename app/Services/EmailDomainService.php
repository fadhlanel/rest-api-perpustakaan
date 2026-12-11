<?php

namespace App\Services;

class EmailDomainService
{
    protected array $allowedDomains = [
        'gmail.com',
        'googlemail.com',
        'yahoo.com',
        'yahoo.co.id',
        'outlook.com',
        'hotmail.com',
        'live.com',
        'icloud.com',
        'me.com',
        'mail.com',
        'protonmail.com',
        'proton.me',
        'aol.com',
        'yandex.com',
        'yandex.ru',
        'zoho.com',
        'tutanota.com',
        'gmx.com',
        'gmx.de',
        'email.com',
        // Indonesian domains
        'telkom.net',
        'plasa.com',
        'cbn.net.id',
        'centrin.net.id',
        // School/university common patterns
        'ac.id',
        'sch.id',
        'edu',
    ];

    protected array $blockedDomains = [
        'tempmail.com',
        'throwaway.com',
        'guerrillamail.com',
        'mailinator.com',
        '10minutemail.com',
        'dispostable.com',
        'mailnesia.com',
        'tempail.com',
        'mohmal.com',
        'yopmail.com',
        'fakeinbox.com',
        'temp-mail.org',
        'fastmail.com',
        'sharklasers.com',
        'guerrillamailblock.com',
        'pokemail.net',
        'spam4.me',
        'grr.la',
        'getairmail.com',
        'dropjar.com',
        'cuvox.de',
        'dayrep.com',
        'einrot.com',
        'fleckens.hu',
        'jourrapide.com',
        'rhyta.com',
        'superrito.com',
        'teleworm.us',
    ];

    public function isAllowed(string $email): bool
    {
        $domain = $this->extractDomain($email);

        if (! $domain) {
            return false;
        }

        // Block known temp mail domains
        if (in_array($domain, $this->blockedDomains, true)) {
            return false;
        }

        // Check if domain or its TLD is in allowed list
        foreach ($this->allowedDomains as $allowed) {
            // Exact match
            if ($domain === $allowed) {
                return true;
            }
            // TLD match (e.g., ac.id, sch.id, edu)
            if (str_ends_with($domain, '.'.$allowed) || str_ends_with($domain, $allowed)) {
                return true;
            }
        }

        return false;
    }

    public function isBlocked(string $email): bool
    {
        $domain = $this->extractDomain($email);

        if (! $domain) {
            return true;
        }

        return in_array($domain, $this->blockedDomains, true);
    }

    public function extractDomain(string $email): ?string
    {
        $parts = explode('@', $email);

        if (count($parts) !== 2) {
            return null;
        }

        return strtolower(trim($parts[1]));
    }

    public function getAllowedDomains(): array
    {
        return $this->allowedDomains;
    }

    public function getBlockedDomains(): array
    {
        return $this->blockedDomains;
    }
}
