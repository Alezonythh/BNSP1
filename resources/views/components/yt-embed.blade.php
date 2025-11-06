@props(['videoId' => null])
@if($videoId)
  <div class="relative w-full pt-[56.25%]">
    <iframe class="absolute inset-0 w-full h-full rounded-2xl shadow-sm ring-1 ring-slate-200"
      src="https://www.youtube.com/embed/{{ $videoId }}"
      title="YouTube"
      frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      referrerpolicy="strict-origin-when-cross-origin"
      allowfullscreen></iframe>
  </div>
@else
  <div class="rounded-2xl shadow-sm ring-1 ring-slate-200 bg-gray-50 text-gray-500 text-sm p-4 text-center">Video tidak tersedia</div>
@endif
