
<div class="col-lg-4 p-3">
    <div class="blog_right_sidebar">
        <aside class="single_sidebar_widget search_widget">
            <form action="" id="searchForm">
                @csrf
                <div class="form-group m-0">
                    <div class="input-group">
                        <input type="text" class="form-control" id="search-term" placeholder="Search Keyword">
                        <div class="input-group-append d-flex">
                            <button class="boxed-btn2 btn btn-secondary" onclick="runSearch()" type="button">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </aside>
        <aside class="single_sidebar_widget category_widget mt-3">
            <h4 class="widget_title" style="color: #2d2d2d;">Categories</h4>
            <ul class="list cat-list">
                @if($categories)
                    @foreach ($categories as $rec)
                    <li>
                        <a href="{{url('/')}}/category/{{$rec->link}}" class="d-flex">
                            <p>{{$rec->title}}({{count($rec->posts)}})</p>
                        </a>
                    </li>
                    @endforeach
                @endif
            </ul>
        </aside>
        <aside class="single_sidebar_widget popular_widget mt-3">
            <h4 class="widget_title" style="color: #2d2d2d;">Recent Posts</h4>

            @if($latest)
                @foreach ($latest as $rec)
                <div class="media item">
                    <img src="{{asset('storage/images/'.$rec->thumbnail)}}" alt="{{$rec->thumbnail}}" style="width:100px;height:100px;object-fit:cover" class="img-fluid" />
                    <div class="media-body p-2">
                        <a href="{{url('/')}}/b/{{$rec->link}}">
                            <h5 style="color: #2d2d2d;">{{$rec->title}}</h5>
                        </a>
                        <p>{{strftime("%b %d, %Y", strtotime($rec->created_at))}}</p>
                    </div>
                </div>
                @endforeach
            @endif
        </aside>
        <aside class="single_sidebar_widget popular_widget mt-3">
            <h4 class="widget_title" style="color: #2d2d2d;">Popular Posts</h4>

            @if($popular)
                @foreach ($popular as $rec)
                <div class="media item">
                    <img src="{{asset('storage/images/'.$rec->thumbnail)}}" style="width:100px;height:100px;object-fit:cover" class="img-fluid">
                    <div class="media-body p-2">
                        <a href="{{url('/')}}/b/{{$rec->link}}">
                            <h5 style="color: #2d2d2d;">{{$rec->title}}</h5>
                        </a>
                        <p>{{strftime("%b %d, %Y", strtotime($rec->created_at))}}</p>
                    </div>
                </div>
                @endforeach
            @endif
        </aside>
    </div>
</div>
