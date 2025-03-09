<div class="shadow rounded-lg p-4 bg-gradient-to-br from-sky-700 to-teal-700 mb-5 flex gap-4 justify-between items-center">
    <h1 class="text-xl font-semibold text-white">
        {{ $title }}
    </h1>
    <div class="flex gap-2">
        {{ $actions }}
    </div>
    {{ $slot }}
</div>
