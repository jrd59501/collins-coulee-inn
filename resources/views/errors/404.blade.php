@extends('errors.layout')

@section('code', "404")
@section('title', "We can't find that page")
@section('message', "The link may be old, or the page was moved.")
@section('actions')
    <a href="/rooms" class="px-5 py-2 border rounded border-ink hover:bg-ink hover:text-white">See the rooms</a>
@endsection
