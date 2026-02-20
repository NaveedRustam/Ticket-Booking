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
                <div class="card-header  ">
                  Users{{ $aa->count() }}
                  <a class= 'ml-5 btn btn-success' href={{ route('create.user') }}>create</a>
                </div>
                <div class="card-body">
            <table class="table  mt-3  text-center ">
                <thead class="table-dark" >
                    <tr>
                        <td>ID</td>
                        <td>Name</td>
                        <td>E-mail</td>
                        <td>Role</td>
                        <td>operation</td>

                    </tr>
                  </thead>
                <tbody class="table-gray" >
                    @foreach ($aa as $item)
                    <tr >
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->role }}</td>
                        <td>
                            <a class="btn "  href='{{ route('edit.user' , $item->id) }}'><i class="fa-solid fa-pen-to-square h-3"></i></a>
                            <a class="btn "  href='{{ route('delete.user' , $item->id) }}'><i class="fa-solid fa-trash h-3"></i></a>
                        </td>
                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>




@endsection
