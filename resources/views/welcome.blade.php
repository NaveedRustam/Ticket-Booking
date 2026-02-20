@extends('layouts.app')

@section('content')
    <style>
        .carousel-control-next-icon,
        .carousel-control-prev-icon {
            background-image: url("data:image/svg+xml;charset=utf8,<svg xmlns='http://www.w3.org/2000/svg' fill='%23219f45' viewBox='0 0 8 8'><path d='M2.5 0l-1.5 1.5 3 3-3 3L2.5 8l4-4-4-4z'/></svg>");
            background-size: 100% 100%;
        }

        .sidebar {
            height: 100%;
            width: 0;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #000;
            overflow-x: hidden;
            display: flex;
            justify-content: center;
            flex-direction: column;
            transition: 0.5s;
            padding-bottom: 90px;
            z-index: 1000;
        }

        .sidebar a {

            display: block;
            padding: 10px 0;
            margin-left: 17px;
            white-space: nowrap;
            color: #fff;
            font-size: 13px;
            padding: 15px 0;
            text-transform: uppercase;
            transition: all .2s ease-in-out;
            cursor: pointer;
            text-decoration: none;
        }

        .sidebar .close-btn {
            position: absolute;
            left: 160px;
            bottom: 570px;
            font-size: 20px;
            cursor: pointer;
            margin-left: 50px;
        }

        .sidebar:not(:last-child)>a {
            border-bottom: 1px solid #333;
        }

        .open-btn {
            position: fixed;
            color: hsl(192, 15%, 94%);
            left: 80px;
            bottom: 578px;
            font-size: 22px;
            cursor: pointer;
            background-color: transparent;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            z-index: 100;
        }

        .label {
            display: block;
            position: relative;
            margin-bottom: 30px;
            z-index: 1;
        }


    </style>
     @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif
    <button class="open-btn">☰</i>
    </button>
    <div class="sidebar">
        <a href="javascript:void(0)" class="close-btn"><i class="fa-solid fa-xmark"></i></a>
        <a href="{{ url('/') }}" data-window="window1">Home</a>

        <a href="{{ route('all.tikets') }}" data-window="window2">Tikets</a>

        <a href="{{ route('all.location') }}" data-window="window3">Location</a>




    </div>


    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding: 0 100px;">
        <h1 style="color: #121212;
    font-size: 30px;
    font-family: EncodeSansExpanded-Bold, arial, tahoma;">Matches
        </h1>
        <form action="{{ route('welcome') }}" method="GET" enctype="multipart/form-data"
            style="display: flex; align-items: center;">
            @csrf

            <div class="label">
                <label for="" style="display: block;">Count matches</label>
                <input type="text" value="{{ count($matches)}}" readonly name="" id=""
                    style="width: 150px; border: none; height: 40px; margin: 7px;">
            </div>
            <div class="label">
                <label for="" style="display: block">All team</label>
                <select name="team" style="width: 150px; border: none; height: 40px; margin: 7px;">
                    <option value="">All</option>
                    @foreach ($team as $item)
                        <option value="{{ $item['team'] }}" {{ request('item') == $item['team'] ? 'selected' : '' }}>
                            {{ $item['team'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="label">
                <label for="" style="display: block">All stadium</label>

                <select name="stadium" style="width: 150px; border: none; height: 40px; margin: 7px;">
                    <option value="">All</option>
                    @foreach ($stadium as $item)
                        <option value="{{ $item['staduim'] }}" {{ request('item') == $item['staduim'] ? 'selected' : '' }}>
                            {{ $item['staduim'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <input class="btn btn-primary" type="submit" value="Filters"
                style="width: 80px; border-radius: unset; margin-bottom: 10px; margin-left: 7px;">
        </form>
    </div>





    <div
        style="height: 100%; display: flex; justify-content: center; align-items: center; margin-bottom:20px ;  width:100% ; height:100%;">
        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="#219f45" class="bi bi-trophy"
            viewBox="0 0 16 16">
            <path
                d="M2.5.5A.5.5 0 0 1 3 0h10a.5.5 0 0 1 .5.5q0 .807-.034 1.536a3 3 0 1 1-1.133 5.89c-.79 1.865-1.878 2.777-2.833 3.011v2.173l1.425.356c.194.048.377.135.537.255L13.3 15.1a.5.5 0 0 1-.3.9H3a.5.5 0 0 1-.3-.9l1.838-1.379c.16-.12.343-.207.537-.255L6.5 13.11v-2.173c-.955-.234-2.043-1.146-2.833-3.012a3 3 0 1 1-1.132-5.89A33 33 0 0 1 2.5.5m.099 2.54a2 2 0 0 0 .72 3.935c-.333-1.05-.588-2.346-.72-3.935m10.083 3.935a2 2 0 0 0 .72-3.935c-.133 1.59-.388 2.885-.72 3.935M3.504 1q.01.775.056 1.469c.13 2.028.457 3.546.87 8.667C5.294 9.48 6.484 10 7 10a.5.5 0 0 1 .5.5v2.61a1 1 0 0 1-.757.97l-1.426.356a.5.5 0 0 0-.179.085L4.5 15h7l-.638-.479a.5.5 0 0 0-.18-.085l-1.425-.356a1 1 0 0 1-.757-.97V10.5A.5.5 0 0 1 9 10c.516 0 1.706-.52 2.57-2.864.413-1.12.74-2.64.87-8.667q.045-.694.056-1.469z" />
        </svg>
    </div>





    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif


    <div id="cardCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            {{-- عملت forlese بدل foreach عشان هيا بتغطي لو ال array فاضي --}}
            @forelse ($matches as $index => $match)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card" style="height: 120px;">
                                <div class="card-body d-flex flex-column justify-content-between h-100">

                                    <div class="d-flex justify-content-between align-items-center flex-grow-1">

                                        <div><strong style="font-size: 18px">
                                                <img src="{{ asset($match['logo 1']) }}"
                                                    style="height: 30px; width: 30px;">
                                                {{ $match['team-home'] }}</strong> vs <strong style="font-size: 18px">
                                                {{ $match['team-away'] }}</strong>
                                            <img src="{{ asset($match['logo 2']) }}" style="height: 30px; width: 30px;">
                                        </div>
                                        <div><img src="https://www.tazkarti.com/assets/images/svg/stadium.svg"
                                                alt="" style="width:30px ;"> <span
                                                style="    font-weight: 700; color: #000; font-size: 18px;">
                                                {{ $match['location'] }}</span>
                                        </div>
                                        <div> <img src="https://www.tazkarti.com/assets/images/calendar.svg" alt=""
                                                style="width:30px ;"><span
                                                style="font-weight: 700; color: #000; font-size: 17px;">
                                                {{ $match['date and time'] }} </span>
                                        </div>
                                    </div>

                                    {{-- الزر تحت --}}
                                    <form action="{{ route('checkout') }}" method="POST" class="mt-2 text-center">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $match['id'] }}">
                                        <button class="btn btn-success" type="submit">احجز تذكرتك الآن</button>
                                    </form>




                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="carousel-item active">
                    <p class="text-center w-100">لا توجد مباريات متاحة</p>
                </div>
            @endforelse

        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#cardCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">السابق</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#cardCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">التالي</span>
        </button>

    </div>
    <script>
        document.querySelector('.open-btn').addEventListener('click', function() {
            document.querySelector('.sidebar').style.width = '250px';
            document.querySelector('.overlay').style.display = 'block';
        });

        document.querySelector('.close-btn').addEventListener('click', function() {
            document.querySelector('.sidebar').style.width = '0';
            document.querySelector('.overlay').style.display = 'none';
        });

        document.querySelector('.overlay').addEventListener('click', function() {
            document.querySelector('.sidebar').style.width = '0';
            this.style.display = 'none';
        });

        const menuItems = document.querySelectorAll('.sidebar a[data-window]');
        const windows = document.querySelectorAll('.window');
        const overlay = document.querySelector('.overlay');
        const closeWindowButtons = document.querySelectorAll('.close-window');

        menuItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const windowId = this.getAttribute('data-window');

                document.querySelector('.sidebar').style.width = '0';

                document.getElementById(windowId).style.display = 'block';
                overlay.style.display = 'block';
            });
        });

        closeWindowButtons.forEach(button => {
            button.addEventListener('click', function() {
                this.parentElement.style.display = 'none';
                overlay.style.display = 'none';
            });
        });

        overlay.addEventListener('click', function() {
            windows.forEach(window => {
                window.style.display = 'none';
            });
            this.style.display = 'none';
        });

        windows.forEach(window => {
            window.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    </script>
@endsection
