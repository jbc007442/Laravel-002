<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .tab-button.active {
                background-color: #d1d5db; /* Tailwind's gray-300 */
            }

            .tab-content.hidden {
                display: none;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow ">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
    const tabs = document.querySelectorAll(".tab-button");
    const tabContents = document.querySelectorAll(".tab-content");

    tabs.forEach((tab) => {
        tab.addEventListener("click", () => {
            // Remove active class and reset transform on all tabs
            tabs.forEach((t) => t.classList.remove("active"));

            // Hide all tab contents with animation
            tabContents.forEach((content) => {
                content.classList.add("hidden"); // Ensure hidden is applied first
                content.style.opacity = "0";
                content.style.transform = "translateX(100%) rotateY(-90deg)";
            });

            // Activate the clicked tab
            tab.classList.add("active");

            // Activate the corresponding tab content
            const target = tab.id.replace("-tab", "-content");
            const activeContent = document.getElementById(target);

            // Ensure content is visible before animating
            activeContent.classList.remove("hidden");
            setTimeout(() => {
                activeContent.style.transition = "transform 0.6s ease, opacity 0.6s ease";
                activeContent.style.opacity = "1";
                activeContent.style.transform = "translateX(0) rotateY(0deg)";
            }, 10); // Delay to ensure the transition effect is applied
        });
    });
});

    </script>


</html>
