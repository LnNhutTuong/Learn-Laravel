<h1>User Page</h1>

<form method="POST" action="/user">
    @csrf
    <input type="text" name="name" placeholder="Nhập tên">
    <button type="submit">Gửi</button>
</form>

@if(session('name'))
    <p>Tên hiện tại: {{ session('name') }}</p>
@endif