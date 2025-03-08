
<div class="col-lg-4 sidebar">

    <div class="widgets-container">

        <!-- Search Widget -->
        <div class="search-widget widget-item">

            <h3 class="widget-title">Search</h3>
            <form action="" id="searchForm">
                @csrf
                <input type="text" id="search-term">
                <button type="submit" onclick="runSearch()" title="Search"><i class="bi bi-search"></i></button>
            </form>

        </div>
        <!--/Search Widget -->

        <!-- Categories Widget -->
        <div class="categories-widget widget-item">

            <h3 class="widget-title">Categories</h3>
            <ul class="mt-3">
                @if($categories)
                    @foreach ($categories as $rec)
                    <li>
                        <a href="{{url('/')}}/category/{{$rec->link}}">
                            {{$rec->title}} <span>({{count($rec->posts)}})</span>
                        </a>
                    </li>
                    @endforeach
                @endif
            </ul>

        </div>
        <!--/Categories Widget -->

        <!-- Recent Posts Widget -->
        <div class="recent-posts-widget widget-item">

            <h3 class="widget-title">Recent Posts</h3>

            @if($latest)
                @foreach ($latest as $rec)
                <div class="post-item">
                    <img src="{{asset('storage/images/'.$rec->thumbnail)}}" alt="{{$rec->thumbnail}}" style="width:100px;height:100px;object-fit:cover" class="flex-shrink-0" />
                    <div>
                        <h4><a href="{{url('/')}}/b/{{$rec->link}}">
                            {{$rec->title}}
                        </a></h4>
                        <time datetime="{{$rec->created_at}}">{{strftime("%b %d, %Y", strtotime($rec->created_at))}}</time>
                    </div>
                </div>
                @endforeach
            @endif
            <!-- End recent post item-->

        </div>
        <!--/Recent Posts Widget -->

        <!-- Tags Widget -->
        <div class="tags-widget widget-item">

            <h3 class="widget-title">Tags</h3>
            <ul>
                <li><a href="#">App</a></li>
                <li><a href="#">IT</a></li>
                <li><a href="#">Business</a></li>
                <li><a href="#">Mac</a></li>
                <li><a href="#">Design</a></li>
                <li><a href="#">Office</a></li>
                <li><a href="#">Creative</a></li>
                <li><a href="#">Studio</a></li>
                <li><a href="#">Smart</a></li>
                <li><a href="#">Tips</a></li>
                <li><a href="#">Marketing</a></li>
            </ul>

        </div><!--/Tags Widget -->

    </div>

</div>
