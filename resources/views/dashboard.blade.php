<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - École</title>
    <!-- TailwindCSS CDN -->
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

    <!-- Contenu principal -->
    <div class="flex-1 flex flex-col">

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

        <!-- Zone centrale -->
        <main class="p-6">
            <!--Phrase d'accueil -->
            <div style="margin-bottom: 50px">
                <h4 style="font-size: 25px; font-weight: 600;">Tableau de bord, Vue d'ensemble.</h4>
            </div>
            <!-- Cards statistiques -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="{{ route('list.user') }}">
                    <div class="text-white p-6 rounded-lg shadow flex items-center" style="background-color: #17b1e5; gap: 33px;">
                        <i class="fa-solid fa-user" style="font-size: 93px;"></i>
                        <div>
                            <div class="text-sm" style="font-size: 27px; margin-bottom: 15px;">Users</div>
                            <div class="text-2xl font-bold" style="font-size: 36px;">{{ $usersCount }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('voyages.index') }}">
                    <div class="text-white p-6 rounded-lg shadow flex items-center" style="background-color: #f5913b; gap: 33px;">
                        <i class="fa-solid fa-route" style="font-size: 93px;" ></i>
                        <div>
                            <div class="text-sm" style="font-size: 27px; margin-bottom: 18px;">Voyages</div>
                            <div class="text-2xl font-bold" style="font-size: 36px;">{{ $voyagesCount }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{route('agence.index')}}">
                    <div class="bg-green-500 text-white p-6 rounded-lg shadow flex items-center" style="gap: 33px;">
                        <i class="fa-solid fa-building-columns " style="font-size: 93px;"></i>
                        <div>
                            <div class="text-sm" style="font-size: 27px; margin-bottom: 18px;">Agence</div>
                            <div class="text-2xl font-bold" style="font-size: 36px;">{{ $agencesCount }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{route('bus.index')}}">
                    <div class="bg-yellow-400 text-white p-6 rounded-lg shadow flex items-center" style="gap: 33px;">
                        <i class="fa-solid fa-bus" style="font-size: 93px;"></i>
                        <div>
                            <div class="text-sm" style="font-size: 27px; margin-bottom: 15px;">Bus</div>
                            <div class="text-2xl font-bold" style="font-size: 36px;">{{ $busesCount }}</div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Voyage récents et Utilisateurs récents -->
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6 items-start" style="margin-top: 70px">
                <!-- Voyage récents -->
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold mb-4">Voyages Récents</h2>
                    <div class="mt-6 mb-8">
                        <form class="flex flex-wrap gap-4">
                            <input id="searchTrajet" type="text"
                                placeholder="Rechercher par trajet"
                                class="border-b border-gray-200 outline-none w-full sm:w-auto">
                            <input id="searchAgence" type="text"
                                placeholder="Rechercher par agence"
                                class="border-b border-gray-200 outline-none w-full sm:w-auto">
                            <input id="searchDate" type="text"
                                placeholder="Rechercher par date"
                                class="border-b border-gray-200 outline-none w-full sm:w-auto">
                        </form>
                    </div>
                    <table class="w-full text-left" id="voyageTable">
                        <thead>
                            <tr class="text-gray-500 text-sm">
                                <th>Trajet</th>
                                <th>Nombre de client</th>
                                <th>Bus</th>
                                <th>Agence</th>
                                <th>Date</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($voyages as $voyage)
                            @php
                                $date = \Carbon\Carbon::parse($voyage->date_depart);

                                if($date->isToday()) {
                                    $statut = "Aujourd'hui";
                                    $color = "text-green-600";
                                } elseif($date->isFuture()) {
                                    $statut = "En attente";
                                    $color = "text-orange-500";
                                } else {
                                    continue;
                                }
                            @endphp
                            <tr class="border-t">
                                <!-- TRAJET -->
                                <td class="pb-3 pt-3">{{ $voyage->trajet }}</td>
                                <!-- CLIENTS -->
                                <td>
                                    {{ $voyage->clients->count() }}
                                </td>
                                <!-- BUS -->
                                <td>
                                    {{ $voyage->bus->numero_bus ?? 'N/A' }}
                                </td>
                                <!-- AGENCE -->
                                <td>
                                    {{ $voyage->agence->ville ?? 'N/A' }}
                                </td>
                                <!-- DATE -->
                                <td>
                                    {{ $voyage->date_depart }}
                                </td>
                                <!-- STATUT -->
                                <td class="{{ $color }} font-semibold">
                                    {{ $statut }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Utilisateurs récents -->
                <!--
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold mb-4">Utilisateurs Récents</h2>
                    <ul class="space-y-2">
                        @forelse($todayUsers as $user)
                            <li class="flex justify-between items-center border-b py-2">
                                <span>{{ $user->nom }} {{ $user->prenom }}</span>
                                <span>{{ $user->role->alias ?? 'N/A' }}</span>
                                <span>{{ $user->created_at->format('d/m/Y') }}</span>
                            </li>
                        @empty
                            <li class="text-gray-500">
                                Aucun utilisateur aujourd’hui
                            </li>
                        @endforelse

                    </ul>
                </div> -->
            </div>
        </main>
    </div>
</div>


<script>
function toggleProfileMenu(event) {
    event.stopPropagation();

    const menu = document.getElementById('profile-dropdown');

    if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
    } else {
        menu.classList.add('hidden');
    }
}

// fermer si clic ailleurs
document.addEventListener('click', function () {
    document.getElementById('profile-dropdown').classList.add('hidden');
});

const trajetInput = document.getElementById("searchTrajet");
const agenceInput = document.getElementById("searchAgence");
const dateInput = document.getElementById("searchDate");

const table = document.getElementById("voyageTable");
const rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");

function filterTable() {

    const trajet = trajetInput.value.toLowerCase();
    const agence = agenceInput.value.toLowerCase();
    const date = dateInput.value.toLowerCase();

    for (let i = 0; i < rows.length; i++) {

        const trajetCell = rows[i].cells[0].textContent.toLowerCase();
        const agenceCell = rows[i].cells[3].textContent.toLowerCase();
        const dateCell = rows[i].cells[4].textContent.toLowerCase();

        if (
            trajetCell.includes(trajet) &&
            agenceCell.includes(agence) &&
            dateCell.includes(date)
        ) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}

trajetInput.addEventListener("keyup", filterTable);
agenceInput.addEventListener("keyup", filterTable);
dateInput.addEventListener("keyup", filterTable);
</script>
</body>
</html>
