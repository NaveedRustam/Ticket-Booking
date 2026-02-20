@extends('layouts.app')
@extends('layouts.admin')


@section('content')



<div class="container">
    <div class="row">
        <div class="col-md-10">
            @if (session('massege_members'))
            <h4 class="alert alert-success text-center">{{ session('massege_members') }}</h4>


            @endif
            <div class="card mt-3 ml-5">
                
                <div class="card-body">
            <table class="table  mt-3  text-center ">
                <thead class="table-dark" >
                    <tr>
                        <td>ID</td>
                        <td>Match</td>
                        <td>Price</td>
                        <td>Status</td>
                        <td>Del</td>

                    </tr>
                  </thead>
                <tbody class="table-gray" >
                    @foreach ($aa as $item)
                    <tr >
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->match_id }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <a class="btn" href="{{ route('tiket.del',$item->id) }}"><i class="fa-solid fa-trash h-3"></i></a>
                        </td>

                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>




@endsection
