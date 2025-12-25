<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BudgetApp</title>

    <!-- Manifest pour PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1E40AF">

    <!-- CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/serviceworker.js')
                .then(() => console.log('Service Worker enregistré'))
                .catch(err => console.log(err));
        }
    </script>

    @include('layouts.navigation')

    <main class="p-4">
        {{ $slot }}
    </main>
    <script>
let deferredPrompt;

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;

    const btn = document.createElement('button');
    btn.innerText = "Installer BudgetApp";
    btn.className = "fixed bottom-5 right-5 bg-indigo-600 text-white px-4 py-2 rounded shadow-lg z-50";
    document.body.appendChild(btn);

    btn.addEventListener('click', async () => {
        deferredPrompt.prompt();
        const choiceResult = await deferredPrompt.userChoice;
        console.log(choiceResult.outcome);
        deferredPrompt = null;
        btn.remove();
    });
});
</script>
<script>
if('serviceWorker' in navigator){
    navigator.serviceWorker.register('/serviceworker.js')
    .then(() => console.log('Service Worker enregistré'));
}
</script>
<link rel="manifest" href="/manifest.json">


</body>
</html>
