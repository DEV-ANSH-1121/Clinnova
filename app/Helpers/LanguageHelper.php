<?php

if (!function_exists('lang_text')) {
    /**
     * Get text based on current language
     */
    function lang_text(?string $en, ?string $ar = null): string
    {
        return \App\Services\LanguageService::getText($en, $ar);
    }
}

if (!function_exists('is_rtl')) {
    /**
     * Check if current language is RTL
     */
    function is_rtl(): bool
    {
        return \App\Services\LanguageService::isRTL();
    }
}

if (!function_exists('get_direction')) {
    /**
     * Get text direction
     */
    function get_direction(): string
    {
        return \App\Services\LanguageService::getDirection();
    }
}

if (!function_exists('get_field')) {
    /**
     * Get field value based on current language
     */
    function get_field($model, string $fieldName): ?string
    {
        $lang = \App\Services\LanguageService::getCurrent();
        $field = $fieldName . '_' . $lang;

        return $model->$field ?? $model->{$fieldName . '_en'} ?? null;
    }
}
