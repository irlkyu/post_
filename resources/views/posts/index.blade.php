<h1>Database Posts</h1>
@foreach($posts as $post)
    <div style="border:1px solid #000; margin:10px; padding:10px;">
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->text }}</p>
        <small>Category ID: {{ $post->category_id }}</small>
    </div>
@endforeach