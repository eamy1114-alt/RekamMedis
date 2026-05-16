@props(['name'])

<svg viewBox="0 0 24 24" class="sidebar-icon" aria-hidden="true">
    @switch($name)
        @case('dashboard')
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            @break
        @case('approved')
            <path d="M20 13c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V5l8-3 8 3v8Z"></path>
            <path d="m9 12 2 2 4-4"></path>
            @break
        @case('records')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
            <path d="M14 2v6h6"></path>
            <path d="M16 13H8"></path>
            <path d="M16 17H8"></path>
            @break
        @case('create')
            <path d="M8 6h13"></path>
            <path d="M8 12h13"></path>
            <path d="M8 18h13"></path>
            <path d="M3 6h.01"></path>
            <path d="M3 12h.01"></path>
            <path d="M3 18h.01"></path>
            @break
        @case('history')
            <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
            @break
        @case('data')
            <ellipse cx="12" cy="5" rx="8" ry="3"></ellipse>
            <path d="M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5"></path>
            <path d="M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3"></path>
            @break
        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            @break
        @case('logs')
            <path d="M12 8v4l3 3"></path>
            <path d="M3.05 11a9 9 0 1 0 .5-3"></path>
            <path d="M3 4v5h5"></path>
            @break
        @case('profile')
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 21a8 8 0 0 1 16 0"></path>
            @break
        @case('logout')
            <path d="M10 17l5-5-5-5"></path>
            <path d="M15 12H3"></path>
            <path d="M21 19V5a2 2 0 0 0-2-2h-4"></path>
            @break
    @endswitch
</svg>
