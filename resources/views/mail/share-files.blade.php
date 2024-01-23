Hello {{ $user->name }},

User {{ $author->name }} shared the following files to you.

@foreach($files as $file)
    <p>{{ $file->name }}</p>
@endforeach