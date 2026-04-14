<?php

namespace App\DataTables;

use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class ProgramStudiDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<ProgramStudi> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function($row){
                $btn = '<div class="d-flex gap-2 justify-content-center">';
                $btn .= '<a href="'.route('programstudi.show', $row->id).'" class="btn btn-sm btn-info text-white" title="Detail"> <i class="bi bi-eye"></i></a>';
                $btn .= '<a href="'.route('programstudi.edit', $row->id).'" class="btn btn-sm btn-warning text-white" title="Edit"> <i class="bi bi-pencil-square"></i></a>';
                $btn .= '<form action="'.route('programstudi.destroy', $row->id).'" method="POST" class="d-inline">
                            '.csrf_field().'
                            '.method_field('DELETE').'
                            <button type="submit" class="btn btn-sm btn-danger delete-btn" title="Hapus"><i class="bi bi-trash"></i></button>
                         </form>';
                $btn .= '</div>';
                return $btn;
            })
            ->editColumn('fakultas_id', function($row){
                return $row->fakultas->nama_fakultas ?? '-';
            })
            ->editColumn('status', function($row){
                return $row->status ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Non-Aktif</span>';
            })
            ->rawColumns(['action', 'status'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<ProgramStudi>
     */
    public function query(ProgramStudi $model): QueryBuilder
    {
        return $model->with('fakultas')->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('programstudi-table')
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
            Column::make('kode_prodi')->title('Kode'),
            Column::make('nama_prodi')->title('Nama Program Studi'),
            Column::make('fakultas_id')->title('Fakultas'),
            Column::make('tingkat_pendidikan')->title('Jenjang'),
            Column::make('status')->title('Status'),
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
        return 'ProgramStudi_' . date('YmdHis');
    }
}
