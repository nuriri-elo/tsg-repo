<div class="col-lg-4 sidebar">

    <div class="widgets-container">

        <!-- Search Widget -->
        <div class="search-widget widget-item">

            <h3 class="widget-title">Search</h3>
            <form action="{{route('home.search')}}" method="GET">
                <input type="text" name="query" required>
                <button type="submit" title="Search"><i class="bi bi-search"></i></button>
            </form>

        </div>
        <!--/Search Widget -->

        <!-- Categories Widget -->
        <div class="categories-widget widget-item">

            <h3 class="widget-title">Categories</h3>
            <ul class="mt-3">
                @if($postCategories)
                    @foreach($postCategories as $pcat)
                    <li><a href="#">{{$pcat->title}} <span>({{$pcat->posts ? $pcat->posts->count()  : 0}})</span></a></li>
                    @endforeach
                @endif
            </ul>

        </div>
        <!--/Categories Widget -->

        <!-- Recent Posts Widget -->
        <div class="recent-posts-widget widget-item">

            <h3 class="widget-title">Recent Posts</h3>
            @if($latest)
                @foreach($latest as $lpost)
                <div class="post-item">

                    <img src="{{asset('storage/images/'.$lpost->thumbnail)}}" alt="{{$lpost->title}}" class="flex-shrink-0">
                    <div>
                        <h4><a href="{{route('home.post', ['slug'=>$lpost->link])}}">{{$lpost->title}}</a></h4>
                        <time datetime="{{$lpost->created_at}}">{{strftime("%b %d, %Y", strtotime($lpost->created_at))}}</time>
                    </div>

                </div>
                <!-- End recent post item-->
                @endforeach
            @endif

        </div>
        <!--/Recent Posts Widget -->

    </div>

</div>
