@props(['name', 'size' => 'size-5', 'stroke' => 1.8])
@php
  $paths = [
    'dashboard'  => 'M4 4h6v7H4zM14 4h6v4h-6zM14 12h6v8h-6zM4 15h6v5H4z',
    'clipboard'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5h6M9 12h6M9 16h4',
    'qr'         => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 14h2v2h-2zM14 18h2v2h-2zM18 18h2v2h-2z',
    'users'      => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0',
    'user'       => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
    'calendar'   => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
    'clock'      => 'M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z',
    'logout'     => 'M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9',
    'check'      => 'M5 13l4 4L19 7',
    'arrow-left' => 'M19 12H5M12 19l-7-7 7-7',
    'arrow-right'=> 'M5 12h14M12 5l7 7-7 7',
    'chevron-left'  => 'M15 6l-6 6 6 6',
    'chevron-right' => 'M9 6l6 6-6 6',
    'printer'    => 'M6 9V3h12v6M6 18H4a1 1 0 01-1-1v-6a2 2 0 012-2h14a2 2 0 012 2v6a1 1 0 01-1 1h-2M6 14h12v7H6z',
    'camera'     => 'M3 8a2 2 0 012-2h2l1.5-2h7L17 6h2a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2zM12 17a4 4 0 100-8 4 4 0 000 8z',
    'refresh'    => 'M4 12a8 8 0 0113.7-5.6L20 8M20 4v4h-4M20 12a8 8 0 01-13.7 5.6L4 16M4 20v-4h4',
    'trash'      => 'M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 002 2h8a2 2 0 002-2l1-12M9 7V4h6v3',
    'edit'       => 'M4 20h4L19 9l-4-4L4 16v4zM13.5 6.5l4 4',
    'download'   => 'M12 4v11M7 11l5 5 5-5M5 20h14',
    'search'     => 'M21 21l-4.3-4.3M17 11a6 6 0 11-12 0 6 6 0 0112 0z',
    'plus'       => 'M12 5v14M5 12h14',
    'menu'       => 'M4 7h16M4 12h16M4 17h16',
    'close'      => 'M6 6l12 12M18 6L6 18',
    'inbox'      => 'M4 13l2-8h12l2 8M4 13v5a1 1 0 001 1h14a1 1 0 001-1v-5M4 13h4l1 2h6l1-2h4',
    'book'       => 'M12 6c-1.5-1.3-3.6-2-6-2H4v13h2c2.4 0 4.5.7 6 2 1.5-1.3 3.6-2 6-2h2V4h-2c-2.4 0-4.5.7-6 2zM12 6v13',
    'alert'      => 'M12 9v4m0 4h.01M10.3 4.2L2.8 17.5A2 2 0 004.5 20.5h15a2 2 0 001.7-3L13.7 4.2a2 2 0 00-3.4 0z',
  ];
@endphp
<svg {{ $attributes->class([$size]) }} fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $paths[$name] ?? '' }}"/></svg>
