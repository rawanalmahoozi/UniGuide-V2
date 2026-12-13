<?php

namespace App\Models\Concerns;

/**
 * Small helper for bilingual content.
 * $model->t('name') returns name_ar when the site is in Arabic and an
 * Arabic value exists; otherwise it returns the English value.
 *
 * Some English columns have different names (e.g. University_fees),
 * so a model can map them in $translationMap: ['University_fees' => 'fees_ar'].
 */
trait HasTranslations
{
    public function t(string $field): ?string
    {
        if (app()->getLocale() === 'ar') {
            $arField = $this->translationMap[$field] ?? $field.'_ar';
            if (! empty($this->{$arField})) {
                return $this->{$arField};
            }
        }

        return $this->{$field};
    }
}
