@extends('layouts.app')
@extends('layouts.admin')


@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-10">
            <form action='{{ route('store.matche') }}' method="post" enctype="multipart/form-data">
                @csrf


                <input type="text" placeholder="ID" name="id" class="form-control mt-3">
                  @error('id')
                     <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
                <input type="text" placeholder="title" name="title" class="form-control mt-3">
                  @error('title')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <input type="date" placeholder="match-date" name="match_date" class="form-control mt-3">
                  @error('match-date')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <input type="text" placeholder="location" name="location" class="form-control mt-3">
                  @error('location')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <input type="text" placeholder="location" name="total_seats" class="form-control mt-3">
                  @error('total-seats')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

               <input type="submit" value="Create new user"
               class="form-control btn text-white mt-3" style="background-color: #219f45">


            </form>
        </div>
    </div>
</div>

@endsection
