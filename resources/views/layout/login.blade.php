<!DOCTYPE html>
<html class="h-full" data-theme="true" data-theme-mode="light" dir="ltr" lang="fr">
<head>
  <title>Connexion </title>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport"/>
  <link href="assets/vendors/keenicons/styles.bundle.css" rel="stylesheet"/>
  <link href="assets/css1/styles.css" rel="stylesheet"/>
  <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" sizes="32x32" />
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" sizes="192x192" />
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicon.png') }}" />
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.ico') }}" type="image/x-icon" />

    <style>
        body {
            background-image: url("{{ asset('img/bgggg C 1.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .stm-fom{
            margin-top: 180px
        }
    </style>
</head>
<body>
  <div class="stm-fom flex items-center justify-center grow bg-center bg-no-repeat page-bg">
    <div class="card max-w-[370px] w-full">
      <form method="POST" action="{{ route('login.post') }}" class="card-body flex flex-col gap-5 p-10" id="sign_in_form">
        @csrf
        <div class="text-center mb-2.5">
          <h3 class="text-lg font-medium text-gray-900 leading-none mb-2.5">Se connecter</h3>
        </div>

        <div class="flex flex-col gap-1">
          <label class="form-label font-normal text-gray-900">Email</label>
          <input class="input" name="email" placeholder="email@email.com" type="email" value="{{ old('email') }}"/>
          @error('email')
            <span class="text-red-500 text-sm" style="color: red;">{{ $message }}</span>
          @enderror
        </div>

        <div class="flex flex-col gap-1">
          <div class="flex items-center justify-between gap-1">
            <label class="form-label font-normal text-gray-900">Mot de passe</label>
          </div>
          <div class="input" data-toggle-password="true">
            <input name="password" placeholder="Entrer le mot de passe" type="password"/>

            <button class="btn btn-icon" data-toggle-password-trigger="true" type="button">
              <i class="ki-filled ki-eye text-gray-500 toggle-password-active:hidden"></i>
              <i class="ki-filled ki-eye-slash text-gray-500 hidden toggle-password-active:block"></i>
            </button>
          </div>
            @error('password')
              <span class="text-red-500 text-sm" style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <label class="checkbox-group">
          <input class="checkbox checkbox-sm" name="remember" type="checkbox"/>
          <span class="checkbox-label">Souviens-toi de moi</span>
        </label>

        <button class="btn btn-primary flex justify-center grow" type="submit">
          Se connecter
        </button>
      </form>
    </div>
  </div>

  <script src="assets/js1/core.bundle.js"></script>
</body>
</html>
