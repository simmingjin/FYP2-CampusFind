
@php
    $currentRoute = request()->route()->getName();

    switch ($currentRoute) {

        // Lost Items
        case 'lost-items.create':
        case 'lost-items.index':
            $backUrl = route('dashboard');
            break;

        case 'lost-items.edit':
        case 'lost-items.show':
        case 'lost-items.ai-matches':
            $backUrl = route('lost-items.index');
            break;


        // Found Items
        case 'found-items.create':
        case 'found-items.index':
            $backUrl = route('dashboard');
            break;

        case 'found-items.edit':
        case 'found-items.show':
            $backUrl = route('found-items.index');
            break;


        // Default
        default:
            $backUrl = route('dashboard');
            break;
    }
@endphp

<div class="mb-6">
    <a href="{{ $backUrl }}"
       class="inline-flex items-center gap-2 rounded-xl border border-teal-800 bg-teal-800 px-5 py-3 text-sm font-semibold text-white shadow-md transition duration-200 hover:border-teal-950 hover:bg-teal-950 hover:shadow-lg active:scale-95">

        <svg class="w-5 h-5" fill="none" stroke="currentColor"
             viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 19l-7-7 7-7"/>
        </svg>

        Back

    </a>
</div>
