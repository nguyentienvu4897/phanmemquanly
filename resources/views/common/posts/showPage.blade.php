@extends('layouts.app')
@section('title')
Bài viết hướng dẫn sử dụng phần mềm
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('postShowPage') }}
@endsection
@section('content')
<div class="row">
    @foreach($objects as $item)
    <div class="col-md-4" style="padding: 15px; margin-bottom: 25px; background:#fff">
        <div class="post-thumb">
            <img src="{{ asset($item->image) }}" alt="">
        </div>
        <h4><a style="font-size: 18px; font-weight: 700" href="{{ route('post.show',$item->slug) }}">{{$item->title}}</a></h4>
        <div class="post-intro">
            {!! $item->intro !!}
        </div>
    </div>
    @endforeach
</div>
@endsection

@section('script')

@endsection