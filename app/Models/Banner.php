<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    public static function isButtonUrl(string $url): bool
    {
        if (preg_match('/[[:space:][:cntrl:]]/', $url) || str_contains($url, '\\')) {
            return false;
        }

        return (str_starts_with($url, '/') && ! str_starts_with($url, '//'))
            || (preg_match('~^https?://~i', $url) && filter_var($url, FILTER_VALIDATE_URL) !== false);
    }

    public function buttonHref(): ?string
    {
        return filled($this->button_text) && $this->url && self::isButtonUrl($this->url)
            ? $this->url
            : null;
    }
}
