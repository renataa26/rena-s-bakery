@props(['items' => [], 'title' => 'Menu kami'])

<ul class="summary-list">
    @foreach ($items as $label => $value)
        <li><span>{{ $label }}</span><span>{{ $value }}</span></li>
    @endforeach
</ul>
