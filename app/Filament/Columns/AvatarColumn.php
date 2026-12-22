<?php

namespace App\Filament\Columns;

use Closure;
use Filament\Tables\Columns\Column;

/** AvatarColumn::make('name')->sub('email') : huruf berwarna + judul + baris kedua. */
class AvatarColumn extends Column
{
    protected string $view = 'filament.columns.avatar';

    protected string|Closure|null $sub = null;

    public function sub(string|Closure|null $sub): static
    {
        $this->sub = $sub;

        return $this;
    }

    public function getSub(): ?string
    {
        $s = $this->evaluate($this->sub);
        $r = $this->getRecord();

        return $s && $r ? (string) data_get($r, $s, $s) : null;
    }
}
