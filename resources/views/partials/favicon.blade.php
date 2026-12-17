@php($logoUrl = ($schoolSetting ?? \App\Models\SchoolSetting::current())->logo_url)
@if($logoUrl)
    <link rel="icon" type="image/jpeg" href="{{ $logoUrl }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ $logoUrl }}">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">
@endif
