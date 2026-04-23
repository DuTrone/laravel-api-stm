<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/heroicons@2.0.13/dist/outline.min.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Heroicons pour les icônes outline -->
    <script src="https://unpkg.com/heroicons@2.0.13/dist/outline.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="bg-gray-50 font-sans" style="font-family: 'Poppins', sans-serif;">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col">
            <div class="flex items-center justify-center h-20">
                <img src="/img/logo-mini.png" alt="Logo école" class="h-10">
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center p-2 text-black-700 hover:bg-gray-100 rounded" style="align-items: center; gap: 10px;">
                    <i class="fa-solid fa-house" style="color:#17b1e5;"></i> Dashboard
                </a>
                <a href="{{ route('list.user') }}" class="flex items-center p-2 text-black-700 hover:bg-gray-100 rounded" style="align-items: center; gap: 10px">
                    <i class="fa-solid fa-user" style="color:#17b1e5;"></i> Users
                </a>
                <a href="{{ route('roles.index') }}" class="flex items-center p-2 text-black-700 hover:bg-gray-100 rounded" style="align-items: center; gap: 10px">
                    <i class="fa-solid fa-user-shield" style="color:#17b1e5;"></i> Role
                </a>
                <a href="{{route('agence.index')}}" class="flex items-center p-2 text-black-700 hover:bg-gray-100 rounded" style="align-items: center; gap: 10px">
                    <i class="fa-solid fa-building-columns" style="color:#17b1e5;"></i> Agence
                </a>
                <a href="{{ route('voyages.index') }}" class="flex items-center p-2 text-black-700 hover:bg-gray-100 rounded" style="align-items: center; gap: 10px">
                    <i class="fa-solid fa-route" style="color:#17b1e5;"></i> Voyage
                </a>
                <a href="{{route('bus.index')}}" class="flex items-center p-2 text-black-700 hover:bg-gray-100 rounded" style="align-items: center; gap: 10px">
                    <i class="fa-solid fa-bus" style="color:#17b1e5;"></i> Bus
                </a>
            </nav>
            <div class="p-4 border-t border-gray-200">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="align-items: center; justify-content: space-between; color:black;"
                        class="flex items-center text-gray-700 hover:text-red-600 w-full text-left">
                        Déconnexion <i class="fa-solid fa-power-off"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- CONTENT -->
        <div class="flex-1 flex flex-col" style="font-family: 'Poppins', sans-serif;" >

            <!-- Topbar -->
            <header class="flex items-center justify-end px-6 h-16 relative">
                <!-- USER BUTTON -->
                <button onclick="toggleProfileMenu(event)" style="background-color: #17b1e5; "
                    class=" text-white w-10 h-10 flex items-center justify-center rounded-full font-bold transition">
                    {{ strtoupper(substr(Auth::user()->nom, 0, 1)) }}
                </button>
                <!-- DROPDOWN -->
                <div id="profile-dropdown"
                    class="hidden absolute right-6 top-14 w-56 bg-white shadow-lg rounded-lg border p-4 z-50">
                    <div class="mb-2" style="text-align: center; font-size: 16px; font-style: italic">
                        <div class="font-semibold text-gray-800">
                            {{ Auth::user()->nom }} {{ Auth::user()->prenom }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ Auth::user()->email }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="background-color: #17b1e5; height: 38px; border-radius: 23px; font-size: 14px; font-weight: 500; letter-spacing: 1px;"
                            class="w-full mt-3  text-white py-2 rounded  transition">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </header>

            <!-- MAIN -->
            <main class="p-6">

                <div>
                    <h4 style="font-size: 28px; font-weight: 500;">Liste des utilisateurs</h4>

                    <div style="margin-top:10px; font-size:14px;">
                        <a href="{{ route('dashboard') }}" style="color:#17b1e5;">Dashboard</a>
                        <span style="margin:0 6px;">/</span>
                        <span style="color:#6b7280;">Liste des utilisateurs</span>
                    </div>
                </div>

                <!-- BUTTON -->
                @php
                    $isAdmin = Auth::check() && optional(Auth::user()->role)->alias === 'admin';
                @endphp
                <div class="flex justify-end mb-4">
                    @if($isAdmin)
                        <a href="{{ route('add.user') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                            Ajouter un utilisateur
                        </a>
                    @else
                        <button onclick="openWarningModal()" class="bg-blue-600 text-white px-4 py-2 rounded">
                            Ajouter un utilisateur
                        </button>
                    @endif
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto bg-white rounded shadow">
                    <table class="w-full text-sm">

                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="p-3 text-left">Pseudo</th>
                                <th class="p-3 text-left">Nom</th>
                                <th class="p-3 text-left">Email</th>
                                <th class="p-3 text-left">Rôle</th>
                                <th class="p-3 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($users as $user)
                            @if($user->id !== Auth::id())
                            <tr class="border-b hover:bg-gray-50">

                                <!-- PSEUDO -->
                                <td class="p-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($user->nom, 0, 1)) }}
                                    </div>
                                </td>

                                <!-- NOM COMPLET -->
                                <td class="p-3">
                                    {{ $user->nom }} {{ $user->prenom }}
                                </td>

                                <!-- EMAIL -->
                                <td class="p-3">
                                    {{ $user->email }}
                                </td>

                                <!-- ROLE -->
                                <td class="p-3">
                                    @if($user->role)
                                        <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                            {{ $user->role->label }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>

                                <!-- ACTIONS -->
                                <td class="p-3 text-center">
                                    @php
                                        $isAdmin = Auth::check() && optional(Auth::user()->role)->alias === 'admin';
                                    @endphp
                                    {{-- EDIT --}}
                                    @if($isAdmin)
                                        <a href="{{ route('users.edit', $user->id) }}"
                                        class="text-blue-600 hover:text-blue-800 text-lg">
                                            ✏️
                                        </a>
                                    @else
                                        <button type="button"
                                                onclick="openWarningModal()"
                                                class="text-blue-300 text-lg">
                                            ✏️
                                        </button>
                                    @endif
                                    {{-- DELETE --}}
                                    @if($isAdmin)
                                        <button type="button"
                                                onclick="openDeleteModal({{ $user->id }})"
                                                class="text-red-600 ml-2 hover:text-red-800 text-lg">
                                            🗑️
                                        </button>
                                    @else
                                        <button type="button"
                                                onclick="openWarningModal()"
                                                class="text-red-300 ml-2 text-lg">
                                            🗑️
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{-- Modal avertissement --}}
                <div id="warning-modal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50">
                    <div class="bg-white rounded-xl p-6 w-96 text-center shadow-xl animate-fadeIn">
                        <div class="text-red-600 text-3xl mb-2">⚠️</div>
                        <h2 class="text-lg font-bold mb-2 text-red-600">
                            Accès refusé
                        </h2>
                        <p class="mb-5 text-gray-600">
                            Seul l’administrateur peut effectuer cette action.
                        </p>
                        <button onclick="closeWarningModal()"
                                class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Fermer
                        </button>
                    </div>
                </div>

                {{-- Modal suppression --}}
                <div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50">
                    <div class="bg-white rounded-xl p-6 w-96 text-center shadow-xl">
                        <div class="text-red-600 text-3xl mb-2">🗑️</div>
                        <h2 class="text-lg font-bold mb-2 text-red-600">
                            Confirmation de suppression
                        </h2>
                        <p class="mb-5 text-gray-600">
                            Voulez-vous vraiment supprimer cet utilisateur ?
                        </p>
                        <div class="flex justify-center gap-3">
                            <button onclick="closeDeleteModal()"
                                    class="px-4 py-2 bg-gray-300 text-black rounded-lg hover:bg-gray-400">
                                Annuler
                            </button>
                            <button onclick="submitDelete()"
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <form id="deleteForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        let deleteUserId = null;

        function openWarningModal() {
            const modal = document.getElementById('warning-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeWarningModal() {
            const modal = document.getElementById('warning-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openDeleteModal(id) {
            deleteUserId = id;
            const modal = document.getElementById('delete-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            deleteUserId = null;
            const modal = document.getElementById('delete-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitDelete() {
            const form = document.getElementById('deleteForm');
            form.action = `/users/${deleteUserId}`;
            form.submit();
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>
