<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Halcon</title>
        <style>
*{box-sizing:border-box}body{font:16px/1.5 Arial,sans-serif;max-width:1100px;margin:24px auto;padding:0 18px;color:#182c3e;background:#eef3f7}nav{background:#17364d;color:white;padding:16px;border-radius:10px;display:flex;gap:16px;align-items:center;flex-wrap:wrap}nav a{color:white;text-decoration:none}a{color:#175a83}h1{font-size:30px}main{background:white;border-radius:12px;padding:24px;box-shadow:0 3px 18px #17364d15}table{border-collapse:collapse;width:100%;font-size:14px}td,th{border-bottom:1px solid #dce4eb;padding:12px;text-align:left}th{background:#e8eff5}input,select,textarea{padding:10px;margin:5px 0;width:100%;border:1px solid #aab9c6;border-radius:6px;font:inherit}label{display:block;margin-top:10px;max-width:620px}button{background:#17638b;color:white;border:0;border-radius:6px;padding:10px 16px;cursor:pointer;font:inherit}button:hover{background:#124664}.error,.success{padding:12px 24px;border-radius:6px}.error{color:#9c2020;background:#fff0f0}.success{color:#185d39;background:#e4f5eb}img{max-width:100%;height:auto;border-radius:8px}.filters{display:flex;flex-wrap:wrap;gap:10px;align-items:end;margin-bottom:20px}.filters label{flex:1;min-width:140px}.pagination{display:flex;gap:12px;list-style:none;padding:0}hr{border:0;margin:16px}main{overflow-x:auto}nav form{margin-left:auto}
</style>
    </head>
    <body>
        <nav><strong>HALCON</strong>
            <a href="{{ route('home') }}">Home</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>

                @can('manage-users')
                    <a href="{{ route('users.index') }}">Users</a>
                @endcan

                <a href="{{ route('orders.index') }}">Orders</a>
                <a href="{{ route('orders.archived') }}">Archived</a>

                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button>Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </nav>
        <hr>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <ul class="error">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <main>@yield('content')</main>
    </body>
</html>
