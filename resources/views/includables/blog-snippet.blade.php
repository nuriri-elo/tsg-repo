<!--== Blog Area Start ==-->
<section id="blog-area" class="section-padding">
    <div class="container">
        <!--== Section Title Start ==-->
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Recent News</h2>
                </div>
            </div>
        </div>
        <!--== Section Title End ==-->

        <!--== Blog Content Wrapper ==-->
        <div class="row">
            @if($blogs)
                @foreach ($blogs as $rec)
                    <!--== Single Blog Post start ==-->
                    <div class="col-lg-4 col-md-6">
                        <article class="single-blog-post">
                            <figure class="blog-thumb">
                                <div class="blog-thumbnail">
                                    <img src="{{asset('storage/app/public/images/'.$rec->post_thumbnail)}}" alt="{{$rec->post_thumbnail}}" class="img-fluid" />
                                </div>
                                <figcaption class="blog-meta clearfix">
                                    <a href="single-blog.html" class="author">
                                        <div class="author-info">
                                            <h5>{{$rec->post_author}}</h5>
                                            <p>{{$rec->post_date}}</p>
                                        </div>
                                    </a>
                                </figcaption>
                            </figure>

                            <div class="blog-content">
                                <h3><a href="/b/{{$rec->post_link}}">{{$rec->post_title}}</a></h3>
                                <p>{{substr($rec->post_excerpt,0,255)}}...</p>
                                <a href="/b/{{$rec->post_link}}" class="btn btn-brand">More</a>
                            </div>
                        </article>
                    </div>
                    <!--== Single Blog Post End ==-->
                @endforeach
            @endif
        </div>
        <!--== Blog Content Wrapper ==-->
        <div class="container text-center"><a href="/blog" class="btn btn-secondary btn-brand">More</a></div>
    </div>
</section>
<!--== Blog Area EndBlog ==-->
