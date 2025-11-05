@extends('layouts.app')
@section('title')
{{ $post->title }}
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('postShow', $post) }}
@endsection
@section('content')
<div class="row">
    <div class="body-post" style="background: #fff; padding: 15px; background: #fff; width: 100%;">
        <div class="col-md-12 mb-2">
            <h1 class="title" style="font-size: 20px; font-weight: 700">{{ $post->title }}</h1>
            <hr>
        </div>
        <div class="col-md-12 mb-2">
            <label for="">Tài liệu đính kèm:</label> <a href="{{ $post->attach }}"><i class="fa fa-download"></i> Tại đây</a>
        </div>
        <div class="col-md-12 mb-2">
            {!! $post->intro !!}
        </div>
        <div class="col-md-12 mb-2">
            {!! $post->body !!}
        </div>
        <div class="col-md-12 mb-2">
            <h3>Bài viết liên quan</h3>
            <hr>
        </div>
        <div class="col-md-12 mb-2">
            <ul>
                @foreach(App\Model\Website\Post::where('id','<>',$post->id)->orderBy('created_at','desc')->get() as $item)
                    <li><i class="fa fa-angle-right mr-1"></i> <a href="{{ route('post.show', $item->slug) }}">{{ $item->title }}</a></li>
                    @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
@section('script')

@endsection