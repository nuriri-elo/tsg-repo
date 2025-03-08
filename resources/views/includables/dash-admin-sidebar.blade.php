<nav class="w3-sidebar w3-collapse w3-animate-left" style="z-index:3;width:250px;overflow:auto;background: #1d2327;color: #ffffff" id="mySidebar"><br>
    <div class="w3-container w3-row">
    <div class="w3-col s4">
        <img src="{{url('/')}}/assets/img/author.jpg" class="w3-circle w3-margin-right" style="width:46px;height:46px">
    </div>
    <div class="w3-col s8 w3-bar">
        <span>Welcome, <strong>Admin</strong></span><br>
        <a href="{{route('dash.profile')}}" class="w3-bar-item w3-button"><i class="fa fa-user-o"></i></a>
    </div>
    </div>
    <hr>
    <!--<div class="w3-container">-->
    <!--  <h5>Dashboard</h5>-->
    <!--</div>-->
    <div class="w3-bar-block" style="overflow:auto">

        <a href="#" class="w3-bar-item w3-button w3-padding-16 w3-hide-large w3-hover-white" onclick="w3_close()" title="close menu"><i class="fa fa-remove fa-fw"></i>  Close Menu</a>

        <a href="{{route('dash.dashboard')}}" class="w3-bar-item w3-button w3-padding w3-blue"><i class="fa fa-dashboard fa-fw"></i>  Dashboard</a>

        <a href="/" target="_blank" class="w3-bar-item w3-button w3-padding"><i class="fa fa-smile-o fa-fw"></i>  View Website</a>
        @if(auth()->user()->level == 'a')
            <div class="w3-dropdown-hover tgt-full-width w3-padding">
            <a href="#"><i class="fa fa-users fa-fw"></i> Admin <i class="fa fa-caret-down"></i></a>
            <div class="w3-dropdown-content w3-blue w3-card-4">
                
                <a href="{{route('dash.newMembers')}}">Accept New Members</a>
                <a href="{{route('dash.members')}}">View Members</a>
                <a href="{{route('dash.addAdmin')}}">Add Admin</a>
                <a href="{{route('dash.admins')}}">View Admins</a>
                <a href="{{route('dash.executives')}}">Executives</a>
                
            </div>

            </div>
        @endif

        @if(auth()->user()->level == 'c')
        <a href="{{route('dash.donationHistory')}}" class="w3-bar-item w3-button w3-padding"><i class="fa fa-line-chart fa-fw"></i>  Donation History</a>
        @endif

        @if(auth()->user()->level == 'a')

            <a href="{{route('dash.subscribers')}}" class="w3-bar-item w3-button w3-padding"><i class="fa fa-line-chart fa-fw"></i>  View Subscribers</a>
            <a href="{{route('dash.postCategories')}}" class="w3-bar-item w3-button w3-padding"><i class="fa fa-folder-o fa-fw"></i>  Post Categories</a>

        @endif

        @if(auth()->user()->level == 'a' || auth()->user()->level == 'b')

            <div class="w3-dropdown-hover tgt-full-width w3-padding">

                <a href="#"><i class="fa fa-list fa-fw"></i> Projects <i class="fa fa-caret-down"></i></a>
                <div class="w3-dropdown-content w3-blue w3-card-4">
                    <a href="{{route('dash.newProject')}}">New Project</a>
                    <a href="{{route('dash.allProjects')}}">All Projects</a>
                </div>

            </div>

            <div class="w3-dropdown-hover tgt-full-width w3-padding">

                <a href="#"><i class="fa fa-list fa-fw"></i> Posts <i class="fa fa-caret-down"></i></a>
                <div class="w3-dropdown-content w3-blue w3-card-4">
                    <a href="{{route('dash.newPost')}}">New Blog Post</a>
                    <a href="{{route('dash.draft')}}">Unpublished Posts</a>
                </div>

            </div>

        @endif

        @if(auth()->user()->level == 'a')
            <a href="{{route('dash.comments')}}" class="w3-bar-item w3-button w3-padding"><i class="fa fa-comments fa-fw"></i>  Blog Comments</a>

            <div class="w3-dropdown-hover tgt-full-width w3-padding">
                <a href="#"><i class="fa fa-newspaper-o"></i> Site Pages <i class="fa fa-caret-down"></i></a>
                <div class="w3-dropdown-content w3-blue w3-card-4">
                    <a href="{{route('dash.newPage')}}">Create New Page</a>
                    <a href="{{route('dash.pages')}}">All Pages</a>
                </div>
            </div>
        @endif

        @if(auth()->user()->level == 'a' || auth()->user()->level == 'b')
            <a href="{{route('dash.uploadImages')}}" class="w3-bar-item w3-button w3-padding"><i class="fa fa-photo fa-fw"></i>  Upload Images</a>
        @endif

        @if(auth()->user()->level == 'a')
            <a href="/dashboard/videos" class="w3-bar-item w3-button w3-padding"><i class="fa fa-video-camera fa-fw"></i>  Videos</a>

            <div class="w3-dropdown-hover tgt-full-width w3-padding">

                <a href="#"><i class="fa fa-cog fa-fw"></i>  Settings <i class="fa fa-caret-down"></i></a>
                <div class="w3-dropdown-content w3-blue w3-card-4">

                    <a href="{{route('dash.siteInfo')}}" class="w3-bar-item w3-button w3-padding">Site Info</a>
                    <a href="{{route('dash.slider')}}" class="w3-bar-item w3-button w3-padding">Update Slider</a>
                    <a href="{{route('dash.gallery')}}" class="w3-bar-item w3-button w3-padding">Update Gallery</a>

                </div>

            </div>

        @endif

        <div class="tgt-clear"></div>

        <a href="{{route('logout')}}" class="w3-bar-item w3-button w3-padding"><i class="fa fa-unlock fa-fw"></i>  Logout</a>

        <div class="tgt-clear"></div>

        <div class="tgt-clear"></div>
        <div class="tgt-clear"></div>
    </div>

</nav>
