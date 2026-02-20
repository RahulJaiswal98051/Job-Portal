@include('dashboard.includes.header')
@php
    $navbar = auth()->check() && auth()->user()->role === 'Applicant' ? 'dashboard.User.navbar' : 'dashboard.includes.navbar';
@endphp
@include($navbar)
@yield('content')
@include('dashboard.includes.footer')
