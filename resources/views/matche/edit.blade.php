@extends('layouts.app')
@extends('layouts.admin')


@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-10">
            <form action='{{ route('update.matche') }}' method="POST" enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="old_id" value={{ $edit->id }} >
                <input type="text" placeholder="ID" name="id" value={{ $edit->id }} class="form-control mt-3">
                  @error('id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <input type="text" class="form-control mt-3" placeholder="match" name="title" value= {{ $edit->name }}>
                  @error('title')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <input type="date" class="form-control mt-3" placeholder="match_date" name="match_date" value= {{ $edit->email }}  >
                  @error('match_date')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                 <input type="text" class="form-control mt-3" placeholder="location" name="location" value= {{ $edit->email }}  >
                  @error('location')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                 <input type="text" class="form-control mt-3" placeholder="total-seats" name="total_seats" value= {{ $edit->email }}  >
                  @error('match_date')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror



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
