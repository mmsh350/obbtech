<!DOCTYPE html>
<html lang="en"
      class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible"
          content="IE=edge">
    <meta name="description"
          content="Transaction Receipt for 360Verify Services">
    <meta name="author"
          content="360Verify">
    <title>360Verify - @yield('title')</title>
    <!-- fav icon -->
    <link rel="icon"
          href="{{ asset('assets/images/img/logo.png') }}"
          type="image/x-icon">

    <!-- Scripts & Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap"
          rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            deep: '#0f172a',
                            vibrant: '#6366f1',
                            accent: '#10b981'
                        }
                    },
                    fontFamily: {
                        outfit: ['Outfit', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        h1,
        h2,
        h3,
        h4,
        .font-heading {
            font-family: 'Outfit', sans-serif;
        }

        /* Essential print styles to hide buttons and clean up the visual for printing */
        @media print {
            body {
                background-color: white !important;
            }

            .no-print {
                display: none !important;
            }

            #receipt {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 p-4 text-slate-800 antialiased sm:p-8">

    @yield('content')

    <script>
        // Initialize Lucide Icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>

    @stack('scripts')
</body>

</html>
