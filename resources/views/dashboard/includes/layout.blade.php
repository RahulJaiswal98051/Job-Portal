@extends(auth()->check() && auth()->user()->role === 'Admin' || auth()->user()->role === 'Super Admin' ? 'layouts.admin' : 'layouts.user')

@section('content')
@yield('content')
@endsection
