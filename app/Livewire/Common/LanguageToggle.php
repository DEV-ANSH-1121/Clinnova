<?php

namespace App\Livewire\Common;

use Livewire\Component;
use App\Services\LanguageService;

class LanguageToggle extends Component
{
    public function switchLanguage(string $lang)
    {
        LanguageService::set($lang);
        $this->dispatch('language-changed', lang: $lang);
    }

    public function render()
    {
        return view('livewire.common.language-toggle', [
            'currentLang' => LanguageService::getCurrent(),
            'isRTL' => LanguageService::isRTL(),
        ]);
    }
}
