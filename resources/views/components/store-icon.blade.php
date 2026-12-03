@props(['name' => 'arrow-right', 'size' => 20])
<svg aria-hidden="true" focusable="false" width="{{ $size }}" height="{{ $size }}"
     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
     stroke-linecap="round" stroke-linejoin="round" {{ $attributes }}>
    @switch($name)
        @case('calendar')<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 11h18M7 15h2M13 15h2"/>@break
        @case('edit')<path d="m15 4 5 5M4 20l5-1L21 7a2 2 0 0 0-5-5L4 14z"/>@break
        @case('link')<path d="m10 13 4-4M8 16l-2 2a3.5 3.5 0 0 1-5-5l5-5a3.5 3.5 0 0 1 5 0M16 8l2-2a3.5 3.5 0 0 1 5 5l-5 5a3.5 3.5 0 0 1-5 0"/>@break
        @case('search')<circle cx="11" cy="11" r="7.5"/><path d="m16.5 16.5 4 4"/>@break
        @case('cart')<path d="M3 4h2l2.5 11h11.2l2.1-8H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>@break
        @case('chevron-down')<path d="m6 9 6 6 6-6"/>@break
        @case('chevron-right')<path d="m9 5 7 7-7 7"/>@break
        @case('menu')<path d="M3 6h18M3 12h18M3 18h18"/>@break
        @case('close')<path d="M5 5l14 14M19 5 5 19"/>@break
        @case('shield')<path d="M12 2.5 20 6v6c0 5.3-3.7 8.2-8 10-4.3-1.8-8-4.7-8-10V6z"/><path d="m8.5 12 2.3 2.3 4.7-4.9"/>@break
        @case('check')<path d="m4 12 5 5L20 6"/>@break
        @case('package')<path d="m3 7 9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4M12 11v10"/>@break
        @case('file')<path d="M7 3h7l4 4v14H7zM14 3v5h4M10 12h5M10 16h5"/>@break
        @case('mail')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>@break
        @case('whatsapp')<path fill="currentColor" stroke="none" d="M20.5 3.5A11.9 11.9 0 0 0 12 0C5.4 0 .1 5.3.1 11.9c0 2.1.6 4.2 1.6 6L0 24l6.3-1.6a12 12 0 0 0 5.7 1.4c6.6 0 12-5.3 12-11.9 0-3.2-1.3-6.2-3.5-8.4ZM12 21.8a10 10 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.3-.4A9.9 9.9 0 0 1 2.1 12C2.1 6.5 6.5 2 12 2s10 4.4 10 9.9-4.5 9.9-10 9.9Zm5.4-7.4c-.3-.1-1.8-.9-2.1-1s-.5-.1-.7.2-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 0 1-4-3.5c-.2-.3 0-.4.1-.6l.5-.6.3-.5c.1-.2 0-.4 0-.5l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4s-1 1-1 2.4 1 2.8 1.2 3 2.1 3.2 5.1 4.5c1.9.8 2.6.9 3.5.7.6-.1 1.8-.8 2-1.5s.3-1.3.2-1.5-.3-.2-.6-.4Z"/>@break
        @case('pin')<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>@break
        @case('phone')<path d="M7 3H5c-1.5 0-2 1-2 2 0 9 7 16 16 16 1 0 2-.5 2-2v-2l-5-3-3 3c-3-1.5-5-3.5-6-6l3-3z"/>@break
        @case('filter')<path d="M4 6h16M7 12h10M10 18h4"/>@break
        @case('arrow-left')<path d="m11 5-7 7 7 7M4 12h16"/>@break
        @default <path d="M4 12h16m-6-6 6 6-6 6"/>
    @endswitch
</svg>
