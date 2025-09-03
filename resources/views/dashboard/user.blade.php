<h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
<p>Anda login sebagai User.</p>
<form action="{{ route('logout') }}" method="post"> @csrf <button type="submit">Logout</button></form>