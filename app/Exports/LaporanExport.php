<?php

namespace App\Exports;

use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class LaporanExport implements FromView
{
    /**
     * @param  string  $view  View tabel laporan (masuk / keluar)
     * @param  array  $data  Data dari LaporanController
     */
    public function __construct(protected string $view, protected array $data)
    {
    }

    public function view(): View
    {
        return view($this->view, $this->data);
    }
}
