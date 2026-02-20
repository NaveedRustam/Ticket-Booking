@extends('layouts.app')
@extends('layouts.admin')


@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-10">
            <form action='{{ route('update.user') }}' method="POST" enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="old_id" value={{ $edit->id }} >
                <input type="text" placeholder="ID" name="id" value={{ $edit->id }} class="form-control mt-3">
                  @error('id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <input type="text" placeholder="name" name="name" value= {{ $edit->name }} class="form-control mt-3">
                  @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <input type="text" placeholder="email" name="email" value= {{ $edit->email }}   class="form-control mt-3">
                  @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror



            <select class="form-control mt-3 border border-dark" name="role" id="user_id" >
                    <option value=''>{{ $edit->role }}</option>

                        <option value="admin">admin</option>
                        <option value="user">user</option>


                </select>

                    @error('role')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror




                 <input type="submit" value="Update user"
                 class="form-control btn btn-primary mt-3">

            </form>
        </div>
    </div>
</div>

@endsection
