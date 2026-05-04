<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GeneralExport implements FromCollection, WithHeadings, WithMapping
{
    protected $collection;
    protected $fields;

    public function __construct($collection, $fields)
    {
        $this->collection = $collection;
        $this->fields = $fields;
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        return array_keys($this->fields);
    }

    public function map($row): array
    {
        $data = [];
        foreach ($this->fields as $label => $column) {
            if (is_callable($column)) {
                $data[] = $column($row);
            } else {
                $data[] = $row->$column;
            }
        }
        return $data;
    }
}
