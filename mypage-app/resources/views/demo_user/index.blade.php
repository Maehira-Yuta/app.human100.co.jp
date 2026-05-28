@extends('layouts.front')

@section('title', 'HOME')

@section('content')

    <div class="container py-5">
        <div class="inner">
			<div class="list-group">
			  <a href="{{url('/login')}}" class="list-group-item list-group-item-action">login user@example.com/hoge</a>
			  <a href="{{url('demo_user/mypage')}}" class="list-group-item list-group-item-action">Mypage</a>
			  <a href="{{url('demo_user/intro')}}" class="list-group-item list-group-item-action">intro</a>
			  <a href="{{url('demo_user/welcome')}}" class="list-group-item list-group-item-action">welcome</a>
			  <a href="{{url('demo_user/forms')}}" class="list-group-item list-group-item-action">forms</a>
			  <a href="{{url('demo_user/first-entry')}}" class="list-group-item list-group-item-action">first-entry</a>
			  <a href="{{url('demo_user/job-detail')}}" class="list-group-item list-group-item-action">job-detail</a>
			  <a href="{{url('demo_user/message')}}" class="list-group-item list-group-item-action">message</a>
			</div>
        </div>
    </div>

@endsection

