<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Services\Pelaku;

abstract class Controller
{
    protected function saya(): Pengguna
    {
        return request()->user();
    }

    protected function peran(): string
    {
        return (string) session('peran', 'P');
    }

    protected function pelaku(): Pelaku
    {
        return Pelaku::sebagai($this->saya(), $this->peran());
    }
}
