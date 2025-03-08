
<div class="col-lg-4">
    <div class="blog_right_sidebar">
        <aside class="single_sidebar_widget search_widget">
            <form action="" id="searchForm">
                @csrf
                <div class="form-group m-0">
                    <div class="input-group">
                        <input type="text" class="form-control" id="search-term" placeholder="Search Keyword">
                        <div class="input-group-append d-flex">
                            <button class="boxed-btn2" onclick="runSearch()" type="button">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </aside>
        <aside class="single_sidebar_widget post_category_widget">
            <h4 class="widget_title" style="color: #2d2d2d;">Category</h4>
            <ul class="list cat-list">
                @if($categories)
                    @foreach ($categories as $rec)
                    <li>
                        <a href="{{url('/')}}/category/{{$rec->link}}" class="d-flex">
                            <p>{{$rec->title}}</p>
                            <p>()</p>
                        </a>
                    </li>
                    @endforeach
                @endif
            </ul>
        </aside>
        <aside class="single_sidebar_widget popular_post_widget">
            <h3 class="widget_title" style="color: #2d2d2d;">Recent Projects</h3>

            @if($latest)
                @foreach ($latest as $rec)
                <div class="media post_item">
                    <div class="row">
                        <img src="{{asset('storage/images/'.$rec->thumbnail)}}" alt="{{$rec->title}}" style="width:100px;height:100px;object-fit:cover" class="img-fluid" />
                    </div>
                    <div class="media-body">
                        <a href="{{url('/')}}/b/{{$rec->link}}">
                            <h3 style="color: #2d2d2d;">{{$rec->title}}</h3>
                        </a>
                        <p>{{strftime("%b %d, %Y", strtotime($rec->created_at));}}</p>
                    </div>
                </div>
                @endforeach
            @endif
        </aside>

        <aside class="single_sidebar_widget newsletter_widget">
            <h4 class="widget_title" style="color: #2d2d2d;">Newsletter</h4>
            <form action="#">
                <div class="form-group">
                    <input type="email" class="form-control" onfocus="this.placeholder = ''"
                        onblur="this.placeholder = 'Enter email'" placeholder="Enter email" required>
                </div>
                <button class="button rounded-0 primary-bg text-white w-100 btn_1 boxed-btn"
                    type="submit">Subscribe</button>
            </form>
        </aside>
    </div>
</div>
