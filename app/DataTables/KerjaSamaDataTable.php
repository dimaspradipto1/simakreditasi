<?php

namespace App\DataTables;

use App\Models\KerjaSama;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class KerjaSamaDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<KerjaSama> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function($row){
                $btn = '<div class="d-flex gap-2 justify-content-center">';
                $btn .= '<a href="'.route('kerjasama.edit', $row->id).'" class="btn btn-sm btn-warning text-white" title="Edit"> <i class="bi bi-pencil-square"></i></a>';
                $btn .= '<form action="'.route('kerjasama.destroy', $row->id).'" method="POST" class="d-inline">
                            '.csrf_field().'
                            '.method_field('DELETE').'
                            <button type="submit" class="btn btn-sm btn-danger delete-btn" title="Hapus"><i class="bi bi-trash"></i></button>
                         </form>';
                $btn .= '</div>';
                return $btn;
            })
            ->editColumn('tgl_mulai', function($row){
                return $row->tgl_mulai ? $row->tgl_mulai->translatedFormat('d F Y') : '-';
            })
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<KerjaSama>
     */
    public function query(KerjaSama $model): QueryBuilder
    {
        $query = $model->where('program_studi_id', $this->program_studi_id)->newQuery();

        if (request()->has('bidang') && request('bidang') != '') {
            $query->where('bidang', request('bidang'));
        }

        if (request()->has('tingkat') && request('tingkat') != '') {
            $query->where('tingkat', request('tingkat'));
        }

        return $query;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('kerjasama-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
                        Button::make('csv'),
                        Button::make('pdf'),
                        Button::make('print'),
                        Button::make('reset'),
                        Button::make('reload')
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('tgl_mulai')->title('Tanggal'),
            Column::make('lembaga_mitra')->title('Lembaga'),
            Column::make('bidang')->title('Bidang'),
            Column::make('tingkat')->title('Tingkat'),
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(100)
                  ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'KerjaSama_' . date('YmdHis');
    }
}
