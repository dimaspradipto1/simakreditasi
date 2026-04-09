<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class UsersDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<User> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return '
                    <div class="btn-group" role="group">
                        <a href="' . route('users.edit', $row->id) . '" class="btn btn-warning btn-sm me-2 rounded text-white" title="Edit Pengguna">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" class="btn btn-info btn-sm me-2 rounded text-white btn-change-password" 
                                data-id="' . $row->id . '" 
                                data-name="' . $row->name . '" 
                                data-bs-toggle="modal" 
                                data-bs-target="#changePasswordModal" 
                                title="Ubah Password">
                            <i class="bi bi-key"></i>
                        </button>
                        <form action="' . route('users.destroy', $row->id) . '" method="POST" class="d-inline" onsubmit="return confirm(\'Apakah Anda yakin ingin menghapus data ini?\')">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger btn-sm rounded" title="Hapus Pengguna">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>';
            })
            ->editColumn('is_aktive', function ($row) {
                return $row->is_aktive 
                    ? '<span class="badge bg-success">Aktif</span>' 
                    : '<span class="badge bg-danger">Tidak Aktif</span>';
            })
            ->rawColumns(['action', 'is_aktive'])
            ->setRowId('DT_RowIndex');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<User>
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('users-table')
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
            Column::make('DT_RowIndex')
                  ->title('NO')
                  ->width(5)
                  ->addClass('text-center'),
            Column::make('name')
                ->title('NAMA'),
            Column::make('email')
                ->title('EMAIL'),
            Column::make('nup_nip')
                ->title('NUP/NIP'),
            Column::make('role')
                ->title('ROLE AKSES'),
            Column::make('is_aktive')
                ->title('STATUS'),
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(60)
                  ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}
