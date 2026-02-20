


@extends('layouts.app')
@extends('layouts.admin')


@section('content')



<div class="container">
    <div class="row">
        <div class="col-md-10">
            @if (session('massege_users'))
            <h4 class="alert alert-success text-center">{{ session('massege_users') }}</h4>


            @endif
            <div class="card mt-3 ml-5">
               
                <div class="card-body">
            <table class="table  mt-3  text-center ">
                <thead class="table-dark" >
                    <tr>
                        <td>ID</td>
                        <td>Round</td>
                        <td>Team-home</td>
                        <td>Team-away</td>
                        <td>DateTime</td>
                        <td>Location</td>
                        <td>Price</td>

                    </tr>
                  </thead>
                <tbody class="table-gray" >
                    @foreach ($matches as $item)
                    <tr >
                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['round'] }}</td>
                        <td>{{ $item['team-home'] }}</td>
                        <td>{{ $item['team-away'] }}</td>
                        <td>{{ $item['date and time'] }}</td>
                        <td>{{ $item['location'] }}</td>
                        <td>{{ $item['ticket price'] }}</td>

                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>




@endsection



