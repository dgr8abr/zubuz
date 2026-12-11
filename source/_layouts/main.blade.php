<!DOCTYPE html>
<html lang="{{ $page->language ?? 'en' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="canonical" href="{{ $page->getUrl() }}">
        <meta name="description" content="{{ $page->description }}">
        <title>{{ $page->title }}</title>
        @viteRefresh()
        <link rel="stylesheet" href="{{ vite('source/_assets/css/main.css') }}">
<link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">

        <script defer type="module" src="{{ vite('source/_assets/js/main.js') }}"></script>
        <!-- Calendly link widget begin -->
<script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
    </head>
 <body class="antialiased bg-gray-100">
 @yield('body')


<!-- Calendly link widget end -->


<script type="text/javascript" src="https://calendly.com" async></script>


<script>

const backdrop = document.getElementById('modalBackdrop');
const openBtn = document.getElementById('openModal');
const closeBtn = document.getElementById('closeModal');
const cancelBtn = document.getElementById('cancelModal');

const toggleModal = (show) => {
backdrop.classList.toggle('hidden', !show);
backdrop.classList.toggle('flex', show);
};

openBtn.addEventListener('click', () => toggleModal(true));
closeBtn.addEventListener('click', () => toggleModal(false));
cancelBtn.addEventListener('click', () => toggleModal(false));
backdrop.addEventListener('click', (e) => {
if (e.target === backdrop) toggleModal(false);
});
</script>

    </div>
  </div>
</body>
</html>
