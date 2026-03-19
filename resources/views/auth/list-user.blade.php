<x-app-layout>
<div class="container mx-auto p-4" style="height: 93vh;">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Administración de Usuarios</h1>
        <button onclick="openModal()" class="bg-green-500 text-white px-4 py-2 rounded">
            Crear Usuario
        </button>
    </div>
    <div class="overflow-x-auto mb-8">
        <table class="w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($users as $user)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ ($user->cargo =='Administrador')?'Administrador General':(($user->cargo =='Publico')?'Personalizado':$user->cargo)}}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="#" class="text-indigo-600 hover:text-indigo-900" 
                           data-user="{{ $user }}" onclick="openEditModal(this)">Editar</a>
                        <form action="{{ route('usuarios.destroy', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
        <!-- Botones para Crear Permiso y Categoría -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Permisos</h2>
        <div>
            <button onclick="openDetallePermisoModal()" class="bg-green-500 text-white px-4 py-2 rounded">
                Agregar Permiso para el usuario
            </button>
            <button onclick="openPermisoModal()" class="bg-green-500 text-white px-4 py-2 rounded">
                Permiso
            </button>
            <button id="toggle-2fa-btn" class="bg-blue-500 text-white px-4 py-2 rounded" onclick="toggle2FA()">
                Cargando...
            </button>
        </div>
    </div>

    <!-- Listado de Categorías -->
    <div class="overflow-x-auto">
        <table class="w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Permiso</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($users as $user)
                    @foreach($user->permisos as $permiso)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ ($user->cargo =='Administrador')?'Administrador General':(($user->cargo =='Publico')?'Personalizado':$user->cargo)}}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $permiso->descripcion }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <form action="{{ route('detalle_permiso.delete',['id_permiso' => $permiso->id_permiso, 'id_user' => $user->id]) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>

</div>
<!-- Modal -->
<div id="userModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
            <h1 class="text-2xl font-bold mb-4">Crear Usuario</h1>
            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="mb-4">
                    <label for="cargo" class="block text-sm font-medium text-gray-700">Rol</label>
                    <select name="cargo" id="cargo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        <option value="Administrador">Administrador General</option>
                        <option value="Privilegio">Privilegios</option>
                        <option value="Comercial">Comercial</option>
                        <option value="Operacional">Operacional </option>
                        <option value="Consulta">Consulta</option>
                        <option value="Publico">Personalizado</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar Contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Cancelar</button>
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal de Edición -->
<div id="edit-modal" class="fixed z-10 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">​</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form action="#" method="POST" id="edit-user-form">
                @csrf
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start lg:flex-col">
                        <div class="w-full mt-3 text-center sm:mt-0 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Editar Usuario</h3>
                            <div class="mt-2">
                                <input type="hidden" name="_method" value="POST">
                                <div class="mb-4">
                                    <label for="edit-name" class="block text-sm font-medium text-gray-700">Nombre</label>
                                    <input type="text" name="name" id="edit-name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                </div>
                                <div class="mb-4">
                                    <label for="edit-email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" id="edit-email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                </div>
                                <div class="mb-4">
                                    <label for="edit-cargo" class="block text-sm font-medium text-gray-700">Rol</label>
                                    <select name="cargo" id="edit-cargo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                        <option value="Administrador">Administrador General</option>
                                        <option value="Privilegio">Privilegios</option>
                                        <option value="Comercial">Comercial</option>
                                        <option value="Operacional">Operacional </option>
                                        <option value="Consulta">Consulta</option>
                                        <option value="Publico">Personalizado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">Guardar Cambios</button>
                    <button class="bg-gray-500 text-white px-4 py-2 rounded mr-2" type="button" onclick="closeEditModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="permisoModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
            <h1 class="text-2xl font-bold mb-4">Listado de Permisos</h1>
            <!-- Botón para abrir el modal de creación de permisos -->
            <div class="flex justify-end py-2">
                <button type="button" onclick="openCreatePermisoModal()" class="bg-green-500 text-white px-4 py-2 rounded">Crear Permiso</button>
            </div>
            <!-- Listado de Permisos -->
            <div class="overflow-x-auto mb-4">
                <table class="w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="permisoList">
                        @foreach($permisos as $permiso)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $permiso->descripcion }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900" data-id="{{ $permiso->id_permiso }}" data-permiso="{{ $permiso }}" onclick="openEditPermisoModal(this)">Editar</a>
                                <form action="#" data-ids="{{ $permiso->id_permiso }}" method="POST" class="inline" onsubmit="deletePermiso(event, this);">
                                    @csrf
                                    <button type="submit"  class="text-red-600 hover:text-red-900">Eliminar</button>
                                </form>
                                
                            </td>
                        </tr>
                        @endforeach
                        @if(count($permisos) == 0)
                            <td colspan="2" class="text-center">No hay registros</td>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <button type="button" onclick="closePermisoModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Cancelar</button>
            </div>
        </div>
    </div>
