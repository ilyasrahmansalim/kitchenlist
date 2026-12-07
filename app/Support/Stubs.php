<?php

namespace App\Support;

/**
 * Pemakaian sementara pada controller yang belum dikerjakan.
 * Hapus `use Stubs;` dan pemanggilan stub() saat mengimplementasikan.
 */
trait Stubs
{
    protected function stub(string $label)
    {
        return response()->view('stub', ['label' => $label]);
    }
}
