@extends('layouts.app')
@extends('layouts.admin')

@section('content')
<style>

  .table-container {
    display: flex;
    justify-content: center; 
    align-items: center;     
    min-height: 40vh;       
  }

  table.admin-table {
    width: 100%;
    max-width: 800px;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    text-align: center;
  }

  table.admin-table thead {
    background-color: #343a40;
    color: #fff;
  }

  table.admin-table th, table.admin-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #dee2e6;
    font-size: 16px;
  }

  table.admin-table tbody tr:hover {
    background-color: #e9ecef;
  }

  table.admin-table tbody tr:nth-child(even) {
    background-color: #f8f9fa;
  }
  </style>
 
<h1 class="text-center">Total amount paid {{ $countPay}}</h1>

<div class="table-container">
    <table class="admin-table table mt-3">
        <thead>
            <tr>
                <th>Payment Gateway</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($payment as $pay)
            <tr>
                <td>{{ $pay->payment_gateway }}</td>
                <td>{{ $pay->amount }}</td>
                <td>{{ $pay->status }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>


@endsection

