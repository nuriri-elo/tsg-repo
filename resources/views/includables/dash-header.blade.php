<body class="w3-light-grey">
    <!-- Top container -->
    <div class="w3-bar w3-blue w3-top w3-large" style="z-index:4;height:43px">
        <button class="w3-blue w3-bar-item w3-button w3-hide-large w3-hover-none w3-hover-text-light-grey" onclick="w3_open();"><i class="fa fa-bars"></i>  Menu</button>
        <span class="w3-bar-item w3-right">
            <img src="{{asset('assets/img/logo/C-LuxHomes-logo.png')}}" style="height:40px;float:left;margin-left:0;padding-bottom:15px">
        </span>
    </div>

    <!-- Sidebar/menu -->
    @include('includables.dash-admin-sidebar')
    <!-- Overlay effect when opening sidebar on small screens -->
    <div class="w3-overlay w3-hide-large w3-animate-opacity" onclick="w3_close()" style="cursor:pointer" title="close side menu" id="myOverlay"></div>
