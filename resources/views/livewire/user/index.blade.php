<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    <div class="row g-2 align-items-center mb-3">
        <div class="col-auto">
            <label for="" class="form-label">Filtrar nombre:</label>
        </div>
        <div class="col-auto">
            <input type="text" name="" id="" wire:model="filter" class="form-control" placeholder="" aria-describedby="helpId">
        </div>
    </div>
    <div class="table-responsive-">
        <table class="table table-striped
        table-hover

        table-primary
        align-middle">
            <caption>Listado de propietarios</caption>
            <thead class="table-dark">
                <tr>
                    <th>Número</th>
                    <th>Nombre</th>
                    <th>Apartamentos</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                @foreach ($users as $user)

                <tr class="table-primary" >
                    <td scope="row">{{ $user->id}}</td>
                    <td>{{ $user->fullname }}</td>
                    <td>
                        <code><strong>{{ $user->apartments->count() }}</strong></code>
                        (
                        {{ Str::limit($user->apartments->pluck('id')->join('; '), 50, ' ...') }}
                        )
                    </td>
                    <td>
                        {!! Html::link(route('user.view', ['id'=> $user->id]), 'Ver') !!}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>

            </tfoot>
        </table>
        {{ $users->links() }}
    </div>
</div>
