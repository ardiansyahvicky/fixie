<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Fixie Bikers') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Basic SEO -->
    <meta name="description" content="Fixie Bikers — toko & komunitas sepeda fixie. Jual sepeda, servis, dan aksesori.">
    <meta name="keywords" content="fixie,fixie bikers,sepeda fixie,toko sepeda,komunitas sepeda">

    <!-- JSON-LD (placeholders can be updated) -->
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "BicycleStore",
      "name": "Fixie Bikers",
      "image": "{{ asset('images/fixie-logo.png') }}",
      "url": "{{ url('/') }}",
      "telephone": "[TELEPON]",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "[ALAMAT]",
        "addressLocality": "[KOTA]",
        "addressRegion": "[PROVINSI]",
        "postalCode": "[KODE_POS]",
        "addressCountry": "ID"
      }
    }
    </script>

    <!-- Stylesheet (public/css/style.css) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
    /* Small helpers to match screenshot spacing if CSS missing */
    html,body{height:100%;}
    .container{display:flex;flex-direction:column;align-items:center;justify-content:center;height:100vh;padding:24px}
    </style>
</head>
<body>
    <main>
        @hasSection('content')
            @yield('content')
        @else
            <div class="container">
                <div class="logo">
                    <!-- Place your logo at public/images/fixie-logo.png -->
                    <img src="{{ asset('images/fixie-logo.png') }}" alt="Fixie Bikers logo" onerror="this.style.display='none'">
                </div>
                <img src="{{ asset('images/cc (1).jpg') }}" alt="Welcome illustration" class="illustration" onerror="this.style.display='none'" style="width: 30%; border-radius: 100%;">
                <div class="buttons" style="margin-top:36px;">
                    <button id="signIn" class="js-signin">Sign in</button>
                    <button id="signUp" class="js-signup">Sign up</button>
                </div>
            </div>
        @endif
    </main>

    <!-- App script (public/js/script.js) -->
    <script src="{{ asset('js/script.js') }}" defer></script>
</body>
</html>
