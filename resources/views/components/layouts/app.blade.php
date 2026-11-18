<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-clip">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SAURAN · Kwartir Cabang Gerakan Pramuka Kabupaten Bogor' }}</title>
    
    <meta name="description" content="SAURAN (Sistem Analisis Unggulan Ranting) - Website resmi evaluasi dan penilaian Kwartir Ranting Tergiat Gerakan Pramuka Kwarcab Kabupaten Bogor.">
    <link rel="shortcut icon" href="{{ asset('images/logo_sauran.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>
<body class="bg-alabaster text-stone-900 font-sans antialiased min-h-dvh overflow-x-clip selection:bg-sage selection:text-white"
      x-data="{
          loginModalOpen: {{ (session('login_feedback') && !session('login_feedback')['success']) || $errors->any() ? 'true' : 'false' }},
          activeRole: @js(session('login_feedback')['role'] ?? 'kwarran'),
          kwarranSearch: '',
          selectedKwarran: @js(old('kwarran_id', '')),
          selectedKwarranName: '',
          kwarranDropdownOpen: false,
          mobileMenuOpen: false,
          showPassword: false,
          isSubmitting: false,
          kwarrans: @js($kwarranList ?? []),
          captchaSvg: '',
          captchaLoading: false,
          async refreshCaptcha() {
              this.captchaLoading = true;
              try {
                  const res = await fetch('{{ route('captcha.refresh') }}', {
                      headers: {
                          'Accept': 'application/json',
                          'X-Requested-With': 'XMLHttpRequest',
                      },
                  });
                  const data = await res.json();
                  if (data && data.svg) {
                      this.captchaSvg = data.svg;
                  }
              } catch (e) {
                  console.error('Failed to load captcha', e);
              } finally {
                  this.captchaLoading = false;
              }
          },
          toastMessage: @js(session('toast') ?? ''),
          showToast: {{ session('toast') ? 'true' : 'false' }},
          toastTimeout: null,
          init() {
              if (this.selectedKwarran && this.kwarrans.length) {
                  const match = this.kwarrans.find(k => k.id === this.selectedKwarran);
                  if (match) this.selectedKwarranName = match.name;
              }
              this.refreshCaptcha();
              if (this.showToast) {
                  clearTimeout(this.toastTimeout);
                  this.toastTimeout = setTimeout(() => { this.showToast = false; }, 1800);
              }
          },
          notify(msg) {
              this.toastMessage = msg;
              this.showToast = true;
              clearTimeout(this.toastTimeout);
              this.toastTimeout = setTimeout(() => { this.showToast = false; }, 1800);
          },
          openLoginWithKwarran(k) {
              this.activeRole = 'kwarran';
              this.selectedKwarran = k.id;
              this.selectedKwarranName = k.name;
              this.kwarranDropdownOpen = false;
              this.loginModalOpen = true;
              this.notify('Kwarran ' + k.name.replace('Kwarran ', '') + ' dipilih');
          },
          get filteredKwarrans() {
              if (!this.kwarranSearch.trim()) return this.kwarrans;
              const q = this.kwarranSearch.toLowerCase();
              return this.kwarrans.filter(k => k.name.toLowerCase().includes(q) || k.district.toLowerCase().includes(q));
          },
          selectKwarran(k) {
              this.selectedKwarran = k.id;
              this.selectedKwarranName = k.name;
              this.kwarranDropdownOpen = false;
          }
      }"
      @open-login.window="openLoginWithKwarran($event.detail)"
      @open-asesor-login.window="activeRole = 'asesor'; loginModalOpen = true"
      @notify.window="notify($event.detail)"
      @keydown.escape.window="loginModalOpen = false; mobileMenuOpen = false; kwarranDropdownOpen = false">

    @include('components.layouts.partials.navigation')

    <main>
        {{ $slot }}
    </main>

    @include('components.layouts.partials.footer')

    @include('components.layouts.partials.toast')

    @include('components.layouts.partials.login-dialog')

</body>
</html>
