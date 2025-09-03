<h1>Selamat Datang di Panel Admin, {{ Auth::user()->name }}!</h1>
<p>Ini adalah halaman khusus Admin.</p>
<form action="{{ route('logout') }}" method="post"> @csrf <button type="submit">Logout</button></form>