</div>
<div id="createPermisoModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
            <h1 class="text-2xl font-bold mb-4">Crear Permiso</h1>
            <form id="createPermisoForm"  method="POST" action="#" onsubmit="submitCreatePermisoForm(event)">
                @csrf
                <div class="mb-4">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                    <input type="text" name="descripcion" id="descripcion" value="{{ old('descripcion') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeCreatePermisoModal();" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Cancelar</button>
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Crear Permiso</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="editarPermisoModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
            <h1 class="text-2xl font-bold mb-4">Crear Permiso</h1>
            <form id="editarPermisoForm"  method="POST" action="#" onsubmit="submitEditarPermisoForm(event)">
                @csrf
                <div class="mb-4">
                    <label for="descripcionEdit" class="block text-sm font-medium text-gray-700">Descripción</label>
                    <input type="text" name="descripcionEdit" id="descripcionEdit" value="{{ old('descripcion') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeEditarPermisoModal();" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Cancelar</button>
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Editar Permiso</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="permisoDetalleModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
            <h1 class="text-2xl font-bold mb-4">Agregar Permiso para el Usuario</h1>
            <form action="{{ route('detalle_permisos.store') }}" method="POST" id="addPermisoForm">
                @csrf
                <div class="mb-4">
                    <label for="user_id" class="block text-sm font-medium text-gray-700">Usuario</label>
                    <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        @foreach($users as $user)
                            @if($user->cargo == 'Publico' )
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="id_permiso" class="block text-sm font-medium text-gray-700">Permiso</label>
                    <select name="id_permiso" id="id_permiso" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        @foreach($permisos as $permiso)
                            <option value="{{ $permiso->id_permiso }}">{{ $permiso->descripcion }}</option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" name="estado" value="1">
                <div class="flex justify-end">
                    <button type="button" onclick="closeDetallePermisoModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Cancelar</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Agregar Permiso</button>
                </div>
            </form>
        </div>
    </div>
</div>
</x-app-layout>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Obtener el estado actual de 2FA al cargar la página
        $.ajax({
            url: "{{ route('status2fa') }}",
            method: 'GET',
            success: function(data) {
                const $btn = $('#toggle-2fa-btn');
                if (data.valor == "1") {
                    $btn.text('Desactivar 2FA');
                } else {
                    $btn.text('Activar 2FA');
                }
            }
        });
    });
    function toggle2FA(){
        $.ajax({
            url: "{{ route('toggle2fa') }}",
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(data) {
                const $btn = $('#toggle-2fa-btn');
                if (data.nuevoValor == "1") {
                    $btn.text('Desactivar 2FA');
                } else {
                    $btn.text('Activar 2FA');
                }
            },
            error: function() {
                alert('Error al cambiar el estado de 2FA.');
            }
        });
    }
    //MODAL DE CREACION DE USUARIO
    function openModal() {
        document.getElementById('userModal').classList.remove('hidden');
    }
    //FUNCION DE CERRAR MODAL DE CREACION DE USUARIO
    function closeModal() {
        document.getElementById('userModal').classList.add('hidden');
    }

    //MODAL DE EDICION DE USUARIO
    function openEditModal(element) {
        const user = JSON.parse(element.dataset.user);
        document.getElementById('edit-name').value = user.name;
        document.getElementById('edit-email').value = user.email;
        document.getElementById('edit-cargo').value = user.cargo;

        const form = document.getElementById('edit-user-form');
        form.action = `/usuarios/${user.id}/update`;

        document.getElementById('edit-modal').classList.remove('hidden');
    }

    //FUNCION DE CERRAR MODAL DE EDICION DE USUARIO
    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
