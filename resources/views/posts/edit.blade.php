@extends('layout.app')

@section('title', 'Blog listing')

@section('body')


<form class="max-w-md mx-auto bg-white p-4" method="POST" action="{{ route('posts.update', $post->id) }}">
    @csrf
    <div class="relative z-0 w-full mb-5 group">
        <input value="{{ $post->title }}" type="text" name="title" id="title"
            class="block py-2.5 px-0 w-full text-lg text-heading bg-transparent border-0 border-b-2 border-default-medium appearance-none focus:outline-none focus:ring-0 focus:border-brand peer"
            placeholder=" " required />
        <label for="title"
            class="absolute text-lg text-body duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 peer-focus:text-fg-brand peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto">Title</label>
    </div>
    <div class="relative z-0 w-full mb-5 group">
        <input value="{{ $post->author }}" type="text" name="author" id="author"
            class="block py-2.5 px-0 w-full text-lg text-heading bg-transparent border-0 border-b-2 border-default-medium appearance-none focus:outline-none focus:ring-0 focus:border-brand peer"
            placeholder="" required />
        <label for="author"
            class="absolute text-lg text-body duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 peer-focus:text-fg-brand peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto">Author</label>
    </div>
    <div class="relative z-0 w-full mb-5 group">
        <textarea name="body" id="body"
            class="block py-2.5 px-0 w-full text-lg text-heading bg-transparent border-0 border-b-2 border-default-medium appearance-none focus:outline-none focus:ring-0 focus:border-brand peer"
            placeholder=" " required>{{ $post->body }}</textarea>
        <label for="body"
            class="absolute text-lg text-body duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 peer-focus:text-fg-brand peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto">Body</label>
    </div>
    <button type="submit"
        class="text-white bg-blue-600 box-border border border-transparent hover:bg-blue-700 focus:ring-4 focus:ring-blue-500 shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Update</button>
</form>


@endsection