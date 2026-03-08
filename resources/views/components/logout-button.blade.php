<form action={{ route('logout') }} method="POST">
    @csrf
    <button type="submit" class="text-white">
       <i class="fa fa-sign-out-alt"></i> Logout
    </button>
</form>