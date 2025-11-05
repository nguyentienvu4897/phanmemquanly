@extends('layouts.app')
@section('title')
Hướng dẫn sử dụng phần mềm
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('tutorial.show') }}
@endsection
@section('content')
<div class="row">
    @foreach($tutorials as $tutorial)
    <div class="col-md-4 video-help">
        <div class="video-wrap">
            <h4>{{$tutorial->name}}</h4>
            <div class="video-container">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/{{ getYoutubeID($tutorial->video) }}" frameborder="0"
                    allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
            <div class="video-intro">
                {!! $tutorial->description !!}
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
<style>
    .video-container {
        position: relative;
        padding-bottom: 56.25%;
        padding-top: 30px;
        height: 0;
        overflow: hidden;
    }

    .video-container iframe,
    .video-container object,
    .video-container embed {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .video-wrap {
        border: 1px solid #ddd;
        padding: 15px;
        margin-bottom: 25px;
        background: #fff;
    }

    .video-wrap h4 {
        font-size: 18px;
        margin-bottom: 25px;
    }

    .video-intro {
        margin-top: 15px;
    }
</style>
@section('script')

@endsection
