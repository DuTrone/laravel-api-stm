<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>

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
            <main class="grow content pt-5" id="content" role="content">

                <div class="flex items-center justify-center grow bg-center bg-no-repeat page-bg">
                    <div class="card w-full max-w-5xl" style="border-radius: 27px; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);">

                        <form method="POST" action="{{ route('users.store') }}" class="card-body p-10">
                            @csrf
                            <div class="text-center mb-8">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2" style="font-size:26px;font-weight:900;color:#f5913b;">
                                    Ajouter un utilisateur
                                </h3>
                                <span class="text-gray-700" style="font-size:15px;color:#777;">
                                    Créer un nouveau compte utilisateur
                                </span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Nom --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Nom</label>
                                    <input type="text" name="nom" value="{{ old('nom') }}" style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;" required>
                                    @error('nom')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- Prenom --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Prénom</label>
                                    <input type="text" name="prenom" value="{{ old('prenom') }}" style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;" required>
                                    @error('prenom')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- Email FULL WIDTH --}}
                                <div class="flex flex-col gap-1 md:col-span-2">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" style="width:100%;padding:10px 12px;border-radius:8px;border:1px solid #ddd;font-size:14px;" required>
                                    @error('email')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- Téléphone --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Téléphone</label>
                                    <input type="number" name="telephone" value="{{ old('telephone') }}" style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;" required>
                                    @error('telephone')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Rôle --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Rôle</label>
                                    <select name="role" style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;" required>
                                        <option value=""></option>
                                            @foreach($roles as $role)
                                        <option value="{{ $role->id }}">
                                            {{ $role->label }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- Mot de passe --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Mot de passe</label>
                                    <input type="password" name="password" style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;" required>
                                    @error('password')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- Confirmation --}}
                                <div class="flex flex-col gap-1">
                                    <label class="form-label text-gray-900" style="font-size: 14px; font-weight: 500; color: #444;">Confirmer le mot de passe</label>
                                    <input type="password" name="password_confirmation" style="border-radius:8px;padding:10px 12px;border:1px solid #ddd;font-size:14px;" required>
                                </div>
                            </div>

                            {{-- Bouton --}}
                            <div class="flex justify-center mt-4">
                                <button type="submit" style="padding:12px 35px; font-size:16px; border:none; border-radius:8px; background:#17b1e5; color:white; font-weight:500; cursor:pointer;">
                                    Ajouter
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>
