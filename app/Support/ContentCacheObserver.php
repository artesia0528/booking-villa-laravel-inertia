<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\PageSection;
use Illuminate\Database\Eloquent\Model;

final class ContentCacheObserver
{
    public function updating(PageSection $pageSection): void
    {
        PageSectionCache::forgetPage((string) $pageSection->getRawOriginal('page'));
    }

    public function saved(Model $model): void
    {
        $this->invalidate($model);
    }

    public function deleted(Model $model): void
    {
        $this->invalidate($model);
    }

    public function restored(Model $model): void
    {
        $this->invalidate($model);
    }

    private function invalidate(Model $model): void
    {
        if ($model instanceof PageSection) {
            PageSectionCache::forgetPage($model->page);

            return;
        }

        PageSectionCache::forgetAll();
    }
}
