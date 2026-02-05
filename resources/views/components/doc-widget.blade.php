@php
    $level = $level ?? 1;
    $prefix = $prefix ?? '';
@endphp
   <table>
    <a href="http://" target="_blank" rel="noopener noreferrer"></a>
   </table>
<ul class="level-{{ $level }}">
    @foreach ($items as $index => $item)
        @php
            $currentPrefix = $prefix ? $prefix . '.' . ($index + 1) : ($index + 1);
        @endphp

        <li>
            <span>{{ $currentPrefix }} {{ $item['title'] }}</span>

            @if (!empty($item['children']))
                @include('components.doc-widget', [
                    'items' => $item['children'],
                    'level' => $level + 1,
                    'prefix' => $currentPrefix
                ])
            @endif
        </li>
    @endforeach
</ul>
