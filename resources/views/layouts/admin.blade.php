 <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            transition: margin-right 0.5s;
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
            flex-direction:column;
            transition: 0.5s;
            padding-bottom: 90px;
            z-index: 1000;
        }

        .sidebar a {

               display: block;
    padding: 10px 0;
    margin-left: 17px ;
    white-space: nowrap;
    color: #fff;
    font-size: 13px;
    padding: 15px 0;
    text-transform: uppercase;
    transition: all .2s ease-in-out;
    cursor: pointer;
    text-decoration: none ;
        }

        .sidebar .close-btn {
            position: absolute;
            left: 160px;
            bottom: 570px;
            font-size: 20px;
            cursor: pointer;
            margin-left: 50px;
        }
          .sidebar:not(:last-child)>a{
            border-bottom: 1px solid #333;
          }

        .open-btn {
            position: fixed;
            color: #ecf0f1;
            left: 80px;
            bottom: 578px;
            font-size: 22px;
            cursor: pointer;
            background-color: transparent ;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            z-index: 100;
        }


    </style>

<body>
    <button class="open-btn">☰</i>
</button>

    <div class="sidebar">
        <a href="javascript:void(0)" class="close-btn"><i class="fa-solid fa-xmark"></i></a>
        <a href="{{ route('all.user')}}" data-window="window1">Users</a>

        <a href="{{ route('all.matche')}}" data-window="window2">Matches</a>

        <a href="{{ route('all.ticket') }}" data-window="window3">Tikets</a>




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
