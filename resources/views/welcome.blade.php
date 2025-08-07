@foreach ($student as $item)
    <h1>{{ $item->first_name }} {{ $item->last_name }}</h1>
@endforeach