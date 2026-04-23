<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un voyage</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/heroicons@2.0.13/dist/outline.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        input:focus,
        select:focus {
            border-color: #17b1e5!important;
            outline: none;
            box-shadow: 0 0 0 3px rgba(23, 177, 229, 0.1);
        }
    </style>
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
        <div class="flex-1 flex flex-col" style="font-family: 'Poppins', sans-serif;">
            <main class="grow pt-5">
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

                <div class="flex items-center justify-center">
                    <div class="card w-full max-w-5xl" style="border-radius: 27px; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);">

                        <form method="POST" action="{{ route('voyages.store') }}"
                            class="card-body p-10">

                            @csrf

                            <div class="text-center mb-8">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2" style="font-size:26px;font-weight:900;color:#f5913b;">
                                    Ajouter un voyage
                                </h3>
                                <span class="text-gray-700" style="font-size:15px;color:#777;">
                                    Créer un nouveau voyage
                                </span>
                            </div>

                            <!-- GRID -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                {{-- Ville départ --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Ville départ</label>
                                    <input class="input" type="text" name="ville_depart"
                                        placeholder="Ville de départ"
                                        value="{{ old('ville_depart') }}" required style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;">
                                    @error('ville_depart')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Ville arrivée --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Ville arrivée</label>
                                    <input class="input" type="text" name="ville_arrivee"
                                        placeholder="Ville d'arrivée"
                                        value="{{ old('ville_arrivee') }}" required style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;">
                                    @error('ville_arrivee')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Trajet --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Trajet</label>
                                    <input class="input" type="text" name="trajet"
                                        placeholder="Ex: Casablanca → Rabat"
                                        value="{{ old('trajet') }}" required style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;">
                                    @error('trajet')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Date départ --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Date départ</label>
                                    <input class="input" type="date" name="date_depart"
                                        value="{{ old('date_depart') }}" required style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;">
                                    @error('date_depart')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- Heure départ --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">
                                        Heure de départ
                                    </label>
                                    <input class="input" type="time" name="heure_depart" value="{{ old('heure_depart') }}" required style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;">

                                    @error('heure_depart')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Prix --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Prix</label>
                                    <input class="input" type="number" step="0.01" name="prix"
                                        placeholder="0.00"
                                        value="{{ old('prix') }}" required style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;">
                                    @error('prix')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Bus --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Bus</label>
                                    <select name="bus_id" class="input" required style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;">
                                        <option value="">-- Choisir un bus --</option>
                                        @foreach($buses as $bus)
                                            <option value="{{ $bus->numero_bus }}">
                                                {{ $bus->name ?? '' . $bus->numero_bus }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('bus_id')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Agence --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Agence</label>
                                    <select name="agence_id" class="input" required style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;">
                                        <option value="">-- Choisir une agence --</option>
                                        @foreach($agences as $agence)
                                            <option value="{{ $agence->ville }}">
                                                {{ $agence->nom ?? '' . $agence->ville }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agence_id')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <!-- BUTTON -->
                            <div class="flex justify-center mt-6">
                                <button class="btn btn-primary px-12" type="submit" style="padding:12px 35px; font-size:16px; border:none; border-radius:8px; background:#17b1e5; color:white; font-weight:500; cursor:pointer;">
                                    Ajouter
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </main>

        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
