@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')


@section('content')
  <div class="card">
    <div class="card-body">
      <pre>{{ print_r(session()->all(), true) }}</pre>
      ここにダッシュボード内容を入れていきます。
    </div>
  </div>
@endsection