//--------------------------------------------------------
    //MODAL  DE LISTA DE PERMISO MODAL
    function openPermisoModal() {
        document.getElementById('permisoModal').classList.remove('hidden');
    }
    //FUNCION DE CERRAR EL LISTADO DE PERMISO MODAL
    function closePermisoModal() {
        document.getElementById('permisoModal').classList.add('hidden');
    }

    //MODAL DE CREACION DE PERMISO Y CIERRA EL LISTADO DE PERMISO
    function openCreatePermisoModal() {
        document.getElementById('createPermisoModal').classList.remove('hidden');
        document.getElementById('permisoModal').classList.add('hidden');
    }

    //FUNCION DE CERRAR LA CREACION DE PERMISO
    function closeCreatePermisoModal() {
        document.getElementById('createPermisoModal').classList.add('hidden');
    }

    //FUNCION DE ACTIVACION DE LISTADO DE PERMISO
    // function openEditPermisoModal(element) {
        // var permiso = element.getAttribute('data-permiso');
        // Aquí puedes rellenar los campos del formulario de edición con la información del permiso.
        // openPermisoModal(); // Volver a abrir el modal de permisos después de la creación.
    // }

    //FUNCION PARA CREAR PERMISO Y TE ACTIVA LA FUNCION DE ABRIR LISTA PERMISO Y CIERRA FORMULARIO CREAR PERMISO
    function submitCreatePermisoForm(event) {
        event.preventDefault(); // Evita el envío normal del formulario

        let form = document.getElementById('createPermisoForm');
        let formData = new FormData(form);
            $.ajax({
            url: '{{ route("permisos.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    // Cierra el modal de creación
                    closeCreatePermisoModal();

                    // Actualiza la lista de permisos
                    addPermisoToList(response.permiso);

                    // Vuelve a abrir el modal de listado de permisos si es necesario
                    openPermisoModal();
                }
            },
            error: function(error) {
                console.log('Error:', error);
            }
        });
    }
    //FUNCION PARA ACTUALIZACION DE LA INFORMACION DEL LISTADO PERMISO
    function addPermisoToList(permiso) {
        let permisoList = document.getElementById('permisoList');
        let newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${permiso.descripcion}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="#" class="text-indigo-600 hover:text-indigo-900" data-permiso='${JSON.stringify(permiso)}' onclick="openEditPermisoModal(this)">Editar</a>
                <form action="#" data-ids="{{ $permiso->id_permiso }}" method="POST" class="inline" onsubmit="deletePermiso(event, this);">
                    @csrf
                    <button type="submit"  class="text-red-600 hover:text-red-900">Eliminar</button>
                </form>
            </td>
        `;
        permisoList.appendChild(newRow);
    }
    //-------------------------------------------------------------
    //MODAL  DE LISTA DE PERMISO MODAL
    // function openEditModal(element) {
    //     const user = JSON.parse(element.dataset.user);
    //     document.getElementById('edit-name').value = user.name;
    //     document.getElementById('edit-email').value = user.email;
    //     document.getElementById('edit-cargo').value = user.cargo;

    //     const form = document.getElementById('edit-user-form');
    //     form.action = `/usuarios/${user.id}/update`;

    //     document.getElementById('edit-modal').classList.remove('hidden');
    // }
    function openEditPermisoModal(element) {
        let permisoId = element.getAttribute('data-id');
        const permiso = JSON.parse(element.dataset.permiso);

        document.getElementById('descripcionEdit').value = permiso.descripcion;
        document.getElementById('editarPermisoForm').dataset.permisoId = permiso.id_permiso;

        document.getElementById('editarPermisoModal').classList.remove('hidden');
    }
    function submitEditarPermisoForm(event) {
        event.preventDefault(); // Evita el envío normal del formulario

        let form = document.getElementById('editarPermisoForm');
        let formData = new FormData(form);

        let permisoId = form.dataset.permisoId;
        let url = '{{ route("permisos.update", ":permiso") }}';
        url = url.replace(':permiso', permisoId);
            $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    // Cierra el modal de creación
                    closeEditarPermisoModal();

                    // Actualiza la lista de permisos
                    updatePermisoInList(response.permiso);

                    // Vuelve a abrir el modal de listado de permisos si es necesario
                    openPermisoModal();
                }
            },
            error: function(error) {
                console.log('Error:', error);
            }
        });
    }
    function closeEditarPermisoModal() {
        document.getElementById('editarPermisoModal').classList.add('hidden');
    }
    function updatePermisoInList(permiso) {
        // Encuentra la fila en la tabla que corresponde al permiso actualizado
        let permisoRow = document.querySelector(`a[data-id="${permiso.id_permiso}"]`).closest('tr');
        if (permisoRow) {
            // Actualiza la descripción del permiso en la fila
            permisoRow.querySelector('td:first-child').textContent = permiso.descripcion;

            // Actualiza el enlace de edición con el nuevo objeto de permiso
            let editLink = permisoRow.querySelector('a[data-permiso]');
            editLink.setAttribute('data-permiso', JSON.stringify(permiso));
        }
    }
    function deletePermiso(event, form) {
        event.preventDefault();

        // Mostrar el cuadro de confirmación
        let userConfirmed = confirm('¿Desea eliminar este permiso?');

        if (userConfirmed) {
            let formData = new FormData(form);

            let permisoId = form.getAttribute('data-ids');
            let url = '{{ route("permisos.delete", ":permiso") }}';
            url = url.replace(':permiso', permisoId);

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        console.log(response)
                        // Eliminar la fila correspondiente de la lista
                        let permisoRow = document.querySelector('tr td a[data-id="'+response.id_permiso+'"]').closest('tr');
                        if (permisoRow) {
                            permisoRow.remove();
                        }

                        // Puedes mostrar un mensaje de éxito si lo deseas
                    }
                },
                error: function(error) {
                    console.log('Error:', error);
                }
            });
        }
    }
    // Escuchar cuando el modal se cierra
    $('#permisoModal').on('hidden.bs.modal', function () {
        // Ejecutar alguna acción cuando el modal se cierra (si es necesario)
    });

    // Escuchar cuando el modal se vuelve a abrir
    $('#permisoModal').on('show.bs.modal', function () {
        // Actualiza la lista de permisos
        fetchPermisoList();
    });
    
    function fetchPermisoList() {
        $.ajax({
            url: '{{ route("permisos.store") }}', // Ajusta la ruta según sea necesario
            method: 'GET',
            success: function(response) {
                let permisoList = $('#permisoList');
                permisoList.empty(); // Limpiar la lista actual

                // Agregar los permisos actualizados
                response.permisos.forEach(function(permiso) {
                    let row = `
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${permiso.descripcion}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900" data-id="${permiso.id_permiso}" onclick="openEditPermisoModal(this)">Editar</a>
                                <form action="#" data-ids="{{ $permiso->id_permiso }}" method="POST" class="inline" onsubmit="deletePermiso(event, this);">
                                    @csrf
                                    <button type="submit"  class="text-red-600 hover:text-red-900">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    `;
                    permisoList.append(row);
                });
            },
            error: function(error) {
                console.log('Error al obtener la lista de permisos:', error);
            }
        });
    }
    function openDetallePermisoModal() {
        document.getElementById('permisoDetalleModal').classList.remove('hidden');
    }

    function closeDetallePermisoModal() {
        document.getElementById('permisoDetalleModal').classList.add('hidden');
        location.reload(); // Esto recarga la página al cerrar el modal

    }
    $('#detallePermisoForm').on('submit', function(event) {
        event.preventDefault();

        $.ajax({
            url: '{{ route("detalle_permisos.store") }}', // Ajusta la ruta según sea necesario
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    closePermisoUserModal();
                    // Puedes agregar lógica aquí para actualizar la lista de permisos de usuario si es necesario.
                }
            },
            error: function(error) {
                console.log('Error:', error);
            }
        });
    });
</script>