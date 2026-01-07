@extends('layout.app')

@section('title', 'Blog listing')

@section('body')

<div class="w-full space-x-4 mb-4">
<a href="{{ route('posts.edit', $post) }}"
       class="inline-block px-5 py-1.5 rounded-sm text-sm leading-normal
       text-[#1b1b18] dark:text-[#EDEDEC]
     'border border-[#19140035]' hover:border-[#1915014a] dark:hover:border-[#62605b]">
        Edit post
    </a>
    <form id="deletePost" method="POST" action="{{ route('posts.destroy', $post) }}">
        @csrf
        <button type="submit"
       class="inline-block px-5 py-1.5 rounded-sm text-sm leading-normal
       text-[#1b1b18] dark:text-[#EDEDEC]
     'border border-[#19140035]' hover:border-red-600 dark:hover:border-[#62605b]">
        Delete post
    </button>
    @method('DELETE')
    </form>
</div>
<div class="dark:white">
    <p class="text-2xl my-4">{{ $post->title }}</p>
    <p class="">{{ $post->body }}</p>
    <p class="my-3 italic">Author: {{ $post->author }}</p>
</div>
@endsection