<x-layout>
    @if (session('status'))
        <div>{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('posts.store') }}">
        @csrf
        <label for="title">Název</label>
        <input type="text" name="title" id="title">
        @error('title')
        <div>{{ $message }}</div>
        @enderror

        <br><br>

        <label for="content">Text příspěvku</label>
        <textarea rows="5" id="content" name="content"></textarea>

        @error('content')
            <div>{{ $message }}</div>
        @enderror

        <br>
        <input type="submit">
    </form>
</x-layout>
