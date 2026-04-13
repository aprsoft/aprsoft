<?php

namespace App\Livewire\Users;

use App\Models\User;
use Freshwork\ChileanBundle\Rut;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Exportable;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;

final class UserTable extends PowerGridComponent
{
    use WithExport;

    public string $tableName = 'userTable';

    public function setUp(): array
    {
        return [
            PowerGrid::header()             
                ->showSearchInput(),
            PowerGrid::footer()->showPerPage()->showRecordCount(),

            // Exportación oficial según documentación PowerGrid
            PowerGrid::exportable(fileName: 'users')
                ->type(Exportable::TYPE_XLS, Exportable::TYPE_CSV)
                ->striped(), // opcional, estilo de filas
        ];
    }

    /**
     * Datasource oficial optimizado para sortable/fullName
     */
    public function datasource(): Builder
    {
        return User::query();           
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')            
            ->add('rutFormat')
            ->add('fullName')
            ->add('email');
    }

    public function columns(): array
    {
        return [
            Column::make('Id', 'id')
                ->sortable(),
            Column::make('R.U.N/R.U.T', 'rutFormat')
                ->searchableRaw('users.rut LIKE ?'), // búsqueda sobre columna real
            Column::make('Nombre Completo', 'fullName')              
                ->searchableRaw("
                        CONCAT_WS(
                            ' ',
                            users.name,
                            users.apellido_paterno,
                            users.apellido_materno
                        ) LIKE CONCAT('%', REPLACE(?, ' ', '%'), '%')
                    "),            
            Column::make('Email', 'email')                
                ->sortable()
                ->searchable(),
            Column::action('Action')
        ];
    }

    public function actions(User $row): array
    {
        return [        

                
            Button::add('show')
                ->slot('<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>')              
                ->class('px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700 flex items-center justify-center')
                ->route('users.show', ['user' => $row->id]),

            Button::add('edit')
                ->slot('<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4L16.5 3.5z" />
                        </svg>
                ')              
                ->class('px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 flex items-center justify-center')
                ->route('users.edit', ['user' => $row->id])
        ];
    }
}
