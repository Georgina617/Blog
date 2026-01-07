@extends('layout.app')

@section('title', 'Blog listing')

@section('body')

<div class="w-full">
<a href="{{ route('posts.create') }}"
       class="inline-block px-5 py-1.5 rounded-sm text-sm leading-normal
       text-[#1b1b18] dark:text-[#EDEDEC]
     'border border-[#19140035]' hover:border-[#1915014a] dark:hover:border-[#62605b]">
        Create new post
    </a>
</div>

@forelse ($posts as $post)
    
<a href="{{ route('posts.show', $post->id) }}" class="dark:text-whitebg-neutral-primary-soft block max-w-sm p-6 border border-default rounded-base shadow-xs hover:bg-neutral-secondary-medium">
    <h5 class="mb-3 text-2xl font-semibold tracking-tight text-heading leading-8">{{ $post->title }}</h5>
    <p class="text-body">{{ str($post->body)->limit() }}</p>

    <p class="mt-2 p-3">Creator Email: {{ $post->creator->email }}</p>
</a>

@empty
    
@endforelse
@endsection