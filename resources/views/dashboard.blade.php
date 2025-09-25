@role('admin')
    @include('admin.dashboard')
@endrole

@role('user')
    @include('user.dashboard')
@endrole