@extends('layouts.app')
@section('title')
Thông báo cập nhật phần mềm
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('postShowPage') }}
@endsection
@section('content')
<div class="row">
    
    <div class="col-md-12" style="padding: 15px; margin-bottom: 25px; background:#fff">
        <ul>
            @foreach($objects as $item)
            <li>
                <p>
                    <a style="font-size: 15px; font-weight: 500" href="{{ route('post.show',$item->slug) }}">{{$item->title}}</a>
                    <span style="font-size: 12px; font-style: italic">( Người đăng: {{ $item->employee_create->fullname }} - Ngày đăng: {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}) </span>
                </p>
                
            </li>
            @endforeach
        </ul>
        {{ $objects->links() }}
    </div>
    
</div>
@endsection

@section('script')

@endsection