<div class="navbar d-flex justify-content-end py-2 border-bottom shadow px-3">

    <p class="m-0 me-3"> <span class="fw-bold">Role: </span>   {{ ucfirst(auth()->user()->role) }}</p>
    <form action="{{ route('logout') }}"
      method="POST">

    @csrf

    <button type="submit"
            class="btn btn-danger">

        Logout

    </button>

</form>
</div>