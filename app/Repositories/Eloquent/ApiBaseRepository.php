<?php

namespace App\Repositories\Eloquent;

use App\Services\LanguageService;
use Illuminate\Database\Eloquent\Model;

abstract class ApiBaseRepository extends BaseRepository
{
    protected string $lang = 'en';
    protected array $data = [];

    /**
     * Set language and prepare data for API response
     */
    public function setData(string $lang = 'en'): self
    {
        $this->lang = in_array($lang, ['en', 'ar']) ? $lang : 'en';
        // Set locale directly for API (no session needed)
        app()->setLocale($this->lang);
        $this->data = ['lang' => $this->lang];
        return $this;
    }

    /**
     * Get localized field value
     */
    protected function getLocalizedField(?string $en, ?string $ar = null): string
    {
        if ($this->lang === 'ar' && !empty($ar)) {
            return $ar;
        }
        return $en ?? '';
    }

    /**
     * Format model for API response
     */
    protected function formatModel(Model $model, array $fields): array
    {
        $formatted = [];
        foreach ($fields as $key => $value) {
            if (is_numeric($key)) {
                // Simple field
                $formatted[$value] = $model->$value ?? null;
            } else {
                // Custom field with callback or localized
                if (is_callable($value)) {
                    $formatted[$key] = $value($model);
                } else {
                    $formatted[$key] = $value;
                }
            }
        }
        return $formatted;
    }
}

