<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;

class WebsiteLayoutComposer
{
    public function __construct(protected WebsiteLayoutData $layoutData)
    {
    }

    public function compose(View $view): void
    {
        $view->with($this->layoutData->toArray());
    }
}
