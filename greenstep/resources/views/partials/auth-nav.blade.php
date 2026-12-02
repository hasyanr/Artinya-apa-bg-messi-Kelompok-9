@if ($gsAdmin)
    <a class="btn btn-biru btn-kecil nav-auth" href="/admin" title="Dashboard admin">Dashboard</a>
    <form class="nav-auth-form" method="POST" action="/logout">
        @csrf
        <button class="btn btn-kuning btn-kecil nav-auth" type="submit">Logout</button>
    </form>
@elseif ($gsUser)
    <a class="btn btn-biru btn-kecil nav-auth" href="/profile" title="Profil saya">Profile</a>
    <form class="nav-auth-form" method="POST" action="/logout">
        @csrf
        <button class="btn btn-kuning btn-kecil nav-auth" type="submit">Logout</button>
    </form>
@else
    <a class="btn btn-kuning btn-kecil nav-auth" href="/login">Login</a>
@endif