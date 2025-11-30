<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class LanguageService
{
    const LANG_EN = 'en';
    const LANG_AR = 'ar';

    const SESSION_KEY = 'app_language';
    const DEFAULT_LANG = self::LANG_EN;

    /**
     * Get current language
     */
    public static function getCurrent(): string
    {
        return Session::get(self::SESSION_KEY, self::DEFAULT_LANG);
    }

    /**
     * Set language
     */
    public static function set(string $lang): void
    {
        if (in_array($lang, [self::LANG_EN, self::LANG_AR])) {
            Session::put(self::SESSION_KEY, $lang);
            app()->setLocale($lang);
        }
    }

    /**
     * Check if current language is Arabic (RTL)
     */
    public static function isRTL(): bool
    {
        return self::getCurrent() === self::LANG_AR;
    }

    /**
     * Get direction (ltr or rtl)
     */
    public static function getDirection(): string
    {
        return self::isRTL() ? 'rtl' : 'ltr';
    }

    /**
     * Get text based on current language
     */
    public static function getText(?string $en, ?string $ar = null): string
    {
        $lang = self::getCurrent();

        if ($lang === self::LANG_AR && !empty($ar)) {
            return $ar;
        }

        return $en ?? '';
    }

    /**
     * Get field name based on current language
     */
    public static function getFieldName(string $baseName): string
    {
        $lang = self::getCurrent();
        return $baseName . '_' . $lang;
    }
}
