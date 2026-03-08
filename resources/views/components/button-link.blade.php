@props([
    'url'=> '/' ,
    'icon' => null, 
    'bgClass' => 'bg-yellow-500', 
    'hoverClass' => 'hover:bg-yellow-600',
    'textClass' => 'text-black',
    'mobile' => null,
    "block" => false
])
<a href="{{ $url }}" 
    class="{{ $textClass }} {{ $bgClass }} {{ $hoverClass }} py-2 px-4 rounded 
    hover:shadow-md transition duration-300 {{ $block ? 'block' : '' }}">
    @if($icon)
        <i class="fa fa-{{ $icon }} mr-1"></i>
    @endif
    {{$slot}}
</a>