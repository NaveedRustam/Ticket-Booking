@extends('layouts.app')
@extends('layouts.user')
@section('content')

<style>
.ticket-container-horizontal {
    max-width: 1000px;
    margin: 30px auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.match-ticket-horizontal {
    background: linear-gradient(135deg, #7a7a7a, #262626);
    color: #fff;
    padding: 15px 25px;
    border-radius: 5px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* مربع الرقم والحالة */
.ticket-id-status {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    min-width: 150px;
    font-weight: 700;
    font-size: 1.1rem;
    gap: 6px;
    padding-left: 5px;
}

.ticket-status {
    padding: 5px 14px;
    border-radius: 30px;
    font-size: 0.95rem;
    text-transform: capitalize;
    width: fit-content;
}

.ticket-status.paid {
    background-color: #06d6a0; /* أخضر */
    color: #0a3d62;
}

.ticket-status.pending {
    background-color: #46e473; 
    color: #5a3e1b;
}


.ticket-details {
    display: flex;
    gap: 30px;
    font-size: 1.1rem;
    flex-wrap: nowrap;
}

.detail-item {
    white-space: nowrap;
}

@media (max-width: 750px) {
    .match-ticket-horizontal {
        flex-wrap: wrap;
        gap: 10px;
    }
    .ticket-details {
        flex-wrap: wrap;
        gap: 15px;
        justify-content: flex-start;
    }
}
</style>


<div class="ticket-container-horizontal">
    @if (session('massege_members'))
        <h4 class="alert alert-success text-center">{{ session('massege_members') }}</h4>
    @endif

    @foreach ($aa as $item)
        <div class="match-ticket-horizontal">
           

            <div class="ticket-details">
                <div class="detail-item"><strong></strong> {{ $item->match_id ?? 'غير معروف' }}</div>
                <div class="detail-item"><strong></strong> {{ \Carbon\Carbon::parse($item->date)->format('d-m-Y H:i') ?? '-' }}</div>
                <div class="detail-item"><strong></strong> {{ $item->location ?? '-' }}</div>
                <div class="detail-item"><strong></strong> {{ number_format($item->price, 2) }} جنيه</div>
            </div>
             <div class="ticket-id-status">
                <div class="ticket-status {{ $item->status == 'paid' ? 'paid' : 'pending' }}">
                    {{ ucfirst($item->status ?? 'nn') }}
                </div>
            </div>
            <a class="btn btn-danger "  href='{{ route('tiket.del.user' , $item->id) }}'><i class="fa-solid fa-trash h-3"></i></a>
        </div>
        
    @endforeach
</div>


        @endsection
